<?php

require_once __DIR__ . '/DatabaseConnection.php';

class FoodModel
{
    private $db;

    public function __construct()
    {
        $database = new DatabaseConnection();

        $this->db = $database->connect();
    }

    /*
     * Get all available foods
     */
    public function getAvailableFoods()
    {
        $sql = "
            SELECT
                f.food_id,
                f.category_id,
                c.category_name,
                f.food_name,
                f.description,
                f.price,
                f.ingredients,
                f.image,
                f.availability
            FROM foods f
            INNER JOIN categories c
                ON f.category_id = c.category_id
            WHERE f.availability = 1
            ORDER BY f.food_name ASC
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute();

        return $stmt->fetchAll();
    }

    /*
     * Get food by ID
     */
    public function getFoodById($foodId)
    {
        $sql = "
            SELECT
                f.food_id,
                f.category_id,
                c.category_name,
                f.food_name,
                f.description,
                f.price,
                f.ingredients,
                f.image,
                f.availability
            FROM foods f
            INNER JOIN categories c
                ON f.category_id = c.category_id
            WHERE f.food_id = ?
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $foodId
        ]);

        return $stmt->fetch();
    }

    /*
     * Search available foods
     */
    public function searchFood($keyword)
    {
        $keyword = '%' . $keyword . '%';

        $sql = "
            SELECT
                f.food_id,
                f.category_id,
                c.category_name,
                f.food_name,
                f.description,
                f.price,
                f.ingredients,
                f.image,
                f.availability
            FROM foods f
            INNER JOIN categories c
                ON f.category_id = c.category_id
            WHERE f.availability = 1
            AND (
                f.food_name LIKE ?
                OR f.description LIKE ?
                OR f.ingredients LIKE ?
            )
            ORDER BY f.food_name ASC
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $keyword,
            $keyword,
            $keyword
        ]);

        return $stmt->fetchAll();
    }

    /*
     * Get food by category
     */
    public function getFoodsByCategory($categoryId)
    {
        $sql = "
            SELECT
                f.food_id,
                f.category_id,
                c.category_name,
                f.food_name,
                f.description,
                f.price,
                f.ingredients,
                f.image,
                f.availability
            FROM foods f
            INNER JOIN categories c
                ON f.category_id = c.category_id
            WHERE f.category_id = ?
            AND f.availability = 1
            ORDER BY f.food_name ASC
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $categoryId
        ]);

        return $stmt->fetchAll();
    }

    /*
     * Get featured foods
     *
     * If your foods table does not contain
     * is_featured, add that column or modify
     * this query.
     */
    public function getFeaturedFoods()
    {
        $sql = "
            SELECT
                f.food_id,
                f.category_id,
                c.category_name,
                f.food_name,
                f.description,
                f.price,
                f.ingredients,
                f.image,
                f.availability
            FROM foods f
            INNER JOIN categories c
                ON f.category_id = c.category_id
            WHERE f.availability = 1
            AND f.is_featured = 1
            ORDER BY f.food_name ASC
            LIMIT 8
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute();

        return $stmt->fetchAll();
    }

    /*
     * Check food availability
     */
    public function isAvailable($foodId)
    {
        $sql = "
            SELECT availability
            FROM foods
            WHERE food_id = ?
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $foodId
        ]);

        $food = $stmt->fetch();

        if (!$food) {
            return false;
        }

        return (bool)$food['availability'];
    }

    /*
     * Get current food price
     */
    public function getPrice($foodId)
    {
        $sql = "
            SELECT price
            FROM foods
            WHERE food_id = ?
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $foodId
        ]);

        $food = $stmt->fetch();

        if (!$food) {
            return null;
        }

        return $food['price'];
    }
}