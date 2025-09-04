<?php
session_start();
require_once "classes/Student.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: index.php");
    exit;
}

$student = new Student();
$student_id = $_SESSION['user_id']; // from login session
$attendanceHistory = $student->getAttendanceHistory($student_id);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css"> <!-- global -->
    <link rel="stylesheet" href="assets/css/student_dashboard.css"> <!-- page-specific -->
</head>
<body>
    <div class="container mt-5">
        <h2>Welcome, Student</h2>
        <a href="logout.php" class="btn btn-danger float-end">Logout</a>

        <hr>
        <h4>File Attendance</h4>
        <form method="POST" action="attendance.php" class="mb-4">
            <select name="status" class="form-control mb-2" required>
                <option value="Present">Present</option>
                <option value="Late">Late</option>
                <option value="Absent">Absent</option>
            </select>
            <button type="submit" class="btn btn-success">Submit Attendance</button>
        </form>

        <h4>Your Attendance History</h4>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Time In</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($attendanceHistory as $record): ?>
                <tr>
                    <td><?= $record['date'] ?></td>
                    <td><?= $record['time_in'] ?></td>
                    <td><?= $record['status'] ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
