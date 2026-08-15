<?php
require_once __DIR__ . '/../../db/db_connection.php'; // Directory for the connection of db
require_once __DIR__ . '/../../lib/CsrfToken.php';

// Compute the next ID in the format YYYY-#### from existing records in `signup.id` for the current year
// (SUBSTRING(id, 6) as 0001, (CAST(SUBSTRING(id, 6) AS UNSIGNED) making it a whole number, (MAX(CAST(SUBSTRING(id, 6) AS UNSIGNED) finding the large number
// (IFNULL(MAX(CAST(SUBSTRING(id, 6) AS UNSIGNED)), 0) if no records return 0 start with 1 then + 1 to the current maximum
// LPAD(IFNULL(MAX(CAST(SUBSTRING(id, 6) AS UNSIGNED)), 0) + 1, 4, '0')) number with leading zeros make a 4 digit long

// Consider IDs from both approved users (signup) and pending registrations
$stmt = $pdo_conn->query("
  SELECT CONCAT(YEAR(CURDATE()), '-', LPAD(IFNULL(MAX(seq), 0) + 1, 4, '0')) AS next_id
  FROM (
    SELECT CAST(SUBSTRING(id, 6) AS UNSIGNED) AS seq FROM signup WHERE SUBSTRING(id, 1, 4) = YEAR(CURDATE())
    UNION ALL
    SELECT CAST(SUBSTRING(id, 6) AS UNSIGNED) AS seq FROM pending_registrations WHERE SUBSTRING(id, 1, 4) = YEAR(CURDATE())
  ) AS combined
");

// only loooks at id to the current year
$row = $stmt->fetch();

// Contain new id
$next_id = $row['next_id'] ?? '';
?>

<form action="../db/db_register.php" method="POST" class="form-reg w-full" name="form-reg" id="form-reg">
    <?php echo CsrfToken::getField(); ?>
    <div class="condition flex flex-col items-center text-red-900 z-10">
        <h2 class="text-font shadow-2xl text-xl sm:text-2xl border-2 border-red-950 w-full py-2 shadow-2xl rounded-lg  text-center">
            REGISTRATION FORM
        </h2>
    </div>

    <p class="w-full font-bold mt-2 text-base sm:text-lg text-left text-slate-900">Personal Details</p>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-[2px]">
        <div>
            <label for="id" class="block -mt-1 text-sm font-semibold text-slate-700">ID No.<span class="text-red-700 font-2xl">*</span></label>
            <!-- Using readonly to avoid user input the id_no manually -->
            <!-- Display the Auto Increment Id number through the php -->
            <input id="id" name="id" type="text" class="block border-2 border-gray-500 p-1 shadow-2xl rounded-lg bg-gray-200 text-gray-800 pointer-events-none 
            w-full select-none cursor-not-allowed" value="<?php echo htmlspecialchars($next_id); ?>" k
                placeholder="xxxx-xxxx" readonly tabindex="-1" style="caret-color: transparent;">
        </div>

        <div>
            <label for="first_name" class="block -mt-1 text-sm font-semibold text-slate-700">First Name<span class="text-red-700 font-2xl">*</span></label>
            <input id="first_name" name="first_name" type="text" class="border-2 shadow-2xl border-red-950 p-1 rounded-lg focus:outline-none focus:shadow-md
            shadow-black-500/50 focus:border-none focus:ring ring-red-950 w-full" placeholder="ex., Juan">
        </div>

        <div>
            <label for="middle_initial" class="block -mt-1 text-sm font-semibold text-slate-700">Middle Initial<span class="text-red-700">(Optional)</span></label>
            <input id="middle_initial" name="middle_initial" type="text" class="border-2 shadow-2xl border-red-950 p-1 rounded-lg focus:outline-none focus:shadow-md
            shadow-black-500/50 focus:border-none focus:ring ring-red-950 w-full" placeholder="ex., X.">
        </div>

        <div>
            <label for="last_name" class="block -mt-1 text-sm font-semibold text-slate-700">Last Name<span class="text-red-700 font-2xl">*</span></label>
            <input id="last_name" name="last_name" type="text" class="border-2 border-red-950 p-1 shadow-2xl rounded-lg focus:outline-none focus:shadow-md 
            shadow-black-500/50 focus:border-none focus:ring ring-red-950 w-full" placeholder="ex., Carlos">
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-3">
        <div>
            <label for="extension_name" class="block -mt-1 text-sm font-semibold text-slate-700">Extension Name<span class="text-red-700">(Optional)</span></label>
            <input id="extension_name" name="extension_name" type="text" class="label border-2 shadow-2xl border-red-950 p-1 rounded-lg focus:outline-none 
            focus:shadow-md shadow-black-500/50 focus:border-none focus:ring ring-red-950 w-full" placeholder="ex., Jr., Sr., I-X">
        </div>

        <div>
            <label for="sex" class="block -mt-1 text-sm font-semibold text-slate-700">Sex<span class="text-red-700 font-2xl">*</span></label>
            <select id="sex" name="sex" class="label border-2 border-red-950 p-1 rounded-lg shadow-2xl focus:outline-none focus:shadow-md shadow-black-500/50
            focus:border-none focus:ring ring-red-950 w-full">
                <option value="">Select Sex</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
            </select>
        </div>

        <div>
            <label for="birthdate" class="block -mt-1 text-sm font-semibold text-slate-700">Birthdate<span class="text-red-700 font-2xl">*</span></label>
            <!-- Using function to calculate the age -->
            <input id="birthdate" name="birthdate" type="date" class="label border-2 shadow-2xl border-red-950 p-1 rounded-lg focus:outline-none focus:shadow-md 
            shadow-black-500/50 focus:border-none focus:ring ring-red-950 w-full" onchange="calculateAge()">
        </div>

        <div>
            <label for="age" class="block -mt-1 text-sm font-semibold text-slate-700">Age<span class="text-red-700 font-2xl">*</span></label>
            <!-- Display-only field - completely blocked from user interaction, only shows calculated age -->
            <input id="age" name="age" type="text" readonly tabindex="-1" class="block border-2 border-gray-500 p-1 shadow-2xl rounded-lg bg-gray-200 text-gray-800 pointer-events-none w-full select-none cursor-default"
                style="caret-color: transparent;">
        </div>
    </div>

    <div>
        <p class="w-full font-bold mt-2 text-base sm:text-lg text-left text-slate-900">Credentials</p>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-1">
        <div>
            <label for="email" class="block -mt-1 text-sm font-semibold text-slate-700">Email Address<span class="text-red-700 font-2xl">*</span></label>
            <input id="email" name="email" type="email" autocomplete="email" class="border-2 border-red-950 p-1 rounded-lg shadow-2xl focus:outline-none focus:outline-none
            focus:shadow-md shadow-black-500/50 focus:border-none focus:ring ring-red-950 w-full" placeholder="ex., xxxxxxx@gmail.com">
            <div id="email-feedback" class="text-sm mt-1 font-medium"></div>
        </div>

        <div>
            <label for="username" class="block -mt-1 text-sm font-semibold text-slate-700">Username<span class="text-red-700 font-2xl">*</span></label>
            <input id="username" name="username" type="text" autocomplete="username" class="border-2 border-red-950 p-1 rounded-lg shadow-2xl focus:outline-none focus:outline-none
            focus:shadow-md shadow-black-500/50 focus:border-none focus:ring ring-red-950 w-full" placeholder="ex., Xxxxx">
        </div>

        <div>
            <!-- Eye Toggle Button -->
            <button type="button" id="togglePassword"
                class="absolute toggle-button sm:ml-[100px] lg:ml-[170px] md:ml-[150px] text-red-950 t
                t-sm">
                <span><img class="h-[25px] w-[25px] ml-[30px] mt-[22px]" id="eyeIcon" src="../../images/icons/eye-slash.png" alt="Toggle visibility"></span>
            </button>
            <label for="password" class="block -mt-1 text-sm font-semibold text-slate-700">Password<span class="text-red-700 font-2xl">*</span></label>
            <!-- Using the Function to get the missing requirement of the password and the strength of the length -->
            <input id="password" name="password" type="password" autocomplete="new-password" class="border-2 border-red-950 p-1 rounded-lg shadow-2xl focus:outline-none focus:outline-none
            focus:shadow-md shadow-black-500/50 focus:border-none focus:ring ring-red-950 w-full" oninput="passWord()">
        </div>

        <div>
            <!-- Eye Toggle Button -->
            <button type="button" id="toggleRePassword"
                class="absolute toggle-button sm:ml-[100px] lg:ml-[170px] md:ml-[150px] text-red-950 text-sm">
                <span><img class="h-[25px] w-[25px] ml-[30px] mt-[22px]" id="eyeIcon" src="../../images/icons/eye-slash.png" alt="Toggle visibility"></span>
            </button>
            <label for="re_password" class="block -mt-1 text-sm font-semibold text-slate-700">Re-enter Password<span class="text-red-700 font-2xl">*</span></label>
            <input id="re_password" name="re_password" type="password" autocomplete="new-password" class="border-2 border-red-950 p-1 rounded-lg shadow-2xl focus:outline-none focus:shadow-md
            shadow-black-500/50 focus:border-none focus:ring ring-red-950 w-full">
        </div>
    </div>
    <div class="flex justify-center">
        <button type="submit" id="submit" name="submit" class="bg-red-900 text-white py-2 px-20 border-2 border-red-900 rounded-lg shadow-2xl hover:bg-red-950 
        hover:border-2 border-red-950 transition duration-300 focus:ring-2 focus: ring-red-900 mt-7 mb-1">
            <img src="../../images/icons/arrow-right.png" class="icon-login w-6 h-6 md:ml-[-13px] absolute flex invert" alt="arrow icon">
            <div class="md:ml-[13px]">Next</div>
        </button>
    </div>
</form>
