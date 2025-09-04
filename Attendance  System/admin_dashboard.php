<?php
session_start();
require_once "classes/Admin.php";
require_once "classes/Course.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

$admin = new Admin();
$courseObj = new Course();
$courses = $courseObj->getAllCourses();

$records = [];
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $course_id = $_POST['course_id'];
    $year_level = $_POST['year_level'];
    $records = $admin->viewAttendanceByCourseYear($course_id, $year_level);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">

    <!-- Bootstrap JS (with Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Custom JS -->
    <script src="assets/js/script.js"></script>
</head>
<body>
    <div class="container mt-5">
        <h2>Welcome, Admin</h2>
        <a href="logout.php" class="btn btn-danger float-end">Logout</a>

        <hr>
        <h4>Manage Courses</h4>
        <a href="manage_courses.php" class="btn btn-primary mb-3">Add/Edit Courses</a>

        <h4>View Attendance by Course & Year</h4>
        <form method="POST" class="mb-4">
            <select name="course_id" class="form-control mb-2" required>
                <?php foreach ($courses as $c): ?>
                    <option value="<?= $c['course_id'] ?>"><?= $c['course_name'] ?></option>
                <?php endforeach; ?>
            </select>
            <select name="year_level" class="form-control mb-2" required>
                <option value="1">1st Year</option>
                <option value="2">2nd Year</option>
                <option value="3">3rd Year</option>
                <option value="4">4th Year</option>
            </select>
            <button type="submit" class="btn btn-success">View Records</button>
        </form>

        <?php if (!empty($records)): ?>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Student Name</th>
                    <th>Course</th>
                    <th>Year Level</th>
                    <th>Date</th>
                    <th>Time In</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($records as $r): ?>
                <tr>
                    <td><?= $r['full_name'] ?></td>
                    <td><?= $r['course_name'] ?></td>
                    <td><?= $r['year_level'] ?></td>
                    <td><?= $r['date'] ?></td>
                    <td><?= $r['time_in'] ?></td>
                    <td><?= $r['status'] ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</body>
</html>
