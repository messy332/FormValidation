<?php
// Start session for change password flow
session_start();

// Check if user is already fully logged in (has username session)
if (isset($_SESSION['username'])) {
    // User is already logged in, redirect to home page
    header("Location: ../pages/home.php");
    exit;
}

// Check if user came from forgot password flow (must have user_id but not username)
if (!isset($_SESSION['user_id'])) {
    // No user_id means they didn't complete forgot password verification
    header("Location: ../pages/forgot_pass.php");
    exit;
}

// Prevent caching
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="../../images/logo/logo.png">
    <title>Change Password</title>

    <!-- Tailwindcss -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- change_pass.js -->
    <script src="../../js/change_pass.js?v=w<?php echo time(); ?>" defer></script>

    <!-- CSS -->
    <link rel="stylesheet" href="../../css/media.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../../css/login.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../../css/index.css?v=<?php echo time(); ?>">
</head>

<body class="inset-0 bg-[url('../../images/bg/bcg.png')] bg-no-repeat bg-top bg-cover overflow-x-hidden">
    <div class="absolute inset-0 bg-white/30 -z-10"></div>
    <div id="login-wrapper" class="min-h-screen flex flex-col">

        <!-- Navbar -->
        <div class="z-40">
            <?php require_once __DIR__ . '/../components/navbar/nav_register.php' ?>
        </div>

        <div class="flex items-center justify-center flex-1 p-6">
            <!-- Left Side: Form -->
            <div class="mx-auto bg-gray-100 shadow-lg border-red-950 border-2 py-6 px-5 sm:py-10 sm:px-5 rounded-lg sm:w-[380px] lg:w-[450px] min-h-[360px] lg:min-h-[400px]">
                <?php require_once __DIR__ . '/../components/form/form_change_pass.php' ?>
            </div>
        </div>

        <!-- footer -->
        <?php require_once __DIR__ . '/../components/footer/footer.php' ?>
    </div>

    <!-- Back Navigation Prevention Script -->
    <script>
        // Prevent back navigation during password change flow
        (function() {
            // Clear browser history and prevent back navigation
            history.replaceState(null, '', window.location.href);
            
            // Push multiple states to prevent back navigation
            for (let i = 0; i < 10; i++) {
                history.pushState(null, '', window.location.href);
            }
            
            // Handle popstate events (back/forward button clicks)
            window.addEventListener('popstate', function(event) {
                // Prevent going back by pushing current state again
                history.pushState(null, '', window.location.href);
            });
            
            // Prevent keyboard shortcuts for navigation
            document.addEventListener('keydown', function(event) {
                // Prevent Alt+Left Arrow (back)
                if (event.altKey && event.keyCode === 37) {
                    event.preventDefault();
                    event.stopPropagation();
                    return false;
                }
                // Prevent Alt+Right Arrow (forward)
                if (event.altKey && event.keyCode === 39) {
                    event.preventDefault();
                    event.stopPropagation();
                    return false;
                }
                // Prevent Backspace key navigation (when not in input fields)
                if (event.keyCode === 8 && !['INPUT', 'TEXTAREA'].includes(event.target.tagName)) {
                    event.preventDefault();
                    event.stopPropagation();
                    return false;
                }
            });
            
            // Handle page show events (back/forward navigation or page cache restore)
            window.addEventListener('pageshow', function(event) {
                if (event.persisted || (window.performance && window.performance.navigation.type === 2)) {
                    // Page was loaded from cache or via back/forward button
                    // Redirect to current page to refresh session check
                    window.location.replace(window.location.href);
                }
            });
        })();
    </script>
</body>

</html>