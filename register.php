<?php
session_start();
require_once 'db/config.php';

$error = '';
success:
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];
    $role = $_POST['role'];
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $department = trim($_POST['department']);

    if ($password !== $confirmPassword) {
        $error = 'Passwords do not match.';
    } elseif (empty($username) || empty($name) || empty($email) || empty($department)) {
        $error = 'Please fill in all required fields.';
    } else {
        $existing = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $existing->execute([$username, $email]);
        if ($existing->fetch()) {
            $error = 'Username or email already exists.';
        } else {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, password, role, name, department, email, approved) VALUES (?, ?, ?, ?, ?, ?, 0)");
            $stmt->execute([$username, $passwordHash, $role, $name, $department, $email]);
            $message = 'Your account has been created and is pending admin approval.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - WMSU Exam System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="login-body">
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <div class="logo-container">
                    <img src="images/wmsu-logo.png" alt="WMSU Logo" class="logo-image">
                </div>
                <div class="login-title-group">
                    <h1>Create an Account</h1>
                    <p>Register as a student or teacher and wait for admin approval.</p>
                </div>
            </div>
            <?php if (!empty($error)): ?>
                <p class="error"><?php echo htmlspecialchars($error); ?></p>
            <?php endif; ?>
            <?php if (!empty($message)): ?>
                <p class="success"><?php echo htmlspecialchars($message); ?></p>
            <?php endif; ?>
            <form action="register.php" method="POST" class="login-form">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required>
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
                    <label for="role">Register As</label>
                    <select id="role" name="role" required>
                        <option value="student">Student</option>
                        <option value="teacher">Teacher</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                </div>
                <button type="submit" class="btn-primary">Register</button>
            </form>
            <p class="demo-text">Already have an account? <a href="index.php" style="color: #FFFFFF; text-decoration: underline;">Login here</a></p>
        </div>
    </div>
</body>
</html>
