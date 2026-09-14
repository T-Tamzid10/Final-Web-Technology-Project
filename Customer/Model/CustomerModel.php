<?php

require_once __DIR__ . '/DatabaseConnection.php';

class CustomerModel
{
    private $db;

    public function __construct()
    {
        $database = new DatabaseConnection();

        $this->db = $database->connect();
    }

    /*
     * Get customer by customer ID
     */
    public function getCustomerById($customerId)
    {
        $sql = "
            SELECT
                c.customer_id,
                c.user_id,
                u.name,
                u.email,
                u.phone,
                u.date_of_birth,
                u.role
            FROM customers c
            INNER JOIN users u
                ON c.user_id = u.user_id
            WHERE c.customer_id = ?
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $customerId
        ]);

        return $stmt->fetch();
    }

    /*
     * Get customer using user ID
     */
    public function getCustomerByUserId($userId)
    {
        $sql = "
            SELECT
                c.customer_id,
                c.user_id,
                u.name,
                u.email,
                u.phone,
                u.date_of_birth,
                u.role
            FROM customers c
            INNER JOIN users u
                ON c.user_id = u.user_id
            WHERE c.user_id = ?
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $userId
        ]);

        return $stmt->fetch();
    }

    /*
     * Update customer profile
     */
    public function updateProfile(
        $userId,
        $name,
        $email,
        $phone,
        $dateOfBirth
    ) {
        $sql = "
            UPDATE users
            SET
                name = ?,
                email = ?,
                phone = ?,
                date_of_birth = ?
            WHERE user_id = ?
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $name,
            $email,
            $phone,
            $dateOfBirth,
            $userId
        ]);
    }

    /*
     * Check current password
     */
    public function verifyPassword(
        $userId,
        $password
    ) {
        $sql = "
            SELECT password
            FROM users
            WHERE user_id = ?
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $userId
        ]);

        $user = $stmt->fetch();

        if (!$user) {
            return false;
        }

        return password_verify(
            $password,
            $user['password']
        );
    }

    /*
     * Change password
     */
    public function changePassword(
        $userId,
        $currentPassword,
        $newPassword
    ) {
        if (
            !$this->verifyPassword(
                $userId,
                $currentPassword
            )
        ) {
            return false;
        }

        $hashedPassword =
            password_hash(
                $newPassword,
                PASSWORD_DEFAULT
            );

        $sql = "
            UPDATE users
            SET password = ?
            WHERE user_id = ?
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $hashedPassword,
            $userId
        ]);
    }

    /*
     * Check email already exists
     */
    public function emailExists(
        $email,
        $excludeUserId = null
    ) {
        if ($excludeUserId !== null) {

            $sql = "
                SELECT user_id
                FROM users
                WHERE email = ?
                AND user_id != ?
                LIMIT 1
            ";

            $stmt = $this->db->prepare($sql);

            $stmt->execute([
                $email,
                $excludeUserId
            ]);

        } else {

            $sql = "
                SELECT user_id
                FROM users
                WHERE email = ?
                LIMIT 1
            ";

            $stmt = $this->db->prepare($sql);

            $stmt->execute([
                $email
            ]);
        }

        return $stmt->fetch() !== false;
    }
}