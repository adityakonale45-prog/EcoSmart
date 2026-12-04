<?php
/**
 * EcoSmart – Process Quiz Submission
 * File: actions/submit-quiz.php
 */
require_once '../config/database.php';
include '../includes/header.php'; // Include header to show the results page cleanly

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../modules/quiz.php");
    exit();
}

// Fetch all questions from DB to compare answers
$stmt = $pdo->query("SELECT * FROM quiz_questions");
$questions = $stmt->fetchAll();

$score = 0;
$totalQuestions = count($questions);
$results = [];

// Loop through questions and check user's answers
foreach ($questions as $q) {
    $qId = $q['id'];
    $correctAnswer = $q['correct_option'];
    
    // Get the user's answer for this question (if they answered)
    $userAnswer = isset($_POST["q_$qId"]) ? $_POST["q_$qId"] : null;

    $isCorrect = ($userAnswer === $correctAnswer);
    if ($isCorrect) {
        $score++;
    }

    // Store result for display
    $results[] = [
        'question' => $q['question_text'],
        'user_ans' => $userAnswer,
        'correct_ans' => $correctAnswer,
        'is_correct' => $isCorrect
    ];
}

// Calculate Percentage and Feedback
$percentage = round(($score / $totalQuestions) * 100);
if ($percentage >= 80) {
    $feedback = "🌱 Excellent! You are an EcoSmart Champion!";
    $feedbackClass = "alert-success";
} elseif ($percentage >= 50) {
    $feedback = "👍 Good job! You know your waste management, but there's room to grow.";
    $feedbackClass = "alert-warning";
} else {
    $feedback = "📚 Keep learning! Check out our Waste Guide and Recycling Tips to improve.";
    $feedbackClass = "alert-danger";
}
?>

<section class="eco-hero" style="padding: 3rem 0;">
    <div class="container text-center">
        <h1 class="eco-hero-title">Quiz Results</h1>
    </div>
</section>

<section class="eco-section pt-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                
                <!-- Score Card -->
                <div class="eco-card text-center mb-5 p-5">
                    <h2 class="mb-3">Your Score</h2>
                    <div class="display-1 fw-bold text-success mb-2"><?= $score ?> / <?= $totalQuestions ?></div>
                    <h4 class="mb-4"><?= $percentage ?>%</h4>
                    
                    <div class="alert <?= $feedbackClass ?> fs-5">
                        <?= $feedback ?>
                    </div>
                    
                    <a href="../modules/quiz.php" class="eco-btn-outline mt-3">Try Again</a>
                    <a href="../index.php" class="eco-btn-primary mt-3 ms-2">Back to Home</a>
                </div>

                <!-- Detailed Review -->
                <h3 class="mb-4">Review Your Answers</h3>
                
                <?php foreach ($results as $index => $res): ?>
                    <div class="card mb-3 border-0 shadow-sm">
                        <div class="card-body">
                            <h6 class="card-title mb-3">
                                <strong>Q<?= $index + 1 ?>:</strong> <?= htmlspecialchars($res['question']) ?>
                            </h6>
                            
                            <?php if ($res['is_correct']): ?>
                                <p class="text-success mb-0">✅ Correct! You answered <strong><?= $res['user_ans'] ?></strong>.</p>
                            <?php else: ?>
                                <p class="text-danger mb-0">❌ Incorrect. You answered <strong><?= $res['user_ans'] ?? 'No Answer' ?></strong>.</p>
                                <p class="text-muted mb-0">Correct answer: <strong><?= $res['correct_ans'] ?></strong></p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>

            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>