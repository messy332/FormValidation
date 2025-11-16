<form action="../db/db_change_pass.php" method="POST" name="form-log" id="form-log" class="flex flex-col gap-4 items-center px-1 py-1">
    <div>
        <p class="text-font lg:text-2xl sm:text-xl mb-1 font-normal text-red-950" style="font-weight:bold">Reset<span class="text-font text-red-900">Password</span></p>
    </div>
 
    <div class="text-normal text-red-900 mt-[-10px] flex flex-none w-90 text-xs">
        <p>Just set your new password to regain access to your account.</p>
    </div>
       <!-- Display User Info -->
       <div class="bg-red-50 border border-red-900 rounded-lg px-4 py-3 w-full max-w-[350px] mb-2">
        <div class="text-sm">
            <p class="text-red-950 font-semibold">ID No: <span class="font-normal text-red-900"><?php echo htmlspecialchars($display_id); ?></span></p>
            <p class="text-red-950 font-semibold">Username: <span class="font-normal text-red-900"><?php echo htmlspecialchars($display_username); ?></span></p>
        </div>
    </div>
    <div class="grid grid-cols-1 gap-4 mt-[-10px] w-full max-w-[350px]">
        <div>
            <label for="password" class="block text-sm font-semibold text-slate-700 mb-1">New Password<span class="text-red-700 text-xl">*</span></label>
            <div class="relative">
                <input id="password" name="password" type="password" class="border-2 border-red-950 p-2 pr-10 shadow-2xl rounded-lg 
                focus:outline-none focus:shadow-md shadow-black-500/50 focus:ring-2 focus:ring-red-950 focus:border-red-950 w-full h-[42px]" 
                placeholder="Enter New Password">
                <button type="button" id="togglePassword" class="absolute right-2 top-[11px] text-red-950">
                    <img class="h-6 w-6" id="eyeIcon" src="../../images/icons/eye-slash.png" alt="Toggle visibility">
                </button>
            </div>
        </div>
        <div>
            <label for="re-password" class="block text-sm font-semibold text-slate-700 mb-1">Confirm Password<span class="text-red-700 
            text-xl">*</span></label>
            <div class="relative">
                <input id="re-password" name="re-password" type="password" class="border-2 border-red-950 p-2 pr-10 shadow-2xl rounded-lg 
                focus:outline-none focus:shadow-md shadow-black-500/50 focus:ring-2 focus:ring-red-950 focus:border-red-950 w-full h-[42px]"
                 placeholder="Re-enter Password">
                <button type="button" id="togglePassword1" class="absolute right-2 top-[11px] text-red-950">
                    <img class="h-6 w-6" id="eyeIcon1" src="../../images/icons/eye-slash.png" alt="Toggle visibility">
                </button>
            </div>
        </div>
    </div>
    <button type="submit" class="w-full max-w-[350px] bg-red-900 text-white py-2 px-4 rounded-lg hover:bg-red-950 focus:ring-2 
    focus:ring-red-900 transition relative flex items-center justify-center">
        <img src="../../images/icons/arrow-right.png" class="w-6 h-6 absolute left-[135px] invert" alt="arrow icon">
        <span class="ml-5">Reset</span>
    </button>
</form>