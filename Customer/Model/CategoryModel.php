<?php

require_once __DIR__ . '/DatabaseConnection.php';

class CategoryModel
{
    private $db;

    public function __construct()
    {
        $database = new DatabaseConnection();

        $this->db = $database->connect();
    }

    /*
     * Get all categories
     */
    public function getAllCategories()
    {
        $sql = "
            SELECT
                category_id,
                category_name,
                description
            FROM categories
            ORDER BY category_name ASC
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute();

        return $stmt->fetchAll();
    }

    /*
     * Get category by ID
     */
    public function getCategoryById($categoryId)
    {
        $sql = "
            SELECT
                category_id,
                category_name,
                description
            FROM categories
            WHERE category_id = ?
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $categoryId
        ]);

        return $stmt->fetch();
    }

    /*
     * Get category by name
     */
    public function getCategoryByName($categoryName)
    {
        $sql = "
            SELECT
                category_id,
                category_name,
                description
            FROM categories
            WHERE category_name = ?
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $categoryName
        ]);

        return $stmt->fetch();
    }

    /*
     * Check whether category exists
     */
    public function exists($categoryId)
    {
        $sql = "
            SELECT category_id
            FROM categories
            WHERE category_id = ?
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $categoryId
        ]);

        return $stmt->fetch() !== false;
    }
}