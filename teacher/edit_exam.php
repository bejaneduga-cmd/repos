<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    header('Location: ../index.php');
    exit;
}
require_once '../db/config.php';

$teacherId = $_SESSION['user_id'];
$examId = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$examStmt = $pdo->prepare("SELECT e.* FROM exams e JOIN courses c ON e.course_id = c.id WHERE e.id = ? AND c.teacher_id = ?");
$examStmt->execute([$examId, $teacherId]);
$exam = $examStmt->fetch();

if (!$exam) {
    die('Exam not found or access denied.');
}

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

        $stmt = $pdo->prepare("UPDATE exams SET course_id = ?, title = ?, description = ?, start_time = ?, end_time = ?, duration = ?, status = ? WHERE id = ?");
        $stmt->execute([$courseId, $title, $description, $startTime, $endTime, $duration, $status, $examId]);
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
    <title>Edit Exam - Teacher</title>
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
                <h1>Edit Exam</h1>
            </div>
            <div class="card">
                <?php if (!empty($error)): ?>
                    <p class="error" style="color: #F53F3F; margin-bottom: 16px;"><?php echo htmlspecialchars($error); ?></p>
                <?php endif; ?>
                <form method="POST">
                    <div class="form-group">
                        <label for="title">Exam Title</label>
                        <input id="title" name="title" value="<?php echo htmlspecialchars($exam['title']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="course_id">Course</label>
                        <select id="course_id" name="course_id" required>
                            <?php foreach ($courses as $course): ?>
                                <option value="<?php echo $course['id']; ?>" <?php echo $exam['course_id'] == $course['id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($course['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description"><?php echo htmlspecialchars($exam['description']); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="start_time">Start Time</label>
                        <input type="datetime-local" id="start_time" name="start_time" value="<?php echo date('Y-m-d\TH:i', strtotime($exam['start_time'])); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="end_time">End Time</label>
                        <input type="datetime-local" id="end_time" name="end_time" value="<?php echo date('Y-m-d\TH:i', strtotime($exam['end_time'])); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="duration">Duration (minutes)</label>
                        <input type="number" id="duration" name="duration" value="<?php echo $exam['duration']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select id="status" name="status" required>
                            <option value="draft" <?php echo $exam['status'] === 'draft' ? 'selected' : ''; ?>>Draft</option>
                            <option value="published" <?php echo $exam['status'] === 'published' ? 'selected' : ''; ?>>Published</option>
                            <option value="archived" <?php echo $exam['status'] === 'archived' ? 'selected' : ''; ?>>Archived</option>
                        </select>
                    </div>
                    <button type="submit" class="btn-primary">Save Changes</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>