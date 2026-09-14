<?php

session_start();

require_once __DIR__ . '/../Model/CartModel.php';
require_once __DIR__ . '/../Model/CustomerModel.php';
require_once __DIR__ . '/../Model/FoodModel.php';

class CartController
{
    private $cartModel;
    private $customerModel;
    private $foodModel;

    public function __construct()
    {
        $this->cartModel = new CartModel();
        $this->customerModel = new CustomerModel();
        $this->foodModel = new FoodModel();
    }

    /*
     * Login check
     */
    private function checkLogin()
    {
        if (!isset($_SESSION['user_id'])) {
            header("Location: ../../Login/View/login.php");
            exit();
        }
    }

    /*
     * Get customer ID
     */
    private function getCustomerId()
    {
        $userId = $_SESSION['user_id'];

        $customer =
            $this->customerModel
                ->getCustomerByUserId($userId);

        return $customer['customer_id'];
    }

    /*
     * Display cart
     */
    public function index()
    {
        $this->checkLogin();

        $customerId =
            $this->getCustomerId();

        $cart =
            $this->cartModel
                ->getCartByCustomer($customerId);

        $cartItems =
            $this->cartModel
                ->getCartItems($customerId);

        $subtotal =
            $this->cartModel
                ->calculateCartTotal($customerId);

        $deliveryFee =
            $this->calculateDeliveryFee($subtotal);

        $tax =
            $this->calculateTax($subtotal);

        $total =
            $subtotal +
            $deliveryFee +
            $tax;

        require_once __DIR__ . '/../View/cart.php';
    }

    /*
     * Add food to cart
     */
    public function add()
    {
        $this->checkLogin();

        $customerId =
            $this->getCustomerId();

        $foodId =
            intval($_POST['food_id'] ?? 0);

        $quantity =
            intval($_POST['quantity'] ?? 1);

        if ($foodId <= 0) {
            $_SESSION['error'] =
                "Invalid food item.";

            header("Location: FoodController.php?action=menu");
            exit();
        }

        if ($quantity < 1) {
            $quantity = 1;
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

        if (
            isset($food['availability']) &&
            !$food['availability']
        ) {
            $_SESSION['error'] =
                "This food item is currently unavailable.";

            header("Location: FoodController.php?action=menu");
            exit();
        }

        $result =
            $this->cartModel
                ->addToCart(
                    $customerId,
                    $foodId,
                    $quantity
                );

        if ($result) {
            $_SESSION['success'] =
                "Food added to cart.";
        } else {
            $_SESSION['error'] =
                "Unable to add food to cart.";
        }

        header("Location: CartController.php?action=index");
        exit();
    }

    /*
     * Update cart quantity
     */
    public function update()
    {
        $this->checkLogin();

        $customerId =
            $this->getCustomerId();

        $foodId =
            intval($_POST['food_id'] ?? 0);

        $quantity =
            intval($_POST['quantity'] ?? 1);

        if ($foodId <= 0 || $quantity < 1) {
            $_SESSION['error'] =
                "Invalid cart information.";

            header("Location: CartController.php?action=index");
            exit();
        }

        $result =
            $this->cartModel
                ->updateQuantity(
                    $customerId,
                    $foodId,
                    $quantity
                );

        if (!$result) {
            $_SESSION['error'] =
                "Unable to update cart.";
        }

        header("Location: CartController.php?action=index");
        exit();
    }

    /*
     * Remove item
     */
    public function remove()
    {
        $this->checkLogin();

        $customerId =
            $this->getCustomerId();

        $foodId =
            intval($_POST['food_id'] ?? 0);

        if ($foodId <= 0) {
            header("Location: CartController.php?action=index");
            exit();
        }

        $this->cartModel
            ->removeItem(
                $customerId,
                $foodId
            );

        header("Location: CartController.php?action=index");
        exit();
    }

    /*
     * Clear cart
     */
    public function clear()
    {
        $this->checkLogin();

        $customerId =
            $this->getCustomerId();

        $this->cartModel
            ->clearCart($customerId);

        header("Location: CartController.php?action=index");
        exit();
    }

    /*
     * Delivery fee
     */
    private function calculateDeliveryFee($subtotal)
    {
        if ($subtotal <= 0) {
            return 0;
        }

        return 60;
    }

    /*
     * Tax
     */
    private function calculateTax($subtotal)
    {
        return round($subtotal * 0.05);
    }
}


/*
 * Request handler
 */

$controller = new CartController();

$action =
    $_GET['action'] ?? 'index';

switch ($action) {

    case 'add':
        $controller->add();
        break;

    case 'update':
        $controller->update();
        break;

    case 'remove':
        $controller->remove();
        break;

    case 'clear':
        $controller->clear();
        break;

    case 'index':
    default:
        $controller->index();
        break;
}
