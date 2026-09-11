<?php
$_tb_user    = htmlspecialchars($_SESSION['username'] ?? 'User');
$_tb_role    = $_SESSION['user_role'] ?? 'user';
if (!function_exists('getRoleDisplayName')) {
    require_once __DIR__ . '/../../db/roles.php';
}
$_tb_label   = getRoleDisplayName($_tb_role);
$_tb_initial = strtoupper(substr($_tb_user, 0, 1));
$_tb_page    = basename($_SERVER['PHP_SELF']);
$_tb_is_admin = function_exists('getRoleLevel') && getRoleLevel($_tb_role) >= ROLE_ADMIN;
$_tb_setup_locked = isset($isFirstLoginSetup) && $isFirstLoginSetup;
?>
<header id="topbar">
    <button id="sidebar-toggle" onclick="toggleSidebar()" title="Toggle sidebar">
        <svg width="20" height="20" fill="none" stroke="#555" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
    </button>

    <a class="topbar-logo" href="dashboard.php">
        Prem Fitness
    </a>

    <nav class="topbar-nav">
        <!-- <a href="dashboard.php" class="topbar-nav-link <?php echo $_tb_page === 'dashboard.php' ? 'active' : ''; ?>">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>
            </svg>
            Dashboard
        </a> -->
        <?php if ($_tb_is_admin): ?>
        <!-- <a href="user.php" class="topbar-nav-link <?php echo $_tb_page === 'user.php' ? 'active' : ''; ?>">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            Members
        </a> -->
        <!-- <a href="classes.php" class="topbar-nav-link <?php echo $_tb_page === 'classes.php' ? 'active' : ''; ?>">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            Classes
        </a> -->
        <?php else: ?>
        <!-- <a href="my_class.php" class="topbar-nav-link <?php echo $_tb_page === 'my_class.php' ? 'active' : ''; ?>">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            Classes
        </a> -->
        <?php endif; ?>
    </nav>

    <div class="topbar-right">
        <!-- <div class="topbar-search">
            <svg width="14" height="14" fill="none" stroke="#aaa" stroke-width="2" viewBox="0 0 24 24">
                <circle cx="11" cy="11" r="8"/><path stroke-linecap="round" d="M21 21l-4.35-4.35"/>
            </svg>
            <input class="topbar-search-input" type="text" placeholder="Search anything..."
                oninput="if(typeof dashboardSearch==='function') dashboardSearch(this.value)">
        </div> -->

        <?php if ($_tb_setup_locked): ?><span title="Notifications unavailable until setup is complete" aria-disabled="true" class="topbar-icon-btn" style="display:flex;align-items:center;justify-content:center;text-decoration:none;opacity:.45;cursor:not-allowed;pointer-events:none;">
            <svg width="17" height="17" fill="none" stroke="#555" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
            </svg>
        </span><?php else: ?><a href="approval.php" title="Notifications" class="topbar-icon-btn" style="display:flex;align-items:center;justify-content:center;text-decoration:none;<?php echo $_tb_page === 'approval.php' ? 'background:#fde8e8;' : ''; ?>">
            <svg width="17" height="17" fill="none" stroke="<?php echo $_tb_page === 'approval.php' ? '#450a0a' : '#555'; ?>" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
            </svg>
            <span class="topbar-badge"></span>
        </a><?php endif; ?>

        <a href="setting.php" title="Settings" class="topbar-icon-btn" style="display:flex;align-items:center;justify-content:center;text-decoration:none;<?php echo $_tb_page === 'setting.php' ? 'background:#fde8e8;' : ''; ?>">
            <svg width="17" height="17" fill="none" stroke="<?php echo $_tb_page === 'setting.php' ? '#450a0a' : '#555'; ?>" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065zM15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
        </a>

        <div style="position:relative;">
            <button class="topbar-avatar" id="tb-profile-btn" onclick="tbToggleDropdown()" title="Account">
                <?php echo $_tb_initial; ?>
            </button>
            <div id="tb-dropdown" style="display:none;position:absolute;right:0;top:calc(100% + 8px);min-width:190px;background:#fff;border-radius:12px;box-shadow:0 8px 32px rgba(0,0,0,0.14);overflow:hidden;z-index:9990;border:1px solid #450a0a;">
                <div style="padding:14px 16px;border-bottom:1px solid #450a0a;">
                    <p style="font-size:13px;font-weight:700;color:#450a0a;margin:0;"><?php echo $_tb_user; ?></p>
                    <p style="font-size:11px;color:#450a0a;margin:2px 0 0;"><?php echo $_tb_label; ?></p>
                </div>
                <a href="prof.php" style="display:flex;align-items:center;gap:9px;padding:10px 16px;font-size:13px;color:#450a0a;text-decoration:none;" onmouseover="this.style.background='#f5f5f0'" onmouseout="this.style.background=''">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    My Profile
                </a>
                <a href="setting.php" style="display:flex;align-items:center;gap:9px;padding:10px 16px;font-size:13px;color:#450a0a;text-decoration:none;" onmouseover="this.style.background='#f5f5f0'" onmouseout="this.style.background=''">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065zM15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    Settings
                </a>
                <div style="border-top:1px solid #450a0a;"></div>
                <button onclick="tbLogout()" style="display:flex;align-items:center;gap:9px;width:100%;padding:10px 16px;font-size:13px;color:#c0392b;background:none;border:none;cursor:pointer;text-align:left;" onmouseover="this.style.background='#fef2f2'" onmouseout="this.style.background=''">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    Logout
                </button>
            </div>
        </div>
    </div>
</header>
<script>
function tbToggleDropdown() {
    var dd = document.getElementById('tb-dropdown');
    dd.style.display = dd.style.display === 'block' ? 'none' : 'block';
}
document.addEventListener('click', function(e) {
    var btn = document.getElementById('tb-profile-btn');
    var dd  = document.getElementById('tb-dropdown');
    if (btn && dd && !btn.contains(e.target) && !dd.contains(e.target)) dd.style.display = 'none';
});
function tbLogout() {
    document.getElementById('tb-dropdown').style.display = 'none';
    var modal = document.getElementById('logoutModal');
    if (modal) { modal.classList.remove('hidden'); modal.classList.add('flex'); }
    else { window.location.href = '../../db/db_logout.php'; }
}
</script>
