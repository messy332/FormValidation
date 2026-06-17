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
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #fff; color: #111; font-family: sans-serif; }

        #layout { display: flex; flex-direction: column; min-height: 100vh; }

        /* Top bar */
        #topbar {
            position: fixed; top: 0; left: 0; right: 0; height: 52px;
            background: #7f1d1d; display: flex; align-items: center;
            padding: 0 16px; z-index: 100;
        }

        /* Page body below topbar */
        #page-body {
            display: flex; padding-top: 52px; min-height: 100vh;
            transition: padding-left 0.3s ease;
        }

        /* Sidebar */
        #sidebar {
            width: 0; overflow: hidden; flex-shrink: 0;
            background: #111827;
            transition: width 0.3s ease;
            position: fixed; top: 52px; bottom: 0; left: 0;
            z-index: 50; overflow-y: auto;
        }
        #sidebar.open { width: 240px; }

        /* Main content pushed by sidebar */
        #main-content {
            flex: 1; padding: 28px 24px;
            margin-left: 0;
            transition: margin-left 0.3s ease;
        }
        #main-content.pushed { margin-left: 240px; }
    </style>
</head>
<body>

    <div id="layout">

        <!-- Top Bar -->
        <header id="topbar">
            <button onclick="toggleSidebar()" style="background:none;border:none;cursor:pointer;padding:4px;margin-right:12px;">
                <svg width="22" height="22" fill="none" stroke="#fff" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
            <span style="color:#fff;font-weight:600;font-size:15px;">Prem Fitness Gym</span>
        </header>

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

    <script>
        let sidebarOpen = false;

        function toggleSidebar() {
            sidebarOpen = !sidebarOpen;
            document.getElementById('sidebar').classList.toggle('open', sidebarOpen);
            document.getElementById('main-content').classList.toggle('pushed', sidebarOpen);
        }
    </script>

</body>
</html>
