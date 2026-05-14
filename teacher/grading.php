<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    header('Location: ../index.php');
    exit;
}
require_once '../db/config.php';

$teacherId = $_SESSION['user_id'];
$results = $pdo->prepare("SELECT r.*, e.title AS exam_title, c.name AS course_name, u.name AS student_name FROM results r JOIN exams e ON r.exam_id = e.id JOIN courses c ON e.course_id = c.id JOIN users u ON r.student_id = u.id WHERE c.teacher_id = ? ORDER BY r.submitted_at DESC");
$results->execute([$teacherId]);
$results = $results->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grading - Teacher</title>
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
                <li><a href="grading.php" class="active">Grading</a></li>
                <li><a href="results.php">Results</a></li>
                <li><a href="profile.php">Profile</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>
        <div class="main-content">
            <div class="header">
                <h1>Grading</h1>
            </div>
            <div class="card">
                <h3>Pending Exam Results</h3>
                <?php if (empty($results)): ?>
                    <p>No submitted results yet.</p>
                <?php else: ?>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Exam</th>
                                <th>Course</th>
                                <th>Score</th>
                                <th>Submitted</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($results as $result): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($result['student_name']); ?></td>
                                    <td><?php echo htmlspecialchars($result['exam_title']); ?></td>
                                    <td><?php echo htmlspecialchars($result['course_name']); ?></td>
                                    <td><?php echo $result['score'] !== null ? $result['score'] . '%' : 'Pending'; ?></td>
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