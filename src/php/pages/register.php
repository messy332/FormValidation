<?php
session_start(); // php handle session before running the html file

if (isset($_SESSION['username'])) { // Check if user is already logged in
    header("Location: ../pages/home.php"); // if logged in, redirect to home page
    exit;
}

if (isset($_SESSION['lock_until']) && time() < (int)$_SESSION['lock_until']) { // If a lockout is active,avoid navigation back
    header('Location: ../pages/login.php'); // redirect 
    exit;
}

// Prevents the browser from storing data or pages from previous users.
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
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate"> <!-- Prevent caching and back navigation -->
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <link rel="icon" href="../../images/logo/logo.png">

    <!-- Local Tailwind CSS -->
    <link rel="stylesheet" href="../../css/dist/main.css?v=<?php echo time(); ?>">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../../css/index.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../../css/register.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../../css/media.css?v=<?php echo time(); ?>">
    <!-- Box Icon External Link -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@latest/css/boxicons.min.css">
    <title>Registration Form</title>
</head>

<body class="-z-10" style="background-image: url('../../images/bg/bcg.png'); background-repeat: no-repeat; background-position: top; background-size: cover;">
    <div id="lock-overlay" class="hidden fixed inset-0 z-50 cursor-not-allowed" aria-hidden="true"></div>
    <div class="relative min-h-screen">
        <div class="fixed inset-0 bg-white/30 z-0 w-full h-full pointer-events-none"></div>
        <div class="relative z-10 md:pb-10">
            <!-- Navbar -->
            <?php require_once __DIR__ . '/../components/navbar/nav_register.php' ?>
            <!-- Registration Form -->
            <div class="mt-[100px]">
                <div class="box-shadow flex justify-center bg-gray-200 rounded-lg border-2 border-red-950 p-2 w-full max-w-5xl max-h-15 mt-[3px] mx-auto">
                    <?php require_once __DIR__ . '/../components/form/form_register.php' ?>
                </div>
            </div>

            <footer>
                <!-- Footer -->
                <?php require_once __DIR__ . '/../components/footer/footer.php' ?>
            </footer>
        </div>

    </div>
    <!-- JavaScript External link -->
    <script src='../../js/validation/validation.js?v=<?php echo time(); ?>'></script>
    <script src='../../js/register.js?v=<?php echo time(); ?>'></script>
</body>
</html>