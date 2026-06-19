<?php
session_start();

// Log the logout before destroying the session
if (isset($_SESSION['user_id']) && isset($_SESSION['username'])) {
    require_once __DIR__ . '/db_connection.php';
    require_once __DIR__ . '/db_activity_log.php';
    logActivity(
        $pdo_conn,
        $_SESSION['user_id'],
        $_SESSION['username'],
        $_SESSION['user_role'] ?? 'user',
        'User Logout',
        'Logged out',
        'logout',
        $_SESSION['username'] . ' logged out'
    );
    $pdo_conn = null;
}

// Completely destroy all session data
session_destroy();

// Redirect back to login
header('Location: ../pages/login.php');
exit();
