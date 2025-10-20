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
</body>

</html>