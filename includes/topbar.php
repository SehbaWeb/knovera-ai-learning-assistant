<header class="topbar">

    <p class="breadcrumb">
        <?= htmlspecialchars($pageTitle) ?>
    </p>

    <div class="topbar__actions">

        <label class="search">
            <img src="icons/search-bar/search.svg" alt="">
            <input type="search" placeholder="Search notes &amp; chats...">
        </label>

        <button class="icon-btn" type="button" aria-label="Notifications">
            <img src="icons/search-bar/noti.svg" alt="">
        </button>

        <details class="profile-dropdown">

            <summary class="avatar" aria-label="Your profile">
                <img src="icons/search-bar/profile.svg" alt="">
            </summary>

            <div class="profile-dropdown__menu">

                <form action="php/logout.php" method="POST">

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>"
                    >

                    <button type="submit" class="profile-dropdown__logout">
                        <img src="icons/search-bar/logout.svg" alt="">
                        <span>Log Out</span>
                    </button>

                </form>

            </div>

        </details>

    </div>

</header>