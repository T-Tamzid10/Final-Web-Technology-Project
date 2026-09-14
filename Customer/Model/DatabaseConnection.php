<?php

class DatabaseConnection
{
    private $host = "localhost";
    private $dbName = "dineease";
    private $username = "root";
    private $password = "";

    private $connection;

    /*
     * Create database connection
     */
    public function connect()
    {
        $this->connection = null;

        try {

            $dsn =
                "mysql:host=" .
                $this->host .
                ";dbname=" .
                $this->dbName .
                ";charset=utf8mb4";

            $this->connection = new PDO(
                $dsn,
                $this->username,
                $this->password
            );

            /*
             * PDO error mode
             */
            $this->connection->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            /*
             * Return associative arrays
             */
            $this->connection->setAttribute(
                PDO::ATTR_DEFAULT_FETCH_MODE,
                PDO::FETCH_ASSOC
            );

            /*
             * Disable emulated prepared statements
             */
            $this->connection->setAttribute(
                PDO::ATTR_EMULATE_PREPARES,
                false
            );

        } catch (PDOException $e) {

            die(
                "Database connection failed: "
                . $e->getMessage()
            );
        }

        return $this->connection;
    }
}