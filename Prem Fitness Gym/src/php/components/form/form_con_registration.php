<?php
// Display first page data for confirmation
$reg_data = $_SESSION['registration_data'] ?? [];
require_once __DIR__ . '/../../lib/CsrfToken.php';
?>

<form action="../db/db_register.php" method="POST" class="form-reg w-full" name="form-con-reg" id="form-con-reg">
    <?php echo CsrfToken::getField(); ?>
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
    <div>
        <p class="w-full font-bold mt-4 mb-1 text-base sm:text-lg text-left text-slate-900">Address Information</p>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div>
            <label for="purok" class="block -mt-1 text-sm font-semibold text-slate-700">Purok/Street<span class="text-red-700 font-2xl">*</span></label>
            <input id="purok" name="purok" type="text" class="border-2 border-red-950 p-1 shadow-2xl rounded-lg focus:outline-none focus:shadow-md 
            shadow-black-500/50 focus:border-none focus:ring ring-red-950 w-full" placeholder="ex., Purok-x">
        </div>
        <div>
            <label for="barangay" class="block -mt-1 text-sm font-semibold text-slate-700">Barangay<span class="text-red-700 font-2xl">*</span></label>
            <input id="barangay" name="barangay" type="text" class="border-2 border-red-950 p-1 shadow-2xl rounded-lg focus:outline-none focus:shadow-md 
            shadow-black-500/50 focus:border-none focus:ring ring-red-950 w-full" Placeholder="ex., Xxxxx">
        </div>
        <div>
            <label for="city" class="block -mt-1 text-sm font-semibold text-slate-700">Municipality/City<span class="text-red-700 font-2xl">*</span></label>
            <input id="city" name="city" type="text" class="border-2 border-red-950 p-1 rounded-lg shadow-2xl focus:outline-none focus:shadow-md 
            shadow-black-500/50 focus:border-none focus:ring ring-red-950 w-full" Placeholder="ex., Xxxxx">
        </div>
        <div>
            <label for="province" class="block -mt-1 text-sm font-semibold text-slate-700">Province<span class="text-red-700 font-2xl">*</span></label>
            <input id="province" name="province" type="text" class="border-2 border-red-950 p-1 shadow-2xl rounded-lg focus:outline-none focus:shadow-md 
            shadow-black-500/50 focus:border-none focus:ring ring-red-950 w-full" Placeholder="ex., Xxxxx">
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 gap-4 mt-3">
        <div>
            <label for="country" class="block -mt-1 text-sm font-semibold text-slate-700">Country<span class="text-red-700 font-2xl">*</span></label>
            <input id="country" name="country" type="text" class="border-2 border-red-950 p-1 shadow-2xl rounded-lg focus:outline-none focus:shadow-md 
            shadow-black-500/50 focus:border-none focus:ring ring-red-950 w-full" Placeholder="ex., Xxxxx">
        </div>
        <div>
            <label for="zipcode" class="block -mt-1 text-sm font-semibold text-slate-700">Zip Code<span class="text-red-700 font-2xl">*</span></label>
            <input id="zipcode" name="zipcode" type="text" class="border-2 border-red-950 p-1 shadow-2xl rounded-lg focus:outline-none focus:outline-none 
            focus:shadow-md shadow-black-500/50 focus:border-none focus:ring ring-red-950 w-full" Placeholder="ex., xxxx">
        </div>
    </div>

    <div>
        <p class="w-full font-bold mt-4 text-base sm:text-lg text-left text-slate-900">Security Questions</p>
        <p class="text-xs text-slate-500 mb-1">Select a question and provide your answer. Each question must be unique.</p>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mt-1">
        <div>
            <label for="sq1_id" class="block -mt-1 text-sm font-semibold text-slate-700">Question 1<span class="text-red-700 font-2xl">*</span></label>
            <select id="sq1_id" name="sq1_id" class="border-2 border-red-950 p-1 shadow-2xl rounded-lg focus:outline-none focus:shadow-md shadow-black-500/50 focus:border-none focus:ring ring-red-950 w-full" onchange="syncQuestionDropdowns()">
                <option value="">Select a question</option>
                <option value="1">What is the name of your first pet?</option>
                <option value="2">What is the name of the elementary school you attended?</option>
                <option value="3">What is your mother's maiden name?</option>
                <option value="4">What was the make and model of your first car?</option>
                <option value="5">What is the name of the city where you were born?</option>
            </select>
            <div id="sq1_id-feedback" class="text-sm mt-1 font-medium text-red-700"></div>
            <label for="auth1" class="block mt-2 text-sm font-semibold text-slate-700">Answer 1<span class="text-red-700 font-2xl">*</span></label>
            <div class="relative w-full flex items-center">
                <input id="auth1" name="auth1" type="password" class="border-2 border-red-950 p-1 pr-8 shadow-2xl rounded-lg focus:outline-none focus:shadow-md 
                shadow-black-500/50 focus:border-none focus:ring ring-red-950 w-full" placeholder="Your answer">
                <button type="button" id="toggleAuth1" class="absolute right-2 top-1/2 -translate-y-1/2 z-10 text-red-950 flex items-center justify-center">
                    <img class="h-5 w-5" src="../../images/icons/eye.png" alt="Toggle visibility">
                </button>
            </div>
            <div id="auth1-feedback" class="text-sm mt-1 font-medium text-red-700"></div>
        </div>

        <div>
            <label for="sq2_id" class="block -mt-1 text-sm font-semibold text-slate-700">Question 2<span class="text-red-700 font-2xl">*</span></label>
            <select id="sq2_id" name="sq2_id" class="border-2 border-red-950 p-1 shadow-2xl rounded-lg focus:outline-none focus:shadow-md shadow-black-500/50 focus:border-none focus:ring ring-red-950 w-full" onchange="syncQuestionDropdowns()">
                <option value="">Select a question</option>
                <option value="1">What is the name of your first pet?</option>
                <option value="2">What is the name of the elementary school you attended?</option>
                <option value="3">What is your mother's maiden name?</option>
                <option value="4">What was the make and model of your first car?</option>
                <option value="5">What is the name of the city where you were born?</option>
            </select>
            <div id="sq2_id-feedback" class="text-sm mt-1 font-medium text-red-700"></div>
            <label for="auth2" class="block mt-2 text-sm font-semibold text-slate-700">Answer 2<span class="text-red-700 font-2xl">*</span></label>
            <div class="relative w-full flex items-center">
                <input id="auth2" name="auth2" type="password" class="border-2 border-red-950 p-1 pr-8 shadow-2xl rounded-lg focus:outline-none focus:shadow-md 
                shadow-black-500/50 focus:border-none focus:ring ring-red-950 w-full" placeholder="Your answer">
                <button type="button" id="toggleAuth2" class="absolute right-2 top-1/2 -translate-y-1/2 z-10 text-red-950 flex items-center justify-center">
                    <img class="h-5 w-5" src="../../images/icons/eye.png" alt="Toggle visibility">
                </button>
            </div>
            <div id="auth2-feedback" class="text-sm mt-1 font-medium text-red-700"></div>
        </div>

        <div>
            <label for="sq3_id" class="block -mt-1 text-sm font-semibold text-slate-700">Question 3<span class="text-red-700 font-2xl">*</span></label>
            <select id="sq3_id" name="sq3_id" class="border-2 border-red-950 p-1 shadow-2xl rounded-lg focus:outline-none focus:shadow-md shadow-black-500/50 focus:border-none focus:ring ring-red-950 w-full" onchange="syncQuestionDropdowns()">
                <option value="">Select a question</option>
                <option value="1">What is the name of your first pet?</option>
                <option value="2">What is the name of the elementary school you attended?</option>
                <option value="3">What is your mother's maiden name?</option>
                <option value="4">What was the make and model of your first car?</option>
                <option value="5">What is the name of the city where you were born?</option>
            </select>
            <div id="sq3_id-feedback" class="text-sm mt-1 font-medium text-red-700"></div>
            <label for="auth3" class="block mt-2 text-sm font-semibold text-slate-700">Answer 3<span class="text-red-700 font-2xl">*</span></label>
            <div class="relative w-full flex items-center">
                <input id="auth3" name="auth3" type="password" class="border-2 border-red-950 p-1 pr-8 shadow-2xl rounded-lg focus:outline-none focus:outline-none 
                focus:shadow-md shadow-black-500/50 focus:border-none focus:ring ring-red-950 w-full" placeholder="Your answer">
                <button type="button" id="toggleAuth3" class="absolute right-2 top-1/2 -translate-y-1/2 z-10 text-red-950 flex items-center justify-center">
                    <img class="h-5 w-5" src="../../images/icons/eye.png" alt="Toggle visibility">
                </button>
            </div>
            <div id="auth3-feedback" class="text-sm mt-1 font-medium text-red-700"></div>
        </div>
    </div>

    <script>
    // Prevent selecting the same question in multiple dropdowns
    function syncQuestionDropdowns() {
        const selects = ['sq1_id', 'sq2_id', 'sq3_id'].map(id => document.getElementById(id));
        const chosen = selects.map(s => s.value);
        selects.forEach((sel, i) => {
            Array.from(sel.options).forEach(opt => {
                if (opt.value === '') return;
                const usedByOther = chosen.some((v, j) => j !== i && v === opt.value);
                opt.disabled = usedByOther;
            });
        });
    }
    </script>

    <div class="flex justify-center gap-4 mt-4 mb-1">
        <button type="button" onclick="window.location.href='register.php?edit=1'" class="bg-gray-600 text-white py-2 px-16 border-2 border-gray-600 rounded-lg 
        shadow-2xl hover:bg-gray-700 hover:border-2 border-gray-700 transition duration-300 focus:ring-2 focus:ring-gray-600">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 absolute ml-[-10px]">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 
                21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75" />
            </svg>
            <div class="md:ml-[13px]">Back</div>
        </button>
        <button type="submit" id="submit" name="submit" class="bg-red-900 text-white py-2 px-16 border-2 border-red-900 rounded-lg shadow-2xl hover:bg-red-950 
        hover:border-2 border-red-950 transition duration-300 focus:ring-2 focus:ring-red-900">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 absolute">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 
                21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
            </svg>
            <div class="md:ml-[25px]">Register</div>
        </button>
    </div>
</form>
