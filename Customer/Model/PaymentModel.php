<?php

require_once __DIR__ . '/DatabaseConnection.php';

class PaymentModel
{
    private $db;

    public function __construct()
    {
        $database = new DatabaseConnection();

        $this->db = $database->connect();
    }

    /*
     * Create payment record
     */
    public function createPayment($paymentData)
    {
        $sql = "
            INSERT INTO payments
            (
                order_id,
                payment_method,
                amount,
                payment_status,
                created_at
            )
            VALUES
            (?, ?, ?, ?, NOW())
        ";

        $stmt = $this->db->prepare($sql);

        $result =
            $stmt->execute([
                $paymentData['order_id'],
                $paymentData['payment_method'],
                $paymentData['amount'],
                $paymentData['payment_status']
            ]);

        if (!$result) {
            return false;
        }

        return $this->db->lastInsertId();
    }

    /*
     * Get payment by order
     */
    public function getPaymentByOrderId(
        $orderId
    ) {
        $sql = "
            SELECT
                payment_id,
                order_id,
                payment_method,
                amount,
                payment_status,
                transaction_id,
                created_at
            FROM payments
            WHERE order_id = ?
            ORDER BY created_at DESC
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $orderId
        ]);

        return $stmt->fetch();
    }

    /*
     * Get all payments of an order
     */
    public function getPaymentsByOrderId(
        $orderId
    ) {
        $sql = "
            SELECT
                payment_id,
                order_id,
                payment_method,
                amount,
                payment_status,
                transaction_id,
                created_at
            FROM payments
            WHERE order_id = ?
            ORDER BY created_at DESC
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $orderId
        ]);

        return $stmt->fetchAll();
    }

    /*
     * Update payment status
     *
     * Mainly useful for Staff/Admin side.
     */
    public function updatePaymentStatus(
        $paymentId,
        $status
    ) {
        $allowedStatuses = [
            'pending',
            'paid',
            'failed',
            'refunded',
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
            UPDATE payments
            SET payment_status = ?
            WHERE payment_id = ?
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $status,
            $paymentId
        ]);
    }

    /*
     * Save transaction ID
     */
    public function updateTransactionId(
        $paymentId,
        $transactionId
    ) {
        $sql = "
            UPDATE payments
            SET transaction_id = ?
            WHERE payment_id = ?
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $transactionId,
            $paymentId
        ]);
    }
}