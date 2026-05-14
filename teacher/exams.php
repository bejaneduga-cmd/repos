<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    header('Location: ../index.php');
    exit;
}
require_once '../db/config.php';

$teacherId = $_SESSION['user_id'];
$exams = $pdo->prepare("SELECT e.*, c.name AS course_name FROM exams e JOIN courses c ON e.course_id = c.id WHERE c.teacher_id = ? ORDER BY e.start_time DESC");
$exams->execute([$teacherId]);
$exams = $exams->fetchAll();

$courses = $pdo->prepare("SELECT id, name FROM courses WHERE teacher_id = ?");
$courses->execute([$teacherId]);
$courses = $courses->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exam Management - Teacher</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="dashboard">
        <div class="sidebar">
            <h2>Teacher Panel</h2>
            <ul>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="exams.php" class="active">Exam Management</a></li>
                <li><a href="questions.php">Question Bank</a></li>
                <li><a href="grading.php">Grading</a></li>
                <li><a href="results.php">Results</a></li>
                <li><a href="profile.php">Profile</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>
        <div class="main-content">
            <div class="header">
                <h1>My Exams</h1>
            </div>
            <div class="card">
                <h3>Exam List</h3>
                <?php if (empty($exams)): ?>
                    <p>No exams yet. Create one now.</p>
                <?php else: ?>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Course</th>
                                <th>Start</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($exams as $exam): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($exam['title']); ?></td>
                                    <td><?php echo htmlspecialchars($exam['course_name']); ?></td>
                                    <td><?php echo $exam['start_time']; ?></td>
                                    <td><span class="status-<?php echo $exam['status']; ?>"><?php echo ucfirst($exam['status']); ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
            <div class="card">
                <h3>Quick Actions</h3>
                <a href="create_exam.php" class="btn-primary">Create New Exam</a>
                <a href="questions.php" class="btn-secondary">Manage Questions</a>
            </div>
        </div>
    </div>
</body>
</html>