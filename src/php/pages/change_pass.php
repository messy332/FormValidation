<?php
// Start session for change password flow
session_start();
// Check if user is already fully logged in (has username session)
if (isset($_SESSION['username'])) {
    // User is already logged in, redirect to home page
    header("Location: ../pages/home.php");
    exit;
}
// Check if user came from forgot password flow (must have user_id but not username)
if (!isset($_SESSION['user_id']) || !isset($_SESSION['temp_username'])) {
    // No user_id or temp_username means they didn't complete forgot password verification
    header("Location: ../pages/forgot_pass.php");
    exit;
}

// Get user info for display
$display_username_raw = $_SESSION['temp_username'];
$display_id_value = (string) $_SESSION['user_id'];

// Mask username the same way as ID — show first 2 and last 2 chars, asterisks in between
$ulen = strlen($display_username_raw);
if ($ulen <= 4) {
    $display_username = str_repeat('*', $ulen);
} else {
    $display_username = substr($display_username_raw, 0, 2)
        . str_repeat('*', $ulen - 4)
        . substr($display_username_raw, -2);
}

$display_id_parts = explode('-', $display_id_value);
if (count($display_id_parts) > 1) {
    $display_id = implode('-', array_map(function ($part, $index) use ($display_id_parts) {
        if ($index === 0) return substr($part, 0, 2) . str_repeat('*', max(0, strlen($part) - 2));
        if ($index === count($display_id_parts) - 1) return str_repeat('*', max(0, strlen($part) - 2)) . substr($part, -2);
        return str_repeat('*', strlen($part));
    }, $display_id_parts, array_keys($display_id_parts)));
} else {
    $display_id = strlen($display_id_value) > 4
        ? substr($display_id_value, 0, 2) . str_repeat('*', strlen($display_id_value) - 4) . substr($display_id_value, -2)
        : str_repeat('*', strlen($display_id_value));
}
// Prevent caching
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="../../images/logo/logo.png">
    <title>Change Password</title>
    <!-- Tailwindcss -->
    <link rel="stylesheet" href="../../css/tailwind.min.css">
    <!-- JavaScript files -->
    <script src="../../js/change_pass.js?v=<?php echo time(); ?>" defer></script>
    <!-- CSS -->
    <link rel="stylesheet" href="../../css/media.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../../css/login.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../../css/index.css?v=<?php echo time(); ?>">
</head>
<body class="inset-0 overflow-x-hidden">
    <div class="absolute inset-0 bg-white/30 -z-10"></div>
    <div id="login-wrapper" class="min-h-screen flex flex-col">
        <!-- Navbar -->
        <div class="z-40">
            <?php require_once __DIR__ . '/../components/navbar/nav_register.php' ?>
        </div>
        <div class="flex items-center justify-center flex-1 p-6">
            <!-- Left Side: Form -->
            <div class="mx-auto bg-gray-100 shadow-lg border-red-950 border-2 py-6 px-5 sm:py-10 sm:px-5 rounded-lg sm:w-[380px] lg:w-[450px] min-h-[360px] lg:min-h-[400px]">
                <?php require_once __DIR__ . '/../components/form/form_change_pass.php' ?>
            </div>
        </div>
        <!-- footer -->
        <?php require_once __DIR__ . '/../components/footer/footer.php' ?>
    </div>
    <script src="../../js/change_pass.js?v=<?php echo time(); ?>"></script>
</body>
</html>