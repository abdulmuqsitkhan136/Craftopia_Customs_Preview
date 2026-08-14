<?php
require_once 'config.php';

header('Content-Type: application/json');

$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$mode  = isset($_POST['mode']) ? trim($_POST['mode']) : '';

if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['valid' => false, 'message' => 'Invalid email format.']);
    exit;
}

// Prepared statement - email column safe se check ho raha hai
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();
$exists = $stmt->num_rows > 0;
$stmt->close();

if ($mode === 'signup') {
    if ($exists) {
        echo json_encode(['valid' => false, 'message' => 'This email is already registered. Try signing in instead.']);
    } else {
        echo json_encode(['valid' => true]);
    }
} elseif ($mode === 'login') {
    if (!$exists) {
        echo json_encode(['valid' => false, 'message' => 'No account found with this email. Please sign up first.']);
    } else {
        echo json_encode(['valid' => true]);
    }
} else {
    echo json_encode(['valid' => false, 'message' => 'Invalid request.']);
}