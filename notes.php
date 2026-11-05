<?php
require_once __DIR__ . '/includes/auth-check.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Saved Notes | Knovera</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">

    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/layout.css">
    <link rel="stylesheet" href="css/notes.css">
</head>
<body>
    <div class="app">

        <!-- SIDEBAR -->
        <?php require __DIR__ . '/includes/sidebar.php'; ?>

        <!-- MAIN PAGE-->
        <div class="main">

            <!-- Top bar -->
            <?php
            $pageTitle = 'Knovera / Notes';
            require __DIR__ . '/includes/topbar.php';
            ?>

            <!-- Page content -->
            <main class="notes-content">

                <!-- 1. Page header -->
                <section class="notes-header">
                    <div>
                        <h1 class="notes-title">Your knowledge, all in one place</h1>
                        <p class="notes-subtitle">Revisit the ideas you've saved and keep building your knowledge.</p>
                    </div>

                    <a class="btn-primary-sm" href="chat.php">
                        <img src="Icons/Navbar/plus.svg" alt="">
                        Learn something new
                    </a>
                </section>

                <!-- 2. Stat cards -->
                <section class="stats" aria-label="Summary">
                    <div class="stat">
                        <span class="stat__icon stat__icon--blue">
                            <img src="Icons/saved-notes/div1/total-notes.svg" alt="">
                        </span>
                        <div class="stat__body">
                            <p class="stat__label">Total notes</p>
                            <p class="stat__value">24 Entries</p>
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
                        <span class="stat__icon stat__icon--pink">
                            <img src="Icons/saved-notes/div1/quiz-ready.svg" alt="">
                        </span>
                        <div class="stat__body">
                            <p class="stat__label">Quiz ready</p>
                            <p class="stat__value">18 Topics</p>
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
                        <input type="search" placeholder="Search your notes…" aria-label="Search your notes">
                    </label>

                    <div class="tabs">
                        <button class="tab tab--active" type="button">All topics</button>
                        <button class="tab" type="button">Artificial Intelligence</button>
                        <button class="tab" type="button">Web Development</button>
                        <button class="tab" type="button">Databases</button>
                        <button class="tab tab--sort" type="button">Recently saved</button>
                    </div>
                </section>

                <!-- 4. Notes grid -->
                <section class="notes-grid" aria-label="Saved notes">

                    <article class="note-card">
                        <div class="note-card__body">
                            <div class="note-card__top">
                                <span class="tag tag--blue">AI</span>
                                <button class="note-card__menu" type="button" aria-label="More options">
                                    <img src="Icons/saved-notes/div2/dots.svg" alt="">
                                </button>
                            </div>
                            <h2 class="note-card__title">Understanding Neural Networks</h2>
                            <p class="note-card__text">Learn how artificial neural networks process data, identify patterns, and make predictions or decisions from examples.</p>
                        </div>
                        <div class="note-card__footer">
                            <span class="note-card__date">
                                <img src="Icons/saved-notes/div2/when-save.svg" alt="">
                                Saved on Oct 20, 2026
                            </span>
                            <a class="note-card__open" href="note-detail.php">
                                Open note
                                <img src="icons/chat-interface/div4/sarrow.svg" alt="">
                            </a>
                        </div>
                    </article>

                    <article class="note-card">
                        <div class="note-card__body">
                            <div class="note-card__top">
                                <span class="tag tag--purple">Backend</span>
                                <button class="note-card__menu" type="button" aria-label="More options">
                                    <img src="Icons/saved-notes/div2/dots.svg" alt="">
                                </button>
                            </div>
                            <h2 class="note-card__title">PHP and MySQL Basics</h2>
                            <p class="note-card__text">A beginner-friendly overview of how PHP communicates with a MySQL database.</p>
                        </div>
                        <div class="note-card__footer">
                            <span class="note-card__date">
                                <img src="Icons/saved-notes/div2/when-save.svg" alt="">
                                Saved on Oct 18, 2026
                            </span>
                            <a class="note-card__open" href="note-detail.php">
                                Open note
                                <img src="icons/chat-interface/div4/sarrow.svg" alt="">
                            </a>
                        </div>
                    </article>

                    <article class="note-card">
                        <div class="note-card__body">
                            <div class="note-card__top">
                                <span class="tag tag--blue">Networking</span>
                                <button class="note-card__menu" type="button" aria-label="More options">
                                    <img src="Icons/saved-notes/div2/dots.svg" alt="">
                                </button>
                            </div>
                            <h2 class="note-card__title">How APIs Work</h2>
                            <p class="note-card__text">Understand requests, responses, endpoints, and how applications talk to each other.</p>
                        </div>
                        <div class="note-card__footer">
                            <span class="note-card__date">
                                <img src="Icons/saved-notes/div2/when-save.svg" alt="">
                                Saved on Oct 15, 2026
                            </span>
                            <a class="note-card__open" href="note-detail.php">
                                Open note
                                <img src="icons/chat-interface/div4/sarrow.svg" alt="">
                            </a>
                        </div>
                    </article>

                    <article class="note-card">
                        <div class="note-card__body">
                            <div class="note-card__top">
                                <span class="tag tag--pink">Database</span>
                                <button class="note-card__menu" type="button" aria-label="More options">
                                    <img src="Icons/saved-notes/div2/dots.svg" alt="">
                                </button>
                            </div>
                            <h2 class="note-card__title">Database Normalization</h2>
                            <p class="note-card__text">Learn how organizing relational data can reduce duplication and improve consistency.</p>
                        </div>
                        <div class="note-card__footer">
                            <span class="note-card__date">
                                <img src="Icons/saved-notes/div2/when-save.svg" alt="">
                                Saved on Oct 12, 2026
                            </span>
                            <a class="note-card__open" href="note-detail.php">
                                Open note
                                <img src="icons/chat-interface/div4/sarrow.svg" alt="">
                            </a>
                        </div>
                    </article>

                    <article class="note-card">
                        <div class="note-card__body">
                            <div class="note-card__top">
                                <span class="tag tag--blue">AI</span>
                                <button class="note-card__menu" type="button" aria-label="More options">
                                    <img src="Icons/saved-notes/div2/dots.svg" alt="">
                                </button>
                            </div>
                            <h2 class="note-card__title">Introduction to Machine Learning</h2>
                            <p class="note-card__text">Explore how models learn from examples to make predictions.</p>
                        </div>
                        <div class="note-card__footer">
                            <span class="note-card__date">
                                <img src="Icons/saved-notes/div2/when-save.svg" alt="">
                                Saved on Oct 10, 2026
                            </span>
                            <a class="note-card__open" href="note-detail.php">
                                Open note
                                <img src="icons/chat-interface/div4/sarrow.svg" alt="">
                            </a>
                        </div>
                    </article>

                    <article class="note-card">
                        <div class="note-card__body">
                            <div class="note-card__top">
                                <span class="tag tag--mint">Frontend</span>
                                <button class="note-card__menu" type="button" aria-label="More options">
                                    <img src="Icons/saved-notes/div2/dots.svg" alt="">
                                </button>
                            </div>
                            <h2 class="note-card__title">JavaScript Async/Await</h2>
                            <p class="note-card__text">Understand asynchronous code and how to work with promises.</p>
                        </div>
                        <div class="note-card__footer">
                            <span class="note-card__date">
                                <img src="Icons/saved-notes/div2/when-save.svg" alt="">
                                Saved on Oct 08, 2026
                            </span>
                            <a class="note-card__open" href="note-detail.php">
                                Open note
                                <img src="icons/chat-interface/div4/sarrow.svg" alt="">
                            </a>
                        </div>
                    </article>

                </section>

                <!-- 5. Quiz banner -->
                <section class="quiz-banner">
                    <div class="quiz-banner__info">
                        <span class="quiz-banner__icon">
                            <img src="Icons/main-chat/div2/brain.svg" alt="">
                        </span>
                        <div>
                            <h2 class="quiz-banner__title">Turn your saved notes into a personalized quiz</h2>
                            <p class="quiz-banner__text">Knovera AI synthesizes key concepts from your 6 recent notes to challenge your retention.</p>
                        </div>
                    </div>

                    <a class="btn-tinted-sm" href="quiz.php">
                        Generate Quiz from Notes
                    </a>
                </section>

            </main>
        </div>
    </div>
</body>
</html>