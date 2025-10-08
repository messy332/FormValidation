<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="../../images/logo/logo.png">
    <title>Forgot Password</title>

    <!-- Tailwindcss -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- CSS -->
    <link rel="stylesheet" href="../../css/media.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../../css/login.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../../css/index.css?v=<?php echo time(); ?>">
</head>

<body class="insert-0 bg-[url(../../images/bg/bcg.png)] bg-no-repeat bg-top bg-cover -z-10 overflow-hidden">
    <div class="absolute inset-0 bg-white/30 -z-10"></div>
    <div id="login-wrapper">

        <!-- Navbar -->
        <div class="z-40">
            <?php require_once __DIR__ . '../../components/navbar/nav_register.php' ?>
        </div>

        <div class="left-text flex align-content-center mt-[-40px] p-6">
            <!-- Left Side: Form -->
            <div class="form-padding mx-auto mt-[100px] box-shadow bg-gray-100 shadow-lg border-red-950 border-2 box-shadow sm:py-10 sm:px-5 rounded-lg shadow-md sm:w-[380px] lg:w-[450px] sm:h-[400px] lg:h-[480px] h-auto">
                <?php require_once __DIR__ . '/../components/form/form_forgot_pass.php' ?>
            </div>
        </div>

        <!-- footer -->
        <?php require_once __DIR__ . '../../components/footer/footer.php' ?>
        <!-- Java Script Path -->
        <script src="../../js/forgot_pass.js?v=<?php echo time(); ?>"></script>
</body>

</html>