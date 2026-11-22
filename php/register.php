<?php

require_once __DIR__ . '/session.php';
require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../signup.php');
    exit;
}

$submittedToken = $_POST['csrf_token'] ?? '';

if (
    !is_string($submittedToken) ||
    !hash_equals($_SESSION['csrf_token'], $submittedToken)
) {
    $_SESSION['auth_error'] = 'Invalid request. Please try again.';
    header('Location: ../signup.php');
    exit;
}

$name = trim($_POST['name'] ?? '');
$email = strtolower(trim($_POST['email'] ?? ''));
$password = $_POST['password'] ?? '';
$confirmPassword = $_POST['confirm_password'] ?? '';
$terms = isset($_POST['terms']);

if ($name === '' || $email === '' || $password === '' || $confirmPassword === '') {
    $_SESSION['auth_error'] = 'Please fill in all required fields.';
    header('Location: ../signup.php');
    exit;
}

if (strlen($name) > 100) {
    $_SESSION['auth_error'] = 'Your name must not exceed 100 characters.';
    header('Location: ../signup.php');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['auth_error'] = 'Please enter a valid email address.';
    header('Location: ../signup.php');
    exit;
}

if (strlen($password) < 8 || strlen($password) > 72) {
    $_SESSION['auth_error'] = 'Password must contain between 8 and 72 characters.';
    header('Location: ../signup.php');
    exit;
}

if ($password !== $confirmPassword) {
    $_SESSION['auth_error'] = 'Passwords do not match.';
    header('Location: ../signup.php');
    exit;
}

if (!$terms) {
    $_SESSION['auth_error'] = 'Please agree to the Terms of Service and Privacy Policy.';
    header('Location: ../signup.php');
    exit;
}

$checkEmail = $conn->prepare(
    "SELECT id FROM users WHERE email = ?"
);

$checkEmail->bind_param("s", $email);
$checkEmail->execute();
$checkEmail->store_result();

if ($checkEmail->num_rows > 0) {
    $checkEmail->close();

    $_SESSION['auth_error'] = 'This email is already registered. Please log in.';
    header('Location: ../signup.php');
    exit;
}

$checkEmail->close();

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare(
    "INSERT INTO users (name, email, password) VALUES (?, ?, ?)"
);

$stmt->bind_param("sss", $name, $email, $hashedPassword);

if ($stmt->execute()) {

    $_SESSION['auth_success'] = 'Your account has been created. You can now log in.';

    $stmt->close();
    $conn->close();

    header('Location: ../login.php');
    exit;
} else {

    $stmt->close();
    $conn->close();

    $_SESSION['auth_error'] = 'Registration failed. Please try again.';
    header('Location: ../signup.php');
    exit;
}
