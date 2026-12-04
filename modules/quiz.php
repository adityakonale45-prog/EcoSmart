<?php
/**
 * EcoSmart – Quiz Module
 * File: modules/quiz.php
 */
require_once '../config/database.php';
include '../includes/header.php';

// Fetch all questions from the database
$stmt = $pdo->query("SELECT * FROM quiz_questions ORDER BY id ASC");
$questions = $stmt->fetchAll();
?>

<section class="eco-hero" style="padding: 3rem 0;">
    <div class="container text-center">
        <h1 class="eco-hero-title">EcoSmart Quiz</h1>
        <p class="eco-hero-subtitle mx-auto">
            Test your knowledge about waste management and recycling! Answer all 10 questions to see your score.
        </p>
    </div>
</section>

<section class="eco-section pt-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <form action="../actions/submit-quiz.php" method="POST">
                    
                    <?php $qNum = 1; foreach ($questions as $q): ?>
                        <div class="eco-card mb-4 p-4">
                            <h5 class="mb-4"><strong>Q<?= $qNum ?>:</strong> <?= htmlspecialchars($q['question_text']) ?></h5>
                            
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="q_<?= $q['id'] ?>" id="q<?= $q['id'] ?>_a" value="A" required>
                                <label class="form-check-label" for="q<?= $q['id'] ?>_a">A) <?= htmlspecialchars($q['option_a']) ?></label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="q_<?= $q['id'] ?>" id="q<?= $q['id'] ?>_b" value="B">
                                <label class="form-check-label" for="q<?= $q['id'] ?>_b">B) <?= htmlspecialchars($q['option_b']) ?></label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="q_<?= $q['id'] ?>" id="q<?= $q['id'] ?>_c" value="C">
                                <label class="form-check-label" for="q<?= $q['id'] ?>_c">C) <?= htmlspecialchars($q['option_c']) ?></label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="q_<?= $q['id'] ?>" id="q<?= $q['id'] ?>_d" value="D">
                                <label class="form-check-label" for="q<?= $q['id'] ?>_d">D) <?= htmlspecialchars($q['option_d']) ?></label>
                            </div>
                        </div>
                    <?php $qNum++; endforeach; ?>

                    <div class="text-center mb-5">
                        <button type="submit" class="eco-btn-primary px-5 py-3" style="font-size: 1.2rem;">
                            Submit Quiz Answers
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>