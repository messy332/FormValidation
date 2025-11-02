<?php
/**
 * LOGIN PAGE
 * 
 * Purpose: Displays the login form and handles user authentication
 * Features: Session checking, cache prevention, responsive design
 */

// ==========================================
// SECURITY CHECK: PREVENT ALREADY LOGGED IN USERS
// ==========================================
// Step 1: Start session to check if user is already logged in
session_start();

// Step 2: If user is already logged in, redirect them to home page
// This prevents logged-in users from seeing the login form again
if (isset($_SESSION['username'])) {
    header("Location: ../pages/home.php");  // Send them to home page
    exit;  // Stop executing this page
}

// ==========================================
// SECURITY: PREVENT BROWSER CACHING
// ==========================================
// These headers prevent browsers from caching this page
// This stops users from using "back" button to return to login after logout

header('Cache-Control: no-cache, no-store, must-revalidate'); // Modern browsers
header('Pragma: no-cache');                                   // Older browsers  
header('Expires: 0');                                         // Proxy servers
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <!-- ==========================================
         PAGE METADATA AND CONFIGURATION
         ========================================== -->
    
    <!-- Basic page settings -->
    <meta charset="UTF-8">                                    <!-- Character encoding for text -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">  <!-- Mobile responsiveness -->
    <meta http-equiv="X-UA-Compatible" content="IE=edge">     <!-- Internet Explorer compatibility -->

    <!-- Additional cache prevention (backup to PHP headers) -->
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">

    <!-- ==========================================
         EXTERNAL RESOURCES AND STYLING
         ========================================== -->
    
    <!-- Website icon (appears in browser tab) -->
    <link rel="icon" href="../../images/logo/logo.png">

    <!-- TailwindCSS framework for styling -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Custom CSS files (with cache-busting timestamps) -->
    <link rel="stylesheet" href="../../css/media.css?v=<?php echo time(); ?>">      <!-- Media queries -->
    <link rel="stylesheet" href="../../css/login.css?v=<?php echo time(); ?>">     <!-- Login-specific styles -->
    <link rel="stylesheet" href="../../css/index.css?v=<?php echo time(); ?>">     <!-- General styles -->

    <!-- Icon libraries for UI elements -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@latest/css/boxicons.min.css">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
    
    <!-- Page title (appears in browser tab) -->
    <title>Login Form</title>
</head>

<body class="insert-0 bg-[url(../../images/bg/bcg.png)] bg-no-repeat bg-top bg-cover -z-10 overflow-hidden">
    <div id="lock-overlay" class="fixed inset-0 z-50 cursor-not-allowed" style="display:none;" aria-hidden="true"></div>
    <div class="absolute inset-0 bg-white/20 -z-10"></div>
    <div id="login-wrapper">

        <!-- navbar path -->
        <div class="z-40">
            <?php require_once '../components/navbar/nav_login.php' ?>
        </div>
        <!-- Left Side: Form -->
        <div class="left-text grid grid-cols-2 sm:grid-cols-2 gap-5 p-6">
            <div class="form-padding mx-auto mt-[100px] box-shadow bg-gray-100 shadow-lg border-red-950 border-2 box-shadow sm:p-10 rounded-lg shadow-md sm:w-[300px] lg:w-[320px] sm:h-[400px] lg:h-[400px] h-auto">
                <?php require_once __DIR__ . '/../components/form/form_login.php' ?>
            </div>

            <!-- right side images -->
            <div class="flex h-screen object-left-top mt-[-125px] mr-[-25px] relative items-start">
                <img class="w-full h-full object-cover bg-white/20 -z-10"
                    id="imgs-border"
                    src="../../images/bg/image_right.jpg"
                    alt="Background image">

                <!-- arrow right and left -->
                <div class="absolute inset-6 flex justify-end gap-10 items-end px-4 invert">
                    <span>
                        <img class="bg-black/20 rounded-full border-2 border-white-900" id="imgs-left" name="imgs-left" src="../../images/icons/arrow-left-stroke.png" alt="">
                    </span>
                    <span>
                        <img class="bg-black/20 rounded-full border-2 border-white-900" id="imgs-right" name="imgs-right" src="../../images/icons/arrow-right-stroke.png" alt="">
                    </span>
                </div>

                <!-- background text -->
                <div class="tagline ml-[190px] py-10 sm:py-20 font-semibold sm:text-6xl lg:text-sm absolute">
                    <p class="text-font text-gray-200 mt-[300px] text-lg">
                        <span id="tagline" name="tagline" class="flex text-justify text-4xl mb-[10px]">
                            Track Your Progress!
                        </span>
                        <span id="benefits">Benefits of Working Out:<br> </span>
                        <span class="px-7" id="image-message"><img class="invert absolute w-6 h-6 animate-bounce shadow-lg" src="../../images/icons/arrow-right-stroke.png" alt="">
                            Helps achieve your fitness goals<br>
                        </span>
                    </p>
                </div>

            </div>
        </div>

        <!-- Footer Path -->
        <?php require_once __DIR__ . '/../components/footer/footer.php' ?>

        <!-- Java Script Path -->
        <script src="../../js/utils.js?v=<?php echo time(); ?>"></script>
        <script src="../../js/login.js?v=<?php echo time(); ?>"></script>
</body>

</div>

</html>