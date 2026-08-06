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
    <?php require_once __DIR__ . '/../../components/navbar/nav_topbar.php'; ?>

        <div id="page-body">
            <aside id="sidebar">
                <?php require_once __DIR__ . '/../../components/navbar/nav_dash.php' ?>
            </aside>

            <main id="main-content">
                <!-- Search Bar -->
                <div class="dash-search-wrap">
                    <svg width="16" height="16" fill="none" stroke="#9ca3af" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="8"/><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35"/>
                    </svg>
                    <input id="dashSearch" type="text" placeholder="Search cards, stats..."
                        oninput="dashboardSearch(this.value)" class="dash-search-input">
                </div>

                <h2 class="page-title">Dashboard</h2>
                <p style="color:black;margin-bottom:24px;">Welcome back, <strong><?php echo $username; ?></strong>.</p>

                <?php if ($is_admin): ?>

                    <!-- Summary Cards -->
                    <div class="stat-cards-5">

                        <!-- Approved -->
                        <div class="stat-card dash-card" data-search="approved members">
                            <div class="stat-card-icon">
                                <svg width="22" height="22" fill="none" stroke="#16a34a" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <div>
                                <p class="stat-card-label" style="color:black;">Approved</p>
                                <p id="card-total" class="stat-card-value">-</p>
                            </div>
                        </div>

                        <!-- Pending Approvals -->
                        <div class="stat-card dash-card" data-search="pending approvals">
                            <div class="stat-card-icon">
                                <svg width="22" height="22" fill="none" stroke="#ca8a04" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div>
                                <p class="stat-card-label" style="color:black;">Pending Approvals</p>
                                <p id="card-pending" class="stat-card-value">-</p>
                            </div>
                        </div>

                        <!-- Suspended -->
                        <div class="stat-card dash-card" data-search="suspended blocked">
                            <div class="stat-card-icon">
                                <svg width="22" height="22" fill="none" stroke="#dc2626" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                                </svg>
                            </div>
                            <div>
                                <p class="stat-card-label" style="color:black;">Suspended</p>
                                <p id="card-suspended" class="stat-card-value">-</p>
                            </div>
                        </div>

                        <!-- Logins Today -->
                        <div class="stat-card dash-card" data-search="logins today login">
                            <div class="stat-card-icon">
                                <svg width="22" height="22" fill="none" stroke="#1d4ed8" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                                </svg>
                            </div>
                            <div>
                                <p class="stat-card-label" style="color:black;">Logins Today</p>
                                <p id="card-logins" class="stat-card-value">-</p>
                            </div>
                        </div>

                        <!-- Total Users -->
                        <div class="stat-card dash-card" data-search="total users all">
                            <div class="stat-card-icon">
                                <svg width="22" height="22" fill="none" stroke="#7f1d1d" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197" />
                                </svg>
                            </div>
                            <div>
                                <p class="stat-card-label" style="color:black;">Total Users</p>
                                <p id="card-total-all" class="stat-card-value">-</p>
                            </div>
                        </div>
                    </div>

                    <!-- Line chart (full width) -->
                    <div class="chart-card dash-card" data-search="new registrations trend chart" style="margin-bottom:16px;">
                        <p class="chart-card-title">New Registrations</p>
                        <p class="chart-card-subtitle">Last 7 days</p>
                        <canvas id="trendChart" height="80"></canvas>
                    </div>

                    <!-- Bar + Donut row -->
                    <div class="chart-row-2-1">

                        <!-- Bar chart -->
                        <div class="chart-card dash-card" data-search="daily logins login chart bar">
                            <p class="chart-card-title">Daily Logins</p>
                            <p class="chart-card-subtitle">Last 7 days</p>
                            <canvas id="barChart" height="80"></canvas>
                        </div>

                        <!-- Donut chart -->
                        <div class="chart-card dash-card" data-search="user status breakdown donut chart" style="display:flex;flex-direction:column;align-items:center;">
                            <p class="chart-card-title" style="align-self:flex-start;">User Status</p>
                            <p class="chart-card-subtitle" style="align-self:flex-start;">Breakdown</p>
                            <canvas id="donutChart" style="max-width:180px;max-height:180px;"></canvas>
                            <div id="donut-legend" style="margin-top:16px;width:100%;"></div>
                        </div>
                    </div>

                <?php else: ?>

                    <!-- Member Stat Cards -->
                    <div class="stat-cards-4">

                        <!-- Total Logins -->
                        <div class="stat-card dash-card" data-search="total logins login count">
                            <div class="stat-card-icon">
                                <svg width="22" height="22" fill="none" stroke="#1d4ed8" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                                </svg>
                            </div>
                            <div>
                                <p class="stat-card-label">Total Logins</p>
                                <p id="member-total-logins" class="stat-card-value">-</p>
                            </div>
                        </div>

                        <!-- Logins Today -->
                        <div class="stat-card dash-card" data-search="logins today login">
                            <div class="stat-card-icon">
                                <svg width="22" height="22" fill="none" stroke="#7f1d1d" stroke-width="2" viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="10"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2" />
                                </svg>
                            </div>
                            <div>
                                <p class="stat-card-label">Logins Today</p>
                                <p id="member-logins-today" class="stat-card-value">-</p>
                            </div>
                        </div>

                        <!-- Account Status -->
                        <div class="stat-card dash-card" data-search="account status approved pending suspended">
                            <div class="stat-card-icon">
                                <svg width="22" height="22" fill="none" stroke="#16a34a" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div>
                                <p class="stat-card-label">Account Status</p>
                                <p id="member-status-badge" style="font-size:20px;font-weight:800;color:#111827;">-</p>
                            </div>
                        </div>

                        <!-- Member Since -->
                        <div class="stat-card dash-card" data-search="member since joined date">
                            <div class="stat-card-icon">
                                <svg width="22" height="22" fill="none" stroke="#ca8a04" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div>
                                <p class="stat-card-label">Member Since</p>
                                <p id="member-joined" style="font-size:20px;font-weight:800;color:#111827;">-</p>
                            </div>
                        </div>
                    </div>

                    <!-- Member Charts Row -->
                    <div class="chart-row-2">

                        <!-- Line chart: personal login trend -->
                        <div class="chart-card dash-card" data-search="my login activity trend chart">
                            <p class="chart-card-title">My Login Activity</p>
                            <p class="chart-card-subtitle">Last 7 days</p>
                            <canvas id="memberLineChart" height="110"></canvas>
                        </div>

                        <!-- Bar chart: activity type breakdown -->
                        <div class="chart-card dash-card" data-search="my activity breakdown bar chart">
                            <p class="chart-card-title">My Activity Breakdown</p>
                            <p class="chart-card-subtitle">Last 30 days</p>
                            <canvas id="memberBarChart" height="110"></canvas>
                        </div>
                    </div>

                <?php endif; ?>

                <?php require_once __DIR__ . '/../../components/footer/footer.php' ?>
            </main>
        </div>
    </div>

    <script src="../../../js/dashboard.js?v=<?php echo time(); ?>"></script>
</body>

</html>
