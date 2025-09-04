<?php
session_start();
require_once "classes/Student.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $status = $_POST['status'];
    $student = new Student();
    $student->fileAttendance($_SESSION['user_id'], $status);
    header("Location: student_dashboard.php");
    exit;
}
?>
