<?php
// 'required con_reg.php';
try {
    require_once('con_log.php');
} catch (Exception $e) {
    die('Connection Failed!' . $e->getMessage());
    exit();
}

// Capture the output remove spaces, tabs, line breaks before displaying on the browser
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
                <a href="../php/register.php"
                    class="flex bg-red-950 px-6 py-2 rounded-lg text-center border border-red-950 hover:bg-red-900 hover:border border-red-200 transition focus:ring-2 focus: ring-red-950 duration-300">
                    REGISTER
                </a>
            </div>
        </nav>
    </div>

    <div class="tagline-text grid grid-cols-1 sm:grid-cols-2 gap-5 p-6">
        <!-- Left Side: Tagline -->
        <div class="px-6 sm:px-10 ml-[50px] mt-5 sm:mt-10 py-10 sm:py-20 tagline text-4xl sm:text-6xl lg:text-7xl font-bold">
            <p class="text-gray-200 leading-[90px]">
                Track Your <br>
                Progress <br>
                Transform Your <br>
                Fitness
            </p>
        </div>

        <!-- Right Side: Form -->
        <div class="form-padding mx-auto mt-[100px] box-shadow bg-gray-100 shadow-lg border-red-950 border-2 box-shadow sm:p-10 rounded-lg shadow-md sm:w-[300px] lg:w-[320px] sm:h-[400px] lg:h-[400px] h-auto">
            <form action="" class="flex flex-col gap-4 items-center px-1 py-1">
                <div class="">
                    <p class="lg:text-2xl sm:text-xl mb-1 font-bold text-red-950 ">Login <span class="text-red-900">Form</span></p>
                </div>

                <div>
                    <label for="username" class="text-sm block text-red-950 mb-1">Username*</label>
                    <input type="text" id="username"
                        class="w-full px-3 py-1 border-2 shadow-xl -mt-1 border-red-950 rounded-lg focus:outline-none focus:ring-1 focus:shadow-lg focus:ring-red-950" />
                </div>

                <div>
                    <label for="password" class="text-sm  block text-red-950  mb-1">Password*</label>

                    <button type="button" id="togglePassword" class="toggle-button sm:ml-[100px] lg:ml-[170px] md:ml-[150px] text-red-950 text-sm">Show</button>

                    <input type="password" id="password"
                        class="w-full px-3 py-1 border shadow-xl rounded-lg -mt-1 border-2 border-red-950 focus:outline-none focus:ring-1 focus:shadow-lg focus:ring-red-950" />
                </div>

                <button type="submit"
                    class="w-1/2 sm:w-full bg-red-900 text-white mt-3 py-2 rounded-lg hover:bg-red-950 focus:ring-2 focus:ring-red-900 transition">
                    Login
                </button>


                <div class="">
                    <div class="text-xs font-medium">
                        <p>New to Prem Fitness Gym? <span class="text-red-950 font-bold hover:text-red-900"><a href="register.php">Sign Up</a></span></p>
                        <div class="ml-12">
                            <p class="items-center">Forget Password ?</p>
                        </div>
                    </div>
                </div>

            </form>
        </div>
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
<!-- Java Script Path -->
<script src="../js/showpass.js"></script>

</html>