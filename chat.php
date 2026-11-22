<?php
require_once __DIR__ . '/includes/auth-check.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Learn | Knovera</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">

    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/layout.css">
    <link rel="stylesheet" href="css/chat.css">

    <meta name="csrf-token"
        content="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
</head>

<body data-page="chat">
    <div class="app">

        <!-- SIDE BAR -->
        <?php require __DIR__ . '/includes/sidebar.php'; ?>

        <!-- MAIN PAGE -->
        <div class="main">

            <!-- Top bar -->
            <?php
            $pageTitle = '';
            require __DIR__ . '/includes/topbar.php';
            ?>

            <!-- Page content -->
            <main class="chat-content">

                <!-- 1. Hero section -->
                <section class="hero">
                    <img class="hero__ball" src="icons/chat-interface/div1/gradient-ball.svg" alt="">
                    <span class="hero__badge">
                        <img src="icons/chat-interface/div1/stars.svg" alt="">
                        Make Knowledge Yours
                    </span>
                    <h1 class="hero__title">What would you like to learn today?</h1>
                    <p class="hero__text">Ask anything, explore new concepts, and turn what you learn into knowledge you can keep.</p>
                </section>

                <!-- 2. Option cards -->
                <section class="option-grid" aria-label="Quick start options">
                    <a class="option-card" href="#">
                        <span class="icon-box icon-box--blue">
                            <img src="icons/chat-interface/div2/concept.svg" alt="">
                        </span>
                        <span>
                            <h2 class="option-card__title">Explain a concept</h2>
                            <p class="option-card__text">Understand difficult topics in simple words.</p>
                        </span>
                    </a>

                    <a class="option-card" href="#">
                        <span class="icon-box icon-box--purple">
                            <img src="icons/chat-interface/div2/code.svg" alt="">
                        </span>
                        <span>
                            <h2 class="option-card__title">Learn programming</h2>
                            <p class="option-card__text">Explore code, logic, and examples.</p>
                        </span>
                    </a>

                    <a class="option-card" href="#">
                        <span class="icon-box icon-box--pink">
                            <img src="icons/chat-interface/div2/exam.svg" alt="">
                        </span>
                        <span>
                            <h2 class="option-card__title">Prepare for an exam</h2>
                            <p class="option-card__text">Review key ideas and test your knowledge.</p>
                        </span>
                    </a>

                    <a class="option-card" href="#">
                        <span class="icon-box icon-box--mint">
                            <img src="icons/chat-interface/div2/explore.svg" alt="">
                        </span>
                        <span>
                            <h2 class="option-card__title">Explore a new topic</h2>
                            <p class="option-card__text">Start learning something unfamiliar.</p>
                        </span>
                    </a>
                </section>

                <!-- 3. Chat box -->
                <section class="chat-section">
                    <div class="chat-box">
                        <textarea
                            class="chat-box__input"
                            id="chatInput"
                            placeholder="Ask Knovera"
                            aria-label="Ask Knovera"
                            maxlength="12000"></textarea>

                        <div class="chat-box__toolbar">
                            <div class="chat-box__tools">
                                <button class="tool-btn" type="button" aria-label="Add">
                                    <img src="icons/chat-interface/div3/add.svg" alt="">
                                </button>
                                <button class="tool-btn" type="button" aria-label="Explore">
                                    <img src="icons/chat-interface/div3/explore1.svg" alt="">
                                </button>
                                <button class="tool-btn" type="button">
                                    <img src="icons/chat-interface/div3/custom.svg" alt="">
                                    Explain like I'm 5
                                </button>
                            </div>

                            <button class="btn-generate" id="sendButton" type="button">
                                Generate
                                <img src="icons/chat-interface/div3/arrow1.svg" alt="">
                            </button>
                        </div>
                    </div>

                    <p class="chat-disclaimer">
                        <img src="icons/login-sign%20up/alert.svg" alt="">
                        AI can make mistakes. Check important information.
                    </p>
                </section>

                <!-- 4. Continue recent topics -->
                <section class="recent">
                    <div class="recent__header">
                        <h2 class="recent__title">Continue Recent Topics</h2>
                        <a class="recent__link" href="notes.php">
                            View all notes
                            <img src="icons/chat-interface/div4/sarrow.svg" alt="">
                        </a>
                    </div>

                    <div class="recent-grid" id="recentConversations">
                        <a class="recent-card" href="#">
                            <span class="icon-box icon-box--blue">
                                <img src="icons/chat-interface/div4/network.svg" alt="">
                            </span>
                            <span class="recent-card__body">
                                <p class="recent-card__title">Neural Networks 101</p>
                                <p class="recent-card__meta">Updated 2h ago • 8 flashcards</p>
                            </span>
                        </a>

                        <a class="recent-card" href="#">
                            <span class="icon-box icon-box--purple">
                                <img src="icons/chat-interface/div4/api.svg" alt="">
                            </span>
                            <span class="recent-card__body">
                                <p class="recent-card__title">REST APIs &amp; Endpoints</p>
                                <p class="recent-card__meta">Updated Yesterday • 1 quiz ready</p>
                            </span>
                        </a>

                        <a class="recent-card" href="#">
                            <span class="icon-box icon-box--pink">
                                <img src="icons/chat-interface/div4/dbase.svg" alt="">
                            </span>
                            <span class="recent-card__body">
                                <p class="recent-card__title">Database Schema 3NF</p>
                                <p class="recent-card__meta">Updated 3d ago • Summarized</p>
                            </span>
                        </a>
                    </div>
                </section>

            </main>
        </div>
    </div>

    <script src="js/vendor/marked.umd.min.js" defer></script>
    <script src="js/vendor/purify.min.js" defer></script>
    <script src="js/answer-renderer.js" defer></script>
    <script src="js/chat.js" defer></script>

</body>

</html>