<?php
session_start();

// Preserve lockout state before destroying session
$login_attempts = $_SESSION['login_attempts'] ?? 0;
$lock_until = $_SESSION['lock_until'] ?? 0;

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

// Clear session data and regenerate ID (preserves lockout state)
$_SESSION = [];
if ($login_attempts > 0 || $lock_until > 0) {
    $_SESSION['login_attempts'] = $login_attempts;
    $_SESSION['lock_until'] = $lock_until;
}
session_regenerate_id(true);

header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');
header('Location: ../pages/login.php');
exit();
