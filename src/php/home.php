<?php
ob_start(function ($buffer) {
    // Only collapse multiple spaces outside attributes
    return preg_replace_callback(
        '/class="[^"]*"(*SKIP)(*F)|\s{2,}/',
        function ($m) {
            return ' ';
        },
        $buffer
    );
});
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link rel="icon" href="../images/logo/logo.png">

    <!-- Tailwindcss -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- CSS -->
    <link rel="stylesheet" href="../css/register.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../css/media.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../css/login.css?v=<?php echo time(); ?>">

    <title>Login Form</title>
</head>

<body class="insert-0 bg-[url(../images/bg/bcg.png)] bg-no-repeat bg-top bg-cover -z-10">
    <div class="absolute inset-0 bg-white/20 -z-10"></div>

    <!-- Navbar -->
    <div class="relative flex flex-col sm:flex-row sm:justify-between sm:items-center bg-gray-300 z-10 p-4 sm:p-3 gap:10">
        <nav class="name flex flex-col sm:flex-row sm:items-center ml-4 sm:ml-6 md:ml-4 w-full">
            <!-- <img src="../images/logo.png" class="w-16 h-auto mb-2 sm:mb-0" alt="logo.png"> -->
            <h2 class="logo-name ml-0 sm:ml-4 font-extrabold text-xl sm:text-2xl text-red-950">Prem Fitness Gym</h2>
            <div class="flex mt-2 sm:mt-0 flex flex-col sm:flex-row gap-5 sm:gap-6 md:mr-7 sm:mr-7 sm:ml-auto">
                <a href="#"
                    class="flex bg-red-950 px-8 py-2 rounded-lg text-center border border-red-950 hover:bg-red-900 hover:border border-red-200 focus:ring-2 focus: ring-red-950 transition duration-300">
                    HOME
                </a>
                <a href="../php/logout.php"
                    class="flex bg-red-950 px-6 py-2 rounded-lg text-center border border-red-950 hover:bg-red-900 hover:border border-red-200 transition focus:ring-2 focus: ring-red-950 duration-300">
                    LOGOUT
                </a>
            </div>
        </nav>

    </div>

    
              

    <!-- Footer -->
    <!-- <div class="policy fixed bottom-11 left-0 w-full flex justify-center p-4 text-sm">
        <div class="condition flex sm:flex-row flex-col gap-1">
            <span><a href="#" class="">Policy</a> |</span>
            <span><a href="#" class="">Terms and Conditions</a> |</span>
            <span><a href="#" class="">Contact Us</a></span>
        </div>
    </div> -->

    <footer>
        <div class="footer fixed bottom-0 left-0 w-full flex flex-col sm:flex-row justify-center sm:justify-between items-center bg-red-950 z-10 p-4">
            <p class="text-sm text-center text-white w-full">&copy; 2025 Prem Fitness Gym. All Right Reserved.</p>
        </div>
    </footer>
</body>