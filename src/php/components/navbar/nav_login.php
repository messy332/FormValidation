<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Navigation</title>
</head>
<body>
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
</body>
</html>