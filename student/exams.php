<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header('Location: ../index.php');
    exit;
}
require_once '../db/config.php';

$studentId = $_SESSION['user_id'];
$availableExams = $pdo->prepare("
    SELECT DISTINCT e.*, c.name AS course_name 
    FROM exams e 
    JOIN courses c ON e.course_id = c.id 
    JOIN enrollments en ON en.course_id = c.id 
    WHERE en.student_id = ? AND e.status = 'published' 
    ORDER BY e.start_time ASC
");
$availableExams->execute([$studentId]);
$availableExams = $availableExams->fetchAll();

// Get submitted exam IDs for this student
$submittedExams = $pdo->prepare("SELECT exam_id FROM results WHERE student_id = ?");
$submittedExams->execute([$studentId]);
$submittedExamIds = array_column($submittedExams->fetchAll(), 'exam_id');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Exams - Student</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="dashboard">
        <div class="sidebar">
            <h2>Student Panel</h2>
            <ul>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="exams.php" class="active">My Exams</a></li>
                <li><a href="results.php">My Results</a></li>
                <li><a href="progress.php">Progress</a></li>
                <li><a href="profile.php">Profile</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>
        <div class="main-content">
            <div class="header">
                <h1>Available Exams</h1>
            </div>
            <div class="card">
                <?php if (empty($availableExams)): ?>
                    <p>No exams are published yet.</p>
                <?php else: ?>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Course</th>
                                <th>When</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($availableExams as $exam):
                                $now = new DateTime();
                                $status = 'Upcoming';
                                $disabled = true;
                                $invalidSchedule = false;

                                $startDateTime = DateTime::createFromFormat('Y-m-d H:i:s', $exam['start_time']);
                                $endDateTime = DateTime::createFromFormat('Y-m-d H:i:s', $exam['end_time']);

                                // Check if student has already submitted this exam
                                $hasSubmitted = in_array($exam['id'], $submittedExamIds);

                                if ($hasSubmitted) {
                                    $status = 'Completed';
                                } elseif (!$startDateTime || !$endDateTime || $startDateTime >= $endDateTime) {
                                    $status = 'Invalid';
                                    $invalidSchedule = true;
                                } elseif ($now >= $startDateTime && $now <= $endDateTime) {
                                    $status = 'Live';
                                    $disabled = false;
                                } elseif ($now > $endDateTime) {
                                    $status = 'Closed';
                                }
                            ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($exam['title']); ?></td>
                                    <td><?php echo htmlspecialchars($exam['course_name']); ?></td>
                                    <td><?php echo $exam['start_time']; ?> - <?php echo $exam['end_time']; ?></td>
                                    <td><span class="status-<?php echo $status === 'Live' ? 'published' : ($status === 'Upcoming' ? 'draft' : ($status === 'Completed' ? 'published' : 'archived')); ?>"><?php echo $status; ?></span></td>
                                    <td>
                                        <?php if ($hasSubmitted): ?>
                                            <a href="results.php" class="btn-secondary">View Result</a>
                                        <?php elseif ($invalidSchedule): ?>
                                            <button class="btn-secondary" disabled>Invalid Schedule</button>
                                        <?php elseif ($disabled): ?>
                                            <button class="btn-secondary" disabled>Start Exam</button>
                                        <?php else: ?>
                                            <a href="take_exam.php?id=<?php echo $exam['id']; ?>" class="btn-primary">Start Exam</a>
                                        <?php endif; ?>
                                    </td>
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