<?php
session_start();
require_once "classes/Course.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

$courseObj = new Course();
$message = "";

// Add new course
if (isset($_POST['add_course'])) {
    $name = $_POST['course_name'];
    $code = $_POST['course_code'];
    $courseObj->addCourse($name, $code);
    $message = "Course added successfully!";
}

// Update course
if (isset($_POST['update_course'])) {
    $id = $_POST['course_id'];
    $name = $_POST['course_name'];
    $code = $_POST['course_code'];
    $courseObj->updateCourse($id, $name, $code);
    $message = "Course updated successfully!";
}

// Delete course
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $courseObj->deleteCourse($id);
    $message = "Course deleted successfully!";
}

$courses = $courseObj->getAllCourses();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Courses</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css"> <!-- global -->
    <link rel="stylesheet" href="assets/css/manage_courses.css"> <!-- page-specific -->
</head>
<body>
    <div class="container mt-5">
        <h2>Manage Courses</h2>
        <a href="admin_dashboard.php" class="btn btn-secondary mb-3">Back to Dashboard</a>

        <?php if ($message): ?>
            <div class="alert alert-info"><?= $message ?></div>
        <?php endif; ?>

        <!-- Add New Course -->
        <form method="POST" class="card p-3 mb-4">
            <h5>Add New Course</h5>
            <div class="mb-2">
                <label>Course Name</label>
                <input type="text" name="course_name" class="form-control" required>
            </div>
            <div class="mb-2">
                <label>Course Code</label>
                <input type="text" name="course_code" class="form-control" required>
            </div>
            <button type="submit" name="add_course" class="btn btn-success">Add Course</button>
        </form>

        <!-- Course List -->
        <h5>Existing Courses</h5>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Course ID</th>
                    <th>Course Name</th>
                    <th>Course Code</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($courses as $c): ?>
                <tr>
                    <td><?= $c['course_id'] ?></td>
                    <td><?= $c['course_name'] ?></td>
                    <td><?= $c['course_code'] ?></td>
                    <td>
                        <!-- Edit Form -->
                        <form method="POST" style="display:inline-block;">
                            <input type="hidden" name="course_id" value="<?= $c['course_id'] ?>">
                            <input type="text" name="course_name" value="<?= $c['course_name'] ?>" required>
                            <input type="text" name="course_code" value="<?= $c['course_code'] ?>" required>
                            <button type="submit" name="update_course" class="btn btn-warning btn-sm">Update</button>
                        </form>
                        <!-- Delete Link -->
                        <a href="manage_courses.php?delete=<?= $c['course_id'] ?>" 
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Are you sure you want to delete this course?');">
                           Delete
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
