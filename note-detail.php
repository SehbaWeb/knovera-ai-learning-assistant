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
    <link rel="stylesheet" href="css/note-detail.css">
</head>
<body>
    <div class="app">

        <!-- SIDEBAR -->
        <?php require __DIR__ . '/includes/sidebar.php'; ?>

        <!-- MAIN PAGE -->
        <div class="main">

            <!-- Top bar -->
            <?php
            $pageTitle = 'Knovera / Notes';
            require __DIR__ . '/includes/topbar.php';
            ?>

            <!-- Page content -->
            <main class="note-page">

                <!-- 1. Header row -->
                <div class="note-top">
                    <div>
                        <a class="note-back" href="notes.php">
                            <img src="icons/login-sign%20up/arrow.svg" alt="">
                            Back to Notes
                        </a>
                    </div>

                    <div class="note-actions">
                        <button class="nd-btn nd-btn--light" type="button">
                            <img src="Icons/main-chat/div1/edit.svg" alt="">
                            Edit note
                        </button>
                        <button class="nd-btn nd-btn--light nd-btn--icon" type="button" aria-label="Copy note">
                            <img src="Icons/main-chat/div1/copy.svg" alt="">
                        </button>
                        <a class="nd-btn nd-btn--primary" href="quiz.php">
                            <img src="Icons/main-chat/div3/create.svg" alt="">
                            Create quiz
                        </a>
                    </div>
                </div>

                <!-- 2. Note and right column -->
                <div class="note-layout">

                    <article class="note-sheet">

                        <!-- Title block -->
                        <header class="note-head">
                            <div class="note-tags">
                                <span class="pill pill--saved">Saved note</span>
                                <span class="pill pill--field">Artificial Intelligence</span>
                            </div>
                            <h1 class="note-title">Understanding Neural Networks</h1>
                            <p class="note-summary">A beginner-friendly guide to how neural networks learn from data.</p>

                            <div class="note-meta">
                                <span class="note-meta__item">
                                    <img src="Icons/saved-notes/div2/when-save.svg" alt="">
                                    Saved on October 20, 2026
                                </span>
                                <span class="note-meta__item">
                                    <img src="Icons/actual-note/time.svg" alt="">
                                    Read time: 4 min
                                </span>
                                <span class="note-meta__item">
                                    <img src="Icons/actual-note/verify.svg" alt="">
                                    Verified AI Summary
                                </span>
                            </div>
                        </header>

                        <!-- Overview -->
                        <section class="note-section" id="overview">
                            <h2 class="note-section__title">
                                <img src="icons/login-sign%20up/alert.svg" alt="">
                                Overview
                            </h2>
                            <p class="note-text">A neural network is a computing model inspired by the way the human brain processes information. It learns patterns from examples and uses those patterns to make predictions or decisions without being explicitly reprogrammed for every distinct rule.</p>
                        </section>

                        <!-- The basic idea -->
                        <section class="callout" id="basic-idea">
                            <h2 class="callout__title">
                                <img src="Icons/main-chat/div2/basic-idea.svg" alt="">
                                The basic idea
                            </h2>
                            <p class="callout__text">
                            Think of how a child learns what a dog looks like. You don't hand them a checklist of mathematical rules about fur texture or ear dimensions; you show them thousands of pictures of dogs. Over time, their brain naturally isolates the recurring signals. A neural network does exactly the same mathematically through layered pattern recognition.
                            </p>
                        </section>

                        <!-- How it works -->
                        <section class="note-section" id="how-it-works">
                            <h2 class="note-section__title">How it works</h2>

                            <ol class="note-steps">
                                <li class="note-step">
                                    <span class="note-step__number">1</span>
                                    <div>
                                        <h3 class="note-step__title">Input data enters the network</h3>
                                        <p class="note-step__text">Sensory inputs, pixels from an image, audio frequencies, or structured tabular features are normalized and injected into the initial layer.</p>
                                    </div>
                                </li>
                                <li class="note-step">
                                    <span class="note-step__number">2</span>
                                    <div>
                                        <h3 class="note-step__title">Connected layers process information</h3>
                                        <p class="note-step__text">Signals propagate across weighted channels through multiple mathematical transformations and non-linear activation functions.</p>
                                    </div>
                                </li>
                                <li class="note-step">
                                    <span class="note-step__number">3</span>
                                    <div>
                                        <h3 class="note-step__title">The model produces a prediction</h3>
                                        <p class="note-step__text">The terminal output units calculate final confidence probabilities across designated classification categories.</p>
                                    </div>
                                </li>
                                <li class="note-step">
                                    <span class="note-step__number">4</span>
                                    <div>
                                        <h3 class="note-step__title">Prediction comparison &amp; backpropagation</h3>
                                        <p class="note-step__text">During training, the model evaluates its calculated answer against the actual target, computing the loss to dynamically adjust internal weights.</p>
                                    </div>
                                </li>
                            </ol>
                        </section>

                        <!-- A simple example -->
                        <section class="note-section" id="example">
                            <h2 class="note-section__title">A simple example</h2>
                            <p class="note-text">A model trained on many labeled pictures of cats and dogs can learn visual patterns that help it classify a new picture. Early layers isolate basic edges and colors, intermediate layers discern ear geometry or whisker lines, and subsequent layers assemble these into a cohesive classification.</p>
                        </section>

                        <!-- Key takeaways -->
                        <section class="note-section" id="takeaways">
                            <h2 class="note-section__title">
                                Key takeaways
                            </h2>

                            <ul class="note-takeaways">
                                <li class="note-takeaway">
                                    <img src="Icons/main-chat/div2/keys.svg" alt="">
                                    <span><strong>Learns through repetition:</strong> Neural networks do not require manual coding of every visual feature; they adjust weights automatically through exposure to training sets.</span>
                                </li>
                                <li class="note-takeaway">
                                    <img src="Icons/main-chat/div2/keys.svg" alt="">
                                    <span><strong>Layered abstraction:</strong> Hierarchical processing lets modern deep networks build complex understandings out of simple mathematical primitives.</span>
                                </li>
                                <li class="note-takeaway">
                                    <img src="Icons/main-chat/div2/keys.svg" alt="">
                                    <span><strong>Continuous optimization:</strong> Discrepancies between predictions and targets drive backpropagation to steadily minimize loss values.</span>
                                </li>
                            </ul>
                        </section>

                        <!-- Bottom buttons -->
                        <div class="note-foot">
                            <a class="note-back" href="notes.php">
                                <img src="icons/login-sign%20up/arrow.svg" alt="">
                                Back to Notes
                            </a>
                            <a class="nd-btn nd-btn--primary nd-btn--lg" href="quiz.php">
                                <img src="Icons/main-chat/div3/create.svg" alt="">
                                Create quiz from this note
                            </a>
                        </div>

                    </article>

                    <!-- Right column -->
                    <aside class="note-side">
                        <nav class="side-card toc" aria-label="Table of contents">
                            <h2 class="toc__title">
                                <img src="Icons/actual-note/table.svg" alt="">
                                Table of Contents
                            </h2>
                            <ul class="toc__list">
                                <li><a href="#overview">Overview</a></li>
                                <li><a href="#basic-idea">The basic idea</a></li>
                                <li><a href="#how-it-works">How it works</a></li>
                                <li><a href="#example">A simple example</a></li>
                                <li><a href="#takeaways">Key takeaways</a></li>
                            </ul>
                        </nav>

                        <dl class="side-card facts">
                            <div class="facts__row"><dt>Word count:</dt><dd>348 words</dd></div>
                            <div class="facts__row"><dt>Difficulty:</dt><dd>Beginner</dd></div>
                            <div class="facts__row"><dt>Source:</dt><dd>Neural Networks 101</dd></div>
                        </dl>
                    </aside>

                </div>
            </main>
        </div>
    </div>
</body>
</html>