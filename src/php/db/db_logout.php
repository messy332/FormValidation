<?php
session_start();

// Preserve lockout state before clearing user session
$login_attempts = $_SESSION['login_attempts'] ?? 0;
$lock_until = $_SESSION['lock_until'] ?? 0;

// Clear user session but preserve lockout state
unset($_SESSION['user_id']);
unset($_SESSION['username']);

// Restore lockout state if it exists
if ($login_attempts > 0 || $lock_until > 0) {
    $_SESSION['login_attempts'] = $login_attempts;
    $_SESSION['lock_until'] = $lock_until;
}

// Redirecting the page after logout
header('Location: ../pages/login.php');
exit();
?>