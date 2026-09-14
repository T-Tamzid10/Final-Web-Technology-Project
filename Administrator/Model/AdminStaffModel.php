<?php

class AdminStaffModel
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /*
    |--------------------------------------------------------------------------
    | Get All Staff
    |--------------------------------------------------------------------------
    */

    public function getAllStaff(): array
    {
        $sql = "
            SELECT
                s.staff_id,
                s.user_id,
                u.name,
                u.email,
                u.phone,
                u.date_of_birth,
                u.role,
                u.is_active
            FROM staff s
            INNER JOIN users u
                ON s.user_id = u.user_id
            WHERE u.role = 'staff'
            ORDER BY s.staff_id DESC
        ";

        return $this->db
            ->query($sql)
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    /*
    |--------------------------------------------------------------------------
    | Get Staff By ID
    |--------------------------------------------------------------------------
    */

    public function getStaffById(int $staffId): ?array
    {
        $sql = "
            SELECT
                s.staff_id,
                s.user_id,
                u.name,
                u.email,
                u.phone,
                u.date_of_birth,
                u.role,
                u.is_active
            FROM staff s
            INNER JOIN users u
                ON s.user_id = u.user_id
            WHERE s.staff_id = :staff_id
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':staff_id' => $staffId
        ]);

        $staff = $stmt->fetch(PDO::FETCH_ASSOC);

        return $staff ?: null;
    }

    /*
    |--------------------------------------------------------------------------
    | Search Staff
    |--------------------------------------------------------------------------
    */

    public function searchStaff(string $keyword): array
    {
        $sql = "
            SELECT
                s.staff_id,
                s.user_id,
                u.name,
                u.email,
                u.phone,
                u.is_active
            FROM staff s
            INNER JOIN users u
                ON s.user_id = u.user_id
            WHERE u.role = 'staff'
            AND (
                u.name LIKE :keyword
                OR u.email LIKE :keyword
                OR u.phone LIKE :keyword
            )
            ORDER BY s.staff_id DESC
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':keyword' => '%' . $keyword . '%'
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /*
    |--------------------------------------------------------------------------
    | Filter Staff
    |--------------------------------------------------------------------------
    */

    public function getStaffByStatus(string $status): array
    {
        $active = $status === 'active' ? 1 : 0;

        $sql = "
            SELECT
                s.staff_id,
                s.user_id,
                u.name,
                u.email,
                u.phone,
                u.is_active
            FROM staff s
            INNER JOIN users u
                ON s.user_id = u.user_id
            WHERE u.role = 'staff'
            AND u.is_active = :is_active
            ORDER BY s.staff_id DESC
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':is_active' => $active
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /*
    |--------------------------------------------------------------------------
    | Create Staff
    |--------------------------------------------------------------------------
    */

    public function createStaff(
        string $name,
        string $email,
        string $phone,
        string $password
    ): bool {
        try {
            $this->db->beginTransaction();

            $hashedPassword = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $stmt = $this->db->prepare("
                INSERT INTO users
                (
                    name,
                    email,
                    password,
                    phone,
                    role,
                    is_active
                )
                VALUES
                (
                    :name,
                    :email,
                    :password,
                    :phone,
                    'staff',
                    1
                )
            ");

            $stmt->execute([
                ':name' => $name,
                ':email' => $email,
                ':password' => $hashedPassword,
                ':phone' => $phone
            ]);

            $userId = (int)$this->db->lastInsertId();

            $stmt = $this->db->prepare("
                INSERT INTO staff (user_id)
                VALUES (:user_id)
            ");

            $stmt->execute([
                ':user_id' => $userId
            ]);

            $this->db->commit();

            return true;

        } catch (PDOException $e) {

            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            return false;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Update Staff
    |--------------------------------------------------------------------------
    */

    public function updateStaff(
        int $staffId,
        string $name,
        string $email,
        string $phone
    ): bool {
        $sql = "
            UPDATE users u
            INNER JOIN staff s
                ON s.user_id = u.user_id
            SET
                u.name = :name,
                u.email = :email,
                u.phone = :phone
            WHERE s.staff_id = :staff_id
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':phone' => $phone,
            ':staff_id' => $staffId
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Activate
    |--------------------------------------------------------------------------
    */

    public function activateStaff(int $staffId): bool
    {
        $sql = "
            UPDATE users u
            INNER JOIN staff s
                ON s.user_id = u.user_id
            SET u.is_active = 1
            WHERE s.staff_id = :staff_id
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':staff_id' => $staffId
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Deactivate
    |--------------------------------------------------------------------------
    */

    public function deactivateStaff(int $staffId): bool
    {
        $sql = "
            UPDATE users u
            INNER JOIN staff s
                ON s.user_id = u.user_id
            SET u.is_active = 0
            WHERE s.staff_id = :staff_id
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':staff_id' => $staffId
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Delete Staff
    |--------------------------------------------------------------------------
    */

    public function deleteStaff(int $staffId): bool
    {
        try {
            $this->db->beginTransaction();

            $stmt = $this->db->prepare("
                SELECT user_id
                FROM staff
                WHERE staff_id = :staff_id
            ");

            $stmt->execute([
                ':staff_id' => $staffId
            ]);

            $userId = $stmt->fetchColumn();

            if (!$userId) {
                $this->db->rollBack();
                return false;
            }

            $stmt = $this->db->prepare("
                DELETE FROM staff
                WHERE staff_id = :staff_id
            ");

            $stmt->execute([
                ':staff_id' => $staffId
            ]);

            $stmt = $this->db->prepare("
                DELETE FROM users
                WHERE user_id = :user_id
            ");

            $stmt->execute([
                ':user_id' => $userId
            ]);

            $this->db->commit();

            return true;

        } catch (PDOException $e) {

            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            return false;
        }
    }

    public function getTotalStaff(): int
    {
        $stmt = $this->db->query("
            SELECT COUNT(*)
            FROM staff
        ");

        return (int)$stmt->fetchColumn();
    }
}