<?php
session_start();
require_once "classes/Student.php";
require_once "classes/Admin.php";
require_once "classes/Course.php";

$message = "";
$courseObj = new Course();
$courses = $courseObj->getAllCourses();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $role = $_POST['role'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $fullname = $_POST['fullname'];

    if ($role == "student") {
        $course_id = $_POST['course_id'];
        $year_level = $_POST['year_level'];
        $student = new Student();
        $student->registerStudent($username, $password, $fullname, $course_id, $year_level);
        $message = "Student registered successfully!";
    } else {
        $admin = new Admin();
        $admin->registerAdmin($username, $password, $fullname);
        $message = "Admin registered successfully!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Attendance System</title>
    <<!-- Bootstrap CSS -->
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
        <h2 class="text-center">Register</h2>
        <?php if ($message): ?>
            <div class="alert alert-success"><?= $message ?></div>
        <?php endif; ?>
        <form method="POST" class="card p-4">
            <div class="mb-3">
                <label>Role</label>
                <select name="role" class="form-control" required onchange="toggleStudentFields(this.value)">
                    <option value="">Select Role</option>
                    <option value="student">Student</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <div class="mb-3">
                <label>Full Name</label>
                <input type="text" name="fullname" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <!-- Student-specific fields -->
            <div id="studentFields" style="display:none;">
                <div class="mb-3">
                    <label>Course/Program</label>
                    <select name="course_id" class="form-control">
                        <?php foreach ($courses as $c): ?>
                            <option value="<?= $c['course_id'] ?>"><?= $c['course_name'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Year Level</label>
                    <select name="year_level" class="form-control">
                        <option value="1">1st Year</option>
                        <option value="2">2nd Year</option>
                        <option value="3">3rd Year</option>
                        <option value="4">4th Year</option>
                    </select>
                </div>
            </div>

            <button type="submit" class="btn btn-success w-100">Register</button>
        </form>
        <p class="mt-3 text-center">Already have an account? <a href="index.php">Login here</a></p>
    </div>

    <script>
        function toggleStudentFields(role) {
            document.getElementById("studentFields").style.display = (role === "student") ? "block" : "none";
        }
    </script>
</body>
</html>
