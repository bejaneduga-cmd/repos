<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../index.php');
    exit;
}
require_once '../db/config.php';

$teachers = $pdo->prepare("SELECT id, name FROM users WHERE role = 'teacher'");
$teachers->execute();
$teachers = $teachers->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['course_name'])) {
    $name = trim($_POST['course_name']);
    $description = trim($_POST['description']);
    $teacherId = $_POST['teacher_id'] ?: null;

    $stmt = $pdo->prepare("INSERT INTO courses (name, description, teacher_id) VALUES (?, ?, ?)");
    $stmt->execute([$name, $description, $teacherId]);
    header('Location: courses.php');
    exit;
}

$courses = $pdo->query("SELECT c.*, u.name AS teacher_name FROM courses c LEFT JOIN users u ON c.teacher_id = u.id")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courses - Admin</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="dashboard">
        <div class="sidebar">
            <h2>Admin Panel</h2>
            <ul>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="users.php">User Management</a></li>
                <li><a href="courses.php" class="active">Courses</a></li>
                <li><a href="exams.php">Exams</a></li>
                <li><a href="reports.php">Reports</a></li>
                <li><a href="settings.php">Settings</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>
        <div class="main-content">
            <div class="header">
                <h1>Course Management</h1>
            </div>
            <div class="card">
                <h3>Add New Course</h3>
                <form method="POST">
                    <div class="form-group">
                        <label for="course_name">Course Name</label>
                        <input type="text" id="course_name" name="course_name" required>
                    </div>
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="teacher_id">Assign Teacher</label>
                        <select id="teacher_id" name="teacher_id">
                            <option value="">Unassigned</option>
                            <?php foreach ($teachers as $teacher): ?>
                                <option value="<?php echo $teacher['id']; ?>"><?php echo $teacher['name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn-primary">Save Course</button>
                </form>
            </div>
            <div class="card">
                <h3>Courses List</h3>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Teacher</th>
                            <th>Description</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($courses as $course): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($course['name']); ?></td>
                                <td><?php echo htmlspecialchars($course['teacher_name'] ?: 'None'); ?></td>
                                <td><?php echo htmlspecialchars($course['description']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>