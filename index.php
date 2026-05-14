<?php
session_start();
require_once 'db/config.php';

if (empty($_SESSION['user_id']) && !empty($_COOKIE['remember_me'])) {
    $cookieParts = explode(':', $_COOKIE['remember_me'], 2);
    if (count($cookieParts) === 2) {
        [$userId, $token] = $cookieParts;
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $user = $stmt->fetch();

        if ($user && !empty($user['remember_token']) && hash_equals($user['remember_token'], hash('sha256', $token))) {
            if (!empty($user['approved'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['name'] = $user['name'];

                switch ($user['role']) {
                    case 'admin':
                        header('Location: admin/dashboard.php');
                        break;
                    case 'teacher':
                        header('Location: teacher/dashboard.php');
                        break;
                    case 'student':
                        header('Location: student/dashboard.php');
                        break;
                }
                exit;
            }
        } else {
            setcookie('remember_me', '', time() - 3600, '/', '', false, true);
        }
    } else {
        setcookie('remember_me', '', time() - 3600, '/', '', false, true);
    }
}

$errorCode = isset($_GET['error']) ? $_GET['error'] : null;
$showError = $errorCode !== null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WMSU Online Exam System - Login</title>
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
                    <h5>WMSU ESU DIPLAHAN ONLINE EXAMINATION SYSTEM</h5>
                </div>
                <div class="logo-container">
                    <img src="images/esu-logo.png" alt="ESU Logo" class="logo-image">
                </div>
            </div>
            <?php if ($showError): ?>

                <?php if ($errorCode === 'pending'): ?>
                    <p class="error">Your account is pending approval. The admin must approve your account before you can login.</p>
                <?php else: ?>
                    <p class="error">Invalid username or password.</p>
                <?php endif; ?>
            <?php endif; ?>
            <form action="login.php" method="POST" class="login-form">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" placeholder="Enter your username" required autofocus>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter your password" required>
                </div>
                <div class="login-actions">
                    <label class="checkbox-label"><input type="checkbox" name="remember"> Remember me</label>
                    <a href="forgot_password.php" class="link-secondary">Forgot password?</a>
                </div>
                <button type="submit" class="btn-primary">Login</button>
            </form>
            <p class="login-footer">Don't have an account? <a href="register.php">Sign up</a></p>
            </div>
        </div>
    </div>
</body>
</html>