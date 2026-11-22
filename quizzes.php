<?php
require_once __DIR__ . '/includes/auth-check.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quizzes | Knovera</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">

    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/layout.css">
    <link rel="stylesheet" href="css/notes.css">
    <link rel="stylesheet" href="css/quiz.css">
    <link rel="stylesheet" href="css/quizzes.css">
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
                        <p class="quiz-subtitle">Choose a topic from your notes, or generate a tailored practice quiz with adaptive difficulty.</p>
                    </div>

                    <a class="btn-primary-sm" href="chat.php">
                        <img src="Icons/Navbar/plus.svg" alt="">
                        Learn something new
                    </a>
                </section>

                <!-- 2. Stat cards -->
                <section class="stats stats--3" aria-label="Summary">
                    <div class="stat">
                        <span class="stat__icon stat__icon--blue">
                            <img src="Icons/saved-notes/div1/total-notes.svg" alt="">
                        </span>
                        <div class="stat__body">
                            <p class="stat__label">Total quizzes</p>
                            <p class="stat__value">18 Quizzes</p>
                        </div>
                    </div>

                    <div class="stat">
                        <span class="stat__icon stat__icon--purple">
                            <img src="Icons/saved-notes/div1/top-field.svg" alt="">
                        </span>
                        <div class="stat__body">
                            <p class="stat__label">Top field</p>
                            <p class="stat__value">Artificial Intelligence</p>
                        </div>
                    </div>

                    <div class="stat">
                        <span class="stat__icon stat__icon--mint">
                            <img src="Icons/saved-notes/div1/activity.svg" alt="">
                        </span>
                        <div class="stat__body">
                            <p class="stat__label">Recent activity</p>
                            <p class="stat__value">2 hrs ago</p>
                        </div>
                    </div>
                </section>

                <!-- 3. Search + filters -->
                <section class="filter-bar">
                    <label class="notes-search">
                        <img src="icons/search-bar/search.svg" alt="">
                        <input type="search" placeholder="Search your notes…" aria-label="Search your quizzes">
                    </label>

                    <div class="tabs">
                        <button class="tab tab--active" type="button">All topics</button>
                        <button class="tab" type="button">Artificial Intelligence</button>
                        <button class="tab" type="button">Web Development</button>
                        <button class="tab" type="button">Databases</button>
                        <button class="tab" type="button">Recently practiced</button>
                    </div>
                </section>

                <!-- 4. Quiz cards -->
                <section class="quiz-grid" aria-label="Your quizzes">

                    <!-- Completed -->
                    <article class="quiz-card">
                        <div class="quiz-card__top">
                            <span class="tag tag--blue">AI · 5 Questions</span>
                            <button class="note-card__menu" type="button" aria-label="More options">
                                <img src="Icons/saved-notes/div2/dots.svg" alt="">
                            </button>
                        </div>
                        <h2 class="quiz-card__title">Understanding Neural Networks</h2>
                        <p class="quiz-card__text">Test your grasp on perceptrons, activation functions, forward propagation and how weights are adjusted.</p>
                        <div class="quiz-card__meta">
                            <span>Last score: <strong>80% (Proficient)</strong></span>
                            <span class="quiz-card__time"><img src="Icons/actual-note/time.svg" alt="">5 mins</span>
                        </div>
                        <a class="card-btn card-btn--light" href="quiz.php">
                            Retake Quiz <img src="Icons/main-chat/div3/reload.svg" alt="">
                        </a>
                    </article>

                    <article class="quiz-card">
                        <div class="quiz-card__top">
                            <span class="tag tag--purple">Backend · 10 Questions</span>
                            <button class="note-card__menu" type="button" aria-label="More options">
                                <img src="Icons/saved-notes/div2/dots.svg" alt="">
                            </button>
                        </div>
                        <h2 class="quiz-card__title">PHP and MySQL Basics</h2>
                        <p class="quiz-card__text">Assess your knowledge on server-side rendering, PDO database connections and prepared statements.</p>
                        <div class="quiz-card__meta">
                            <span>Last score: <strong>90% (Mastered)</strong></span>
                            <span class="quiz-card__time"><img src="Icons/saved-notes/div2/when-save.svg" alt="">Oct 18</span>
                        </div>
                        <a class="card-btn card-btn--light" href="quiz.php">
                            Retake Quiz <img src="Icons/main-chat/div3/reload.svg" alt="">
                        </a>
                    </article>

                    <article class="quiz-card">
                        <div class="quiz-card__top">
                            <span class="tag tag--blue">Networking · 5 Questions</span>
                            <button class="note-card__menu" type="button" aria-label="More options">
                                <img src="Icons/saved-notes/div2/dots.svg" alt="">
                            </button>
                        </div>
                        <h2 class="quiz-card__title">How APIs Work</h2>
                        <p class="quiz-card__text">Evaluate comprehension of RESTful principles, HTTP verbs, status codes and endpoint design.</p>
                        <div class="quiz-card__meta">
                            <span>Last score: <strong>100% (Perfect)</strong></span>
                            <span class="quiz-card__time"><img src="Icons/saved-notes/div2/when-save.svg" alt="">Oct 16</span>
                        </div>
                        <a class="card-btn card-btn--light" href="quiz.php">
                            Retake Quiz <img src="Icons/main-chat/div3/reload.svg" alt="">
                        </a>
                    </article>

                    <!-- In progress -->
                    <article class="quiz-card">
                        <div class="quiz-card__top">
                            <span class="tag tag--pink">Database · 8 Questions</span>
                            <button class="note-card__menu" type="button" aria-label="More options">
                                <img src="Icons/saved-notes/div2/dots.svg" alt="">
                            </button>
                        </div>
                        <h2 class="quiz-card__title">Database Normalization</h2>
                        <p class="quiz-card__text">Practice rules of 1NF, 2NF, 3NF, transitive dependencies, and reducing data duplication.</p>
                        <div class="quiz-card__meta">
                            <span>Status: <strong class="is-progress">In Progress (3/8)</strong></span>
                            <span class="paused-badge">PAUSED</span>
                        </div>
                        <a class="card-btn card-btn--plum" href="quiz.php">
                            Resume Quiz <img src="icons/chat-interface/div3/arrow1.svg" alt="">
                        </a>
                    </article>

                    <!-- Not taken -->
                    <article class="quiz-card">
                        <div class="quiz-card__top">
                            <span class="tag tag--blue">AI · 10 Questions</span>
                            <button class="note-card__menu" type="button" aria-label="More options">
                                <img src="Icons/saved-notes/div2/dots.svg" alt="">
                            </button>
                        </div>
                        <h2 class="quiz-card__title">Introduction to Machine Learning</h2>
                        <p class="quiz-card__text">Deepen understanding of supervised vs unsupervised algorithms, loss functions and overfitting.</p>
                        <div class="quiz-card__meta">
                            <span>Status: <strong>Not taken yet</strong></span>
                            <span class="quiz-card__time"><img src="Icons/actual-note/time.svg" alt="">Est. 8 mins</span>
                        </div>
                        <a class="card-btn card-btn--primary" href="quiz.php">
                            Start Quiz <img src="icons/chat-interface/div3/arrow1.svg" alt="">
                        </a>
                    </article>

                    <article class="quiz-card">
                        <div class="quiz-card__top">
                            <span class="tag tag--mint">Frontend · 6 Questions</span>
                            <button class="note-card__menu" type="button" aria-label="More options">
                                <img src="Icons/saved-notes/div2/dots.svg" alt="">
                            </button>
                        </div>
                        <h2 class="quiz-card__title">JavaScript Async/Await</h2>
                        <p class="quiz-card__text">Quiz yourself on microtask queues, event loop, Promise chaining, and error handling.</p>
                        <div class="quiz-card__meta">
                            <span>Status: <strong>Not taken yet</strong></span>
                            <span class="quiz-card__time"><img src="Icons/actual-note/time.svg" alt="">Est. 6 mins</span>
                        </div>
                        <a class="card-btn card-btn--primary" href="quiz.php">
                            Start Quiz <img src="icons/chat-interface/div3/arrow1.svg" alt="">
                        </a>
                    </article>

                </section>

            </main>
        </div>
    </div>
</body>

</html>