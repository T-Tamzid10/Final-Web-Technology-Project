<?php

require_once __DIR__ . '/DatabaseConnection.php';

class ReservationModel
{
    private $db;

    public function __construct()
    {
        $database = new DatabaseConnection();

        $this->db = $database->connect();
    }

    /*
     * Create reservation
     */
    public function createReservation(
        $data
    ) {
        $sql = "
            INSERT INTO reservations
            (
                customer_id,
                name,
                reservation_date,
                reservation_time,
                guests,
                special_request,
                status,
                created_at
            )
            VALUES
            (?, ?, ?, ?, ?, ?, ?, NOW())
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $data['customer_id'],
            $data['name'],
            $data['reservation_date'],
            $data['reservation_time'],
            $data['guests'],
            $data['special_request'],
            $data['status']
        ]);
    }

    /*
     * Get customer's reservations
     */
    public function getCustomerReservations(
        $customerId
    ) {
        $sql = "
            SELECT
                reservation_id,
                customer_id,
                name,
                reservation_date,
                reservation_time,
                guests,
                special_request,
                status,
                created_at
            FROM reservations
            WHERE customer_id = ?
            ORDER BY
                reservation_date DESC,
                reservation_time DESC
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $customerId
        ]);

        return $stmt->fetchAll();
    }

    /*
     * Get reservation by ID
     */
    public function getReservationById(
        $reservationId
    ) {
        $sql = "
            SELECT
                reservation_id,
                customer_id,
                name,
                reservation_date,
                reservation_time,
                guests,
                special_request,
                status,
                created_at
            FROM reservations
            WHERE reservation_id = ?
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $reservationId
        ]);

        return $stmt->fetch();
    }

    /*
     * Check table availability
     *
     * This is a basic availability check.
     * The exact table capacity design can
     * later be connected to restaurant/table
     * management.
     */
    public function checkAvailability(
        $date,
        $time,
        $guests
    ) {
        /*
         * Check reservations around the
         * requested time.
         *
         * 2-hour reservation window.
         */

        $sql = "
            SELECT
                COUNT(*) AS total
            FROM reservations
            WHERE reservation_date = ?
            AND status IN
                ('pending', 'confirmed')
            AND reservation_time BETWEEN
                SUBTIME(?, '02:00:00')
                AND ADDTIME(?, '02:00:00')
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $date,
            $time,
            $time
        ]);

        $result =
            $stmt->fetch();

        /*
         * For initial project implementation,
         * allow maximum 10 active reservations
         * in the same period.
         *
         * This should eventually be replaced
         * with actual table-capacity logic.
         */

        return ((int)$result['total']) < 10;
    }

    /*
     * Cancel reservation
     */
    public function cancelReservation(
        $reservationId
    ) {
        $sql = "
            UPDATE reservations
            SET status = 'cancelled'
            WHERE reservation_id = ?
            AND status IN
                ('pending', 'confirmed')
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $reservationId
        ]);
    }

    /*
     * Update reservation status
     *
     * Mainly used by Staff/Admin.
     */
    public function updateStatus(
        $reservationId,
        $status
    ) {
        $allowedStatuses = [
            'pending',
            'confirmed',
            'rejected',
            'cancelled',
            'completed'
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
            UPDATE reservations
            SET status = ?
            WHERE reservation_id = ?
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $status,
            $reservationId
        ]);
    }
}