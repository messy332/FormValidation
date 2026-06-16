<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: ../../pages/login.php");
    exit;
}
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="../../../images/logo/logo.png">
    <link rel="stylesheet" href="../../../css/tailwind.min.css">
    <title>Dashboard - Prem Fitness</title>
</head>
<body class="bg-gray-950 min-h-screen text-white">

    <!-- Navbar -->
    <nav class="bg-red-950 px-6 py-4 flex justify-between items-center">
        <h1 class="text-xl font-semibold text-gray-100">Prem Fitness Gym</h1>
        <div class="flex items-center gap-6">
            <span class="text-gray-300">Welcome, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong></span>
            <a href="../../db/db_login.php?logout=1"
               onclick="window.location.replace('../../db/db_login.php?logout=1'); return false;"
               class="bg-gray-800 hover:bg-gray-700 px-4 py-2 rounded-lg text-sm transition-all">
                Logout
            </a>
        </div>
    </nav>

    <!-- Content -->
    <main class="max-w-7xl mx-auto px-6 py-12">
        <h2 class="text-4xl font-bold mb-2">Dashboard</h2>
        <p class="text-gray-400">Manage your fitness journey from here.</p>
    </main>

</body>
</html>
