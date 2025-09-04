<?php
// classes/Student.php
require_once "User.php";

class Student extends User {
    private $student_id;
    private $full_name;
    private $course_id;
    private $year_level;

    // Register new student
    public function registerStudent($username, $password, $full_name, $course_id, $year_level) {
        $user_id = parent::register($username, $password, 'student');

        $sql = "INSERT INTO students (user_id, full_name, course_id, year_level) 
                VALUES (:user_id, :full_name, :course_id, :year_level)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':user_id'   => $user_id,
            ':full_name' => $full_name,
            ':course_id' => $course_id,
            ':year_level'=> $year_level
        ]);
        return $this->conn->lastInsertId();
    }

    // ✅ Get student_id from user_id
    private function getStudentIdByUser($user_id) {
        $sql = "SELECT student_id FROM students WHERE user_id = :user_id LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':user_id' => $user_id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? $row['student_id'] : null;
    }

    // File attendance (fix applied)
    public function fileAttendance($user_id, $status) {
        $student_id = $this->getStudentIdByUser($user_id);
        if (!$student_id) return false;

        $sql = "INSERT INTO attendance (student_id, date, time_in, status) 
                VALUES (:student_id, CURDATE(), CURTIME(), :status)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':student_id' => $student_id,
            ':status'     => $status
        ]);
        return true;
    }

    // View attendance history (fix applied)
    public function getAttendanceHistory($user_id) {
        $student_id = $this->getStudentIdByUser($user_id);
        if (!$student_id) return [];

        $sql = "SELECT a.date, a.time_in, a.status, c.course_name, s.year_level
                FROM attendance a
                JOIN students s ON a.student_id = s.student_id
                JOIN courses c ON s.course_id = c.course_id
                WHERE a.student_id = :student_id
                ORDER BY a.date DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':student_id' => $student_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
