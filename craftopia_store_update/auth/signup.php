<?php

require_once 'config.php';
require_once 'helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(false, 'Invalid request method.');
}

// ==========================
// Get Form Data
// ==========================

$name     = trim($_POST['name'] ?? '');
$username = trim($_POST['username'] ?? '');
$email    = trim(strtolower($_POST['email'] ?? ''));
$password = $_POST['password'] ?? '';
$confirm  = $_POST['confirm_password'] ?? '';

// ==========================
// Validation
// ==========================

if (
    $name === '' ||
    $username === '' ||
    $email === '' ||
    $password === '' ||
    $confirm === ''
) {
    json_response(false, 'Please fill in all fields.');
}

if (!preg_match('/^[A-Za-z0-9_]{3,20}$/', $username)) {
    json_response(false, 'Username must be 3-20 characters and contain only letters, numbers and underscores.');
}

if (!is_valid_email($email)) {
    json_response(false, 'Please enter a valid email address.');
}

if (!is_strong_password($password)) {
    json_response(false, 'Password must be at least 8 characters and include one letter and one number.');
}

if ($password !== $confirm) {
    json_response(false, 'Passwords do not match.');
}

// ==========================
// Check Email
// ==========================

$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute([$email]);

if ($stmt->fetch()) {
    json_response(false, 'Email already exists.');
}

// ==========================
// Check Username
// ==========================

$stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
$stmt->execute([$username]);

if ($stmt->fetch()) {
    json_response(false, 'Username already exists.');
}

// ==========================
// Create Account
// ==========================

$hashedPassword = password_hash($password, PASSWORD_BCRYPT);

$stmt = $pdo->prepare("
INSERT INTO users
(name, username, email, password)
VALUES
(?, ?, ?, ?)
");

$stmt->execute([
    $name,
    $username,
    $email,
    $hashedPassword
]);

$userId = $pdo->lastInsertId();

// ==========================
// Login Session
// ==========================

$_SESSION['user_id'] = $userId;
$_SESSION['user_name'] = $name;
$_SESSION['username'] = $username;
$_SESSION['user_email'] = $email;

// ==========================
// Response
// ==========================

json_response(
    true,
    'Account created successfully!',
    [
        'id' => $userId,
        'name' => $name,
        'username' => $username,
        'email' => $email
    ]
);