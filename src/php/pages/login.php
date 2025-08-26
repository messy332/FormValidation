<?php require_once '../utils/compress_output.php' ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link rel="icon" href="../../images/logo/logo.png">

    <!-- Tailwindcss -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- CSS -->
    <link rel="stylesheet" href="../../css/register.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../../css/media.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../../css/login.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../../css/index.css?v=<?php echo time(); ?>">

    <!-- Box Icon -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@latest/css/boxicons.min.css">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">

    <title>Login Form</title>
</head>

<body class="insert-0 bg-[url(../../images/bg/bcg.png)] bg-no-repeat bg-top bg-cover -z-10">
    <div class="absolute inset-0 bg-white/20 -z-10"></div>
    <div id="login-wrapper">
        <!-- Navbar -->
        <?php require_once '../components/navbar/nav_login.php' ?>

        <div class="tagline-text grid grid-cols-1 sm:grid-cols-2 gap-5 p-6">
            <!-- Left Side: Tagline -->
            <div class="px-6 sm:px-10 ml-[50px] mt-5 sm:mt-10 py-10 sm:py-20 tagline text-4xl sm:text-6xl lg:text-7xl font-bold">
                <p class="text-font text-gray-200 leading-[90px]">
                    Track Your <br>
                    Progress <br>
                    Transform Your <br>
                    Fitness
                </p>
            </div>

            <!-- Right Side: Form -->
            <div class="form-padding mx-auto mt-[100px] box-shadow bg-gray-100 shadow-lg border-red-950 border-2 box-shadow sm:p-10 rounded-lg shadow-md sm:w-[300px] lg:w-[320px] sm:h-[400px] lg:h-[400px] h-auto">
                <?php require_once '../components/form/form_login.php' ?>
            </div>
        </div>

        <!-- Footer -->
        <?php require_once '../components/footer/footer.php' ?>
</body>
</div>

<!-- Java Script Path -->
<script src="../../js/login.js"></script>
<script src="../../js/index.js"></script>

</html>