<?php
require_once __DIR__ . '/includes/auth-check.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz Result | Knovera</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">

    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/layout.css">
    <link rel="stylesheet" href="css/quiz.css">
    <link rel="stylesheet" href="css/quiz-result.css">
</head>

<body>
    <div class="app">

        <!-- SIDEBAR -->
        <?php require __DIR__ . '/includes/sidebar.php'; ?>

        <!-- MAIN PAGE-->
        <div class="main">

            <!-- Top bar -->
            <?php
            $pageTitle = 'Knovera / Quizzes';
            require __DIR__ . '/includes/topbar.php';
            ?>

            <!-- Page content -->
            <main class="quiz-content">

                <!-- 1. Page header -->
                <section class="quiz-header">
                    <div>
                        <h1 class="quiz-title">Test what you know</h1>
                        <p class="quiz-subtitle">Turn what you've learned into lasting knowledge.</p>
                    </div>

                    <a class="btn-primary-sm" href="chat.php">
                        <img src="Icons/Navbar/plus.svg" alt="">
                        Create a new quiz
                    </a>
                </section>

                <!-- 2. Result -->
                <div class="quiz-main">

                    <!-- Progress card -->
                    <section class="progress-card">
                        <div class="progress-card__top">
                            <h2 class="progress-card__name">
                                <span class="check-circle" aria-hidden="true"></span>
                                Understanding Neural Networks
                            </h2>
                            <a class="exit-link" href="quizzes.php">
                                <img src="icons/login-sign%20up/arrow.svg" alt="">
                                Back to Quizzes
                            </a>
                        </div>

                        <div class="progress-card__info">
                            <span class="done-label">Quiz Completed — 5 of 5 Answered</span>
                            <span class="progress-card__percent">100%</span>
                        </div>

                        <div class="bar" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="100" aria-label="Quiz progress">
                            <div class="bar__fill" style="width: 100%;"></div>
                        </div>

                        <div class="progress-card__foot">
                            <span class="score-pill">Score: 4 / 5 (80%)</span>
                            <a class="nav-btn nav-btn--light nav-btn--sm" href="quiz.php">
                                Retake <img src="Icons/main-chat/div3/reload.svg" alt="">
                            </a>
                        </div>
                    </section>

                    <!-- Result card -->
                    <section class="question-card result-card">

                        <div class="result-head">
                            <span class="status-pill">&#10003; Quiz Submitted &amp; Graded</span>
                            <span class="result-date">Evaluated Oct 24, 2026</span>
                        </div>

                        <h2 class="result-title">Quiz Submitted Successfully!</h2>
                        <p class="result-text">All 5 questions evaluated. Review your answers below.</p>

                        <div>
                            <div class="breakdown__head">
                                <h3 class="breakdown__title">Question Breakdown</h3>
                                <p class="breakdown__summary">
                                    <span class="is-right">4 Correct</span> • <span class="is-wrong">1 Incorrect</span>
                                </p>
                            </div>

                            <ol class="breakdown-list">

                                <li class="breakdown-item">
                                    <span class="q-num">1</span>
                                    <div class="q-body">
                                        <p class="q-text">What is an artificial neuron (perceptron)?</p>
                                        <p class="q-answer">Selected: A mathematical function modeling a biological neuron</p>
                                    </div>
                                    <span class="q-badge q-badge--correct">&#10003; Correct</span>
                                </li>

                                <li class="breakdown-item">
                                    <span class="q-num">2</span>
                                    <div class="q-body">
                                        <p class="q-text">What is the main purpose of training a neural network?</p>
                                        <p class="q-answer">Selected: To help the model learn patterns and improve predictions</p>
                                    </div>
                                    <span class="q-badge q-badge--correct">&#10003; Correct</span>
                                </li>

                                <li class="breakdown-item">
                                    <span class="q-num">3</span>
                                    <div class="q-body">
                                        <p class="q-text">Which activation function outputs values in the range (0, 1)?</p>
                                        <p class="q-answer">Selected: Sigmoid function</p>
                                    </div>
                                    <span class="q-badge q-badge--correct">&#10003; Correct</span>
                                </li>

                                <li class="breakdown-item breakdown-item--wrong">
                                    <span class="q-num">4</span>
                                    <div class="q-body">
                                        <p class="q-text">How do weights update during backpropagation?</p>
                                        <p class="q-answer q-answer--wrong">&#10005; Your answer: <s>By randomly re-initializing disconnected weights</s></p>
                                        <p class="q-answer q-answer--right">&#10003; Correct answer: <strong>By applying gradient descent to reduce the loss</strong></p>
                                    </div>
                                    <span class="q-badge q-badge--wrong">&#10005; Incorrect</span>
                                </li>

                                <li class="breakdown-item">
                                    <span class="q-num">5</span>
                                    <div class="q-body">
                                        <p class="q-text">What is the primary risk of an over-parameterized neural model?</p>
                                        <p class="q-answer">Selected: Overfitting to the training set and failing to generalize</p>
                                    </div>
                                    <span class="q-badge q-badge--correct">&#10003; Correct</span>
                                </li>

                            </ol>
                        </div>

                        <div class="result-foot">
                            <a class="nav-btn nav-btn--light" href="quizzes.php">
                                <img src="icons/login-sign%20up/arrow.svg" alt="">
                                Back to Quizzes
                            </a>
                        </div>

                    </section>

                </div>
            </main>
        </div>
    </div>
</body>

</html>