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
</head>
<body>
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

                <main class="thread">

                    <p class="thread__time">Today • 10:42 AM</p>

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

                                <!-- Topic Title -->
                                <div class="answer-header">
                                    <h1 class="answer-title">Understanding Neural Networks</h1>
                                </div>

                                <!-- Intro -->
                                <p class="answer-text">A neural network is a computer system inspired by the way the human brain processes information. It learns patterns from examples and uses those patterns to make predictions or decisions.</p>

                                <!-- The basic idea -->
                                <section class="callout">
                                    <h2 class="callout__title">
                                        <img src="Icons/main-chat/div2/basic-idea.svg" alt="">
                                        The basic idea
                                    </h2>
                                    <p class="callout__text">Think of how a child learns what a dog looks like. You don't hand them a checklist of mathematical rules about fur texture or ear dimensions; you show them thousands of pictures of dogs. Over time, their brain naturally isolates the recurring signals. A neural network does exactly the same mathematically through layered pattern recognition.</p>
                                </section>

                                <!-- How it works -->
                                <section class="answer-section">
                                    <div class="answer-section__header">
                                        <h2 class="answer-section__title">How it works?</h2>
                                    </div>

                                <ol class="note-steps">

                                    <li class="note-step">
                                        <span class="note-step__number">1</span>
                                        <div>
                                        <h3 class="note-step__title">Input data enters the network</h3>
                                        <p class="note-step__text">Raw features—like pixel color values, audio waves, or sentences—are transformed into numeric matrices.</p>
                                        </div>
                                    </li>

                                    <li class="note-step">
                                        <span class="note-step__number">2</span>
                                        <div>
                                        <h3 class="note-step__title">Keep your existing step 2 heading here</h3>
                                        <p class="note-step__text">Keep your existing step 2 paragraph here.</p>
                                        </div>
                                    </li>

                                    <li class="note-step">
                                        <span class="note-step__number">3</span>
                                        <div>
                                        <h3 class="note-step__title">Keep your existing step 3 heading here</h3>
                                        <p class="note-step__text">Keep your existing step 3 paragraph here.</p>
                                    </div>
                                    </li>

                                    <li class="note-step">
                                    <span class="note-step__number">4</span>
                                    <div>
                                    <h3 class="note-step__title">Keep your existing step 4 heading here</h3>
                                    <p class="note-step__text">Keep your existing step 4 paragraph here.</p>
                                    </div>
                                    </li>

                                </ol>
                                
                                </section>

                                <!-- A simple example -->
                                <section class="answer-section">
                                    <h2 class="answer-section__title">A simple example</h2>
                                    <p class="answer-text">Imagine training an email spam filter. Words like <em>"urgent wire transfer"</em> or <em>"free lottery prize"</em> push weights toward <strong>Spam (1.0)</strong>, while sender familiarity and specific domain syntax push toward <strong>Legitimate (0.0)</strong>. After processing thousands of past emails, the network reliably evaluates incoming emails without needing manual rule reconfigurations.</p>
                                </section>

                                <!-- Key takeaways -->
                                <section class="answer-section">
                                    <h2 class="answer-section__title">Key takeaways</h2>
                                    <ul class="takeaways">
                                        <li class="takeaway">
                                            <img src="Icons/main-chat/div2/keys.svg" alt="">
                                            <span><strong>Empirical learning:</strong> Solves tasks through mathematical optimization rather than rigid step-by-step algorithms.</span>
                                        </li>
                                        <li class="takeaway">
                                            <img src="Icons/main-chat/div2/keys.svg" alt="">
                                            <span><strong>Hierarchical abstraction:</strong> Early layers detect basic edges or tokens; deeper layers detect complex composite semantics.</span>
                                        </li>
                                        <li class="takeaway">
                                            <img src="Icons/main-chat/div2/keys.svg" alt="">
                                            <span><strong>Continuous refinement:</strong> Backpropagation enables the network to iteratively improve accuracy as exposure to relevant training data grows.</span>
                                        </li>
                                    </ul>
                                </section>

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
                            <textarea class="chat-box__input" placeholder="Ask Knovera" aria-label="Ask Knovera"></textarea>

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

                                <button class="btn-generate" type="button">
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
</body>
</html>