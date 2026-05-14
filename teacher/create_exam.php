<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    header('Location: ../index.php');
    exit;
}
require_once '../db/config.php';

$teacherId = $_SESSION['user_id'];
$courses = $pdo->prepare("SELECT id, name FROM courses WHERE teacher_id = ?");
$courses->execute([$teacherId]);
$courses = $courses->fetchAll();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $courseId = $_POST['course_id'];
    $description = trim($_POST['description']);
    $startTimeInput = $_POST['start_time'];
    $endTimeInput = $_POST['end_time'];
    $duration = (int) $_POST['duration'];
    $status = $_POST['status'];

    $startDateTime = DateTime::createFromFormat('Y-m-d\TH:i', $startTimeInput);
    $endDateTime = DateTime::createFromFormat('Y-m-d\TH:i', $endTimeInput);

    if (!$startDateTime || !$endDateTime) {
        $error = 'Please enter valid start and end date/time values.';
    } elseif ($startDateTime >= $endDateTime) {
        $error = 'Start time must be before end time.';
    } else {
        $startTime = $startDateTime->format('Y-m-d H:i:s');
        $endTime = $endDateTime->format('Y-m-d H:i:s');

        $stmt = $pdo->prepare("INSERT INTO exams (course_id, title, description, start_time, end_time, duration, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$courseId, $title, $description, $startTime, $endTime, $duration, $status]);
        header('Location: exams.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Exam - Teacher</title>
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
                <h1>Create Exam</h1>
            </div>
            <div class="card">
                <?php if (!empty($error)): ?>
                    <p class="error" style="color: #F53F3F; margin-bottom: 16px;"><?php echo htmlspecialchars($error); ?></p>
                <?php endif; ?>
                <?php if (empty($courses)): ?>
                    <p>You need at least one course assigned before creating an exam.</p>
                <?php else: ?>
                    <form method="POST">
                        <div class="form-group">
                            <label for="title">Exam Title</label>
                            <input id="title" name="title" required>
                        </div>
                        <div class="form-group">
                            <label for="course_id">Course</label>
                            <select id="course_id" name="course_id" required>
                                <?php foreach ($courses as $course): ?>
                                    <option value="<?php echo $course['id']; ?>"><?php echo htmlspecialchars($course['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea id="description" name="description"></textarea>
                        </div>
                        <div class="form-group">
                            <label for="start_time">Start Time</label>
                            <input type="datetime-local" id="start_time" name="start_time" required>
                        </div>
                        <div class="form-group">
                            <label for="end_time">End Time</label>
                            <input type="datetime-local" id="end_time" name="end_time" required>
                        </div>
                        <div class="form-group">
                            <label for="duration">Duration (minutes)</label>
                            <input type="number" id="duration" name="duration" required>
                        </div>
                        <div class="form-group">
                            <label for="status">Status</label>
                            <select id="status" name="status" required>
                                <option value="draft">Draft</option>
                                <option value="published">Published</option>
                            </select>
                        </div>
                        <button type="submit" class="btn-primary">Create Exam</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>