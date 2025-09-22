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
    <link rel="stylesheet" href="../../css/media.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../../css/login.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../../css/index.css?v=<?php echo time(); ?>">
    <!-- Box Icon -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@latest/css/boxicons.min.css">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

    <title>Login Form</title>
</head>

<body class="insert-0 bg-[url(../../images/bg/bcg.png)] bg-no-repeat bg-top bg-cover -z-10 overflow-hidden">
    <div class="absolute inset-0 bg-white/20 -z-10"></div>
    <div id="login-wrapper">
        <!-- Navbar -->
        <div class="z-40">
            <?php require_once '../components/navbar/nav_login.php' ?>
        </div>
        <div class="left-text grid grid-cols-2 sm:grid-cols-2 gap-5 p-6">

            <!-- Left Side: Form -->
            <div class="form-padding mx-auto mt-[100px] box-shadow bg-gray-100 shadow-lg border-red-950 border-2 box-shadow sm:p-10 rounded-lg shadow-md sm:w-[300px] lg:w-[320px] sm:h-[400px] lg:h-[400px] h-auto">
                <?php require_once __DIR__ . '/../components/form/form_login.php' ?>
            </div>
            <!-- Right Side: Form -->
            <!-- <div class="px-6 sm:px-10 ml-[50px] mt-5 sm:mt-10 py-10 sm:py-20 tagline text-4xl sm:text-6xl lg:text-7xl font-bold">
                <p class="text-font text-gray-200 leading-[90px]">
                    Track Your <br>
                    Progress <br>
                    Transform Your <br>
                    Fitness
                </p>
            </div> -->
        </div>
        <div class="flex h-screen object-left-top mt-[-125px] mr-[-25px] relative items-start">
            <img class="w-full h-full object-cover bg-white/20 -z-10"
                id="imgs-border"
                src="../../images/bg/image_right.jpg"
                alt="Background image">
            <div class="absolute inset-6 flex justify-end gap-10 items-end px-4 invert">
                <span>
                    <img class="bg-black/20 rounded-full border-2 border-white-900" id="imgs-left" name="imgs-left" src="../../images/icons/arrow-left-stroke.png" alt="">
                </span>
                <span>
                    <img class="bg-black/20 rounded-full border-2 border-white-900" id="imgs-right" name="imgs-right" src="../../images/icons/arrow-right-stroke.png" alt="">
                </span>
            </div>

            <div class="tagline px-6 sm:px-10 ml-[50px] mt-5 sm:mt-10 py-10 sm:py-20 font-semibold sm:text-6xl lg:text-sm absolute">
                <p class="text-font text-gray-200 mt-[140px] text-lg">
                    <span class="flex text-justify">
                        "Track your progress, monitor your workouts, and see real results. Boost your energy, improve your health, and become your strongest, healthiest self. Start your fitness journey today!"
                    </span>
                    <br>
                    Benefits of Working Out:<br><br>
                    <span class="px-7"><img class="invert absolute w-6 h-6 animate-bounce shadow-lg" src="../../images/icons/arrow-right-stroke.png" alt="">
                        Boosts energy and stamina<br>
                    </span>

                    <span class="px-7"><img class="invert absolute w-6 h-6 animate-bounce shadow-lg" src="../../images/icons/arrow-right-stroke.png" alt="">
                        Improves overall health and immunity<br>
                    </span>

                    <span class="px-7"><img class="invert absolute w-6 h-6 animate-bounce shadow-lg" src="../../images/icons/arrow-right-stroke.png" alt="">
                        Strengthens mind and body<br>
                    </span>

                    <span class="px-7"><img class="invert absolute w-6 h-6 animate-bounce shadow-lg" src="../../images/icons/arrow-right-stroke.png" alt="">
                        Helps achieve your fitness goals<br>
                    </span>

                    <span class="px-7"><img class="invert absolute w-6 h-6 animate-bounce shadow-lg" src="../../images/icons/arrow-right-stroke.png" alt="">
                        Builds confidence and discipline<br>
                    </span>
                </p>
            </div>
        </div>


        <!-- Footer -->
        <?php require_once __DIR__ . '/../components/footer/footer.php' ?>
        <!-- Java Script Path -->
        <script src="../../js/login.js"></script>
        <script src="../../js/index.js"></script>
</body>

</div>

</html>