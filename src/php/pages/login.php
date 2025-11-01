<?php
// Check if user is already logged in
session_start();
if (isset($_SESSION['username'])) {
    // User is already logged in, redirect to home page
    header("Location: ../pages/home.php");
    exit;
}

// prevent caching so users can't navigate back to this page via browser cache
header('Cache-Control: no-cache, no-store, must-revalidate'); // HTTP 1.1
header('Pragma: no-cache'); // HTTP 1.0
header('Expires: 0'); // proxies
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- prevent caching and back navigation -->
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">

    <!-- logo image -->
    <link rel="icon" href="../../images/logo/logo.png">

    <!-- tailwindcss -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- css -->
    <link rel="stylesheet" href="../../css/media.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../../css/login.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../../css/index.css?v=<?php echo time(); ?>">

    <!-- box icon -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@latest/css/boxicons.min.css">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
    <!-- page title -->
    <title>Login Form</title>
</head>

<body class="insert-0 bg-[url(../../images/bg/bcg.png)] bg-no-repeat bg-top bg-cover -z-10 overflow-hidden">
    <div id="lock-overlay" class="fixed inset-0 z-50 cursor-not-allowed" style="display:none;" aria-hidden="true"></div>
    <div class="absolute inset-0 bg-white/20 -z-10"></div>
    <div id="login-wrapper">

        <!-- navbar path -->
        <div class="z-40">
            <?php require_once '../components/navbar/nav_login.php' ?>
        </div>
        <!-- Left Side: Form -->
        <div class="left-text grid grid-cols-2 sm:grid-cols-2 gap-5 p-6">
            <div class="form-padding mx-auto mt-[100px] box-shadow bg-gray-100 shadow-lg border-red-950 border-2 box-shadow sm:p-10 rounded-lg shadow-md sm:w-[300px] lg:w-[320px] sm:h-[400px] lg:h-[400px] h-auto">
                <?php require_once __DIR__ . '/../components/form/form_login.php' ?>
            </div>

            <!-- right side images -->
            <div class="flex h-screen object-left-top mt-[-125px] mr-[-25px] relative items-start">
                <img class="w-full h-full object-cover bg-white/20 -z-10"
                    id="imgs-border"
                    src="../../images/bg/image_right.jpg"
                    alt="Background image">

                <!-- arrow right and left -->
                <div class="absolute inset-6 flex justify-end gap-10 items-end px-4 invert">
                    <span>
                        <img class="bg-black/20 rounded-full border-2 border-white-900" id="imgs-left" name="imgs-left" src="../../images/icons/arrow-left-stroke.png" alt="">
                    </span>
                    <span>
                        <img class="bg-black/20 rounded-full border-2 border-white-900" id="imgs-right" name="imgs-right" src="../../images/icons/arrow-right-stroke.png" alt="">
                    </span>
                </div>

                <!-- background text -->
                <div class="tagline ml-[190px] py-10 sm:py-20 font-semibold sm:text-6xl lg:text-sm absolute">
                    <p class="text-font text-gray-200 mt-[300px] text-lg">
                        <span id="tagline" name="tagline" class="flex text-justify text-4xl mb-[10px]">
                            Track Your Progress!
                        </span>
                        <span id="benefits">Benefits of Working Out:<br> </span>
                        <span class="px-7" id="image-message"><img class="invert absolute w-6 h-6 animate-bounce shadow-lg" src="../../images/icons/arrow-right-stroke.png" alt="">
                            Helps achieve your fitness goals<br>
                        </span>
                    </p>
                </div>

            </div>
        </div>

        <!-- Footer Path -->
        <?php require_once __DIR__ . '/../components/footer/footer.php' ?>

        <!-- Java Script Path -->
        <script src="../../js/utils.js?v=<?php echo time(); ?>"></script>
        <script src="../../js/login.js?v=<?php echo time(); ?>"></script>
</body>

</div>

</html>