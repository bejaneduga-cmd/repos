<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../index.php');
    exit;
}
require_once '../db/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $siteName = trim($_POST['site_name']);
    $supportEmail = trim($_POST['support_email']);
    // In a real system, save settings to database or config file.
    $message = 'Settings have been saved.';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Admin</title>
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
                <li><a href="reports.php">Reports</a></li>
                <li><a href="settings.php" class="active">Settings</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>
        <div class="main-content">
            <div class="header">
                <h1>System Settings</h1>
            </div>
            <?php if (!empty($message)): ?>
                <div class="card">
                    <p><?php echo $message; ?></p>
                </div>
            <?php endif; ?>
            <div class="card">
                <h3>General Settings</h3>
                <form method="POST">
                    <div class="form-group">
                        <label for="site_name">Site Name</label>
                        <input type="text" id="site_name" name="site_name" value="WMSU Online Examination System" required>
                    </div>
                    <div class="form-group">
                        <label for="support_email">Support Email</label>
                        <input type="email" id="support_email" name="support_email" value="support@wmsu.edu" required>
                    </div>
                    <button type="submit" class="btn-primary">Save Settings</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>