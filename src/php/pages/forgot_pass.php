<?php
// Check if user is already logged in
session_start();
if (isset($_SESSION['username'])) {
    // User is already logged in, redirect to home page
    header("Location: ../pages/home.php");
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
    <title>Forgot Password</title>
    <!-- Local Tailwind CSS -->
    <link rel="stylesheet" href="../../css/dist/main.css?v=<?php echo time(); ?>">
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
            <div class="mx-auto bg-gray-100 shadow-lg border-red-950 border-2 py-6 px-5 sm:py-10 sm:px-5 rounded-lg sm:w-[380px] lg:w-[450px] 
            min-h-[400px] lg:min-h-[480px] mt-[-30px]">
                <?php require_once __DIR__ . '/../components/form/form_forgot_pass.php' ?>
            </div>
        </div>
        <!-- footer -->
        <?php require_once __DIR__ . '/../components/footer/footer.php' ?>
    </div>
    <!-- Java Script Path -->
    <script src="../../js/forgot_pass.js?v=<?php echo time(); ?>"></script>
</body>

</html>