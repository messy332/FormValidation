<?php
session_start();

// Preserve lockout state before clearing user session
$login_attempts = $_SESSION['login_attempts'] ?? 0;
$lock_until = $_SESSION['lock_until'] ?? 0;

// Clear user session but preserve lockout state
$_SESSION = [];

// Restore lockout state if it exists
if ($login_attempts > 0 || $lock_until > 0) {
    $_SESSION['login_attempts'] = $login_attempts;
    $_SESSION['lock_until'] = $lock_until;
}

// Regenerate session ID to prevent fixation and invalidate old session
session_regenerate_id(true);

// Clear browser cache headers
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

// Redirect to login page; JS will handle history/back prevention globally
header('Location: ../pages/login.php');
exit();
?>