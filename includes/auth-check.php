<?php

require_once __DIR__ . '/../php/session.php';

if (empty($_SESSION['user_id'])) {

    $_SESSION['auth_error'] = 'Please log in to access this page.';

    header('Location: /Ai-assistant/login.php');
    exit;
}
