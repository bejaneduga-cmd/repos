<?php
session_start();
require_once 'db/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        if (empty($user['approved'])) {
            header('Location: index.php?error=pending');
            exit;
        }

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['name'] = $user['name'];

        if (!empty($_POST['remember'])) {
            $token = bin2hex(random_bytes(32));
            $tokenHash = hash('sha256', $token);
            $stmt = $pdo->prepare("UPDATE users SET remember_token = ? WHERE id = ?");
            $stmt->execute([$tokenHash, $user['id']]);
            setcookie('remember_me', $user['id'] . ':' . $token, time() + 30 * 24 * 60 * 60, '/', '', false, true);
        } else {
            if (!empty($_COOKIE['remember_me'])) {
                setcookie('remember_me', '', time() - 3600, '/', '', false, true);
            }
            $stmt = $pdo->prepare("UPDATE users SET remember_token = NULL WHERE id = ?");
            $stmt->execute([$user['id']]);
        }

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
    header('Location: index.php?error=1');
    exit;
}

header('Location: index.php');
exit;