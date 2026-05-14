<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../index.php');
    exit;
}
require_once '../db/config.php';

if (isset($_GET['action']) && isset($_GET['id'])) {
    $userId = (int) $_GET['id'];
    if ($_GET['action'] === 'approve') {
        $stmt = $pdo->prepare("UPDATE users SET approved = 1 WHERE id = ? AND role != 'admin'");
        $stmt->execute([$userId]);
    } elseif ($_GET['action'] === 'unapprove') {
        $stmt = $pdo->prepare("UPDATE users SET approved = 0 WHERE id = ? AND role != 'admin'");
        $stmt->execute([$userId]);
    }
    header('Location: users.php');
    exit;
}

if (isset($_GET['delete_id'])) {
    $deleteId = (int) $_GET['delete_id'];
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ? AND role != 'admin'");
    $stmt->execute([$deleteId]);
    header('Location: users.php');
    exit;
}

$users = $pdo->query("SELECT * FROM users WHERE role != 'admin'")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $department = trim($_POST['department']);
    $approved = isset($_POST['approved']) ? 1 : 0;

    $stmt = $pdo->prepare("INSERT INTO users (username, password, role, name, department, email, approved) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$username, $password, $role, $name, $department, $email, $approved]);
    header('Location: users.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management - Admin</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="dashboard">
        <div class="sidebar">
            <h2>Admin Panel</h2>
            <ul>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="#" class="active">User Management</a></li>
                <li><a href="courses.php">Courses</a></li>
                <li><a href="exams.php">Exams</a></li>
                <li><a href="reports.php">Reports</a></li>
                <li><a href="settings.php">Settings</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>
        <div class="main-content">
            <div class="header">
                <h1>User Management</h1>
            </div>
            <div class="card">
                <h3>Add New User</h3>
                <form method="POST">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required>
                    </div>
                    <div class="form-group">
                        <label for="role">Role</label>
                        <select id="role" name="role" required>
                            <option value="teacher">Teacher</option>
                            <option value="student">Student</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="department">Department</label>
                        <select id="department" name="department" required>
                            <option value="">Select department</option>
                            <option value="IT">IT</option>
                            <option value="Education">Education</option>
                            <option value="Business">Business</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label>
                            <input type="checkbox" name="approved" value="1">
                            Approve account now
                        </label>
                    </div>
                    <button type="submit" class="btn-primary">Add User</button>
                </form>
            </div>
            <div class="card">
                <h3>Existing Users</h3>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Username</th>
                            <th>Name</th>
                            <th>Department</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?php echo $user['username']; ?></td>
                                <td><?php echo $user['name']; ?></td>
                                <td><?php echo htmlspecialchars($user['department'] ?? ''); ?></td>
                                <td><?php echo $user['email']; ?></td>
                                <td><?php echo ucfirst($user['role']); ?></td>
                                <td><?php echo $user['approved'] ? 'Approved' : 'Pending'; ?></td>
                                <td>
                                    <?php if ($user['approved']): ?>
                                        <a href="users.php?action=unapprove&id=<?php echo $user['id']; ?>" class="btn-secondary">Unapprove</a>
                                    <?php else: ?>
                                        <a href="users.php?action=approve&id=<?php echo $user['id']; ?>" class="btn-primary">Approve</a>
                                    <?php endif; ?>
                                    <a href="edit_user.php?id=<?php echo $user['id']; ?>" class="btn-ghost">Edit</a>
                                    <a href="users.php?delete_id=<?php echo $user['id']; ?>" class="btn-danger" onclick="return confirm('Delete this user?')">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>