<?php
ob_start(function ($buffer) {
    // Remove tabs, newlines, multiple spaces
    $buffer = preg_replace('/\s+/', ' ', $buffer);
    return $buffer;
});
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="../js/tailwind.config.js"></script>
    <link rel="icon" href="../images/logo.png">
    <link rel="stylesheet" href="../css/index.css?v=<?php echo time(); ?>">
    <title>Registration Form</title>
</head>

<body class="insert-0 bg-[url(../images/bcg.png)] bg-no-repeat bg-top bg-cover -z-10">
    <div class="absolute inset-0 bg-black/50 -z-10"></div>

    <!-- Navbar -->
    <div class="relative flex flex-col sm:flex-row sm:justify-between sm:items-center bg-neutral-100 z-10 p-4 sm:p-1">
        <nav class="name flex flex-col sm:flex-row sm:items-center ml-4 sm:ml-6 md:ml-4 w-full">
            <img src="../images/logo.png" class="w-16 h-auto mb-2 sm:mb-0" alt="logo.png">
            <h2 class="logo-name ml-0 sm:ml-4 font-extrabold text-xl sm:text-2xl text-red-950">Prem Fitness Gym</h2>
            <div class="mt-2 sm:mt-0 flex flex-col sm:flex-row gap-4 sm:gap-6 md:mr-6 sm:mr-7 sm:ml-auto">
                <a href="#"
                    class="bg-red-900 px-6 py-2 rounded-sm  text-center outline outline-red-950 hover:bg-red-950 hover:rounded-lg">
                    HOME
                </a>
                <a href="../php/login.php"
                    class="bg-red-900 px-6 py-2 rounded-sm text-center outline outline-red-950 hover:bg-red-950 hover:rounded-lg">
                    LOGIN
                </a>
            </div>
        </nav>
    </div>

    <div class="bg-white/50">
        <!-- Form -->
        <form action="" class="">
            <div class="w-full condition flex flex-col grid-col items-center text-red-950 z-10">
                <h2 class="reg-text-shadow text-2xl font-bold">Registration Form</h2>
                <p class="reg-text-shadow-tag text-sm">Enter your details to move next</p>
            </div>
            <div class="">
                <div>
                    <label for=""></label>
                    <input type="text">
                </div>
                <div>
                    <label for=""></label>
                    <input type="text">
                </div>
                <div>
                    <label for=""></label>
                    <input type="text">
                </div>
                <div>
                    <label for=""></label>
                    <input type="text">
                </div>
            </div>

            <div>
                <div></div>
                <div></div>
                <div></div>
                <div></div>
            </div>
            <div>
                <div></div>
                <div></div>
                <div></div>
            </div>
            <div>
                <div></div>
                <div></div>
                <div></div>
            </div>
            <div>
                <div></div>
                <div></div>
                <div></div>
                <div></div>
            </div>
        </form>
    </div>

    <!-- Footer -->
    <footer>
        <div class="footer fixed bottom-9 left-0 w-full flex justify-center p-4 text-sm">
            <div class="condition flex sm:flex-row flex-col gap-1">
                <span><a href="#" class="">Policy</a> |</span>
                <span><a href="#" class="">Terms and Conditions</a> |</span>
                <span><a href="#" class="">Contact Us</a></span>
            </div>
        </div>

        <div class="footer fixed bottom-0 left-0 w-full flex flex-col sm:flex-row justify-center sm:justify-between items-center bg-neutral-100 z-10 p-3">
            <p class="text-sm text-center w-full">&copy; 2025 Prem Fitness Gym. All Right Reserved.</p>
        </div>
    </footer>
</body>