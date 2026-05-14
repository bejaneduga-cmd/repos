<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../index.php');
    exit;
}
require_once '../db/config.php';

$courses = $pdo->query("SELECT id, name FROM courses")->fetchAll();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['title'])) {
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

$exams = $pdo->query("SELECT e.*, c.name AS course_name FROM exams e JOIN courses c ON e.course_id = c.id ORDER BY e.start_time DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exam Management - Admin</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="dashboard">
        <div class="sidebar">
            <h2>Admin Panel</h2>
            <ul>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="users.php">User Management</a></li>
                <li><a href="courses.php">Courses</a></li>
                <li><a href="exams.php" class="active">Exams</a></li>
                <li><a href="reports.php">Reports</a></li>
                <li><a href="settings.php">Settings</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>
        <div class="main-content">
            <div class="header">
                <h1>Exam Management</h1>
            </div>
            <div class="card">
                <h3>Create Exam</h3>
                <?php if (!empty($error)): ?>
                    <p class="error" style="color: #F53F3F; margin-bottom: 16px;"><?php echo htmlspecialchars($error); ?></p>
                <?php endif; ?>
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
                            <option value="archived">Archived</option>
                        </select>
                    </div>
                    <button type="submit" class="btn-primary">Save Exam</button>
                </form>
            </div>
            <div class="card">
                <h3>Exam List</h3>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Course</th>
                            <th>Start</th>
                            <th>End</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($exams as $exam): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($exam['title']); ?></td>
                                <td><?php echo htmlspecialchars($exam['course_name']); ?></td>
                                <td><?php echo $exam['start_time']; ?></td>
                                <td><?php echo $exam['end_time']; ?></td>
                                <td><span class="status-<?php echo $exam['status']; ?>"><?php echo ucfirst($exam['status']); ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>