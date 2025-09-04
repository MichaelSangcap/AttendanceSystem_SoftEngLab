<?php
// classes/Admin.php
require_once "User.php";

class Admin extends User {
    private $admin_id;
    private $full_name;

    // Register new admin
    public function registerAdmin($username, $password, $full_name) {
        $user_id = parent::register($username, $password, 'admin');

        $sql = "INSERT INTO admins (user_id, full_name) VALUES (:user_id, :full_name)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':user_id'   => $user_id,
            ':full_name' => $full_name
        ]);
        return $this->conn->lastInsertId();
    }

    // Add new course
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
    public function editCourse($course_id, $new_name, $new_code) {
        $sql = "UPDATE courses SET course_name = :name, course_code = :code WHERE course_id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':name' => $new_name,
            ':code' => $new_code,
            ':id'   => $course_id
        ]);
        return true;
    }

    // View attendance by program and year
    public function viewAttendanceByCourseYear($course_id, $year_level) {
        $sql = "SELECT s.full_name, c.course_name, s.year_level, a.date, a.time_in, a.status
                FROM attendance a
                JOIN students s ON a.student_id = s.student_id
                JOIN courses c ON s.course_id = c.course_id
                WHERE s.course_id = :course_id AND s.year_level = :year_level
                ORDER BY a.date DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':course_id'  => $course_id,
            ':year_level' => $year_level
        ]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
