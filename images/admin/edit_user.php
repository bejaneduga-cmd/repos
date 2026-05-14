<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../index.php');
    exit;
}
require_once '../db/config.php';

$userId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$errors = [];

$userStmt = $pdo->prepare("SELECT * FROM users WHERE id = ? AND role != 'admin'");
$userStmt->execute([$userId]);
$user = $userStmt->fetch();

if (!$user) {
    die('User not found or cannot be edited.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $department = trim($_POST['department']);
    $role = $_POST['role'];
    $approved = isset($_POST['approved']) ? 1 : 0;

    if (empty($name) || empty($email) || empty($department)) {
        $errors[] = 'Name, email, and department are required.';
    }

    $existing = $pdo->prepare("SELECT id FROM users WHERE (username = ? OR email = ?) AND id != ?");
    $existing->execute([$user['username'], $email, $userId]);
    if ($existing->fetch()) {
        $errors[] = 'Another user is already using that email.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ?, department = ?, role = ?, approved = ? WHERE id = ?");
        $stmt->execute([$name, $email, $department, $role, $approved, $userId]);
        header('Location: users.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User - Admin</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="dashboard">
        <div class="sidebar">
            <h2>Admin Panel</h2>
            <ul>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="users.php" class="active">User Management</a></li>
                <li><a href="courses.php">Courses</a></li>
                <li><a href="exams.php">Exams</a></li>
                <li><a href="enrollments.php">Enrollments</a></li>
                <li><a href="reports.php">Reports</a></li>
                <li><a href="settings.php">Settings</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>
        <div class="main-content">
            <div class="header">
                <h1>Edit User</h1>
            </div>
            <div class="card">
                <?php if (!empty($errors)): ?>
                    <div class="error">
                        <?php foreach ($errors as $error): ?>
                            <p><?php echo htmlspecialchars($error); ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <form method="POST">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" value="<?php echo htmlspecialchars($user['username']); ?>" disabled>
                    </div>
                    <div class="form-group">
                        <label for="role">Role</label>
                        <select id="role" name="role" required>
                            <option value="teacher" <?php echo $user['role'] === 'teacher' ? 'selected' : ''; ?>>Teacher</option>
                            <option value="student" <?php echo $user['role'] === 'student' ? 'selected' : ''; ?>>Student</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="department">Department</label>
                        <select id="department" name="department" required>
                            <option value="IT" <?php echo $user['department'] === 'IT' ? 'selected' : ''; ?>>IT</option>
                            <option value="Education" <?php echo $user['department'] === 'Education' ? 'selected' : ''; ?>>Education</option>
                            <option value="Business" <?php echo $user['department'] === 'Business' ? 'selected' : ''; ?>>Business</option>
                            <option value="Other" <?php echo $user['department'] === 'Other' ? 'selected' : ''; ?>>Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>
                            <input type="checkbox" name="approved" value="1" <?php echo $user['approved'] ? 'checked' : ''; ?>>
                            Approved
                        </label>
                    </div>
                    <button type="submit" class="btn-primary">Save Changes</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
