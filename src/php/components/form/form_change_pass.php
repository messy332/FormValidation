<form action="../db/db_change_pass.php" method="POST" name="form-log" id="form-log" class="flex flex-col gap-4 items-center px-1 py-1">
    <div class="">
        <p class="text-font lg:text-2xl sm:text-xl mb-1 font-normal text-red-950 ">Reset<span class="text-font text-red-900">Password</span></p>
    </div>
    <div class="text-normal text-red-900 mt-[-20px] flex flex-none w-90 text-xs">
        <p>Just set your new password to regain access to your account.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-1 lg:grid-cols-1 gap-4 mt-5">
        <div>
            <button type="button" id="togglePassword"
                class="absolute toggle-button sm:ml-[100px] lg:ml-[170px] md:ml-[150px] text-red-950 text-sm">
                <span><img class="h-[25px] w-[25px] ml-[135px] mt-[22px]" id="eyeIcon" src="../../images/icons/eye-slash.png" alt="Toggle visibility"></span>
            </button>

            <label for="auth1" class="block -mt-1 text-sm font-semibold text-slate-700">New Password<span class="text-red-700 font-2xl">*</span></label>
            <input id="password" name="password" type="password" class="border-2 border-red-950 p-1 shadow-2xl rounded-lg focus:outline-none focus:outline-none focus:shadow-md shadow-black-500/50 focus:border-none focus:ring ring-red-950 w-[350px]" placeholder="Enter New Password">
        </div>
        <div>
            <button type="button" id="togglePassword1"
                class="absolute toggle-button sm:ml-[100px] lg:ml-[170px] md:ml-[150px] text-red-950 text-sm">
                <span><img class="h-[25px] w-[25px] ml-[135px] mt-[22px]" id="eyeIcon1" src="../../images/icons/eye-slash.png" alt="Toggle visibility"></span>
            </button>

            <label for="auth2" class="block -mt-1 text-sm font-semibold text-slate-700">Confirm Password<span class="text-red-700 font-2xl">*</span></label>
            <input id="re-password" name="re-password" type="password" class="border-2 border-red-950 p-1 shadow-2xl rounded-lg focus:outline-none focus:shadow-md shadow-black-500/50 focus:border-none focus:ring ring-red-950 w-[350px]" placeholder="Re-enter Password">
        </div>
    </div>

    <button type="submit"
        class="w-[350px] bg-red-900 text-white py-2 rounded-lg hover:bg-red-950 focus:ring-2 focus:ring-red-900 transition">
        <img src="../../images/icons/arrow-right.png" class="icon-login w-6 h-6 md:ml-[135px] absolute flex invert" alt="arrow icon">
        <div class="login md:ml-[20px]">Reset</div>
    </button>
    <div>
</form>