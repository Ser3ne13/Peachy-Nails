<?php
// config/database.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

class Database {
    private $host = 'localhost';
    private $db_name = 'peachy_nails_db';
    private $username = 'root';
    private $password = ''; // Make sure this is empty for XAMPP
    private $conn;

    public function getConnection() {
        $this->conn = null;

        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name,
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->exec("set names utf8");
        } catch(PDOException $e) {
            // Show the actual error
            die("❌ Connection failed: " . $e->getMessage());
        }

        return $this->conn;
    }
}

function getDB() {
    $database = new Database();
    return $database->getConnection();
}
?>