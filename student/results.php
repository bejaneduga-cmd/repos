<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header('Location: ../index.php');
    exit;
}
require_once '../db/config.php';

$studentId = $_SESSION['user_id'];
$results = $pdo->prepare("SELECT r.*, e.title AS exam_title, c.name AS course_name FROM results r JOIN exams e ON r.exam_id = e.id JOIN courses c ON e.course_id = c.id WHERE r.student_id = ? ORDER BY r.submitted_at DESC");
$results->execute([$studentId]);
$results = $results->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Results - Student</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="dashboard">
        <div class="sidebar">
            <h2>Student Panel</h2>
            <ul>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="exams.php">My Exams</a></li>
                <li><a href="results.php" class="active">My Results</a></li>
                <li><a href="progress.php">Progress</a></li>
                <li><a href="profile.php">Profile</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>
        <div class="main-content">
            <div class="header">
                <h1>My Results</h1>
            </div>
            <div class="card">
                <?php if (empty($results)): ?>
                    <p>You have not completed any exams yet.</p>
                <?php else: ?>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Exam</th>
                                <th>Course</th>
                                <th>Score</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($results as $result): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($result['exam_title']); ?></td>
                                    <td><?php echo htmlspecialchars($result['course_name']); ?></td>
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