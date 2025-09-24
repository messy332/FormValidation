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

// Clear browser cache headers
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

// Output JavaScript to clear history and prevent back navigation before redirect
?>
<!DOCTYPE html>
<html>
<head>
    <title>Logging out...</title>
</head>
<body>
    <script>
        // Clear browser history and prevent back navigation
        function clearHistoryAndRedirect() {
            // Clear session storage
            sessionStorage.clear();
            
            // Clear local storage (optional)
            localStorage.clear();
            
            // Replace current history state
            history.replaceState(null, '', window.location.href);
            
            // Push multiple dummy states to prevent back navigation
            for (let i = 0; i < 10; i++) {
                history.pushState(null, '', window.location.href);
            }
            
            // Redirect to login page
            window.location.replace('../pages/login.php');
        }
        
        // Execute immediately
        clearHistoryAndRedirect();
        
        // Fallback: if JavaScript fails, redirect after 1 second
        setTimeout(function() {
            window.location.replace('../pages/login.php');
        }, 1000);
    </script>
    <noscript>
        <meta http-equiv="refresh" content="0;url=../pages/login.php">
    </noscript>
    <p>Logging out... Please wait.</p>
</body>
</html>
<?php
exit();
?>