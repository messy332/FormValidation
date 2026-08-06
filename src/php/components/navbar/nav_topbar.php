<?php
// nav_topbar.php — shared top bar with profile dropdown + logout
$_tb_user = htmlspecialchars($_SESSION['username'] ?? 'User');
$_tb_role = $_SESSION['user_role'] ?? 'user';
if (!function_exists('getRoleDisplayName')) {
    require_once __DIR__ . '/../../db/roles.php';
}
$_tb_label = getRoleDisplayName($_tb_role);
?>
<header id="topbar">
    <button onclick="toggleSidebar()" style="background:none;border:none;cursor:pointer;padding:4px;margin-right:12px;">
        <svg width="22" height="22" fill="none" stroke="#fff" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
    </button>
    <span style="color:#fff;font-weight:600;font-size:15px;">Prem Fitness Gym</span>

    <!-- Profile dropdown (right side) -->
    <div id="tb-profile-wrap" style="margin-left:auto;position:relative;">
        <button id="tb-profile-btn" onclick="tbToggleDropdown()"
            style="display:flex;align-items:center;gap:8px;background:none;border:none;cursor:pointer;padding:4px;"
            onmouseover="this.style.opacity='0.8'"
            onmouseout="this.style.opacity='1'">
            <!-- Avatar circle -->
            <div style="width:30px;height:30px;border-radius:50%;background:#111827;border:2px solid rgba(255,255,255,0.5);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <svg width="18" height="18" fill="#fff" viewBox="0 0 24 24">
                    <path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/>
                </svg>
            </div>
            <span style="color:#fff;font-size:13px;font-weight:600;max-width:120px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?php echo $_tb_user; ?></span>
            <!-- Caret -->
            <svg id="tb-caret" width="14" height="14" fill="none" stroke="#fff" stroke-width="2.5" viewBox="0 0 24 24" style="transition:transform 0.2s;flex-shrink:0;">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
            </svg>
        </button>

        <!-- Dropdown -->
        <div id="tb-dropdown" style="display:none;position:absolute;right:0;top:calc(100% + 8px);min-width:180px;background:#fff;border-radius:10px;box-shadow:0 8px 24px rgba(0,0,0,0.18);overflow:hidden;z-index:9990;">
            <!-- User info header -->
            <div style="padding:12px 14px;border-bottom:1px solid #f3f4f6;">
                <p style="font-size:13px;font-weight:700;color:#111827;margin:0;"><?php echo $_tb_user; ?></p>
                <p style="font-size:11px;color:#6b7280;margin:2px 0 0;"><?php echo $_tb_label; ?></p>
            </div>
            <!-- My Profile link -->
            <a href="prof.php" style="display:flex;align-items:center;gap:9px;padding:10px 14px;font-size:13px;color:#374151;text-decoration:none;transition:background 0.15s;"
                onmouseover="this.style.background='#f9fafb'" onmouseout="this.style.background=''">
                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                My Profile
            </a>
            <!-- Settings link -->
            <a href="setting.php" style="display:flex;align-items:center;gap:9px;padding:10px 14px;font-size:13px;color:#374151;text-decoration:none;transition:background 0.15s;"
                onmouseover="this.style.background='#f9fafb'" onmouseout="this.style.background=''">
                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065zM15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                Settings
            </a>
            <div style="border-top:1px solid #f3f4f6;"></div>
            <!-- Logout -->
            <button onclick="tbLogout()" style="display:flex;align-items:center;gap:9px;width:100%;padding:10px 14px;font-size:13px;color:#dc2626;background:none;border:none;cursor:pointer;text-align:left;transition:background 0.15s;"
                onmouseover="this.style.background='#fef2f2'" onmouseout="this.style.background=''">
                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                Logout
            </button>
        </div>
    </div>
</header>

<script>
function tbToggleDropdown() {
    var dd = document.getElementById('tb-dropdown');
    var caret = document.getElementById('tb-caret');
    var open = dd.style.display === 'block';
    dd.style.display = open ? 'none' : 'block';
    caret.style.transform = open ? '' : 'rotate(180deg)';
}
document.addEventListener('click', function(e) {
    var wrap = document.getElementById('tb-profile-wrap');
    if (wrap && !wrap.contains(e.target)) {
        document.getElementById('tb-dropdown').style.display = 'none';
        document.getElementById('tb-caret').style.transform = '';
    }
});
function tbLogout() {
    document.getElementById('tb-dropdown').style.display = 'none';
    // reuse the existing logout modal if present, otherwise redirect
    var modal = document.getElementById('logoutModal');
    if (modal) {
        modal.style.display = 'flex';
    } else {
        window.location.href = '../db/db_logout.php';
    }
}
</script>
