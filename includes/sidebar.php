<?php

require_once __DIR__ . '/../php/db.php';

$sidebarUserId = (int) ($_SESSION['user_id'] ?? 0);

$sidebarConversations = [];

$stmt = $conn->prepare(
    'SELECT id, title
     FROM conversations
     WHERE user_id = ?
     ORDER BY updated_at DESC
     LIMIT 5'
);

if ($stmt) {
    $stmt->bind_param('i', $sidebarUserId);
    $stmt->execute();

    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $sidebarConversations[] = $row;
    }

    $stmt->close();
}
?>

<aside class="sidebar">
    <a class="sidebar__brand" href="chat.php">
        <img class="sidebar__logo" src="icons/logo.svg" alt="logo">
        <span class="sidebar__brand-name">Knovera</span>
    </a>

    <a class="btn-new-chat" href="chat.php">
        <img src="Icons/Navbar/plus.svg" alt="">
        New Chat
    </a>

    <nav aria-label="Main menu">
        <ul class="sidebar-menu">
            <li><a class="sidebar-link <?= basename($_SERVER['PHP_SELF']) === 'notes.php' ? 'is-active' : '' ?>" href="notes.php"><img src="Icons/Navbar/saved.svg" alt=""><span>Notes</span></a></li>
            <li><a class="sidebar-link <?= basename($_SERVER['PHP_SELF']) === 'quizzes.php' ? 'is-active' : '' ?>" href="quizzes.php"><img src="Icons/Navbar/quiz.svg" alt=""><span>Quizzes</span></a></li>
            <li><a class="sidebar-link" href="#"><img src="Icons/Navbar/setting.svg" alt=""><span>Settings</span></a></li>
        </ul>
    </nav>

    <div class="sidebar-recent">
        <p class="sidebar-recent__label">Recent</p>

        <ul class="sidebar-menu">
            <?php if (empty($sidebarConversations)): ?>

                <li>
                    <span class="sidebar-link">
                        <span>No recent conversations</span>
                    </span>
                </li>

            <?php else: ?>
                <?php foreach ($sidebarConversations as $conversation): ?>

                    <li>
                        <a
                            class="sidebar-link"
                            href="chat-thread.php?id=<?= (int) $conversation['id'] ?>">
                            <img src="Icons/Navbar/recent.svg" alt="">

                            <span>
                                <?= htmlspecialchars(
                                    $conversation['title'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </span>
                        </a>
                    </li>

                <?php endforeach; ?>
            <?php endif; ?>
        </ul>

    </div>
</aside>