<?php

require_once __DIR__ . '/session.php';
require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../login.php');
    exit;
}

$submittedToken = $_POST['csrf_token'] ?? '';

if (
    !is_string($submittedToken) ||
    !hash_equals($_SESSION['csrf_token'], $submittedToken)
) {
    $_SESSION['auth_error'] = 'Invalid request. Please try again.';
    header('Location: ../login.php');
    exit;
}

$email = strtolower(trim($_POST['email'] ?? ''));
$password = $_POST['password'] ?? '';

if (!is_string($password) || strlen($password) > 72) {
    $_SESSION['auth_error'] = 'Incorrect email or password.';
    header('Location: ../login.php');
    exit;
}

if ($email === '' || $password === '') {
    $_SESSION['auth_error'] = 'Please enter your email and password.';
    header('Location: ../login.php');
    exit;
}

$stmt = $conn->prepare(
    "SELECT id, name, email, password FROM users WHERE email = ?"
);

$stmt->bind_param("s", $email);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

$stmt->close();
$conn->close();

if (!$user || !password_verify($password, $user['password'])) {
    $_SESSION['auth_error'] = 'Incorrect email or password.';
    header('Location: ../login.php');
    exit;
}

session_regenerate_id(true);

$_SESSION['user_id'] = $user['id'];
$_SESSION['user_name'] = $user['name'];
$_SESSION['user_email'] = $user['email'];

$_SESSION['csrf_token'] = bin2hex(random_bytes(32));

header('Location: ../chat.php');
exit;
