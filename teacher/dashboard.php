<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    header('Location: ../index.php');
    exit;
}
require_once '../db/config.php';

// Get teacher's courses and exams
$teacherId = $_SESSION['user_id'];
$courses = $pdo->prepare("SELECT * FROM courses WHERE teacher_id = ?");
$courses->execute([$teacherId]);
$courses = $courses->fetchAll();

$exams = $pdo->prepare("SELECT e.*, c.name as course_name FROM exams e JOIN courses c ON e.course_id = c.id WHERE c.teacher_id = ?");
$exams->execute([$teacherId]);
$exams = $exams->fetchAll();

$courseSizes = $pdo->prepare("SELECT c.id, c.name, COUNT(e.id) AS student_count FROM courses c LEFT JOIN enrollments e ON c.id = e.course_id WHERE c.teacher_id = ? GROUP BY c.id");
$courseSizes->execute([$teacherId]);
$courseSizes = $courseSizes->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Dashboard - WMSU Exam System</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="dashboard">
        <div class="sidebar">
            <h2>Teacher Panel</h2>
            <ul>
                <li><a href="#" class="active">Dashboard</a></li>
                <li><a href="exams.php">Exam Management</a></li>
                <li><a href="questions.php">Question Bank</a></li>
                <li><a href="students.php">Enrolled Students</a></li>
                <li><a href="grading.php">Grading</a></li>
                <li><a href="results.php">Results</a></li>
                <li><a href="profile.php">Profile</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>
        <div class="main-content">
            <div class="header">
                <div style="display: flex; align-items: center; justify-content: space-between; gap: 16px;">
                    <img src="../images/wmsu-logo.png" alt="WMSU Logo" style="height: 70px; width: auto; object-fit: contain;">
                    <div style="flex: 1; text-align: center;">
                        <h1 style="margin: 0; color: #DC143C; font-size: 28px;">Teacher Dashboard</h1>
                        <p style="margin: 8px 0 0 0; color: #4E5969; font-size: 14px;">WMSU ESU DIPLAHAN ONLINE EXAMINATION SYSTEM</p>
                    </div>
                    <img src="../images/esu-logo.png" alt="ESU Logo" style="height: 70px; width: auto; object-fit: contain;">
                </div>
            </div>
            <div class="card">
                <h3>My Courses</h3>
                <ul>
                    <?php if (empty($courseSizes)): ?>
                        <p>No courses assigned.</p>
                    <?php else: ?>
                        <?php foreach ($courseSizes as $course): ?>
                            <li><?php echo htmlspecialchars($course['name']); ?> — <?php echo $course['student_count']; ?> enrolled student(s)</li>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </ul>
            </div>
            <div class="card">
                <h3>My Exams</h3>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Course</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($exams as $exam): ?>
                            <tr>
                                <td><?php echo $exam['title']; ?></td>
                                <td><?php echo $exam['course_name']; ?></td>
                                <td><span class="status-<?php echo $exam['status']; ?>"><?php echo ucfirst($exam['status']); ?></span></td>
                                <td>
                                    <a href="edit_exam.php?id=<?php echo $exam['id']; ?>" class="btn-ghost">Edit</a>
                                    <a href="view_results.php?id=<?php echo $exam['id']; ?>" class="btn-ghost">Results</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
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