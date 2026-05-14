<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../index.php');
    exit;
}
require_once '../db/config.php';

$totalStudents = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'student'")->fetchColumn();
$totalTeachers = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'teacher'")->fetchColumn();
$totalExams = $pdo->query("SELECT COUNT(*) FROM exams")->fetchColumn();
$totalResults = $pdo->query("SELECT COUNT(*) FROM results")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - Admin</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="dashboard">
        <div class="sidebar">
            <h2>Admin Panel</h2>
            <ul>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="users.php">User Management</a></li>
                <li><a href="courses.php">Courses</a></li>
                <li><a href="exams.php">Exams</a></li>
                <li><a href="reports.php" class="active">Reports</a></li>
                <li><a href="settings.php">Settings</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>
        <div class="main-content">
            <div class="header">
                <h1>Reports</h1>
            </div>
            <div class="card">
                <h3>System Metrics</h3>
                <p>Total Students: <?php echo $totalStudents; ?></p>
                <p>Total Teachers: <?php echo $totalTeachers; ?></p>
                <p>Total Exams: <?php echo $totalExams; ?></p>
                <p>Total Exam Results: <?php echo $totalResults; ?></p>
            </div>
            <div class="card">
                <h3>Export</h3>
                <p>Use these metrics to generate PDF or Excel reports in your next release.</p>
                <button class="btn-secondary">Export PDF</button>
                <button class="btn-secondary">Export Excel</button>
            </div>
        </div>
    </div>
</body>
</html>