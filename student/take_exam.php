<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header('Location: ../index.php');
    exit;
}
require_once '../db/config.php';

$studentId = $_SESSION['user_id'];
$examId = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$examStmt = $pdo->prepare("SELECT e.*, c.name AS course_name FROM exams e JOIN courses c ON e.course_id = c.id WHERE e.id = ? AND e.status = 'published'");
$examStmt->execute([$examId]);
$exam = $examStmt->fetch();

if (!$exam) {
    die('Exam not found or not published.');
}

// Check if student has already submitted this exam
$submittedCheck = $pdo->prepare("SELECT id FROM results WHERE exam_id = ? AND student_id = ?");
$submittedCheck->execute([$examId, $studentId]);
$hasSubmitted = $submittedCheck->fetch();

if ($hasSubmitted) {
    header('Location: results.php');
    exit;
}

$startDateTime = DateTime::createFromFormat('Y-m-d H:i:s', $exam['start_time']);
$endDateTime = DateTime::createFromFormat('Y-m-d H:i:s', $exam['end_time']);

if (!$startDateTime || !$endDateTime || $startDateTime >= $endDateTime) {
    die('This exam is configured incorrectly. Please contact your teacher.');
}

$now = new DateTime();
if ($now < $startDateTime || $now > $endDateTime) {
    die('This exam is not currently available.');
}

$questionsStmt = $pdo->prepare("SELECT * FROM questions WHERE exam_id = ? ORDER BY id ASC");
$questionsStmt->execute([$examId]);
$questions = $questionsStmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $answers = [];
    $totalPoints = 0;
    $earnedPoints = 0;

    foreach ($questions as $question) {
        $questionId = $question['id'];
        $answer = isset($_POST['question_' . $questionId]) ? trim($_POST['question_' . $questionId]) : '';
        $answers[$questionId] = $answer;
        $totalPoints += $question['points'];

        if ($question['type'] === 'mcq' && $answer !== '' && strtolower($answer) === strtolower($question['correct_answer'])) {
            $earnedPoints += $question['points'];
        }
    }

    $score = $totalPoints > 0 ? round(($earnedPoints / $totalPoints) * 100, 2) : 0;
    $answersJson = json_encode($answers);

    $stmt = $pdo->prepare("INSERT INTO results (exam_id, student_id, answers, score) VALUES (?, ?, ?, ?)");
    $stmt->execute([$examId, $studentId, $answersJson, $score]);
    header('Location: results.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Take Exam - Student</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .exam-header {
            background: #DC143C;
            color: white;
            padding: 24px;
            border-radius: 8px;
            margin-bottom: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .exam-header h1 {
            margin: 0;
            font-size: 24px;
        }
        .exam-timer {
            font-size: 18px;
            font-weight: 600;
            background: rgba(255,255,255,0.2);
            padding: 8px 16px;
            border-radius: 6px;
        }
        .progress-section {
            margin-bottom: 24px;
        }
        .progress-bar {
            background: #E5E6EB;
            border-radius: 8px;
            height: 8px;
            overflow: hidden;
        }
        .progress-fill {
            background: #DC143C;
            height: 100%;
            transition: width 0.3s ease;
        }
        .question-number {
            font-size: 12px;
            color: #A8ADB5;
            margin-top: 8px;
        }
        .question-card {
            background: white;
            border-left: 4px solid #DC143C;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }
        .question-card h3 {
            color: #1D2129;
            margin: 0 0 12px 0;
            font-size: 16px;
        }
        .question-card p {
            color: #4E5969;
            margin: 0 0 16px 0;
            line-height: 1.6;
        }
        .options-container {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .option-label {
            display: flex;
            align-items: center;
            padding: 12px;
            border: 1px solid #E5E6EB;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .option-label:hover {
            border-color: #DC143C;
            background: #FFF5F7;
        }
        .option-label input[type="radio"],
        .option-label input[type="checkbox"] {
            margin-right: 12px;
            cursor: pointer;
            accent-color: #DC143C;
        }
        textarea.question-textarea {
            width: 100%;
            min-height: 100px;
            padding: 12px;
            border: 1px solid #E5E6EB;
            border-radius: 6px;
            font-family: Arial, sans-serif;
            resize: vertical;
            margin-top: 8px;
        }
        textarea.question-textarea:focus {
            outline: none;
            border-color: #DC143C;
            box-shadow: 0 0 0 3px rgba(220,20,60,0.1);
        }
        .exam-actions {
            display: flex;
            gap: 12px;
            justify-content: flex-end;
            margin-top: 24px;
        }
        .btn-submit {
            background: #DC143C;
            color: white;
            border: none;
            padding: 12px 32px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            font-size: 15px;
            transition: background 0.3s ease;
        }
        .btn-submit:hover {
            background: #A01030;
        }
        .btn-cancel {
            background: #F2F3F5;
            color: #4E5969;
            border: 1px solid #E5E6EB;
            padding: 12px 32px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            font-size: 15px;
            transition: all 0.3s ease;
        }
        .btn-cancel:hover {
            background: #E5E6EB;
        }
    </style>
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
            <div class="exam-header">
                <div>
                    <h1><?php echo htmlspecialchars($exam['title']); ?></h1>
                    <p style="margin: 8px 0 0 0;"><?php echo htmlspecialchars($exam['course_name']); ?> &middot; Duration: <?php echo $exam['duration']; ?> minutes</p>
                </div>
                <div class="exam-timer" id="timer">Time: <span id="time-display">--:--</span></div>
            </div>
            
            <div class="progress-section">
                <div class="progress-bar">
                    <div class="progress-fill" id="progress-fill" style="width: 0%;"></div>
                </div>
                <div class="question-number"><span id="question-count">1</span> / <?php echo count($questions); ?> questions</div>
            </div>
            
            <form method="POST" id="exam-form" onsubmit="return confirmSubmit();">
                <?php if (empty($questions)): ?>
                    <div class="card">
                        <p>No questions are available for this exam yet.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($questions as $index => $question): ?>
                        <div class="question-card">
                            <h3>Question <?php echo $index + 1; ?> of <?php echo count($questions); ?></h3>
                            <p><?php echo htmlspecialchars($question['question_text']); ?></p>
                            
                            <?php if ($question['type'] === 'mcq'): ?>
                                <div class="options-container">
                                    <?php $options = json_decode($question['options'], true) ?: []; ?>
                                    <?php foreach ($options as $optionValue): ?>
                                        <label class="option-label">
                                            <input type="radio" name="question_<?php echo $question['id']; ?>" value="<?php echo htmlspecialchars($optionValue); ?>" onchange="updateProgress()">
                                            <span><?php echo htmlspecialchars($optionValue); ?></span>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <textarea class="question-textarea" name="question_<?php echo $question['id']; ?>" placeholder="Enter your answer here..." onchange="updateProgress()"></textarea>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                    
                    <div class="exam-actions">
                        <a href="exams.php" class="btn-cancel">Back</a>
                        <button type="submit" class="btn-submit">Submit Exam</button>
                    </div>
                <?php endif; ?>
            </form>
        </div>
    </div>
    
    <script>
        const totalQuestions = <?php echo count($questions); ?>;
        const examDuration = <?php echo $exam['duration']; ?>;
        let answeredQuestions = 0;
        const questionIds = [<?php echo implode(',', array_map(function($q) { return $q['id']; }, $questions)); ?>];
        
        function updateProgress() {
            const form = document.getElementById('exam-form');
            let answered = 0;
            
            questionIds.forEach(qId => {
                const radioInputs = form.querySelectorAll(`input[name="question_${qId}"]`);
                const textarea = form.querySelector(`textarea[name="question_${qId}"]`);
                
                if (radioInputs.length > 0) {
                    if (Array.from(radioInputs).some(input => input.checked)) {
                        answered++;
                    }
                } else if (textarea && textarea.value.trim() !== '') {
                    answered++;
                }
            });
            
            answeredQuestions = answered;
            const progress = (answered / totalQuestions) * 100;
            document.getElementById('progress-fill').style.width = progress + '%';
            document.getElementById('question-count').textContent = answered;
        }
        
        function confirmSubmit() {
            const answered = answeredQuestions;
            const total = totalQuestions;
            const unanswered = total - answered;
            
            if (unanswered > 0) {
                return confirm(`⚠️ WARNING: You have ${unanswered} unanswered question(s) out of ${total}.\n\nAnswered: ${answered} / ${total}\n\nAre you sure you want to submit?`);
            } else {
                return confirm(`You have answered all ${total} questions.\n\nAre you sure you want to submit?`);
            }
        }
        
        // Initialize progress on page load
        updateProgress();
        
        // Auto-save timer (optional)
        let timeRemaining = examDuration * 60;
        setInterval(() => {
            if (timeRemaining > 0) {
                timeRemaining--;
                const minutes = Math.floor(timeRemaining / 60);
                const seconds = timeRemaining % 60;
                document.getElementById('time-display').textContent = 
                    String(minutes).padStart(2, '0') + ':' + String(seconds).padStart(2, '0');
            }
        }, 1000);
    </script>
</body>
</html>