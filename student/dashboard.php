<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header('Location: ../index.php');
    exit;
}
require_once '../db/config.php';

// Get student's exams and results
$studentId = $_SESSION['user_id'];
$enrolledCourses = $pdo->prepare("SELECT c.* FROM courses c JOIN enrollments e ON c.id = e.course_id WHERE e.student_id = ?");
$enrolledCourses->execute([$studentId]);
$enrolledCourses = $enrolledCourses->fetchAll();

$upcomingExams = $pdo->prepare("
    SELECT DISTINCT e.*, c.name as course_name 
    FROM exams e 
    JOIN courses c ON e.course_id = c.id 
    JOIN enrollments en ON en.course_id = c.id
    WHERE en.student_id = ? AND e.status = 'published'
    ORDER BY e.start_time ASC
");
$upcomingExams->execute([$studentId]);
$upcomingExams = $upcomingExams->fetchAll();

// Get submitted exam IDs for this student
$submittedExams = $pdo->prepare("SELECT exam_id FROM results WHERE student_id = ?");
$submittedExams->execute([$studentId]);
$submittedExamIds = array_column($submittedExams->fetchAll(), 'exam_id');

$results = $pdo->prepare("SELECT r.*, e.title, c.name as course_name FROM results r JOIN exams e ON r.exam_id = e.id JOIN courses c ON e.course_id = c.id WHERE r.student_id = ? ORDER BY r.submitted_at DESC");
$results->execute([$studentId]);
$results = $results->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - WMSU Exam System</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="dashboard">
        <div class="sidebar">
            <h2>Student Panel</h2>
            <ul>
                <li><a href="#" class="active">Dashboard</a></li>
                <li><a href="exams.php">My Exams</a></li>
                <li><a href="results.php">My Results</a></li>
                <li><a href="progress.php">Progress</a></li>
                <li><a href="profile.php">Profile</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>
        <div class="main-content">
            <div class="header">
                <div style="display: flex; align-items: center; justify-content: space-between; gap: 16px;">
                    <img src="../images/wmsu-logo.png" alt="WMSU Logo" style="height: 70px; width: auto; object-fit: contain;">
                    <div style="flex: 1; text-align: center;">
                        <h1 style="margin: 0; color: #DC143C; font-size: 28px;">Student Dashboard</h1>
                        <p style="margin: 8px 0 0 0; color: #4E5969; font-size: 14px;">WMSU ESU DIPLAHAN ONLINE EXAMINATION SYSTEM</p>
                    </div>
                    <img src="../images/esu-logo.png" alt="ESU Logo" style="height: 70px; width: auto; object-fit: contain;">
                </div>
            </div>
            <div class="card">
                <h3>My Enrolled Courses</h3>
                <?php if (empty($enrolledCourses)): ?>
                    <p>You are not enrolled in any courses yet.</p>
                <?php else: ?>
                    <ul>
                        <?php foreach ($enrolledCourses as $course): ?>
                            <li><?php echo htmlspecialchars($course['name']); ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
            <div class="card">
                <h3>Upcoming Exams</h3>
                <?php if (empty($upcomingExams)): ?>
                    <p>No upcoming exams.</p>
                <?php else: ?>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Course</th>
                                <th>Start Time</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($upcomingExams as $exam): 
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
                                    <td><?php echo $exam['title']; ?></td>
                                    <td><?php echo $exam['course_name']; ?></td>
                                    <td><?php echo $exam['start_time']; ?></td>
                                    <td><span class="status-<?php echo $status === 'Live' ? 'published' : ($status === 'Upcoming' ? 'draft' : ($status === 'Completed' ? 'published' : 'archived')); ?>"><?php echo $status; ?></span></td>
                                    <td>
                                        <?php if ($hasSubmitted): ?>
                                            <a href="results.php" class="btn-secondary">View Result</a>
                                        <?php elseif ($invalidSchedule): ?>
                                            <button class="btn-secondary" disabled>Invalid</button>
                                        <?php elseif ($disabled): ?>
                                            <button class="btn-secondary" disabled>Not Available</button>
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
            <div class="card">
                <h3>Recent Results</h3>
                <?php if (empty($results)): ?>
                    <p>No results yet.</p>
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
                                    <td><?php echo $result['title']; ?></td>
                                    <td><?php echo $result['course_name']; ?></td>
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
    <script>
        function startExam(examId) {
            // In a real system, check if exam is available
            window.location.href = 'take_exam.php?id=' + examId;
        }
    </script>
</body>
</html>