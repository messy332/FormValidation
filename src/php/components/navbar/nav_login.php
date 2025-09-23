<?php
session_start();
$locked = (isset($_SESSION['lock_until']) && time() < $_SESSION['lock_until']);
?>
<div class="fixed relative flex flex-col sm:flex-row sm:justify-between sm:items-center bg-gray-300 z-10 p-4 sm:p-3 gap:10">
    <nav class="name flex flex-col sm:flex-row sm:items-center ml-4 sm:ml-6 md:ml-4 w-full">
        <!-- <img src="../images/logo.png" class="w-16 h-auto mb-2 sm:mb-0" alt="logo.png"> -->
        <h2 class="logo-name ml-0 sm:ml-4 font-normal text-xl sm:text-2xl text-red-900">Prem Fitness Gym</h2>
        <div class="flex mt-2 sm:mt-0 flex flex-col sm:flex-row gap-5 sm:gap-6 md:mr-7 sm:mr-7 sm:ml-auto">
            <a href="#" id="home_link" href="home.php"
                class="flex bg-red-950 px-8 py-2 rounded-lg text-center border border-red-950 hover:bg-red-900 hover:border border-red-200 focus:ring-2 focus: ring-red-950 transition duration-300">
                <?php if ($locked); ?>Home</a>
            <a href="../pages/register.php" id="logout_link" href="logout.php"
                class="flex bg-red-950 px-6 py-2 rounded-lg text-center border border-red-950 hover:bg-red-900 hover:border border-red-200 transition focus:ring-2 focus: ring-red-950 duration-300">
                <?php if ($locked); ?>Register</a>
    </nav>
</div>
</nav>
</div>