<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../index.php');
    exit;
}
require_once '../db/config.php';

// Get stats
$userCount = $pdo->query("SELECT COUNT(*) FROM users WHERE role != 'admin'")->fetchColumn();
$courseCount = $pdo->query("SELECT COUNT(*) FROM courses")->fetchColumn();
$examCount = $pdo->query("SELECT COUNT(*) FROM exams")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - WMSU Exam System</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="dashboard">
        <div class="sidebar">
            <h2>Admin Panel</h2>
            <ul>
                <li><a href="#" class="active">Dashboard</a></li>
                <li><a href="users.php">User Management</a></li>
                <li><a href="courses.php">Courses</a></li>
                <li><a href="enrollments.php">Enrollments</a></li>
                <li><a href="exams.php">Exams</a></li>
                <li><a href="reports.php">Reports</a></li>
                <li><a href="settings.php">Settings</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>
        <div class="main-content">
            <div class="header">
                <div style="display: flex; align-items: center; justify-content: space-between; gap: 16px;">
                    <img src="../images/wmsu-logo.png" alt="WMSU Logo" style="height: 70px; width: auto; object-fit: contain;">
                    <div style="flex: 1; text-align: center;">
                        <h1 style="margin: 0; color: #DC143C; font-size: 28px;">Admin Dashboard</h1>
                        <p style="margin: 8px 0 0 0; color: #4E5969; font-size: 14px;">WMSU ESU DIPLAHAN ONLINE EXAMINATION SYSTEM</p>
                    </div>
                    <img src="../images/esu-logo.png" alt="ESU Logo" style="height: 70px; width: auto; object-fit: contain;">
                </div>
            </div>
            <div class="card">
                <h3>System Overview</h3>
                <p>Total Users: <?php echo $userCount; ?></p>
                <p>Total Courses: <?php echo $courseCount; ?></p>
                <p>Total Exams: <?php echo $examCount; ?></p>
            </div>
            <div class="card">
                <h3>Quick Actions</h3>
                <a href="users.php" class="btn-primary">Manage Users</a>
                <a href="courses.php" class="btn-secondary">Manage Courses</a>
                <a href="exams.php" class="btn-success">View Exams</a>
            </div>
        </div>
    </div>
</body>
</html>