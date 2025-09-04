<?php
// classes/Attendance.php
require_once "Database.php";

class Attendance {
    private $conn;

    public function __construct() {
        $this->conn = Database::getInstance()->getConnection();
    }

    // Record attendance
    public function recordAttendance($student_id, $status) {
        $sql = "INSERT INTO attendance (student_id, date, time_in, status)
                VALUES (:student_id, CURDATE(), CURTIME(), :status)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':student_id' => $student_id,
            ':status'     => $status
        ]);
        return true;
    }

    // Get attendance history of a student
    public function getStudentHistory($student_id) {
        $sql = "SELECT date, time_in, status 
                FROM attendance 
                WHERE student_id = :student_id 
                ORDER BY date DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':student_id' => $student_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get all attendance records by course/year
    public function getAttendanceByCourseYear($course_id, $year_level) {
        $sql = "SELECT s.full_name, s.year_level, c.course_name, a.date, a.time_in, a.status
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
