<?php
/**
 * Returns the current login state as JSON.
 * Used by index.html (a static file) to render the header exactly the
 * way index.php used to render it server-side with PHP + $_SESSION.
 */
require_once 'config.php';

header('Content-Type: application/json');

if (isset($_SESSION['user_id'])) {
    $fullName  = $_SESSION['user_name'] ?? '';
    $firstName = trim(explode(' ', $fullName)[0] ?? '');
    if ($firstName === '') {
        $firstName = 'User';
    }
    $firstName = ucfirst(strtolower($firstName));

    echo json_encode([
        'loggedIn' => true,
        'name'     => $firstName,
    ]);
} else {
    echo json_encode([
        'loggedIn' => false,
    ]);
}
