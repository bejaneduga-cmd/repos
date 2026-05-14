<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root'); // Change as needed
define('DB_PASS', ''); // Change as needed
define('DB_NAME', 'wmsu_exam_system');

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    // Auto-migrate legacy users table to support department and approval
    $column = $pdo->prepare("SHOW COLUMNS FROM users LIKE 'department'");
    $column->execute();
    if (!$column->fetch()) {
        $pdo->exec("ALTER TABLE users ADD COLUMN department VARCHAR(100) NULL AFTER name");
    }

    $column = $pdo->prepare("SHOW COLUMNS FROM users LIKE 'approved'");
    $column->execute();
    if (!$column->fetch()) {
        $pdo->exec("ALTER TABLE users ADD COLUMN approved TINYINT(1) NOT NULL DEFAULT 0 AFTER email");
        $pdo->exec("UPDATE users SET approved = 1 WHERE role IN ('admin', 'teacher', 'student')");
    }

    $column = $pdo->prepare("SHOW COLUMNS FROM users LIKE 'remember_token'");
    $column->execute();
    if (!$column->fetch()) {
        $pdo->exec("ALTER TABLE users ADD COLUMN remember_token VARCHAR(255) NULL AFTER approved");
    }
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>