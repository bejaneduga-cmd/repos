<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header('Location: ../index.php');
    exit;
}
require_once '../db/config.php';

$studentId = $_SESSION['user_id'];
$stats = $pdo->prepare("SELECT COUNT(*) AS exams_taken, AVG(score) AS average_score FROM results WHERE student_id = ?");
$stats->execute([$studentId]);
$stats = $stats->fetch();

$recent = $pdo->prepare("SELECT r.*, e.title AS exam_title FROM results r JOIN exams e ON r.exam_id = e.id WHERE r.student_id = ? ORDER BY r.submitted_at DESC LIMIT 5");
$recent->execute([$studentId]);
$recent = $recent->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Progress - Student</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="dashboard">
        <div class="sidebar">
            <h2>Student Panel</h2>
            <ul>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="exams.php">My Exams</a></li>
                <li><a href="results.php">My Results</a></li>
                <li><a href="progress.php" class="active">Progress</a></li>
                <li><a href="profile.php">Profile</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>
        <div class="main-content">
            <div class="header">
                <h1>Progress</h1>
            </div>
            <div class="card">
                <h3>Performance Summary</h3>
                <p>Exams Completed: <?php echo $stats['exams_taken']; ?></p>
                <p>Average Score: <?php echo $stats['average_score'] ? round($stats['average_score'], 2) . '%' : 'N/A'; ?></p>
            </div>
            <div class="card">
                <h3>Recent Activity</h3>
                <?php if (empty($recent)): ?>
                    <p>No recent exam history found.</p>
                <?php else: ?>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Exam</th>
                                <th>Score</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent as $row): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['exam_title']); ?></td>
                                    <td><?php echo $row['score']; ?>%</td>
                                    <td><?php echo $row['submitted_at']; ?></td>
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