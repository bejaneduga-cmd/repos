<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../index.php');
    exit;
}
require_once '../db/config.php';

$courses = $pdo->query("SELECT id, name FROM courses")->fetchAll();
$students = $pdo->query("SELECT id, name, department FROM users WHERE role = 'student' AND approved = 1")->fetchAll();

// Handle enrollment
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'enroll') {
        $studentId = (int) $_POST['student_id'];
        $courseId = (int) $_POST['course_id'];
        
        $stmt = $pdo->prepare("INSERT IGNORE INTO enrollments (student_id, course_id) VALUES (?, ?)");
        $stmt->execute([$studentId, $courseId]);
        $message = 'Student enrolled successfully';
    } elseif ($_POST['action'] === 'unenroll') {
        $enrollmentId = (int) $_POST['enrollment_id'];
        
        $stmt = $pdo->prepare("DELETE FROM enrollments WHERE id = ?");
        $stmt->execute([$enrollmentId]);
        $message = 'Student unenrolled successfully';
    }
}

// Get all enrollments
$enrollments = $pdo->query("SELECT e.id, e.student_id, e.course_id, u.name as student_name, c.name as course_name FROM enrollments e JOIN users u ON e.student_id = u.id JOIN courses c ON e.course_id = c.id ORDER BY c.name, u.name")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enrollment Management - Admin</title>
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
                <li><a href="exams.php">Exams</a></li>
                <li><a href="enrollments.php" class="active">Enrollments</a></li>
                <li><a href="reports.php">Reports</a></li>
                <li><a href="settings.php">Settings</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>
        <div class="main-content">
            <div class="header">
                <h1>Enrollment Management</h1>
            </div>
            <?php if (!empty($message)): ?>
                <div class="card">
                    <p style="color: #00B42A;"><?php echo $message; ?></p>
                </div>
            <?php endif; ?>
            <div class="card">
                <h3>Enroll Student in Course</h3>
                <form method="POST">
                    <input type="hidden" name="action" value="enroll">
                    <div class="form-group">
                        <label for="student_id">Student</label>
                        <select id="student_id" name="student_id" required>
                            <option value="">Select a student</option>
                            <?php foreach ($students as $student): ?>
                                <option value="<?php echo $student['id']; ?>"><?php echo htmlspecialchars($student['name'] . ' (' . $student['department'] . ')'); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="course_id">Course</label>
                        <select id="course_id" name="course_id" required>
                            <option value="">Select a course</option>
                            <?php foreach ($courses as $course): ?>
                                <option value="<?php echo $course['id']; ?>"><?php echo htmlspecialchars($course['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn-primary">Enroll Student</button>
                </form>
            </div>
            <div class="card">
                <h3>Current Enrollments</h3>
                <?php if (empty($enrollments)): ?>
                    <p>No enrollments yet.</p>
                <?php else: ?>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Course</th>
                                <th>Enrolled Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($enrollments as $enrollment): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($enrollment['student_name']); ?></td>
                                    <td><?php echo htmlspecialchars($enrollment['course_name']); ?></td>
                                    <td><?php echo $enrollment['enrolled_at']; ?></td>
                                    <td>
                                        <form method="POST" style="display:inline;">
                                            <input type="hidden" name="action" value="unenroll">
                                            <input type="hidden" name="enrollment_id" value="<?php echo $enrollment['id']; ?>">
                                            <button type="submit" class="btn-danger" onclick="return confirm('Are you sure?')">Remove</button>
                                        </form>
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