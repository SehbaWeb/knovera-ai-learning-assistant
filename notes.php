<?php

require_once __DIR__ . '/includes/auth-check.php';
require_once __DIR__ . '/php/db.php';


$userId = (int) $_SESSION['user_id'];

$stmt = $conn->prepare(
    'SELECT id, title, tag, summary, content, created_at
     FROM learning_notes
     WHERE user_id = ?
     ORDER BY created_at DESC
     LIMIT 100'
);

$stmt->bind_param('i', $userId);
$stmt->execute();

$notesResult = $stmt->get_result();
$notes = [];

while ($row = $notesResult->fetch_assoc()) {
    $notes[] = $row;
}

$stmt->close();

$totalNotes = count($notes);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta
        name="csrf-token"
        content="<?= htmlspecialchars(
                        $_SESSION['csrf_token'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>">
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
                            <p class="stat__value" id="totalNotesCount"><?= $totalNotes ?></p>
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
                        <input
                            type="search"
                            id="notesSearch"
                            placeholder="Search your notes…"
                            aria-label="Search your notes">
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

                    <?php if (empty($notes)): ?>

                        <p>You have not saved any notes yet.</p>

                    <?php else: ?>

                        <?php foreach ($notes as $note): ?>

                            <article
                                class="note-card"
                                data-search="<?= htmlspecialchars(
                                                    $note['title'] . ' ' . $note['tag'] . ' ' . $note['summary'],
                                                    ENT_QUOTES,
                                                    'UTF-8'
                                                ) ?>">

                                <div class="note-card__body">
                                    <div class="note-card__top">

                                        <span class="tag">
                                            Saved note
                                        </span>

                                        <details class="note-dropdown">

                                            <summary
                                                class="note-dropdown__trigger"
                                                aria-label="Note options"
                                                title="Note options">
                                                <span aria-hidden="true">•••</span>
                                            </summary>

                                            <div class="note-dropdown__menu">

                                                <button
                                                    type="button"
                                                    class="note-dropdown__delete"
                                                    data-action="delete-note"
                                                    data-note-id="<?= (int) $note['id'] ?>">
                                                    <span>Delete</span>
                                                </button>

                                            </div>

                                        </details>
                                    </div>

                                    <h3 class="note-card__title">
                                        <?= htmlspecialchars(
                                            $note['title'],
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>
                                    </h3>

                                    <?php
                                    $noteContent = json_decode($note['content'], true);

                                    $noteText = (
                                        is_array($noteContent) &&
                                        isset($noteContent['text']) &&
                                        is_string($noteContent['text'])
                                    )
                                        ? $noteContent['text']
                                        : '';

                                    $lines = preg_split('/\R/', trim($noteText));

                                    $paragraphLines = [];
                                    $started = false;

                                    foreach ($lines as $line) {
                                        $line = trim($line);

                                        // Skip empty lines before the paragraph.
                                        if ($line === '') {
                                            if ($started) {
                                                break;
                                            }

                                            continue;
                                        }

                                        // Skip Markdown headings.
                                        if (
                                            preg_match('/^#{1,6}\s+/', $line) ||
                                            preg_match('/^([-*_])\1{2,}\s*$/', $line)
                                        ) {
                                            if ($started) {
                                                break;
                                            }

                                            continue;
                                        }

                                        // Skip a heading written entirely in bold.
                                        if (preg_match('/^\*\*[^*]+\*\*:?\s*$/', $line)) {
                                            if ($started) {
                                                break;
                                            }

                                            continue;
                                        }

                                        $started = true;
                                        $paragraphLines[] = $line;
                                    }

                                    // Join wrapped lines into one paragraph.
                                    $preview = implode(' ', $paragraphLines);

                                    // Display link text without its URL.
                                    $preview = preg_replace('/\[([^\]]+)\]\([^)]+\)/', '$1', $preview);

                                    // Remove HTML tags.
                                    $preview = strip_tags($preview);

                                    // Remove Markdown formatting symbols.
                                    $preview = str_replace(
                                        ['**', '__', '~~', '`'],
                                        '',
                                        $preview
                                    );

                                    $preview = preg_replace('/(?<!\w)[*_]|[*_](?!\w)/u', '', $preview);

                                    // Remove unnecessary spaces.
                                    $preview = preg_replace('/\s+/u', ' ', $preview);

                                    $preview = trim($preview);

                                    // Limit the preview to 180 characters.
                                    $preview = mb_substr($preview, 0, 180, 'UTF-8');
                                    ?>

                                    <p class="note-card__text">
                                        <?= htmlspecialchars($preview, ENT_QUOTES, 'UTF-8') ?>
                                    </p>

                                    <div class="note-card__footer">

                                        <span class="note-card__date">
                                            <img src="Icons/saved-notes/div2/when-save.svg" alt="">
                                            Saved on
                                            <?= htmlspecialchars(
                                                date('M j, Y', strtotime($note['created_at'])),
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>
                                        </span>

                                        <a class="note-card__open"
                                            href="note-detail.php?id=<?= (int) $note['id'] ?>">
                                            Open note

                                        </a>
                                    </div>

                                </div>

                            </article>

                        <?php endforeach; ?>

                    <?php endif; ?>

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

    <script src="js/notes.js"></script>

</body>

</html>