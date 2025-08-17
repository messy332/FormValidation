<?php
try{
    require_once('con_reg.php');
}catch(PDOException $e){
    die('Connection Failed!' .$e->getMessage());
    exit();
}

ob_start(function ($buffer) {
    // Only collapse multiple spaces outside attributes
    return preg_replace_callback(
        '/class="[^"]*"(*SKIP)(*F)|\s{2,}/',
        function ($m) {
            return ' ';
        },
        $buffer
    );
});
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link rel="icon" href="../images/logo/logo.png">

    <!-- Tailwindcss -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- CSS -->
    <link rel="stylesheet" href="../css/register.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../css/media.css?v=<?php echo time(); ?>">

    <title>Registration Form</title>
</head>

<body class="insert-0 bg-[url(../images/bg/bcg.png)] bg-no-repeat bg-top bg-cover -z-10">
    <div class="absolute inset-0 bg-white/20 -z-10"></div>

    <!-- Navbar -->
    <div class="relative flex flex-col sm:flex-row sm:justify-between sm:items-center bg-gray-300 z-10 p-4 sm:p-3">
        <nav class="name flex flex-col sm:flex-row sm:items-center ml-4 sm:ml-6 md:ml-4 w-full">
            <!-- <img src="../images/logo.png" class="w-16 h-auto mb-2 sm:mb-0" alt="logo.png"> -->
            <h2 class="logo-name ml-0 sm:ml-4 font-extrabold text-xl sm:text-2xl text-red-950">Prem Fitness Gym</h2>
            <div class="flex mt-2 sm:mt-0 flex flex-col sm:flex-row gap-5 sm:gap-6 md:mr-7 sm:mr-7 sm:ml-auto">
                <a href="#"
                    class="flex bg-red-950 px-6 py-2 rounded-lg text-center border border-red-950 hover:bg-red-900 hover:border border-red-200 focus:ring-2 focus: ring-red-950 transition duration-300">
                    HOME
                </a>
                <a href="../php/login.php"
                    class="flex bg-red-950 px-6 py-2 rounded-lg text-center border border-red-950 hover:bg-red-900 hover:border border-red-200 transition focus:ring-2 focus: ring-red-950 duration-300">
                    LOGIN
                </a>
            </div>
        </nav>
    </div>

    <!-- form -->
    <div class="box-shadow flex justify-center bg-gray-200 rounded-lg border-2 border-red-950 p-6 w-full max-w-5xl max-h-15 mt-3 mx-auto">
        <form action="con_reg.php" class="w-full">
            <div class="condition flex flex-col items-center text-red-950 z-10">
                <h2 class="reg-text-shadow text-xl sm:text-2xl font-bold border-2 border-red-950 w-full py-2 shadow-2xl rounded-lg  text-center">
                    Registration Form
                </h2>
                <!-- <p class="reg-text-shadow-tag text-sm">Enter the details to move next</p> -->
                <!-- <p class="w-full font-bold mt-2 text-base sm:text-lg text-left">Personal Information</p> -->
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-6">
                <div>
                    <label for="id" class="block -mt-1 text-sm font-medium text-red-950">ID No.*</label>
                    <input id="id" name="id" type="text" required class="border-2 border-red-950 p-1 shadow-2xl rounded-lg focus:outline-none focus:shadow-md shadow-black-500/50 focus:ring-1 ring-red-950 w-full" placeholder="xxxx-xxxx">
                </div>
                <div>
                    <label for="first_name" class="block -mt-1 text-sm font-medium text-red-950">First Name*</label>
                    <input id="first_name" name="first_name" type="text" required class="border-2 shadow-2xl border-red-950 p-1 rounded-lg focus:outline-none focus:shadow-md shadow-black-500/50 focus:ring-1 ring-red-950 w-full">
                </div>
                <div>
                    <label for="middle_initial" class="block -mt-1 text-sm font-medium text-red-950">Middle Initial</label>
                    <input id="middle_initial" name="middle_initial" type="text" required class="border-2 shadow-2xl border-red-950 p-1 rounded-lg focus:outline-none focus:shadow-md shadow-black-500/50 focus:ring-1 ring-red-950 w-full">
                </div>
                <div>
                    <label for="last_name" class="block -mt-1 text-sm font-medium text-red-950">Last Name*</label>
                    <input id="last_name" name="id" type="text" required class="border-2 border-red-950 p-1 shadow-2xl rounded-lg focus:outline-none focus:shadow-md shadow-black-500/50 focus:ring-1 ring-red-950 w-full">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-5">
                <div>
                    <label for="extension_name" class="block -mt-1 text-sm font-medium text-red-950">Extension Name</label>
                    <select id="extension_name" name="extension_name" class="label border-2 border-red-950 p-1 shadow-2xl rounded-lg focus:outline-none focus:shadow-md shadow-black-500/50 focus:ring-1 ring-red-950 w-full">
                        <option value="">Ext. Name</option>
                        <option value="Jr.">Jr.</option>
                        <option value="I">I</option>
                        <option value="II">II</option>
                        <option value="III">III</option>
                        <option value="IV">IV</option>
                        <option value="V">V</option>
                        <option value="VI">VI</option>
                        <option value="X">X</option>
                    </select>
                </div>
                <div>
                    <label for="sex" class="block -mt-1 text-sm font-medium text-red-950">Sex*</label>
                    <select id="sex" name="sex" class="label border-2 border-red-950 p-1 rounded-lg shadow-2xl focus:outline-none focus:shadow-md shadow-black-500/50 focus:ring-1 ring-red-950 w-full">
                        <!-- <select class="border-none bg-red-950 text-white p-2 rounded"> -->
                        <option value="">Select Sex</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>

                    </select>
                </div>
                <div>
                    <label for="birthdate" class="block -mt-1 text-sm font-medium text-red-950">Birthdate*</label>
                    <input id="birthdate" name="birthdate" type="date" required class="label border-2 shadow-2xl border-red-950 p-1 rounded-lg focus:outline-none focus:shadow-md shadow-black-500/50 focus:ring-1 ring-red-950 w-full" onchange="calculateAge()">
                </div>
                <div>
                    <label for="age" class="block -mt-1 text-sm font-medium text-red-950">Age*</label>
                    <input id="age" name="age" type="text" readonly class="border-2 border-red-950 p-1 shadow-2xl rounded-lg focus:outline-none focus:shadow-md shadow-black-500/50 focus:ring-1 ring-red-950 w-full">
                </div>
            </div>
            <div>
                <p class="w-full font-bold mt-4 mb-1 text-base sm:text-lg text-left text-red-950">Address</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label for="purok" class="block -mt-1 text-sm font-medium text-red-950">Purok*</label>
                    <input id="purok" name="purok" type="text" required class="border-2 border-red-950 p-1 shadow-2xl rounded-lg focus:outline-none focus:shadow-md shadow-black-500/50 focus:ring-1 ring-red-950 w-full">
                </div>
                <div>
                    <label for="barangay" class="block -mt-1 text-sm font-medium text-red-950">Barangay*</label>
                    <input id="barangay" name="barangay" type="text" required class="border-2 border-red-950 p-1 shadow-2xl rounded-lg focus:outline-none focus:shadow-md shadow-black-500/50 focus:ring-1 ring-red-950 w-full">
                </div>
                <div>
                    <label for="city" class="block -mt-1 text-sm font-medium text-red-950">City*</label>
                    <input id="city" name="city" type="text" required class="border-2 border-red-950 p-1 rounded-lg shadow-2xl focus:outline-none focus:shadow-md shadow-black-500/50 focus:ring-1 ring-red-950 w-full">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mt-5">
                <div>
                    <label for="province" class="block -mt-1 text-sm font-medium text-red-950">Province*</label>
                    <input id="province" name="province" type="text" required class="border-2 border-red-950 p-1 shadow-2xl rounded-lg focus:outline-none focus:shadow-md shadow-black-500/50 focus:ring-1 ring-red-950 w-full">
                </div>
                <div>
                    <label for="country" class="block -mt-1 text-sm font-medium text-red-950">Country*</label>
                    <input id="country" name="country" type="text" required class="border-2 border-red-950 p-1 shadow-2xl rounded-lg focus:outline-none focus:shadow-md shadow-black-500/50 focus:ring-1 ring-red-950 w-full">
                </div>
                <div>
                    <label for="zipcode" class="block -mt-1 text-sm font-medium text-red-950">Zip Code*</label>
                    <input id="zipcode" name="zipcode" type="text" required class="border-2 border-red-950 p-1 shadow-2xl rounded-lg focus:outline-none focus:outline-none focus:shadow-md shadow-black-500/50 focus:ring-1 ring-red-950 w-full">
                </div>
            </div>

            <div>
                <p class="w-full font-bold mt-4 text-base sm:text-lg text-left text-red-950 ">Credentials</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-1">
                <div>
                    <label for="email" class="block -mt-1 text-sm font-medium text-red-950">Email Address*</label>
                    <input id="email" name="email" type="text" required class="border-2 border-red-950 p-1 rounded-lg shadow-2xl focus:outline-none focus:outline-none focus:shadow-md shadow-black-500/50 focus:ring-1 ring-red-950 w-full">
                </div>
                <div>
                    <label for="username" class="block -mt-1 text-sm font-medium text-red-950">Username*</label>
                    <input id="username" name="username" type="text" required class="border-2 border-red-950 p-1 rounded-lg shadow-2xl focus:outline-none focus:outline-none focus:shadow-md shadow-black-500/50 focus:ring-1 ring-red-950 w-full">
                </div>
                <div>
                    <label for="password" class="block -mt-1 text-sm font-medium text-red-950">Password*</label>
                    <input id="password" name="password" type="text" required class="border-2 border-red-950 p-1 rounded-lg shadow-2xl focus:outline-none focus:outline-none focus:shadow-md shadow-black-500/50 focus:ring-1 ring-red-950 w-full">
                </div>
                <div>
                    <label for="re-password" class="block -mt-1 text-sm font-medium text-red-950">Re-enter Password*</label>
                    <input id="re-password" name="re-password" type="text" required class="border-2 border-red-950 p-1 rounded-lg shadow-2xl focus:outline-none focus:shadow-md shadow-black-500/50 focus:ring-1 ring-red-950 w-full">
                </div>
            </div>
            <div class="flex justify-center">
                <button type="submit" id="submit" class="bg-red-900 text-white py-2 px-20 border-2 border-red-900 rounded-lg shadow-2xl hover:bg-red-950 hover:border-2 border-red-950 transition duration-300 focus:ring-2 focus: ring-red-900 mt-6 mb-1">
                    Register
                </button>
            </div>
            <div class="text-center -mb-2">
                <p class="text-xs font-medium">
                    Already have an account?
                    <a href="../php/login.php" class="text-red-950 font-bold hover:text-red-900 hover:font-bold">Sign In</a>
                </p>
                <!-- <div class="footer fixed bottom-9 left-0 w-full flex justify-center p-4 text-sm">
                    <div class="condition flex sm:flex-row flex-col gap-1">
                        <span><a href="#" class="">Policy</a> |</span>
                        <span><a href="#" class="">Terms and Conditions</a> |</span>
                        <span><a href="#" class="">Contact Us</a></span>
                    </div>
                </div> -->
        </form>
    </div>

    <!------------------------------------------------------------------FOOTER-------------------------------------------------------------------->
    <footer>


        <div class="footer fixed bottom-0 left-0 w-full flex flex-col sm:flex-row justify-center sm:justify-between items-center bg-red-950 z-10 p-4">
            <p class="text-sm text-center text-white w-full">&copy; 2025 Prem Fitness Gym. All Right Reserved.</p>
        </div>
    </footer>
</body>