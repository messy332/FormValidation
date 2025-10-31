<?php
require_once __DIR__ . '/../../db/db_connection.php';
// Compute the next ID in the format YYYY-#### from existing records in `signup.id` for the current year
$stmt = $pdo_conn->query("
  SELECT CONCAT(YEAR(CURDATE()), '-', LPAD(IFNULL(MAX(CAST(SUBSTRING(id, 6) AS UNSIGNED)), 0) + 1, 4, '0')) AS next_id
  FROM signup
  WHERE SUBSTRING(id, 1, 4) = YEAR(CURDATE())
");
$row = $stmt->fetch();
$next_id = $row['next_id'] ?? '';
?>

<form action="../db/db_registration.php" method="POST" class="form-reg w-full" name="form-reg" id="form-reg">
    <!-- Form Header -->
    <div class="condition flex flex-col items-center text-red-900 z-10">
        <h2 class="text-font shadow-2xl text-xl sm:text-2xl border-2 border-red-950 w-full py-2 shadow-2xl rounded-lg text-center">
            REGISTRATION FORM
        </h2>
    </div>

    <!-- Address Section -->
    <p class="w-full font-bold mt-2 text-base sm:text-lg text-left text-slate-900">Address</p>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mt-1">
        <div>
            <label for="purok" class="block -mt-1 text-sm font-semibold text-slate-700">Purok<span class="text-red-700 font-2xl">*</span></label>
            <input id="purok" name="purok" type="text" required class="border-2 border-red-950 p-1 shadow-2xl rounded-lg focus:outline-none focus:shadow-md shadow-black-500/50 focus:border-none focus:ring ring-red-950 w-full">
        </div>
        <div>
            <label for="barangay" class="block -mt-1 text-sm font-semibold text-slate-700">Barangay<span class="text-red-700 font-2xl">*</span></label>
            <input id="barangay" name="barangay" type="text" required class="border-2 border-red-950 p-1 shadow-2xl rounded-lg focus:outline-none focus:shadow-md shadow-black-500/50 focus:border-none focus:ring ring-red-950 w-full">
        </div>
        <div>
            <label for="city" class="block -mt-1 text-sm font-semibold text-slate-700">City<span class="text-red-700 font-2xl">*</span></label>
            <input id="city" name="city" type="text" required class="border-2 border-red-950 p-1 rounded-lg shadow-2xl focus:outline-none focus:shadow-md shadow-black-500/50 focus:border-none focus:ring ring-red-950 w-full">
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mt-3">
        <div>
            <label for="province" class="block -mt-1 text-sm font-semibold text-slate-700">Province<span class="text-red-700 font-2xl">*</span></label>
            <input id="province" name="province" type="text" required class="border-2 border-red-950 p-1 shadow-2xl rounded-lg focus:outline-none focus:shadow-md shadow-black-500/50 focus:border-none focus:ring ring-red-950 w-full">
        </div>
        <div>
            <label for="country" class="block -mt-1 text-sm font-semibold text-slate-700">Country<span class="text-red-700 font-2xl">*</span></label>
            <input id="country" name="country" type="text" required class="border-2 border-red-950 p-1 shadow-2xl rounded-lg focus:outline-none focus:shadow-md shadow-black-500/50 focus:border-none focus:ring ring-red-950 w-full">
        </div>
        <div>
            <label for="zipcode" class="block -mt-1 text-sm font-semibold text-slate-700">Zip Code<span class="text-red-700 font-2xl">*</span></label>
            <input id="zipcode" name="zipcode" type="text" required class="border-2 border-red-950 p-1 shadow-2xl rounded-lg focus:outline-none focus:shadow-md shadow-black-500/50 focus:border-none focus:ring ring-red-950 w-full">
        </div>
    </div>

    <!-- Credentials Section -->
    <p class="w-full font-bold mt-2 text-base sm:text-lg text-left text-slate-900">Credentials</p>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mt-1">
        <div class="relative">
            <label for="auth1" class="block -mt-1 text-sm font-semibold text-slate-700">Q1. Street you grew up on?<span class="text-red-700 font-2xl">*</span></label>
            <input id="auth1" name="auth1" type="password" required class="border-2 border-red-950 p-1 shadow-2xl rounded-lg focus:outline-none focus:shadow-md shadow-black-500/50 focus:border-none focus:ring ring-blue-800 w-full">
            <button type="button" id="togglePassword" class="absolute right-2 top-6 text-red-950 z-10">
                <img class="h-[25px] w-[25px]" id="eyeIcon" src="../../images/icons/eye-slash.png" alt="Toggle visibility">
            </button>
        </div>
        <div class="relative">
            <label for="auth2" class="block -mt-1 text-sm font-semibold text-slate-700">Q2. First school's name?<span class="text-red-700 font-2xl">*</span></label>
            <input id="auth2" name="auth2" type="password" required class="border-2 border-red-950 p-1 shadow-2xl rounded-lg focus:outline-none focus:shadow-md shadow-black-500/50 focus:border-none focus:ring ring-blue-800 w-full">
            <button type="button" id="togglePassword1" class="absolute right-2 top-6 text-red-950 z-10">
                <img class="h-[25px] w-[25px]" id="eyeIcon1" src="../../images/icons/eye-slash.png" alt="Toggle visibility">
            </button>
        </div>
        <div class="relative">
            <label for="auth3" class="block -mt-1 text-sm font-semibold text-slate-700">Q3. Favorite childhood book?<span class="text-red-700 font-2xl">*</span></label>
            <input id="auth3" name="auth3" type="password" required class="border-2 border-red-950 p-1 shadow-2xl rounded-lg focus:outline-none focus:shadow-md shadow-black-500/50 focus:border-none focus:ring ring-blue-800 w-full">
            <button type="button" id="togglePassword2" class="absolute right-2 top-6 text-red-950 z-10">
                <img class="h-[25px] w-[25px]" id="eyeIcon2" src="../../images/icons/eye-slash.png" alt="Toggle visibility">
            </button>
        </div>
    </div>

    <!-- Sign In Link -->
    <div class="text-center -mb-6">
        <p class="text-xs font-medium mt-2">
            Already have an account?
            <a href="../pages/login.php" class="text-slate-900 font-bold hover:font-bold hover:text-red-500">Sign In</a>
        </p>
    </div>

    <!-- Submit Button -->
    <div class="flex justify-center">
        <button type="submit" id="submit" name="submit" class="bg-red-900 text-white py-2 px-20 border-2 border-red-900 rounded-lg shadow-2xl hover:bg-red-950 hover:border-2 border-red-950 transition duration-300 focus:ring-2 focus:ring-red-900 mt-7 mb-1">
            <img src="../../images/icons/arrow-right.png" class="icon-login w-6 h-6 md:ml-[-13px] absolute flex invert" alt="arrow icon">
            <div class="md:ml-[13px]">Register</div>
        </button>
    </div>
</form>