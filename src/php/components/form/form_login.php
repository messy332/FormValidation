<form action="db_login.php" method="POST" class="flex flex-col gap-4 items-center px-1 py-1">
    <div class="">
        <p class="text-font lg:text-2xl sm:text-xl mb-1 font-normal text-red-950 ">LOGIN <span class="text-font text-red-900">FORM</span></p>
    </div>

    <div>
        <label for="username" class="text-sm block text-red-950 mb-1">Username<span class="text-red-700 font-2xl">*</span></label>
        <input type="text" id="username"
            class="w-full px-3 py-1 border-2 shadow-xl -mt-1 border-red-950 rounded-lg focus:outline-none focus:ring-1 focus:shadow-lg focus:ring-red-950" />
    </div>

    <div>
        <label for="password" class="text-sm  block text-red-950  mb-1">Password<span class="text-red-700 font-2xl">*</span></label>

        <button type="button" id="togglePassword" class="toggle-button sm:ml-[100px] lg:ml-[170px] md:ml-[150px] text-red-950 text-sm">Show</button>

        <input type="password" id="password"
            class="w-full px-3 py-1 border shadow-xl rounded-lg -mt-1 border-2 border-red-950 focus:outline-none focus:ring-1 focus:shadow-lg focus:ring-red-950" />

        <div class="w-full flex flex-row-reverse mt-1 text-xs">
            <p class="items-center"><a href="#"><i class='bx  bx-lock font-bolder'></i>Forget Password?</a></p>
        </div>
    </div>

    <button type="submit"
        class="w-1/2 sm:w-full bg-red-900 text-white py-2 rounded-lg hover:bg-red-950 focus:ring-2 focus:ring-red-900 transition">
        <img src="../../images/icons/arrow-right.png" class="icon-login w-6 h-6 md:ml-[70px] absolute flex invert" alt="arrow icon">
        <div class="login md:ml-[20px]">Login</div>
    </button>


    <div class="">
        <div class="text-xs font-medium">
            <p>New to Prem Fitness Gym? <span class="text-red-950 font-bold hover:text-red-500"><a href="../pages/register.php">Sign Up</a></span></p>
        </div>
</form>
