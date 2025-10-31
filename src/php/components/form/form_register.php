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

<form action="../db/db_register.php" method="POST" class="form-reg w-full" name="form-reg" id="form-reg">
    <div class="condition flex flex-col items-center text-red-900 z-10">
        <h2 class="text-font shadow-2xl text-xl sm:text-2xl border-2 border-red-950 w-full py-2 shadow-2xl rounded-lg  text-center">
            REGISTRATION FORM
        </h2>
    </div>

    <p class="w-full font-bold mt-2 text-base sm:text-lg text-left text-slate-900">Personal Details</p>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-[2px]">
        <div>
            <label for="id" class="block -mt-1 text-sm font-semibold text-slate-700">ID No.<span class="text-red-700 font-2xl">*</span></label>
            <input id="id" name="id" type="text" class="border-2 border-red-950 p-1 shadow-2xl rounded-lg focus:outline-none focus:shadow-md shadow-black-500/50 focus:border-none focus:ring ring-red-950 w-full" value="<?php echo htmlspecialchars($next_id); ?>" placeholder="xxxx-xxxx" readonly required>
        </div>
        <div>
            <label for="first_name" class="block -mt-1 text-sm font-semibold text-slate-700">First Name<span class="text-red-700 font-2xl">*</span></label>
            <input id="first_name" name="first_name" type="text" class="border-2 shadow-2xl border-red-950 p-1 rounded-lg focus:outline-none focus:shadow-md shadow-black-500/50 focus:border-none focus:ring ring-red-950 w-full">
        </div>
        <div>
            <label for="middle_initial" class="block -mt-1 text-sm font-semibold text-slate-700">Middle Initial<span class="text-red-700">(Optional)</span></label>
            <input id="middle_initial" name="middle_initial" type="text" class="border-2 shadow-2xl border-red-950 p-1 rounded-lg focus:outline-none focus:shadow-md shadow-black-500/50 focus:border-none focus:ring ring-red-950 w-full">
        </div>
        <div>
            <label for="last_name" class="block -mt-1 text-sm font-semibold text-slate-700">Last Name<span class="text-red-700 font-2xl">*</span></label>
            <input id="last_name" name="last_name" type="text" class="border-2 border-red-950 p-1 shadow-2xl rounded-lg focus:outline-none focus:shadow-md shadow-black-500/50 focus:border-none focus:ring ring-red-950 w-full">
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-3">
        <div>
            <label for="extension_name" class="block -mt-1 text-sm font-semibold text-slate-700">Extension Name<span class="text-red-700">(Optional)</span></label>
            <select id="extension_name" name="extension_name" class="label border-2 border-red-950 p-1 shadow-2xl rounded-lg focus:outline-none focus:shadow-md shadow-black-500/50 focus:border-none focus:ring ring-red-950 w-full">
                <option value="">Ext. Name</option>
                <option value="Jr.">Jr.</option>
                <option value="Sr.">Sr.</option>
                <option value="I">I</option>
                <option value="II">II</option>
                <option value="III">III</option>
                <option value="IV">IV</option>
                <option value="V">V</option>
                <option value="VI">VI</option>
                <option value="VII">VII</option>
                <option value="VIII">VIII</option>
                <option value="IX">IX</option>
                <option value="X">X</option>
            </select>
        </div>
        <div>
            <label for="sex" class="block -mt-1 text-sm font-semibold text-slate-700">Sex<span class="text-red-700 font-2xl">*</span></label>
            <select id="sex" name="sex" class="label border-2 border-red-950 p-1 rounded-lg shadow-2xl focus:outline-none focus:shadow-md shadow-black-500/50 focus:border-none focus:ring ring-red-950 w-full">
                <!-- <select class="border-none bg-red-950 text-white p-2 rounded"> -->
                <option value="">Select Sex</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
            </select>
        </div>
        <div>
            <label for="birthdate" class="block -mt-1 text-sm font-semibold text-slate-700">Birthdate<span class="text-red-700 font-2xl">*</span></label>
            <input id="birthdate" name="birthdate" type="date" class="label border-2 shadow-2xl border-red-950 p-1 rounded-lg focus:outline-none focus:shadow-md shadow-black-500/50 focus:border-none focus:ring ring-red-950 w-full" onchange="calculateAge()">
        </div>
        <div>
            <label for="age" class="block -mt-1 text-sm font-semibold text-slate-700">Age<span class="text-red-700 font-2xl">*</span></label>
            <input id="age" name="age" type="text" readonly class="border-2 border-red-950 p-1 shadow-2xl rounded-lg focus:outline-none focus:shadow-md shadow-black-500/50 focus:border-none focus:ring ring-red-950 w-full">
        </div>
    </div>
    <div>
        <p class="w-full font-bold mt-2 text-base sm:text-lg text-left text-slate-900">Credentials</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-1">
        <div>
            <label for="email" class="block -mt-1 text-sm font-semibold text-slate-700">Email Address<span class="text-red-700 font-2xl">*</span></label>
            <input id="email" name="email" type="text" class="border-2 border-red-950 p-1 rounded-lg shadow-2xl focus:outline-none focus:outline-none focus:shadow-md shadow-black-500/50 focus:border-none focus:ring ring-red-950 w-full">
            <div id="email-feedback" class="text-sm mt-1 font-medium"></div>
        </div>
        <div>
            <label for="username" class="block -mt-1 text-sm font-semibold text-slate-700">Username<span class="text-red-700 font-2xl">*</span></label>
            <input id="username" name="username" type="text" class="border-2 border-red-950 p-1 rounded-lg shadow-2xl focus:outline-none focus:outline-none focus:shadow-md shadow-black-500/50 focus:border-none focus:ring ring-red-950 w-full">
        </div>
        <div>
            <!-- Eye Toggle Button -->
            <button type="button" id="togglePassword"
                class="absolute toggle-button sm:ml-[100px] lg:ml-[170px] md:ml-[150px] text-red-950 text-sm">
                <span><img class="h-[25px] w-[25px] ml-[30px] mt-[22px]" id="eyeIcon" src="../../images/icons/eye-slash.png" alt="Toggle visibility"></span>
            </button>

            <label for="password" class="block -mt-1 text-sm font-semibold text-slate-700">Password<span class="text-red-700 font-2xl">*</span></label>
            <input id="password" name="password" type="password" class="border-2 border-red-950 p-1 rounded-lg shadow-2xl focus:outline-none focus:outline-none focus:shadow-md shadow-black-500/50 focus:border-none focus:ring ring-red-950 w-full" oninput="passWord()">
        </div>

        <div>
            <!-- Eye Toggle Button -->
            <button type="button" id="togglePassword"
                class="absolute toggle-button sm:ml-[100px] lg:ml-[170px] md:ml-[150px] text-red-950 text-sm">
                <span><img class="h-[25px] w-[25px] ml-[30px] mt-[22px]" id="eyeIcon" src="../../images/icons/eye-slash.png" alt="Toggle visibility"></span>
            </button>

            <label for="re_password" class="block -mt-1 text-sm font-semibold text-slate-700">Re-enter Password<span class="text-red-700 font-2xl">*</span></label>
            <input id="re_password" name="re_password" type="password" class="border-2 border-red-950 p-1 rounded-lg shadow-2xl focus:outline-none focus:shadow-md shadow-black-500/50 focus:border-none focus:ring ring-red-950 w-full">
        </div>
    </div>

    <!-- <div>
        <p class="w-full font-bold mt-2 mb-1 text-base sm:text-lg text-left text-slate-900">Address</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div>
            <label for="purok" class="block -mt-1 text-sm font-semibold text-slate-700">Purok<span class="text-red-700 font-2xl">*</span></label>
            <input id="purok" name="purok" type="text" class="border-2 border-red-950 p-1 shadow-2xl rounded-lg focus:outline-none focus:shadow-md shadow-black-500/50 focus:border-none focus:ring ring-red-950 w-full">
        </div>
        <div>
            <label for="barangay" class="block -mt-1 text-sm font-semibold text-slate-700">Barangay<span class="text-red-700 font-2xl">*</span></label>
            <input id="barangay" name="barangay" type="text" class="border-2 border-red-950 p-1 shadow-2xl rounded-lg focus:outline-none focus:shadow-md shadow-black-500/50 focus:border-none focus:ring ring-red-950 w-full">
        </div>
        <div>
            <label for="city" class="block -mt-1 text-sm font-semibold text-slate-700">City<span class="text-red-700 font-2xl">*</span></label>
            <input id="city" name="city" type="text" class="border-2 border-red-950 p-1 rounded-lg shadow-2xl focus:outline-none focus:shadow-md shadow-black-500/50 focus:border-none focus:ring ring-red-950 w-full">
        </div>
        <div>
            <label for="province" class="block -mt-1 text-sm font-semibold text-slate-700">Province<span class="text-red-700 font-2xl">*</span></label>
            <input id="province" name="province" type="text" class="border-2 border-red-950 p-1 shadow-2xl rounded-lg focus:outline-none focus:shadow-md shadow-black-500/50 focus:border-none focus:ring ring-red-950 w-full">
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 gap-4 mt-3">

        <div>
            <label for="country" class="block -mt-1 text-sm font-semibold text-slate-700">Country<span class="text-red-700 font-2xl">*</span></label>
            <input id="country" name="country" type="text" class="border-2 border-red-950 p-1 shadow-2xl rounded-lg focus:outline-none focus:shadow-md shadow-black-500/50 focus:border-none focus:ring ring-red-950 w-full">
        </div>
        <div>
            <label for="zipcode" class="block -mt-1 text-sm font-semibold text-slate-700">Zip Code<span class="text-red-700 font-2xl">*</span></label>
            <input id="zipcode" name="zipcode" type="text" class="border-2 border-red-950 p-1 shadow-2xl rounded-lg focus:outline-none focus:outline-none focus:shadow-md shadow-black-500/50 focus:border-none focus:ring ring-red-950 w-full">
        </div>
    </div> -->
    <!-- 
    <div>
        <p class="w-full font-bold mt-2 text-base sm:text-lg text-left text-slate-900">Security Questions</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mt-1">
        <div>
            <label for="auth1" class="block -mt-1 text-sm font-semibold text-slate-700">Q1. Street you grew up on?<span class="text-red-700 font-2xl">*</span></label>
            <input id="auth1" name="auth1" type="password" class="border-2 border-red-950 p-1 shadow-2xl rounded-lg focus:outline-none focus:shadow-md shadow-black-500/50 focus:border-none focus:ring ring-blue-800 w-full">
        </div>
        <div>
            <label for="auth2" class="block -mt-1 text-sm font-semibold text-slate-700">Q2. First school’s name?<span class="text-red-700 font-2xl">*</span></label>
            <input id="auth2" name="auth2" type="password" class="border-2 border-red-950 p-1 shadow-2xl rounded-lg focus:outline-none focus:shadow-md shadow-black-500/50 focus:border-none focus:ring ring-blue-800 w-full">
        </div>
        <div>
            <label for="auth3" class="block -mt-1 text-sm font-semibold text-slate-700">Q3. Favorite childhood book?<span class="text-red-700 font-2xl">*</span></label>
            <input id="auth3" name="auth3" type="password" class="border-2 border-red-950 p-1 shadow-2xl rounded-lg focus:outline-none focus:outline-none focus:shadow-md shadow-black-500/50 focus:border-none focus:ring ring-blue-800 w-full">
        </div>
    </div> -->

    <div class="text-center -mb-6">
        <p class="text-xs font-medium mt-2">
            Already have an account?
            <a href="../pages/login.php" class="text-slate-900 font-bold hover:font-bold hover:text-red-500">Sign In</a>
        </p>
    </div>

    <div class="flex justify-center">
        <button type="submit" id="submit" name="submit" class="bg-red-900 text-white py-2 px-20 border-2 border-red-900 rounded-lg shadow-2xl hover:bg-red-950 hover:border-2 border-red-950 transition duration-300 focus:ring-2 focus: ring-red-900 mt-7 mb-1">
            <img src="../../images/icons/arrow-right.png" class="icon-login w-6 h-6 md:ml-[-13px] absolute flex invert" alt="arrow icon">
            <div class="md:ml-[13px]">Next</div>
        </button>
    </div>
</form>