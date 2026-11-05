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
            <li><a class="sidebar-link" href="chat-thread.php" aria-current="page"><img src="Icons/Navbar/recent.svg" alt=""><span>Understanding Neural Networks</span></a></li>
            <li><a class="sidebar-link" href="#"><img src="Icons/Navbar/recent.svg" alt=""><span>Introduction to PHP</span></a></li>
            <li><a class="sidebar-link" href="#"><img src="Icons/Navbar/recent.svg" alt=""><span>How APIs Work</span></a></li>
            <li><a class="sidebar-link" href="#"><img src="Icons/Navbar/recent.svg" alt=""><span>Database Normalization</span></a></li>
            <li><a class="sidebar-link" href="#"><img src="Icons/Navbar/recent.svg" alt=""><span>Machine Learning Basics</span></a></li>
        </ul>
    </div>
</aside>