<?php

require_once __DIR__ . '/DatabaseConnection.php';

class CartModel
{
    private $db;

    public function __construct()
    {
        $database = new DatabaseConnection();

        $this->db = $database->connect();
    }

    /*
     * Get customer's cart
     */
    public function getCartByCustomer($customerId)
    {
        $sql = "
            SELECT
                cart_id,
                customer_id,
                created_at,
                updated_at
            FROM carts
            WHERE customer_id = ?
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $customerId
        ]);

        return $stmt->fetch();
    }

    /*
     * Create cart if customer doesn't
     * already have one.
     */
    public function createCart($customerId)
    {
        $existing =
            $this->getCartByCustomer(
                $customerId
            );

        if ($existing) {
            return $existing['cart_id'];
        }

        $sql = "
            INSERT INTO carts
                (customer_id, created_at)
            VALUES
                (?, NOW())
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $customerId
        ]);

        return $this->db->lastInsertId();
    }

    /*
     * Get cart ID
     */
    private function getCartId($customerId)
    {
        $cart =
            $this->getCartByCustomer(
                $customerId
            );

        if ($cart) {
            return $cart['cart_id'];
        }

        return $this->createCart(
            $customerId
        );
    }

    /*
     * Get cart items
     */
    public function getCartItems($customerId)
    {
        $sql = "
            SELECT
                ci.cart_item_id,
                ci.cart_id,
                ci.food_id,
                ci.quantity,
                f.food_name,
                f.price,
                f.image,
                f.availability,
                (ci.quantity * f.price) AS item_total
            FROM cart_items ci
            INNER JOIN carts c
                ON ci.cart_id = c.cart_id
            INNER JOIN foods f
                ON ci.food_id = f.food_id
            WHERE c.customer_id = ?
            ORDER BY ci.cart_item_id DESC
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $customerId
        ]);

        return $stmt->fetchAll();
    }

    /*
     * Add food to cart
     */
    public function addToCart(
        $customerId,
        $foodId,
        $quantity
    ) {
        $cartId =
            $this->getCartId(
                $customerId
            );

        /*
         * Check whether item already exists
         */
        $sql = "
            SELECT
                cart_item_id,
                quantity
            FROM cart_items
            WHERE cart_id = ?
            AND food_id = ?
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $cartId,
            $foodId
        ]);

        $existing =
            $stmt->fetch();

        if ($existing) {

            $newQuantity =
                $existing['quantity']
                + $quantity;

            $sql = "
                UPDATE cart_items
                SET quantity = ?
                WHERE cart_item_id = ?
            ";

            $stmt =
                $this->db->prepare($sql);

            return $stmt->execute([
                $newQuantity,
                $existing['cart_item_id']
            ]);
        }

        /*
         * Insert new cart item
         */
        $sql = "
            INSERT INTO cart_items
                (cart_id, food_id, quantity)
            VALUES
                (?, ?, ?)
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $cartId,
            $foodId,
            $quantity
        ]);
    }

    /*
     * Update quantity
     */
    public function updateQuantity(
        $customerId,
        $foodId,
        $quantity
    ) {
        $sql = "
            UPDATE cart_items ci
            INNER JOIN carts c
                ON ci.cart_id = c.cart_id
            SET ci.quantity = ?
            WHERE c.customer_id = ?
            AND ci.food_id = ?
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $quantity,
            $customerId,
            $foodId
        ]);
    }

    /*
     * Remove item
     */
    public function removeItem(
        $customerId,
        $foodId
    ) {
        $sql = "
            DELETE ci
            FROM cart_items ci
            INNER JOIN carts c
                ON ci.cart_id = c.cart_id
            WHERE c.customer_id = ?
            AND ci.food_id = ?
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $customerId,
            $foodId
        ]);
    }

    /*
     * Clear cart
     */
    public function clearCart($customerId)
    {
        $sql = "
            DELETE ci
            FROM cart_items ci
            INNER JOIN carts c
                ON ci.cart_id = c.cart_id
            WHERE c.customer_id = ?
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $customerId
        ]);
    }

    /*
     * Calculate cart total
     */
    public function calculateCartTotal($customerId)
    {
        $sql = "
            SELECT
                COALESCE(
                    SUM(ci.quantity * f.price),
                    0
                ) AS total
            FROM cart_items ci
            INNER JOIN carts c
                ON ci.cart_id = c.cart_id
            INNER JOIN foods f
                ON ci.food_id = f.food_id
            WHERE c.customer_id = ?
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $customerId
        ]);

        $result =
            $stmt->fetch();

        return (float)$result['total'];
    }

    /*
     * Get cart item count
     */
    public function getCartItemCount($customerId)
    {
        $sql = "
            SELECT
                COALESCE(
                    SUM(ci.quantity),
                    0
                ) AS item_count
            FROM cart_items ci
            INNER JOIN carts c
                ON ci.cart_id = c.cart_id
            WHERE c.customer_id = ?
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $customerId
        ]);

        $result =
            $stmt->fetch();

        return (int)$result['item_count'];
    }
}