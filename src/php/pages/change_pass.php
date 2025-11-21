<?php
// Start session for change password flow
session_start();
// Check if user is already fully logged in (has username session)
if (isset($_SESSION['username'])) {
    // User is already logged in, redirect to home page
    header("Location: ../pages/home.php");
    exit;
}
// Check if user came from forgot password flow (must have reset_user_id but not username)
if (!isset($_SESSION['reset_user_id']) || !isset($_SESSION['reset_username'])) {
    // No reset_user_id or reset_username means they didn't complete forgot password verification
    header("Location: ../pages/forgot_pass.php");
    exit;
}

// Get user info for display
$display_username = $_SESSION['reset_username'];
$display_id = $_SESSION['reset_user_id'];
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
    <!-- Local Tailwind CSS -->
    <link rel="stylesheet" href="../../css/dist/main.css?v=<?php echo time(); ?>">
    <!-- JavaScript files -->
    <script src="../../js/change_pass.js?v=<?php echo time(); ?>" defer></script>
    <!-- CSS -->
    <link rel="stylesheet" href="../../css/media.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../../css/login.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../../css/index.css?v=<?php echo time(); ?>">
</head>

<body class="-z-10" style="background-image: url('../../images/bg/bcg.png'); background-repeat: no-repeat; background-position: top; background-size: cover;">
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
    <script src="../../js/change_pass.js?v=<?php echo time(); ?>"></script>
</body>

</html>