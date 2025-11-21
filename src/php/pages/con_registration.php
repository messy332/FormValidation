<?php
// Start session and enforce lockout redirection
session_start();
// Check if user is already logged in
if (isset($_SESSION['username'])) {
    // User is already logged in, redirect to home page
    header("Location: ../pages/home.php");
    exit;
}
// If a lockout is active, force redirect to login
if (isset($_SESSION['lock_until']) && time() < (int)$_SESSION['lock_until']) {
    header('Location: ../pages/login.php');
    exit;
}
// Check if first page data exists in session
if (!isset($_SESSION['registration_data'])) {
    // No first page data, redirect back to registration
    header('Location: register.php');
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
    <link rel="icon" href="../../images/logo/logo.png">
    <!-- Local Tailwind CSS -->
    <link rel="stylesheet" href="../../css/dist/main.css?v=<?php echo time(); ?>">
    <!-- CSS -->
    <link rel="stylesheet" href="../../css/register.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../../css/media.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../../css/index.css?v=<?php echo time(); ?>">
    <!-- Box Icon -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@latest/css/boxicons.min.css">
    <title>Registration Form</title>
</head>

<body class="-z-10" style="background-image: url('../../images/bg/bcg.png'); background-repeat: no-repeat; background-position: top; background-size: cover;">
    <div class="relative min-h-screen">
        <div class="fixed inset-0 bg-white/30 z-0 w-full h-full pointer-events-none"></div>
        <div class="relative z-10 md:pb-10">
            <!-- Navbar -->
            <?php require_once __DIR__ . '/../components/navbar/nav_register.php' ?>
            <!-- Registration Form -->
            <div class="mt-[100px]">
                <div class="box-shadow flex justify-center bg-gray-200 rounded-lg border-2 border-red-950 p-2 w-full max-w-5xl max-h-15 mt-[3px] mx-auto">
                    <?php require_once __DIR__ . '/../components/form/form_con_registration.php' ?>
                </div>
            </div>
            <footer>
                <!-- Footer -->
                <?php require_once __DIR__ . '/../components/footer/footer.php' ?>
            </footer>
        </div>
    </div>
    <!-- JavaScript: global validation helpers first, then page script -->
    <script src='../../js/validation/validation.js?v=<?php echo time(); ?>'></script>
    <script src='../../js/con_register.js?v=<?php echo time(); ?>'></script>
</body>

</html>