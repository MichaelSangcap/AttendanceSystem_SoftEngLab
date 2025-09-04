<?php
// classes/Database.php
class Database {
    private static $instance = null;
    private $conn;

    private $host = "localhost";
    private $user = "root";       // change if needed
    private $pass = "";           // change if needed
    private $dbname = "attendance_system";

    // private constructor prevents multiple instances
    private function __construct() {
        try {
            $this->conn = new PDO("mysql:host={$this->host};dbname={$this->dbname}", 
                                   $this->user, $this->pass);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Database Connection failed: " . $e->getMessage());
        }
    }

    // get instance (singleton)
    public static function getInstance() {
        if (!self::$instance) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    // return DB connection
    public function getConnection() {
        return $this->conn;
    }
}
?>
