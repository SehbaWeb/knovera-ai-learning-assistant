<?php

require_once __DIR__ . '/includes/auth-check.php';
require_once __DIR__ . '/php/db.php';

$userId = (int) $_SESSION['user_id'];

$noteId = filter_input(
    INPUT_GET,
    'id',
    FILTER_VALIDATE_INT
);

if (!$noteId || $noteId < 1) {
    http_response_code(404);
    exit('Note not found.');
}

$stmt = $conn->prepare(
    'SELECT id, title, tag, summary, content, created_at
     FROM learning_notes
     WHERE id = ? AND user_id = ?
     LIMIT 1'
);

$stmt->bind_param('ii', $noteId, $userId);
$stmt->execute();

$note = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$note) {
    http_response_code(404);
    exit('Note not found.');
}

$noteContent = json_decode($note['content'], true);

if (
    !is_array($noteContent) ||
    ($noteContent['format'] ?? '') !== 'plain-text-v1' ||
    !isset($noteContent['text']) ||
    !is_string($noteContent['text'])
) {
    $noteText = 'This note has an unsupported content format.';
} else {
    $noteText = (string) $noteContent['text'];
}

$noteTitle = $note['title'];

$noteDate = date(
    'F j, Y',
    strtotime($note['created_at'])
);

$noteWordCount = str_word_count(strip_tags($noteText));

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        <?= htmlspecialchars($noteTitle, ENT_QUOTES, 'UTF-8') ?> | Knovera
    </title>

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

                <!-- Header row -->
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

                        <button class="nd-btn nd-btn--light nd-btn--icon"
                            type="button"
                            aria-label="Copy note">
                            <img src="Icons/main-chat/div1/copy.svg" alt="">
                        </button>

                        <a class="nd-btn nd-btn--primary" href="quiz.php">
                            <img src="Icons/main-chat/div3/create.svg" alt="">
                            Create quiz
                        </a>

                    </div>
                </div>

                <!-- Note and right column -->
                <div class="note-layout">

                    <article class="note-sheet">

                        <!-- Note header -->
                        <header class="note-head">

                            <div class="note-tags">
                                <span class="pill pill--saved">
                                    Saved note
                                </span>
                            </div>

                            <div class="note-meta">

                                <span class="note-meta__item">
                                    <img src="Icons/saved-notes/div2/when-save.svg" alt="">
                                    Saved on <?= htmlspecialchars($noteDate, ENT_QUOTES, 'UTF-8') ?>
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

                        <!-- Actual saved note -->
                        <section class="note-section">

                            <div class="note-content" id="noteContent"></div>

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

                            <ul class="toc__list" id="noteToc"></ul>

                        </nav>

                        <dl class="side-card facts">

                            <div class="facts__row">
                                <dt>Word count:</dt>
                                <dd><?= number_format($noteWordCount) ?> words</dd>
                            </div>

                            <div class="facts__row">
                                <dt>Difficulty:</dt>
                                <dd>Beginner</dd>
                            </div>

                            <div class="facts__row">
                                <dt>Source:</dt>
                                <dd>Neural Networks 101</dd>
                            </div>

                        </dl>

                    </aside>

                </div>
            </main>
        </div>
    </div>

    <script src="js/vendor/marked.umd.min.js"></script>
    <script src="js/vendor/purify.min.js"></script>
    <script src="js/answer-renderer.js"></script>

    <script>
        const noteContent = document.getElementById('noteContent');
        const noteToc = document.getElementById('noteToc');

        const noteMarkdown = <?= json_encode(
                                    $noteText,
                                    JSON_HEX_TAG |
                                        JSON_HEX_APOS |
                                        JSON_HEX_AMP |
                                        JSON_HEX_QUOT
                                ) ?>;

        if (
            noteContent &&
            typeof window.renderKnoveraAnswer === 'function'
        ) {
            window.renderKnoveraAnswer(noteMarkdown, noteContent);
        } else if (noteContent) {
            noteContent.textContent = noteMarkdown;
        }

        // Generate the Table of Contents from actual note headings.
        if (noteContent && noteToc) {

            const headings = noteContent.querySelectorAll(
                'h2'
            );

            const usedIds = new Set();

            headings.forEach((heading) => {

                const headingText = heading.textContent.trim();

                if (!headingText) {
                    return;
                }

                // Create an ID from the heading text.
                const slug = headingText
                    .toLowerCase()
                    .replace(/[^\w\s-]/g, '')
                    .trim()
                    .replace(/\s+/g, '-');

                const baseId = 'note-heading-' + (slug || 'section');

                let headingId = baseId;
                let counter = 2;

                // Avoid duplicate heading IDs.
                while (usedIds.has(headingId)) {
                    headingId = baseId + '-' + counter;
                    counter++;
                }

                usedIds.add(headingId);
                heading.id = headingId;

                // Create the Table of Contents link.
                const listItem = document.createElement('li');
                const link = document.createElement('a');

                link.href = '#' + headingId;
                link.textContent = headingText;

                listItem.appendChild(link);
                noteToc.appendChild(listItem);

            });

            // Show a message if the note has no headings.
            if (headings.length === 0) {
                const listItem = document.createElement('li');
                listItem.textContent = 'No headings found.';
                noteToc.appendChild(listItem);
            }
        }
    </script>

</body>

</html>