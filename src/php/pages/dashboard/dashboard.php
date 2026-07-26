<?php
session_start();
require_once __DIR__ . '/../../db/roles.php'; // Check Restriction each roles
requireLogin(); // all logged-in users
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');
$username  = htmlspecialchars($_SESSION['username'] ?? 'User');
$role      = $_SESSION['user_role'] ?? 'user';
$is_admin  = getRoleLevel($role) >= ROLE_ADMIN; // show admin stats only to admin or high
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Logo -->
    <link rel="icon" href="../../../images/logo/logo.png">

    <!-- Path Css -->
    <link rel="stylesheet" href="../../../css/tailwind.min.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../../../css/dashboard.css?v=<?php echo time(); ?>">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <title>Dashboard</title>
</head>

<body>
    <div id="layout">

        <!-- Top Bar -->
        <header id="topbar">
            <button onclick="toggleSidebar()" style="background:none;border:none;cursor:pointer;padding:4px;margin-right:12px;">
                <svg width="22" height="22" fill="none" stroke="#fff" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
            <span style="color:#fff;font-weight:600;font-size:15px;">Prem Fitness Gym</span>
        </header>

        <div id="page-body">
            <aside id="sidebar">
                <?php require_once __DIR__ . '/../../components/navbar/nav_dash.php' ?>
            </aside>

            <main id="main-content">
                <!-- Search Bar -->
                <div style="margin-bottom:24px;position:relative;">
                    <svg style="position:absolute;left:12px;top:50%;transform:translateY(-50%);pointer-events:none;" width="16" height="16" fill="none" stroke="#9ca3af" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="8"/><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35"/>
                    </svg>
                    <input id="dashSearch" type="text" placeholder="Search cards, stats..."
                        oninput="dashboardSearch(this.value)"
                        style="width:100%;padding:9px 12px 9px 36px;border:1px solid #000;border-radius:8px;font-size:13px;color:#111827;outline:none;background:#fff;">
                </div>

                <h2 style="font-size:24px;font-weight:700;margin-bottom:4px;">Dashboard</h2>
                <p style="color:black;margin-bottom:24px;">Welcome back, <strong><?php echo $username; ?></strong>.</p>

                <?php if ($is_admin): ?>

                    <!-- Summary Cards -->
                    <div style="display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:20px;margin-bottom:24px;">

                        <!-- Approved -->
                        <div class="dash-card" data-search="approved members" style="background:#fff;border-radius:12px;padding:20px;border:1px solid #e5e7eb;display:flex;align-items:center;gap:16px;">
                            <div style="width:48px;height:48px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <svg width="22" height="22" fill="none" stroke="#16a34a" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <div>
                                <p style="font-size:12px;color:black;margin-bottom:2px;">Approved</p>
                                <p id="card-total" style="font-size:24px;font-weight:800;color:#111827;">-</p>
                            </div>
                        </div>

                        <!-- Pending Approvals -->
                        <div class="dash-card" data-search="pending approvals" style="background:#fff;border-radius:12px;padding:20px;border:1px solid #e5e7eb;display:flex;align-items:center;gap:16px;">
                            <div style="width:48px;height:48px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <svg width="22" height="22" fill="none" stroke="#ca8a04" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div>
                                <p style="font-size:12px;color:black;margin-bottom:2px;">Pending Approvals</p>
                                <p id="card-pending" style="font-size:24px;font-weight:800;color:#111827;">-</p>
                            </div>
                        </div>

                        <!-- Suspended -->
                        <div class="dash-card" data-search="suspended blocked" style="background:#fff;border-radius:12px;padding:20px;border:1px solid #e5e7eb;display:flex;align-items:center;gap:16px;">
                            <div style="width:48px;height:48px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <svg width="22" height="22" fill="none" stroke="#dc2626" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                                </svg>
                            </div>
                            <div>
                                <p style="font-size:12px;color:black;margin-bottom:2px;">Suspended</p>
                                <p id="card-suspended" style="font-size:24px;font-weight:800;color:#111827;">-</p>
                            </div>
                        </div>

                        <!-- Logins Today -->
                        <div class="dash-card" data-search="logins today login" style="background:#fff;border-radius:12px;padding:20px;border:1px solid #e5e7eb;display:flex;align-items:center;gap:16px;">
                            <div style="width:48px;height:48px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <svg width="22" height="22" fill="none" stroke="#1d4ed8" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                                </svg>
                            </div>
                            <div>
                                <p style="font-size:12px;color:black;margin-bottom:2px;">Logins Today</p>
                                <p id="card-logins" style="font-size:24px;font-weight:800;color:#111827;">-</p>
                            </div>
                        </div>

                        <!-- Total Users -->
                        <div class="dash-card" data-search="total users all" style="background:#fff;border-radius:12px;padding:20px;border:1px solid #e5e7eb;display:flex;align-items:center;gap:16px;">
                            <div style="width:48px;height:48px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <svg width="22" height="22" fill="none" stroke="#7f1d1d" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197" />
                                </svg>
                            </div>
                            <div>
                                <p style="font-size:12px;color:black;margin-bottom:2px;">Total Users</p>
                                <p id="card-total-all" style="font-size:24px;font-weight:800;color:#111827;">-</p>
                            </div>
                        </div>
                    </div>

                    <!-- Line chart (full width) -->
                    <div class="dash-card" data-search="new registrations trend chart" style="background:#fff;border-radius:12px;padding:20px;border:1px solid #e5e7eb;margin-bottom:16px;">
                        <p style="font-size:14px;font-weight:700;color:#111827;margin-bottom:4px;">New Registrations</p>
                        <p style="font-size:12px;color:#9ca3af;margin-bottom:16px;">Last 7 days</p>
                        <canvas id="trendChart" height="80"></canvas>
                    </div>

                    <!-- Bar + Donut row -->
                    <div style="display:grid;grid-template-columns:2fr 1fr;gap:16px;margin-bottom:24px;">

                        <!-- Bar chart -->
                        <div class="dash-card" data-search="daily logins login chart bar" style="background:#fff;border-radius:12px;padding:20px;border:1px solid #e5e7eb;">
                            <p style="font-size:14px;font-weight:700;color:#111827;margin-bottom:4px;">Daily Logins</p>
                            <p style="font-size:12px;color:#9ca3af;margin-bottom:16px;">Last 7 days</p>
                            <canvas id="barChart" height="80"></canvas>
                        </div>

                        <!-- Donut chart -->
                        <div class="dash-card" data-search="user status breakdown donut chart" style="background:#fff;border-radius:12px;padding:20px;border:1px solid #e5e7eb;display:flex;flex-direction:column;align-items:center;">
                            <p style="font-size:14px;font-weight:700;color:#111827;margin-bottom:4px;align-self:flex-start;">User Status</p>
                            <p style="font-size:12px;color:#9ca3af;margin-bottom:16px;align-self:flex-start;">Breakdown</p>
                            <canvas id="donutChart" style="max-width:180px;max-height:180px;"></canvas>
                            <div id="donut-legend" style="margin-top:16px;width:100%;"></div>
                        </div>
                    </div>

                <?php else: ?>

                    <!-- Member Stat Cards -->
                    <div style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:20px;margin-bottom:24px;">

                        <!-- Total Logins -->
                        <div class="dash-card" data-search="total logins login count" style="background:#fff;border-radius:12px;padding:20px;border:1px solid #e5e7eb;display:flex;align-items:center;gap:16px;">
                            <div style="width:48px;height:48px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <svg width="22" height="22" fill="none" stroke="#1d4ed8" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                                </svg>
                            </div>
                            <div>
                                <p style="font-size:12px;color:#6b7280;margin-bottom:2px;">Total Logins</p>
                                <p id="member-total-logins" style="font-size:24px;font-weight:800;color:#111827;">-</p>
                            </div>
                        </div>

                        <!-- Logins Today -->
                        <div class="dash-card" data-search="logins today login" style="background:#fff;border-radius:12px;padding:20px;border:1px solid #e5e7eb;display:flex;align-items:center;gap:16px;">
                            <div style="width:48px;height:48px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <svg width="22" height="22" fill="none" stroke="#7f1d1d" stroke-width="2" viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="10"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2" />
                                </svg>
                            </div>
                            <div>
                                <p style="font-size:12px;color:#6b7280;margin-bottom:2px;">Logins Today</p>
                                <p id="member-logins-today" style="font-size:24px;font-weight:800;color:#111827;">-</p>
                            </div>
                        </div>

                        <!-- Account Status -->
                        <div class="dash-card" data-search="account status approved pending suspended" style="background:#fff;border-radius:12px;padding:20px;border:1px solid #e5e7eb;display:flex;align-items:center;gap:16px;">
                            <div style="width:48px;height:48px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <svg width="22" height="22" fill="none" stroke="#16a34a" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div>
                                <p style="font-size:12px;color:#6b7280;margin-bottom:2px;">Account Status</p>
                                <p id="member-status-badge" style="font-size:20px;font-weight:800;color:#111827;">-</p>
                            </div>
                        </div>

                        <!-- Member Since -->
                        <div class="dash-card" data-search="member since joined date" style="background:#fff;border-radius:12px;padding:20px;border:1px solid #e5e7eb;display:flex;align-items:center;gap:16px;">
                            <div style="width:48px;height:48px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <svg width="22" height="22" fill="none" stroke="#ca8a04" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div>
                                <p style="font-size:12px;color:#6b7280;margin-bottom:2px;">Member Since</p>
                                <p id="member-joined" style="font-size:20px;font-weight:800;color:#111827;">-</p>
                            </div>
                        </div>
                    </div>

                    <!-- Member Charts Row -->
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:24px;">

                        <!-- Line chart: personal login trend -->
                        <div class="dash-card" data-search="my login activity trend chart" style="background:#fff;border-radius:12px;padding:20px;border:1px solid #e5e7eb;">
                            <p style="font-size:14px;font-weight:700;color:#111827;margin-bottom:4px;">My Login Activity</p>
                            <p style="font-size:12px;color:#9ca3af;margin-bottom:16px;">Last 7 days</p>
                            <canvas id="memberLineChart" height="110"></canvas>
                        </div>

                        <!-- Bar chart: activity type breakdown -->
                        <div class="dash-card" data-search="my activity breakdown bar chart" style="background:#fff;border-radius:12px;padding:20px;border:1px solid #e5e7eb;">
                            <p style="font-size:14px;font-weight:700;color:#111827;margin-bottom:4px;">My Activity Breakdown</p>
                            <p style="font-size:12px;color:#9ca3af;margin-bottom:16px;">Last 30 days</p>
                            <canvas id="memberBarChart" height="110"></canvas>
                        </div>
                    </div>

                <?php endif; ?>

                <?php require_once __DIR__ . '/../../components/footer/footer.php' ?>
            </main>
        </div>
    </div>

    <script src="../../../js/dashboard.js?v=<?php echo time(); ?>"></script>
    <script>
    function dashboardSearch(q) {
        q = q.trim().toLowerCase();
        document.querySelectorAll('.dash-card').forEach(function(card) {
            if (!q) {
                card.style.opacity = '1';
                card.style.transition = 'opacity 0.2s';
                return;
            }
            // Match against data-search keywords and all text inside the card
            var searchable = (card.dataset.search || '') + ' ' + card.textContent;
            var matches = searchable.toLowerCase().includes(q);
            card.style.opacity = matches ? '1' : '0.25';
            card.style.transition = 'opacity 0.2s';
        });
    }
    </script>
</body>

</html>
