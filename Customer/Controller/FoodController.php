<?php

session_start();

require_once __DIR__ . '/../Model/FoodModel.php';
require_once __DIR__ . '/../Model/CategoryModel.php';

class FoodController
{
    private $foodModel;
    private $categoryModel;

    public function __construct()
    {
        $this->foodModel = new FoodModel();
        $this->categoryModel = new CategoryModel();
    }

    /*
     * Customer menu
     */
    public function menu()
    {
        $search =
            trim($_GET['search'] ?? '');

        $category =
            trim($_GET['category'] ?? '');

        /*
         * Search food
         */
        if ($search !== '') {

            $foods =
                $this->foodModel
                    ->searchFood($search);

        }

        /*
         * Category filter
         */
        elseif ($category !== '') {

            $foods =
                $this->foodModel
                    ->getFoodsByCategory($category);

        }

        /*
         * All available food
         */
        else {

            $foods =
                $this->foodModel
                    ->getAvailableFoods();
        }

        $categories =
            $this->categoryModel
                ->getAllCategories();

        require_once __DIR__ . '/../View/menu.php';
    }

    /*
     * Food details
     */
    public function details()
    {
        $foodId =
            intval($_GET['id'] ?? 0);

        if ($foodId <= 0) {
            header("Location: FoodController.php?action=menu");
            exit();
        }

        $food =
            $this->foodModel
                ->getFoodById($foodId);

        if (!$food) {
            $_SESSION['error'] =
                "Food item not found.";

            header("Location: FoodController.php?action=menu");
            exit();
        }

        require_once __DIR__ . '/../View/food-details.php';
    }

    /*
     * Featured foods for homepage
     */
    public function featured()
    {
        $foods =
            $this->foodModel
                ->getFeaturedFoods();

        require_once __DIR__ . '/../View/index.php';
    }
}


/*
 * Request handler
 */

$controller = new FoodController();

$action =
    $_GET['action'] ?? 'menu';

switch ($action) {

    case 'details':
        $controller->details();
        break;

    case 'featured':
        $controller->featured();
        break;

    case 'menu':
    default:
        $controller->menu();
        break;
}