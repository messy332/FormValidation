<?php
// Start session and enforce lockout redirection
session_start();

// If a lockout is active, force redirect to login
if (isset($_SESSION['lock_until']) && time() < (int)$_SESSION['lock_until']) {
    header('Location: ../pages/login.php');
    exit;
}

// Prevent caching so users can't navigate back to this page via browser cache
header('Cache-Control: no-cache, no-store, must-revalidate'); // HTTP 1.1
header('Pragma: no-cache'); // HTTP 1.0
header('Expires: 0'); // Proxies
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Prevent caching and back navigation -->
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <!-- Early back button trap: run ASAP to avoid navigating back -->
    <script>
        (function() {
            try {
                history.replaceState(null, '', window.location.href);
                history.pushState(null, '', window.location.href);
                window.addEventListener('popstate', function () {
                    history.pushState(null, '', window.location.href);
                });
            } catch (e) { /* ignore */ }
        })();
    </script>
    <link rel="icon" href="../../images/logo/logo.png">

    <!-- Tailwindcss -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- CSS -->
    <link rel="stylesheet" href="../../css/register.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../../css/media.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../../css/index.css?v=<?php echo time(); ?>">

    <!-- Box Icon -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@latest/css/boxicons.min.css">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">


    <title>Registration Form</title>
</head>

<body class="insert-0 bg-[url(../../images/bg/bcg.png)] bg-no-repeat bg-top bg-cover -z-10 overflow-hidden">
    <div class="absolute inset-0 bg-white/30 -z-10"></div>

    <!-- Navbar -->
    <?php require_once __DIR__ . '/../components/navbar/nav_register.php' ?>

    <!-- Form Path -->
    <div class="box-shadow flex justify-center bg-gray-200 rounded-lg border-2 border-red-950 p-2 w-full max-w-5xl max-h-15 mt-2 mx-auto">
        <?php require_once __DIR__ . '/../components/form/form_register.php' ?>
    </div>

    <footer>
        <!-- Direct actual file path-->
        <?php require_once __DIR__ . '/../components/footer/footer.php' ?>
    </footer>
    <!-- Java Script Path -->
    <script src='../../js/register.js?v=<?php echo time(); ?>'></script>
</body>

</html>