<?php

require_once __DIR__ . '/DatabaseConnection.php';

class OrderModel
{
    private $db;

    public function __construct()
    {
        $database = new DatabaseConnection();

        $this->db = $database->connect();
    }

    /*
     * Create order
     */
    public function createOrder($orderData)
    {
        $sql = "
            INSERT INTO orders
            (
                customer_id,
                name,
                phone,
                email,
                address,
                order_type,
                subtotal,
                delivery_fee,
                tax,
                total_amount,
                status,
                created_at
            )
            VALUES
            (
                ?, ?, ?, ?, ?, ?,
                ?, ?, ?, ?, ?, NOW()
            )
        ";

        $stmt = $this->db->prepare($sql);

        $result = $stmt->execute([
            $orderData['customer_id'],
            $orderData['name'],
            $orderData['phone'],
            $orderData['email'],
            $orderData['address'],
            $orderData['order_type'],
            $orderData['subtotal'],
            $orderData['delivery_fee'],
            $orderData['tax'],
            $orderData['total_amount'],
            $orderData['status']
        ]);

        if (!$result) {
            return false;
        }

        return $this->db->lastInsertId();
    }

    /*
     * Create order item
     */
    public function createOrderItem(
        $orderId,
        $foodId,
        $quantity,
        $price
    ) {
        $sql = "
            INSERT INTO order_items
            (
                order_id,
                food_id,
                quantity,
                price
            )
            VALUES
            (?, ?, ?, ?)
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $orderId,
            $foodId,
            $quantity,
            $price
        ]);
    }

    /*
     * Get customer order history
     */
    public function getCustomerOrders($customerId)
    {
        $sql = "
            SELECT
                order_id,
                customer_id,
                name,
                phone,
                email,
                address,
                order_type,
                subtotal,
                delivery_fee,
                tax,
                total_amount,
                status,
                created_at
            FROM orders
            WHERE customer_id = ?
            ORDER BY created_at DESC
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $customerId
        ]);

        return $stmt->fetchAll();
    }

    /*
     * Get order by ID
     */
    public function getOrderById($orderId)
    {
        $sql = "
            SELECT
                order_id,
                customer_id,
                name,
                phone,
                email,
                address,
                order_type,
                subtotal,
                delivery_fee,
                tax,
                total_amount,
                status,
                created_at
            FROM orders
            WHERE order_id = ?
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $orderId
        ]);

        return $stmt->fetch();
    }

    /*
     * Get order items
     */
    public function getOrderItems($orderId)
    {
        $sql = "
            SELECT
                oi.order_item_id,
                oi.order_id,
                oi.food_id,
                oi.quantity,
                oi.price,
                f.food_name,
                f.image,
                (oi.quantity * oi.price)
                    AS item_total
            FROM order_items oi
            INNER JOIN foods f
                ON oi.food_id = f.food_id
            WHERE oi.order_id = ?
            ORDER BY oi.order_item_id ASC
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $orderId
        ]);

        return $stmt->fetchAll();
    }

    /*
     * Check whether order contains food
     */
    public function orderContainsFood(
        $orderId,
        $foodId
    ) {
        $sql = "
            SELECT order_item_id
            FROM order_items
            WHERE order_id = ?
            AND food_id = ?
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $orderId,
            $foodId
        ]);

        return $stmt->fetch() !== false;
    }

    /*
     * Get current orders
     */
    public function getActiveOrders($customerId)
    {
        $sql = "
            SELECT
                order_id,
                total_amount,
                status,
                created_at
            FROM orders
            WHERE customer_id = ?
            AND status NOT IN
                ('completed', 'cancelled')
            ORDER BY created_at DESC
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $customerId
        ]);

        return $stmt->fetchAll();
    }

    /*
     * Get order status
     */
    public function getOrderStatus(
        $orderId,
        $customerId
    ) {
        $sql = "
            SELECT
                order_id,
                status,
                created_at,
                total_amount
            FROM orders
            WHERE order_id = ?
            AND customer_id = ?
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $orderId,
            $customerId
        ]);

        return $stmt->fetch();
    }

    /*
     * Update order status
     *
     * This will mainly be used by
     * Staff Controller later.
     */
    public function updateStatus(
        $orderId,
        $status
    ) {
        $allowedStatuses = [
            'pending',
            'confirmed',
            'processing',
            'preparing',
            'ready',
            'out_for_delivery',
            'completed',
            'cancelled'
        ];

        if (
            !in_array(
                $status,
                $allowedStatuses
            )
        ) {
            return false;
        }

        $sql = "
            UPDATE orders
            SET status = ?
            WHERE order_id = ?
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $status,
            $orderId
        ]);
    }
}