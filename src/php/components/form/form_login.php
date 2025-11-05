<form action="../db/db_login.php" method="POST" name="form-log" id="form-log" class="flex flex-col gap-4 items-center px-1 py-1 pb-4">
    <div class="">
        <p class="text-font lg:text-2xl sm:text-xl mb-1 font-normal text-red-950 ">LOGIN <span class="text-font text-red-900">FORM</span></p>
    </div>
    <div>
        <label for="username" class="text-sm block text-slate-700 mb-1 font-semibold">Username<span class="text-red-700 font-2xl">*</span></label>
        <input type="text" id="username" name="username"
            class="w-full px-3 py-1 border-2 shadow-xl -mt-1 border-red-950 rounded-lg focus:outline-none focus:ring-1 focus:shadow-lg focus:ring-red-950" />
    </div>
    <div>
        <label for="password" class="text-sm  block text-slate-700 mb-1 font-semibold">Password<span class="text-red-700 font-2xl">*</span></label>
        <!-- Eye Toggle Button -->
        <button type="button" id="togglePassword" name="togglePassword"
            class="toggle-button sm:ml-[100px] lg:ml-[170px] md:ml-[150px] text-red-950 text-sm">
            <span><img class="h-[25px] w-[25px] ml-[20px]" src="../../images/icons/eye-slash.png" alt="Toggle visibility"></span>
        </button>
        <input type="password" id="password" name="password"
            class="w-full px-3 py-1 border shadow-xl rounded-lg -mt-1 border-2 border-red-950 focus:outline-none focus:ring-1 focus:shadow-lg focus:ring-red-950" />
    </div>

    <!-- This Visible to the UI if it has 2 consecutive error of 2 -->
    <div id="forgot-container" class="w-full flex flex-row-reverse mt-[-12px] text-xs" style="display:none;">
        <p class="text-red-600 font-normal"><i class='bx bx-lock font-bolder'></i>Forget Password?
            <a id="forgot_link" name="forgot_link" href="../pages/forgot_pass.php" class="text-blue-600 hover:text-blue-800 font-semibold">Click Here</a>
        </p>
    </div>
    <button type="submit"
        class="w-1/2 sm:w-full bg-red-900 text-white py-2 rounded-lg hover:bg-red-950 focus:ring-2 focus:ring-red-900 transition">
        <img src="../../images/icons/arrow-right.png" class="icon-login w-6 h-6 md:ml-[70px] absolute flex invert" alt="arrow icon">
        <div class="login md:ml-[20px]">Login</div>
    </button>
    <!-- <div class="text-xs font-medium mt-[-8px]">
        <p>New to Prem Fitness Gym? <span class="text-slate-700 font-semibold font-bold hover:text-red-500"><a href="../pages/register.php" 
        id="register_link" name="register_link">Sign Up</a></span></p>
    </div> -->
    
    <!-- Display the lock message timer -->
    <div id="lock-message" class="w-full text-center px-2 py-2 text-xs text-red-500 font-medium mt-2 mb-2"></div>
</form>