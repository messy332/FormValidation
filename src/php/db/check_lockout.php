<?php
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 1);
ini_set('session.use_strict_mode', 1);
session_start();
header('Content-Type: application/json');

try {
    // Initialize counters if not set
    if (!isset($_SESSION['login_attempts'])) $_SESSION['login_attempts'] = 0;
    if (!isset($_SESSION['lock_until'])) $_SESSION['lock_until'] = 0;

    $current_time = time();
    $lock_until = $_SESSION['lock_until'];
    $attempts = $_SESSION['login_attempts'];

    // Check if currently locked
    if ($current_time < $lock_until) {
        $remaining = $lock_until - $current_time;
        echo json_encode([
            'status' => 'locked',
            'message' => "Too many attempts. Try again in {$remaining} seconds.",
            'remaining' => $remaining,
            'attempts' => $attempts,
            'show_reset' => ($attempts >= 2)
        ]);
    } else {
        // Not locked, but show reset link if attempts >= 2
        echo json_encode([
            'status' => 'unlocked',
            'message' => 'Login form is available',
            'remaining' => 0,
            'attempts' => $attempts,
            'show_reset' => ($attempts >= 2)
        ]);
    }
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>
