<?php
class Database {
    private static $instance = null;
    private $conn;

    // Modify these settings with your database credentials
    private $host = "localhost";
    private $user = "roshan";
    private $password = "roshan";
    private $database = "buddy";

    // Private constructor to prevent instantiation
    private function __construct() {
        try {
            $this->conn = new PDO("mysql:host={$this->host};dbname={$this->database}", $this->user, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Connection failed: " . $e->getMessage());
        }
    }

    // Get an instance of the Database
    public static function instance() {
        if (!self::$instance) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    // Get the database connection
    public function db() {
        return $this->conn;
    }
}
?>
