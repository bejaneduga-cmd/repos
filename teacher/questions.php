<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    header('Location: ../index.php');
    exit;
}
require_once '../db/config.php';

$teacherId = $_SESSION['user_id'];
$exams = $pdo->prepare("SELECT e.id, e.title FROM exams e JOIN courses c ON e.course_id = c.id WHERE c.teacher_id = ? ORDER BY e.title");
$exams->execute([$teacherId]);
$exams = $exams->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $examId = $_POST['exam_id'];
    $questionText = trim($_POST['question_text']);
    $type = $_POST['type'];
    $options = $_POST['options'];
    $correctAnswer = trim($_POST['correct_answer']);
    $points = (int) $_POST['points'];

    $optionsJson = $options ? json_encode(array_map('trim', explode('|', $options))) : null;
    $stmt = $pdo->prepare("INSERT INTO questions (exam_id, question_text, options, correct_answer, type, points) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$examId, $questionText, $optionsJson, $correctAnswer, $type, $points]);
    header('Location: questions.php');
    exit;
}

$questions = $pdo->prepare("SELECT q.*, e.title AS exam_title FROM questions q JOIN exams e ON q.exam_id = e.id JOIN courses c ON e.course_id = c.id WHERE c.teacher_id = ? ORDER BY q.id DESC");
$questions->execute([$teacherId]);
$questions = $questions->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Question Bank - Teacher</title>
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
                <h1>Question Bank</h1>
            </div>
            <div class="card">
                <h3>Add Question</h3>
                <?php if (empty($exams)): ?>
                    <p>Create an exam first before adding questions.</p>
                <?php else: ?>
                    <form method="POST">
                        <div class="form-group">
                            <label for="exam_id">Select Exam</label>
                            <select id="exam_id" name="exam_id" required>
                                <?php foreach ($exams as $exam): ?>
                                    <option value="<?php echo $exam['id']; ?>"><?php echo htmlspecialchars($exam['title']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="question_text">Question</label>
                            <textarea id="question_text" name="question_text" required></textarea>
                        </div>
                        <div class="form-group">
                            <label for="type">Type</label>
                            <select id="type" name="type" required>
                                <option value="mcq">Multiple Choice</option>
                                <option value="essay">Essay</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="options">Options (pipe-separated)</label>
                            <input id="options" name="options" placeholder="Option A | Option B | Option C | Option D">
                        </div>
                        <div class="form-group">
                            <label for="correct_answer">Correct Answer</label>
                            <input id="correct_answer" name="correct_answer" placeholder="Enter exact answer or letter">
                        </div>
                        <div class="form-group">
                            <label for="points">Points</label>
                            <input type="number" id="points" name="points" value="1" required>
                        </div>
                        <button type="submit" class="btn-primary">Save Question</button>
                    </form>
                <?php endif; ?>
            </div>
            <div class="card">
                <h3>Question List</h3>
                <?php if (empty($questions)): ?>
                    <p>No questions yet.</p>
                <?php else: ?>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Exam</th>
                                <th>Question</th>
                                <th>Type</th>
                                <th>Points</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($questions as $question): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($question['exam_title']); ?></td>
                                    <td><?php echo htmlspecialchars($question['question_text']); ?></td>
                                    <td><?php echo ucfirst($question['type']); ?></td>
                                    <td><?php echo $question['points']; ?></td>
                                    <td>
                                        <a href="edit_question.php?id=<?php echo $question['id']; ?>" class="btn-primary" style="text-decoration: none; padding: 6px 12px; font-size: 12px; display: inline-block;">Edit</a>
                                        <a href="delete_question.php?id=<?php echo $question['id']; ?>" class="btn-secondary" style="text-decoration: none; padding: 6px 12px; font-size: 12px; display: inline-block;" onclick="return confirm('Are you sure you want to delete this question?');">Delete</a>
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