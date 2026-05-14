<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    header('Location: ../index.php');
    exit;
}
require_once '../db/config.php';

$teacherId = $_SESSION['user_id'];
$questionId = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Get question
$stmt = $pdo->prepare("
    SELECT q.* FROM questions q 
    JOIN exams e ON q.exam_id = e.id 
    JOIN courses c ON e.course_id = c.id 
    WHERE q.id = ? AND c.teacher_id = ?
");
$stmt->execute([$questionId, $teacherId]);
$question = $stmt->fetch();

if (!$question) {
    die('Question not found.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $questionText = trim($_POST['question_text']);
    $type = $_POST['type'];
    $options = $_POST['options'];
    $correctAnswer = trim($_POST['correct_answer']);
    $points = (int) $_POST['points'];

    $optionsJson = $options ? json_encode(array_map('trim', explode('|', $options))) : null;
    $stmt = $pdo->prepare("UPDATE questions SET question_text = ?, options = ?, correct_answer = ?, type = ?, points = ? WHERE id = ?");
    $stmt->execute([$questionText, $optionsJson, $correctAnswer, $type, $points, $questionId]);
    header('Location: questions.php');
    exit;
}

$options = $question['options'] ? implode(' | ', json_decode($question['options'], true)) : '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Question - Teacher</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="dashboard">
        <div class="sidebar">
            <h2>Teacher Panel</h2>
            <ul>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="exams.php">Exam Management</a></li>
                <li><a href="questions.php" class="active">Question Bank</a></li>
                <li><a href="grading.php">Grading</a></li>
                <li><a href="results.php">Results</a></li>
                <li><a href="profile.php">Profile</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>
        <div class="main-content">
            <div class="header">
                <h1>Edit Question</h1>
            </div>
            <div class="card">
                <form method="POST">
                    <div class="form-group">
                        <label for="question_text">Question</label>
                        <textarea id="question_text" name="question_text" required><?php echo htmlspecialchars($question['question_text']); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="type">Type</label>
                        <select id="type" name="type" required>
                            <option value="mcq" <?php echo $question['type'] === 'mcq' ? 'selected' : ''; ?>>Multiple Choice</option>
                            <option value="essay" <?php echo $question['type'] === 'essay' ? 'selected' : ''; ?>>Essay</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="options">Options (pipe-separated)</label>
                        <input id="options" name="options" placeholder="Option A | Option B | Option C | Option D" value="<?php echo htmlspecialchars($options); ?>">
                    </div>
                    <div class="form-group">
                        <label for="correct_answer">Correct Answer</label>
                        <input id="correct_answer" name="correct_answer" placeholder="Enter exact answer or letter" value="<?php echo htmlspecialchars($question['correct_answer'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label for="points">Points</label>
                        <input type="number" id="points" name="points" value="<?php echo htmlspecialchars($question['points']); ?>" required>
                    </div>
                    <div style="display: flex; gap: 12px;">
                        <button type="submit" class="btn-primary">Update Question</button>
                        <a href="questions.php" class="btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
