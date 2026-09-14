<?php

require_once __DIR__ . '/DatabaseConnection.php';

class ReviewModel
{
    private $db;

    public function __construct()
    {
        $database = new DatabaseConnection();

        $this->db = $database->connect();
    }

    /*
     * Create review
     */
    public function createReview(
        $data
    ) {
        $sql = "
            INSERT INTO reviews
            (
                customer_id,
                food_id,
                order_id,
                rating,
                comment,
                created_at
            )
            VALUES
            (?, ?, ?, ?, ?, NOW())
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $data['customer_id'],
            $data['food_id'],
            $data['order_id'],
            $data['rating'],
            $data['comment']
        ]);
    }

    /*
     * Get customer's reviews
     */
    public function getCustomerReviews(
        $customerId
    ) {
        $sql = "
            SELECT
                r.review_id,
                r.customer_id,
                r.food_id,
                r.order_id,
                r.rating,
                r.comment,
                r.created_at,
                f.food_name,
                f.image
            FROM reviews r
            INNER JOIN foods f
                ON r.food_id = f.food_id
            WHERE r.customer_id = ?
            ORDER BY r.created_at DESC
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $customerId
        ]);

        return $stmt->fetchAll();
    }

    /*
     * Get reviews for food
     */
    public function getFoodReviews(
        $foodId
    ) {
        $sql = "
            SELECT
                r.review_id,
                r.customer_id,
                r.food_id,
                r.order_id,
                r.rating,
                r.comment,
                r.created_at,
                u.name AS customer_name
            FROM reviews r
            INNER JOIN customers c
                ON r.customer_id = c.customer_id
            INNER JOIN users u
                ON c.user_id = u.user_id
            WHERE r.food_id = ?
            ORDER BY r.created_at DESC
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $foodId
        ]);

        return $stmt->fetchAll();
    }

    /*
     * Check whether customer already
     * reviewed a food for an order
     */
    public function getCustomerFoodReview(
        $customerId,
        $foodId,
        $orderId
    ) {
        $sql = "
            SELECT
                review_id,
                rating,
                comment
            FROM reviews
            WHERE customer_id = ?
            AND food_id = ?
            AND order_id = ?
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $customerId,
            $foodId,
            $orderId
        ]);

        return $stmt->fetch();
    }

    /*
     * Calculate average rating
     */
    public function getFoodAverageRating(
        $foodId
    ) {
        $sql = "
            SELECT
                COALESCE(
                    AVG(rating),
                    0
                ) AS average_rating,
                COUNT(*) AS total_reviews
            FROM reviews
            WHERE food_id = ?
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $foodId
        ]);

        return $stmt->fetch();
    }

    /*
     * Delete customer's review
     */
    public function deleteCustomerReview(
        $reviewId,
        $customerId
    ) {
        $sql = "
            DELETE FROM reviews
            WHERE review_id = ?
            AND customer_id = ?
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $reviewId,
            $customerId
        ]);
    }
}