<?php
// classes/Course.php
require_once "Database.php";

class Course {
    private $conn;

    public function __construct() {
        $this->conn = Database::getInstance()->getConnection();
    }

    // Add course
    public function addCourse($course_name, $course_code) {
        $sql = "INSERT INTO courses (course_name, course_code) VALUES (:name, :code)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':name' => $course_name,
            ':code' => $course_code
        ]);
        return $this->conn->lastInsertId();
    }

    // Edit course
    public function updateCourse($course_id, $course_name, $course_code) {
        $sql = "UPDATE courses SET course_name = :name, course_code = :code WHERE course_id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':name' => $course_name,
            ':code' => $course_code,
            ':id'   => $course_id
        ]);
        return true;
    }

    // Delete course
    public function deleteCourse($course_id) {
        $sql = "DELETE FROM courses WHERE course_id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $course_id]);
        return true;
    }

    // Get all courses
    public function getAllCourses() {
        $sql = "SELECT * FROM courses ORDER BY course_name ASC";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get course by ID
    public function getCourse($course_id) {
        $sql = "SELECT * FROM courses WHERE course_id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $course_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>
