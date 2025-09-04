<?php
// classes/User.php
require_once "Database.php";

class User {
    protected $conn;
    protected $id;
    protected $username;
    protected $password;
    protected $role;

    public function __construct() {
        $this->conn = Database::getInstance()->getConnection();
    }

    // Register new user
    public function register($username, $password, $role) {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $sql = "INSERT INTO users (username, password, role) VALUES (:username, :password, :role)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':username' => $username,
            ':password' => $hash,
            ':role' => $role
        ]);
        return $this->conn->lastInsertId();
    }

    // Login user
    public function login($username, $password) {
        $sql = "SELECT * FROM users WHERE username = :username LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':username' => $username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            // save user session
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['role'] = $user['role'];
            return true;
        }
        return false;
    }

    // Logout
    public function logout() {
        session_destroy();
    }

    // Get role
    public function getRole($user_id) {
        $sql = "SELECT role FROM users WHERE user_id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $user_id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? $row['role'] : null;
    }
}
?>
