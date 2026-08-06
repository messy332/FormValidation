<?php
session_start();
require_once __DIR__ . '/../../db/roles.php';
requireMinRole('super_admin'); // restrict to super_admin only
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

    <!-- Path Css -->
    <link rel="stylesheet" href="../../../css/tailwind.min.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../../../css/dashboard.css?v=<?php echo time(); ?>">
    <title>User Management</title>

</head>

<body>

    <div id="layout">
    <?php require_once __DIR__ . '/../../components/navbar/nav_topbar.php'; ?>
        <div id="page-body">

            <!-- Path Sidebar -->
            <aside id="sidebar">
                <?php require_once __DIR__ . '/../../components/navbar/nav_dash.php' ?>
            </aside>

            <!-- Main Content -->
            <main id="main-content">
                <h2 style="font-size:24px;font-weight:700;margin-bottom:6px;">Dashboard</h2>
                <p style="color:#9ca3af;">Manage your fitness journey from here.</p>

                <!-- Footer -->
                <?php require_once __DIR__ . '/../../components/footer/footer.php' ?>

            </main>
        </div>

    </div>
    <!-- Js Path -->
    <script src="../../../js/dashboard.js?v=<?php echo time(); ?>"></script>

</body>

</html>