<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    header('Location: ../index.php');
    exit;
}
require_once '../db/config.php';

$teacherId = $_SESSION['user_id'];
$questionId = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Verify teacher owns this question
$stmt = $pdo->prepare("
    SELECT q.id FROM questions q 
    JOIN exams e ON q.exam_id = e.id 
    JOIN courses c ON e.course_id = c.id 
    WHERE q.id = ? AND c.teacher_id = ?
");
$stmt->execute([$questionId, $teacherId]);
$question = $stmt->fetch();

if ($question) {
    $stmt = $pdo->prepare("DELETE FROM questions WHERE id = ?");
    $stmt->execute([$questionId]);
}

header('Location: questions.php');
exit;
?>
