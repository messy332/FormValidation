<?php
ini_set('session.cookie_httponly', '1');
ini_set('session.cookie_secure', (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? '1' : '0');
ini_set('session.cookie_samesite', 'Lax');
ini_set('session.use_strict_mode', '1');
// session to check if user is already logged in
session_start();

// If user is already logged in, redirect them to dashboard page
// This prevents logged-in users from seeing the login form again
if (isset($_SESSION['username'])) {
    header("Location: ../pages/dashboard/dashboard.php");  // Send them to dashboard page
    exit;  // Stop executing this page
}

// prevent browsers from caching this page
// This stops users from using "back" button to return to login after logout
header('Cache-Control: no-cache, no-store, must-revalidate'); // Modern browsers
header('Pragma: no-cache');                                   // Older browsers  
header('Expires: 0');                                         // Proxy servers
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Basic page settings -->
    <meta charset="UTF-8">    
    <meta name="description" content="Gym Management System">
    <meta property="oq:title" content="Prem Fitness Gym"><!-- Character encoding for text -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">  <!-- Mobile responsiveness -->
    <meta http-equiv="X-UA-Compatible" content="IE=edge">     <!-- Internet Explorer compatibility -->
    
    <!-- Additional cache prevention (backup to PHP headers) -->
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    
    <!-- Website icon (appears in browser tab) -->
    <link rel="icon" href="../../images/logo/logo.png">
    
    <!-- TailwindCSS framework for styling -->
    <link rel="stylesheet" href="../../css/tailwind.min.css">
    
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
<body class="insert-0 -z-10 overflow-hidden">
    <div id="lock-overlay" class="fixed inset-0 z-50 cursor-not-allowed" style="display:none;" aria-hidden="true"></div>
    <div class="absolute inset-0 bg-white/20 -z-10"></div>
    <div id="login-wrapper">

        <!-- navbar path -->
        <div class="z-40">
            <?php require_once '../components/navbar/nav_login.php' ?>
        </div>

        <!-- Left Side: Form -->
        <div class="left-text grid grid-cols-2 sm:grid-cols-2 gap-5 p-6">
            <div class="form-padding mx-auto mt-[80px] box-shadow bg-gray-100 shadow-lg border-red-950 border-2 box-shadow sm:p-10 rounded-lg shadow-md sm:w-[300px] 
            lg:w-[320px] min-h-[300px] max-h-[440px] h-auto flex flex-col">
            
            <!-- Path Login -->
                <?php require_once __DIR__ . '/../components/form/form_login.php' ?> <!--Login Form Path-->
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
                        <img class="bg-black/20 rounded-full border-2 border-white-900" id="imgs-left" name="imgs-left" src="../../images/icons/arrow-left-stroke.png" 
                        alt="image1.png">
                    </span>
                                        <span>
                        <img class="bg-black/20 rounded-full border-2 border-white-900" id="imgs-right" name="imgs-right" src="../../images/icons/arrow-right-stroke.png"
                        alt="image2.png">
                    </span>
                </div>
                <!-- background text -->
                <div class="tagline ml-[190px] py-10 sm:py-20 font-semibold sm:text-6xl lg:text-sm absolute">
                    <p class="text-font text-gray-200 mt-[300px] text-lg">
                        <span id="tagline" name="tagline" class="flex text-justify text-4xl mb-[10px]">
                            Track Your Progress!
                        </span>
                        <span id="benefits">Benefits of Working Out:<br> </span>
                        <span class="px-7" id="image-message"><img class="invert absolute w-6 h-6 animate-bounce shadow-lg" src="../../images/icons/arrow-right-stroke.png" 
                        alt="image3.png">
                            Helps achieve your fitness goals<br>
                        </span>
                    </p>
                </div>
            </div>
        </div>

        <!-- Footer Path -->
        <?php require_once __DIR__ . '/../components/footer/footer.php' ?>

    </div> <!-- /#login-wrapper -->

    <!-- Java Script Path -->
    <script src="../../js/login.js?v=<?php echo time(); ?>"></script>
</body>
</html>
