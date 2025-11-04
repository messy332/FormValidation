<?php
// Display first page data for confirmation
$reg_data = $_SESSION['registration_data'] ?? [];
?>

<form action="../db/db_register.php" method="POST" class="form-reg w-full" name="form-con-reg" id="form-con-reg">
    <div class="condition flex flex-col items-center text-red-900 z-10">
        <h2 class="text-font shadow-2xl text-xl sm:text-2xl border-2 border-red-950 w-full py-2 shadow-2xl rounded-lg text-center">
            REGISTRATION FORM
        </h2>
    </div>
    <!-- Hidden fields to carry over first page data Get the value from the 1st page user input -->
    <input type="hidden" name="id" value="<?php echo htmlspecialchars($reg_data['id'] ?? ''); ?>">
    <input type="hidden" name="first_name" value="<?php echo htmlspecialchars($reg_data['first_name'] ?? ''); ?>">
    <input type="hidden" name="middle_initial" value="<?php echo htmlspecialchars($reg_data['middle_initial'] ?? ''); ?>">
    <input type="hidden" name="last_name" value="<?php echo htmlspecialchars($reg_data['last_name'] ?? ''); ?>">
    <input type="hidden" name="extension_name" value="<?php echo htmlspecialchars($reg_data['extension_name'] ?? ''); ?>">
    <input type="hidden" name="sex" value="<?php echo htmlspecialchars($reg_data['sex'] ?? ''); ?>">
    <input type="hidden" name="birthdate" value="<?php echo htmlspecialchars($reg_data['birthdate'] ?? ''); ?>">
    <input type="hidden" name="age" value="<?php echo htmlspecialchars($reg_data['age'] ?? ''); ?>">
    <input type="hidden" name="email" value="<?php echo htmlspecialchars($reg_data['email'] ?? ''); ?>">
    <input type="hidden" name="username" value="<?php echo htmlspecialchars($reg_data['username'] ?? ''); ?>">
    <input type="hidden" name="password" value="<?php echo htmlspecialchars($reg_data['password'] ?? ''); ?>">
    <input type="hidden" name="re_password" value="<?php echo htmlspecialchars($reg_data['re_password'] ?? ''); ?>">
    <div>
        <p class="w-full font-bold mt-4 mb-1 text-base sm:text-lg text-left text-slate-900">Address Information</p>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div>
            <label for="purok" class="block -mt-1 text-sm font-semibold text-slate-700">Purok<span class="text-red-700 font-2xl">*</span></label>
            <input id="purok" name="purok" type="text" class="border-2 border-red-950 p-1 shadow-2xl rounded-lg focus:outline-none focus:shadow-md 
            shadow-black-500/50 focus:border-none focus:ring ring-red-950 w-full" placeholder="e.g., Purok-1A">
        </div>
        <div>
            <label for="barangay" class="block -mt-1 text-sm font-semibold text-slate-700">Barangay<span class="text-red-700 font-2xl">*</span></label>
            <input id="barangay" name="barangay" type="text" class="border-2 border-red-950 p-1 shadow-2xl rounded-lg focus:outline-none focus:shadow-md 
            shadow-black-500/50 focus:border-none focus:ring ring-red-950 w-full" Placeholder="e.g., Caloc-an">
        </div>
        <div>
            <label for="city" class="block -mt-1 text-sm font-semibold text-slate-700">City<span class="text-red-700 font-2xl">*</span></label>
            <input id="city" name="city" type="text" class="border-2 border-red-950 p-1 rounded-lg shadow-2xl focus:outline-none focus:shadow-md 
            shadow-black-500/50 focus:border-none focus:ring ring-red-950 w-full" Placeholder="e.g., Cabadbaran City">
        </div>
        <div>
            <label for="province" class="block -mt-1 text-sm font-semibold text-slate-700">Province<span class="text-red-700 font-2xl">*</span></label>
            <input id="province" name="province" type="text" class="border-2 border-red-950 p-1 shadow-2xl rounded-lg focus:outline-none focus:shadow-md 
            shadow-black-500/50 focus:border-none focus:ring ring-red-950 w-full" Placeholder="e.g., Agusan Del Norte">
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 gap-4 mt-3">
        <div>
            <label for="country" class="block -mt-1 text-sm font-semibold text-slate-700">Country<span class="text-red-700 font-2xl">*</span></label>
            <input id="country" name="country" type="text" class="border-2 border-red-950 p-1 shadow-2xl rounded-lg focus:outline-none focus:shadow-md 
            shadow-black-500/50 focus:border-none focus:ring ring-red-950 w-full" Placeholder="e.g., Philippine">
        </div>
        <div>
            <label for="zipcode" class="block -mt-1 text-sm font-semibold text-slate-700">Zip Code<span class="text-red-700 font-2xl">*</span></label>
            <input id="zipcode" name="zipcode" type="text" class="border-2 border-red-950 p-1 shadow-2xl rounded-lg focus:outline-none focus:outline-none 
            focus:shadow-md shadow-black-500/50 focus:border-none focus:ring ring-red-950 w-full" Placeholder="e.g., 8605">
        </div>
    </div>

    <div>
        <p class="w-full font-bold mt-4 text-base sm:text-lg text-left text-slate-900">Security Questions</p>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mt-1">
        <div>
            <!-- Eye Toggle Button -->
            <button type="button" id="toggleAuth1"
                class="absolute toggle-button sm:ml-[100px] lg:ml-[170px] md:ml-[150px] text-red-950 text-sm">
                <span><img class="h-[25px] w-[25px] ml-[110px] mt-[22px]" src="../../images/icons/eye-slash.png" alt="Toggle visibility"></span>
            </button>
            <label for="auth1" class="block -mt-1 text-sm font-semibold text-slate-700">Q1. What is the name of your companion?<span class="text-red-700 font-2xl">*</span></label>
            <input id="auth1" name="auth1" type="password" class="border-2 border-red-950 p-1 shadow-2xl rounded-lg focus:outline-none focus:shadow-md 
            shadow-black-500/50 focus:border-none focus:ring ring-red-950 w-full"Placeholder="e.g., Jonna Ree">
        </div>
        <div>
            <!-- Eye Toggle Button -->
            <button type="button" id="toggleAuth2"
                class="absolute toggle-button sm:ml-[100px] lg:ml-[170px] md:ml-[150px] text-red-950 text-sm">
                <span><img class="h-[25px] w-[25px] ml-[110px] mt-[22px]" src="../../images/icons/eye-slash.png" alt="Toggle visibility"></span>
            </button>
            <label for="auth2" class="block -mt-1 text-sm font-semibold text-slate-700">Q2. First school's name?<span class="text-red-700 font-2xl">*</span></label>
            <input id="auth2" name="auth2" type="password" class="border-2 border-red-950 p-1 shadow-2xl rounded-lg focus:outline-none focus:shadow-md 
            shadow-black-500/50 focus:border-none focus:ring ring-red-950 w-full" placeholder="e.g., Mindanao Institute">
        </div>
        <div>
            <!-- Eye Toggle Button -->
            <button type="button" id="toggleAuth3"
                class="absolute toggle-button sm:ml-[100px] lg:ml-[170px] md:ml-[150px] text-red-950 text-sm">
                <span><img class="h-[25px] w-[25px] ml-[110px] mt-[22px]" src="../../images/icons/eye-slash.png" alt="Toggle visibility"></span>
            </button>
            <label for="auth3" class="block -mt-1 text-sm font-semibold text-slate-700">Q3. Favorite childhood book?<span class="text-red-700 font-2xl">*</span></label>
            <input id="auth3" name="auth3" type="password" class="border-2 border-red-950 p-1 shadow-2xl rounded-lg focus:outline-none focus:outline-none 
            focus:shadow-md shadow-black-500/50 focus:border-none focus:ring ring-red-950 w-full" placeholder="e.g., Harry Potter">
        </div>
    </div>

    <div class="text-center -mb-6">
        <p class="text-xs font-medium mt-2">
            Already have an account?
            <a href="../pages/login.php" class="text-slate-900 font-bold hover:font-bold hover:text-red-500">Sign In</a>
        </p>
    </div>
    <div class="flex justify-center gap-4">
        <!-- using a function of populateFieldsFromSession() to retrieve the stored data and return to the page -->
        <button type="button" onclick="window.location.href='register.php?edit=1'" class="bg-gray-600 text-white py-2 px-16 border-2 border-gray-600 rounded-lg 
        shadow-2xl hover:bg-gray-700 hover:border-2 border-gray-700 transition duration-300 focus:ring-2 focus:ring-gray-600 mt-7 mb-1">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 absolute ml-[-10px]">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 
                21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75" />
            </svg>
            <div class="md:ml-[13px]">Back</div>
        </button>

        <button type="submit" id="submit" name="submit" class="bg-red-900 text-white py-2 px-16 border-2 border-red-900 rounded-lg shadow-2xl hover:bg-red-950 
        hover:border-2 border-red-950 transition duration-300 focus:ring-2 focus:ring-red-900 mt-7 mb-1">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 absolute">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 
                21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
            </svg>
            <div class="md:ml-[25px]">Register</div>
        </button>
    </div>
</form>