<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    header('Location: ../index.php');
    exit;
}
require_once '../db/config.php';

$teacherId = $_SESSION['user_id'];
$examId = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$examStmt = $pdo->prepare("SELECT e.*, c.name AS course_name FROM exams e JOIN courses c ON e.course_id = c.id WHERE e.id = ? AND c.teacher_id = ?");
$examStmt->execute([$examId, $teacherId]);
$exam = $examStmt->fetch();

if (!$exam) {
    die('Exam not found or access denied.');
}

$results = $pdo->prepare("SELECT r.*, u.name AS student_name FROM results r JOIN users u ON r.student_id = u.id WHERE r.exam_id = ? ORDER BY r.submitted_at DESC");
$results->execute([$examId]);
$results = $results->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exam Results - Teacher</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="dashboard">
        <div class="sidebar">
            <h2>Teacher Panel</h2>
            <ul>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="exams.php">Exam Management</a></li>
                <li><a href="questions.php">Question Bank</a></li>
                <li><a href="grading.php">Grading</a></li>
                <li><a href="results.php">Results</a></li>
                <li><a href="profile.php">Profile</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>
        <div class="main-content">
            <div class="header">
                <h1><?php echo htmlspecialchars($exam['title']); ?> Results</h1>
            </div>
            <div class="card">
                <?php if (empty($results)): ?>
                    <p>No students have completed this exam yet.</p>
                <?php else: ?>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Score</th>
                                <th>Submitted At</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($results as $result): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($result['student_name']); ?></td>
                                    <td><?php echo $result['score']; ?>%</td>
                                    <td><?php echo $result['submitted_at']; ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>