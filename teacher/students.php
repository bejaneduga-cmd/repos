<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    header('Location: ../index.php');
    exit;
}
require_once '../db/config.php';

$teacherId = $_SESSION['user_id'];

// Get teacher's courses
$courses = $pdo->prepare("SELECT id, name FROM courses WHERE teacher_id = ?");
$courses->execute([$teacherId]);
$courses = $courses->fetchAll();

// Get enrollments for teacher's courses
$enrollments = $pdo->prepare("
    SELECT e.id, e.student_id, e.course_id, u.name as student_name, u.email as student_email, c.name as course_name 
    FROM enrollments e 
    JOIN users u ON e.student_id = u.id 
    JOIN courses c ON e.course_id = c.id 
    WHERE c.teacher_id = ? 
    ORDER BY c.name, u.name
");
$enrollments->execute([$teacherId]);
$enrollments = $enrollments->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enrolled Students - Teacher</title>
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
                <li><a href="students.php" class="active">Enrolled Students</a></li>
                <li><a href="grading.php">Grading</a></li>
                <li><a href="results.php">Results</a></li>
                <li><a href="profile.php">Profile</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>
        <div class="main-content">
            <div class="header">
                <h1>Enrolled Students</h1>
            </div>
            <div class="card">
                <h3>My Courses</h3>
                <ul>
                    <?php if (empty($courses)): ?>
                        <p>No courses assigned.</p>
                    <?php else: ?>
                        <?php foreach ($courses as $course): ?>
                            <li><?php echo htmlspecialchars($course['name']); ?></li>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </ul>
            </div>
            <div class="card">
                <h3>Students Enrolled in My Courses</h3>
                <?php if (empty($enrollments)): ?>
                    <p>No students enrolled yet.</p>
                <?php else: ?>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Student Name</th>
                                <th>Email</th>
                                <th>Course</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($enrollments as $enrollment): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($enrollment['student_name']); ?></td>
                                    <td><?php echo htmlspecialchars($enrollment['student_email']); ?></td>
                                    <td><?php echo htmlspecialchars($enrollment['course_name']); ?></td>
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