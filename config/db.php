<?php
/**
 * Database Connection Config
 * Sigma Store - PHP 8 OOP Native
 */

class Database {
    private $host = "localhost";
    private $db_name = "sigma_store";
    private $username = "root";
    private $password = "";
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            // Set DSN (Data Source Name)
            $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4";
            
            // Options for PDO connection
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            $this->conn = new PDO($dsn, $this->username, $this->password, $options);
        } catch(PDOException $exception) {
            // Log the error message or display custom error page
            error_log("Connection Error: " . $exception->getMessage());
            die("Database Connection failed. Please check your database settings or import database.sql first.");
        }
        return $this->conn;
    }
}
?>
