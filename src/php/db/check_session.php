<?php
header('Content-Type: application/json');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    echo json_encode([
        'status' => 'unauthorized',
        'message' => 'Session expired or invalid'
    ]);
} else {
    echo json_encode([
        'status' => 'authorized',
        'username' => $_SESSION['username']
    ]);
}
?>