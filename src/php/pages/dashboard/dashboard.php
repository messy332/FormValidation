<?php
session_start();
require_once __DIR__ . '/../../db/roles.php';
requireLogin();
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');
$username = htmlspecialchars($_SESSION['username'] ?? 'User');
$role     = $_SESSION['user_role'] ?? 'user';
$is_admin = getRoleLevel($role) >= ROLE_ADMIN;
$is_super = getRoleLevel($role) >= ROLE_SUPER_ADMIN;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="../../../images/logo/logo.png">
    <link rel="stylesheet" href="../../../css/tailwind.min.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../../../css/dashboard.css?v=<?php echo time(); ?>">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <title>Dashboard</title>
</head>
<body>
<div id="layout">
    <?php require_once __DIR__ . '/../../components/navbar/nav_topbar.php'; ?>
    <div id="page-body">
        <aside id="sidebar">
            <?php require_once __DIR__ . '/../../components/navbar/nav_dash.php'; ?>
        </aside>

        <div id="dashboard-body">
            <main id="main-content">

                <!-- Search -->
                <div class="dash-search-wrap" style="display:none;">
                    <svg width="15" height="15" fill="none" stroke="#aaa" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="8"/><path stroke-linecap="round" d="M21 21l-4.35-4.35"/>
                    </svg>
                    <input id="dashSearch" type="text" placeholder="Search cards, stats..."
                        oninput="dashboardSearch(this.value)" class="dash-search-input">
                </div>

                <?php if ($is_admin): ?>
                <!-- ── ADMIN QUICK ACCESS ─────────────────────────── -->
                <?php if ($is_super): ?>
                <div class="quick-access-header">
                    <span class="quick-access-title">Quick Access</span>
                    <button class="quick-access-more">···</button>
                </div>
                <div class="quick-access-grid" style="margin-bottom:24px;">
                    <a href="del_req.php" class="qa-card dash-card" data-search="deletion requests pending">
                        <div class="qa-icon">
                            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                        </div>
                        <p class="qa-title">Deletion Requests</p>
                        <p class="qa-meta" id="qa-del-meta">Loading...</p>
                    </a>
                    <a href="archieve.php" class="qa-card dash-card" data-search="archive records">
                        <div class="qa-icon">
                            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
                            </svg>
                        </div>
                        <p class="qa-title">Archive</p>
                        <p class="qa-meta" id="qa-arc-meta">Loading...</p>
                    </a>
                    <a href="req.php" class="qa-card dash-card" data-search="access requests open">
                        <div class="qa-icon">
                            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <p class="qa-title">Access Requests</p>
                        <p class="qa-meta" id="qa-req-meta">Loading...</p>
                    </a>
                    <a href="logs.php" class="qa-card dash-card" data-search="audit exports logs">
                        <div class="qa-icon">
                            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <p class="qa-title">Audit Exports</p>
                        <p class="qa-meta">Activity logs</p>
                    </a>
                </div>
                <?php endif; ?>

                <!-- Dashboard header -->
                <h2 class="page-title">Dashboard</h2>
                <p class="page-subtitle">Welcome back, <strong><?php echo $username; ?></strong>.</p>

                <!-- Admin Stat Cards -->
                <div class="stat-cards-5">
                    <div class="stat-card dash-card" data-search="approved members">
                        <div class="stat-card-icon">
                            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <p class="stat-card-label">Approved</p>
                        <p id="card-total" class="stat-card-value">-</p>
                        <p class="stat-card-sub positive" id="card-total-sub">+1 this week</p>
                    </div>
                    <div class="stat-card dash-card" data-search="pending approvals">
                        <div class="stat-card-icon">
                            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <p class="stat-card-label">Pending Approvals</p>
                        <p id="card-pending" class="stat-card-value">-</p>
                        <p class="stat-card-sub neutral">awaiting review</p>
                    </div>
                    <div class="stat-card dash-card" data-search="suspended blocked">
                        <div class="stat-card-icon">
                            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                            </svg>
                        </div>
                        <p class="stat-card-label">Suspended</p>
                        <p id="card-suspended" class="stat-card-value">-</p>
                        <p class="stat-card-sub neutral">no change</p>
                    </div>
                    <div class="stat-card dash-card" data-search="logins today">
                        <div class="stat-card-icon">
                            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                            </svg>
                        </div>
                        <p class="stat-card-label">Logins Today</p>
                        <p id="card-logins" class="stat-card-value">-</p>
                        <p class="stat-card-sub positive" id="card-logins-sub">+2 vs yesterday</p>
                    </div>
                    <div class="stat-card dash-card" data-search="total users all">
                        <div class="stat-card-icon">
                            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197"/>
                            </svg>
                        </div>
                        <p class="stat-card-label">Total Users</p>
                        <p id="card-total-all" class="stat-card-value">-</p>
                        <p class="stat-card-sub neutral">since Aug 8</p>
                    </div>
                </div>

                <!-- Charts row -->
                <div class="chart-row-3" style="margin-bottom:20px;">
                    <div class="chart-card dash-card" data-search="new registrations trend">
                        <p class="chart-card-title">New Registrations</p>
                        <p class="chart-card-subtitle">Last 7 days</p>
                        <div style="position:relative;height:200px;">
                            <canvas id="trendChart"></canvas>
                        </div>
                    </div>
                    <div class="chart-card dash-card" data-search="daily logins bar chart">
                        <p class="chart-card-title">Daily Logins</p>
                        <p class="chart-card-subtitle">Last 7 days</p>
                        <div style="position:relative;height:200px;">
                            <canvas id="barChart"></canvas>
                        </div>
                    </div>
                    <div class="chart-card dash-card" data-search="user status breakdown donut" style="align-items:center;">
                        <p class="chart-card-title" style="align-self:flex-start;">User Status</p>
                        <p class="chart-card-subtitle" style="align-self:flex-start;">Breakdown</p>
                        <div style="position:relative;height:180px;width:180px;">
                            <canvas id="donutChart"></canvas>
                        </div>
                        <div id="donut-legend" style="margin-top:14px;width:100%;"></div>
                    </div>
                </div>

                <!-- Second charts row (admin extra) -->
                <div class="chart-row-3">
                    <div class="chart-card dash-card" data-search="role distribution radar">
                        <p class="chart-card-title">Role Distribution</p>
                        <p class="chart-card-subtitle">User hierarchy</p>
                        <div style="position:relative;height:200px;">
                            <canvas id="radarChart"></canvas>
                        </div>
                    </div>
                    <div class="chart-card dash-card" data-search="approval rate gauge">
                        <p class="chart-card-title">Approval Rate</p>
                        <p class="chart-card-subtitle">Current period</p>
                        <div style="position:relative;height:200px;">
                            <canvas id="gaugeChart"></canvas>
                        </div>
                    </div>
                    <div class="chart-card dash-card" data-search="cumulative user growth area">
                        <p class="chart-card-title">Cumulative User Growth</p>
                        <p class="chart-card-subtitle">Overall growth over time</p>
                        <div style="position:relative;height:200px;">
                            <canvas id="areaChart"></canvas>
                        </div>
                    </div>
                </div>

                <?php else: ?>
                <!-- ── MEMBER VIEW ───────────────────────────────── -->
                <h2 class="page-title">Dashboard</h2>
                <p class="page-subtitle">Welcome back, <strong><?php echo $username; ?></strong>.</p>

                <div class="stat-cards-4">
                    <div class="stat-card dash-card" data-search="total logs logins">
                        <div class="stat-card-icon">
                            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                            </svg>
                        </div>
                        <p class="stat-card-label">Total Logs</p>
                        <p id="member-total-logins" class="stat-card-value">-</p>
                    </div>
                    <div class="stat-card dash-card" data-search="logins today">
                        <div class="stat-card-icon">
                            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="10"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2"/>
                            </svg>
                        </div>
                        <p class="stat-card-label">Logins Today</p>
                        <p id="member-logins-today" class="stat-card-value">-</p>
                    </div>
                    <div class="stat-card dash-card" data-search="account status approved">
                        <div class="stat-card-icon">
                            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <p class="stat-card-label">Account Status</p>
                        <p id="member-status-badge" class="stat-card-value" style="font-size:20px;">-</p>
                    </div>
                    <div class="stat-card dash-card" data-search="member since joined">
                        <div class="stat-card-icon">
                            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <p class="stat-card-label">Member Since</p>
                        <p id="member-joined" class="stat-card-value" style="font-size:20px;">-</p>
                    </div>
                </div>

                <div class="chart-row-3">
                    <div class="chart-card dash-card" data-search="my login activity trend">
                        <p class="chart-card-title">My Login Activity</p>
                        <p class="chart-card-subtitle">Last 7 days</p>
                        <div style="position:relative;height:200px;"><canvas id="memberLineChart"></canvas></div>
                    </div>
                    <div class="chart-card dash-card" data-search="my activity breakdown bar">
                        <p class="chart-card-title">My Activity Breakdown</p>
                        <p class="chart-card-subtitle">Last 30 days</p>
                        <div style="position:relative;height:200px;"><canvas id="memberBarChart"></canvas></div>
                    </div>
                    <div class="chart-card dash-card" data-search="engagement score gauge">
                        <p class="chart-card-title">Engagement Score</p>
                        <p class="chart-card-subtitle">Your activity level</p>
                        <div style="position:relative;height:200px;"><canvas id="memberGaugeChart"></canvas></div>
                    </div>
                </div>

                <div class="chart-row-3">
                    <div class="chart-card dash-card" data-search="preferred login times polar">
                        <p class="chart-card-title">Preferred Login Times</p>
                        <p class="chart-card-subtitle">Activity by hour of day</p>
                        <div style="position:relative;height:200px;"><canvas id="memberPolarChart"></canvas></div>
                    </div>
                    <div class="chart-card dash-card" data-search="weekly activity pattern heatmap">
                        <p class="chart-card-title">Weekly Activity Pattern</p>
                        <p class="chart-card-subtitle">Login distribution across days</p>
                        <div style="position:relative;height:200px;"><canvas id="memberHeatmapChart"></canvas></div>
                    </div>
                    <div class="chart-card dash-card" data-search="monthly goals progress radial">
                        <p class="chart-card-title">This Month's Goals</p>
                        <p class="chart-card-subtitle">Progress tracking</p>
                        <div style="position:relative;height:200px;"><canvas id="memberRadialChart"></canvas></div>
                    </div>
                </div>
                <?php endif; ?>

                <?php require_once __DIR__ . '/../../components/footer/footer.php'; ?>
            </main>

            <?php if ($is_super): ?>
            <!-- Right Panel -->
            <aside id="right-panel">
                <div class="rp-panel-box">
                    <!-- User profile widget -->
                    <div class="rp-user-header">
                        <div class="rp-user-avatar">
                            <svg width="20" height="20" fill="none" stroke="#aaa" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        <div style="flex:1;min-width:0;">
                            <p class="rp-user-name" id="rp-recent-name">—</p>
                            <p class="rp-user-meta" id="rp-recent-meta">Loading recent activity...</p>
                        </div>
                        <button class="rp-close-btn" onclick="document.getElementById('right-panel').style.display='none'">✕</button>
                    </div>
                    <div class="rp-user-tags">
                        <span class="rp-tag-label">Tags</span>
                        <span class="rp-tag" id="rp-tag-status">—</span>
                        <span class="rp-tag red" id="rp-tag-role">—</span>
                        <button class="rp-manage-btn" style="margin-left:auto;">Edit</button>
                    </div>
                    <div class="rp-handled-row">
                        <span class="rp-handled-label">Handled by</span>
                        <div class="rp-handler-avatar">P</div>
                        <div class="rp-handler-avatar">J</div>
                        <div class="rp-handler-avatar">M</div>
                        <button class="rp-manage-btn">Manage</button>
                    </div>

                    <!-- Tabs -->
                    <div class="rp-tabs">
                        <button class="rp-tab active" onclick="rpSwitchTab(this,'rp-activity')">Activity</button>
                        <button class="rp-tab" onclick="rpSwitchTab(this,'rp-notes')">Notes</button>
                        <button class="rp-tab" onclick="rpSwitchTab(this,'rp-history')">History</button>
                    </div>

                    <!-- Activity feed -->
                    <div id="rp-activity" class="rp-activity-feed" id="rp-delreq-list">
                        <div style="padding:12px 16px;font-size:12px;color:#bbb;text-align:center;">Loading...</div>
                    </div>
                    <div id="rp-notes" class="rp-activity-feed" style="display:none;">
                        <div style="padding:16px;font-size:12px;color:#bbb;text-align:center;">No notes yet.</div>
                    </div>
                    <div id="rp-history" class="rp-activity-feed" style="display:none;">
                        <div id="rp-archive-list" style="padding:12px 16px;font-size:12px;color:#bbb;text-align:center;">Loading...</div>
                    </div>
                </div>
            </aside>
            <?php endif; ?>

        </div><!-- /#dashboard-body -->
    </div><!-- /#page-body -->
</div><!-- /#layout -->

<script src="../../../js/dashboard.js?v=<?php echo time(); ?>"></script>
<script>
function rpSwitchTab(btn, targetId) {
    document.querySelectorAll('.rp-tab').forEach(function(t) { t.classList.remove('active'); });
    btn.classList.add('active');
    ['rp-activity','rp-notes','rp-history'].forEach(function(id) {
        var el = document.getElementById(id);
        if (el) el.style.display = id === targetId ? '' : 'none';
    });
}
</script>
</body>
</html>
