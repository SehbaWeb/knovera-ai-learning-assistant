<?php
require_once __DIR__ . '/includes/auth-check.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz | Knovera</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">

    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/layout.css">
    <link rel="stylesheet" href="css/quiz.css">
</head>

<body>
    <div class="app">

        <!-- SIDEBAR -->
        <?php require __DIR__ . '/includes/sidebar.php'; ?>

        <!-- MAIN PAGE -->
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

                <!-- 2. Quiz -->
                <div class="quiz-main">

                    <!-- Progress card -->
                    <section class="progress-card">
                        <div class="progress-card__top">
                            <h2 class="progress-card__name">Understanding Neural Networks</h2>
                            <a class="exit-link" href="quizzes.php">Exit quiz &times;</a>
                        </div>

                        <div class="progress-card__info">
                            <strong>Question 2 of 5</strong>
                            <span>40% completed</span>
                        </div>

                        <div class="bar" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="40" aria-label="Quiz progress">
                            <div class="bar__fill" style="width: 40%;"></div>
                        </div>
                    </section>

                    <!-- Question cards -->
                    <form class="question-card" action="#" method="POST">
                        <h2 class="question-card__text">What is the main purpose of training a neural network?</h2>

                        <div class="options" role="radiogroup" aria-label="Answer options">

                            <label class="option">
                                <input class="option__input" type="radio" name="answer" value="a">
                                <span class="option__mark"></span>
                                <span class="option__body">
                                    <span class="option__title">A. To increase the size of the dataset</span>
                                    <span class="option__text">Modifies the dimensionality rather than internal weights</span>
                                </span>
                            </label>

                            <label class="option">
                                <input class="option__input" type="radio" name="answer" value="b" checked>
                                <span class="option__mark"></span>
                                <span class="option__body">
                                    <span class="option__title">B. To help the model learn patterns and improve predictions</span>
                                    <span class="option__text">Iteratively adjusts weight parameters through backpropagation &amp; loss minimisation</span>
                                </span>
                            </label>

                            <label class="option">
                                <input class="option__input" type="radio" name="answer" value="c">
                                <span class="option__mark"></span>
                                <span class="option__body">
                                    <span class="option__title">C. To remove all input data</span>
                                    <span class="option__text">Discards structural data dependencies completely</span>
                                </span>
                            </label>

                            <label class="option">
                                <input class="option__input" type="radio" name="answer" value="d">
                                <span class="option__mark"></span>
                                <span class="option__body">
                                    <span class="option__title">D. To replace the need for testing</span>
                                    <span class="option__text">Bypasses validation sets and out-of-sample metrics</span>
                                </span>
                            </label>

                        </div>

                        <div class="question-nav">
                            <button class="nav-btn nav-btn--light" type="button">
                                <img src="icons/login-sign%20up/arrow.svg" alt="">
                                Previous question
                            </button>
                            <button class="nav-btn nav-btn--primary" type="button">
                                Next question
                                <img src="icons/chat-interface/div3/arrow1.svg" alt="">
                            </button>
                        </div>
                    </form>

                </div>
            </main>
        </div>
    </div>
</body>

</html>