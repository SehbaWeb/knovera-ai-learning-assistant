<?php
require_once __DIR__ . '/includes/auth-check.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Understanding Neural Networks | Knovera</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">

    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/layout.css">
    <link rel="stylesheet" href="css/chat.css">
    <link rel="stylesheet" href="css/chat-thread.css">

    <meta name="csrf-token"
        content="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
</head>

<body data-page="thread">
    <div class="app">

        <!-- SIDEBAR -->
        <?php require __DIR__ . '/includes/sidebar.php'; ?>

        <!-- MAIN PAGE -->
        <div class="main">

            <!-- Top bar -->
            <?php
            $pageTitle = '';
            require __DIR__ . '/includes/topbar.php';
            ?>

            <!-- Page content -->
            <div class="thread-page">

                <main class="thread" id="threadMessages">

                    <p class="thread__time">Loading conversation...</p>

                    <!-- User message -->
                    <div class="user-message">
                        <p class="user-message__bubble">Explain neural networks in simple terms.</p>
                        <div class="message-actions">
                            <button class="action-btn" type="button" aria-label="Copy">
                                <img src="Icons/main-chat/div1/copy.svg" alt="">
                            </button>
                            <button class="action-btn" type="button" aria-label="Edit">
                                <img src="Icons/main-chat/div1/edit.svg" alt="">
                            </button>
                            <button class="action-btn" type="button" aria-label="Share">
                                <img src="Icons/main-chat/div1/share.svg" alt="">
                            </button>
                        </div>
                    </div>

                    <!-- AI message -->
                    <div class="ai-message">
                        <span class="ai-message__avatar">
                            <img src="icons/logo.svg" alt="">
                        </span>

                        <div class="ai-message__body">

                            <article class="answer-card">

                                <div class="ai-answer">

                                    <h2>Understanding Neural Networks</h2>

                                    <p>
                                        A neural network is a computer system inspired by the human brain.
                                        It learns patterns from examples and uses those patterns to make
                                        predictions or decisions.
                                    </p>

                                    <h3>How do neural networks work?</h3>

                                    <p>
                                        Neural networks process information through connected layers.
                                        Each layer identifies patterns and passes information to the
                                        next layer.
                                    </p>

                                    <ul>
                                        <li>They receive input data.</li>
                                        <li>They process the information.</li>
                                        <li>They produce an output or prediction.</li>
                                    </ul>

                                </div>

                            </article>

                            <!-- Buttons under the answer -->
                            <div class="answer-actions">
                                <div class="message-actions">
                                    <button class="action-btn" type="button" aria-label="Copy">
                                        <img src="Icons/main-chat/div1/copy.svg" alt="">
                                    </button>
                                    <button class="action-btn" type="button" aria-label="Good answer">
                                        <img src="Icons/main-chat/div3/good-rate.svg" alt="">
                                    </button>
                                    <button class="action-btn" type="button" aria-label="Bad answer">
                                        <img src="Icons/main-chat/div3/bad-rate.svg" alt="">
                                    </button>
                                    <button class="action-btn" type="button" aria-label="Regenerate">
                                        <img src="Icons/main-chat/div3/reload.svg" alt="">
                                    </button>
                                    <button class="action-btn" type="button" aria-label="Share">
                                        <img src="Icons/main-chat/div1/share.svg" alt="">
                                    </button>
                                </div>

                                <div class="answer-actions__right">
                                    <button class="chip-btn chip-btn--light" type="button">
                                        <img src="Icons/main-chat/div3/save-note.svg" alt="">
                                        Save as note
                                    </button>
                                    <button class="chip-btn chip-btn--primary" type="button">
                                        <img src="Icons/main-chat/div3/create.svg" alt="">
                                        Create quiz
                                        <span class="chip-btn__badge">AI</span>
                                    </button>
                                </div>
                            </div>

                        </div>
                    </div>

                </main>

                <!-- Chat box -->
                <div class="composer">
                    <div class="composer__inner">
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
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="js/vendor/marked.umd.min.js" defer></script>
    <script src="js/vendor/purify.min.js" defer></script>
    <script src="js/answer-renderer.js" defer></script>
    <script src="js/chat.js" defer></script>

</body>

</html>