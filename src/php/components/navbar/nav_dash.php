<?php
$user = htmlspecialchars($_SESSION['username'] ?? 'User');
$role = $_SESSION['user_role'] ?? 'user';

// Pull in role level constants/functions if not already loaded
if (!defined('ROLE_USER')) {
    require_once __DIR__ . '/../../db/roles.php';
}

$roleLabel = getRoleDisplayName($role);
$current_page = basename($_SERVER['PHP_SELF']);
$nav_link   = 'display:flex;align-items:center;gap:10px;padding:7px 10px;border-radius:8px;color:#000000ff;text-decoration:none;transition:background 0.2s;';
$nav_active = 'display:flex;align-items:center;gap:10px;padding:7px 10px;border-radius:8px;color:#fff;background:#450a0a;text-decoration:none;font-weight:500;';
$section_label = 'font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:0.08em;color:#000000ff;padding:14px 10px 4px;';
$icon = 'width:16px;height:16px;flex-shrink:0;';

function navLink($href, $label, $svgPath, $current, $active, $link, $icon)
{
    $style = ($current == $href) ? $active : $link;
    $hover = ($current == $href) ? '' : ' onmouseover="this.style.background=\'#820000ff\';this.style.color=\'#fff\'" onmouseout="this.style.background=\'\';this.style.color=\'#000000ff\'"';
    echo "<a href=\"{$href}\" style=\"{$style}\"{$hover}>";
    echo "<svg style=\"{$icon}\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">";
    echo "<path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"{$svgPath}\" />";
    echo "</svg>{$label}</a>\n";
}
?>

<!-- Profile -->
<div style="display:flex;flex-direction:column;align-items:center;padding:16px 0;border-bottom:1px solid #7f1d1d">
    <div style="width:48px;height:48px;border-radius:50%;border:2px solid #fff;background:#111827;display:flex;align-items:center;justify-content:center;margin-bottom:8px;">
        <svg style="width:30px;height:30px;color:#fff;" fill="currentColor" viewBox="0 0 24 24">
            <path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z" />
        </svg>
    </div>
    <p style="color:#black;font-weight:600;font-size:13px;"><?php echo $user; ?></p>
    <p style="color:#black;font-size:11px;margin-top:4px;"><?php echo $roleLabel; ?></p>
</div>

<!-- Nav -->
<nav style="padding:12px 8px;font-size:13px;">

    <!-- Dashboard: visible to all roles -->
    <?php navLink(
        'dashboard.php',
        'Dashboard',
        'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
        $current_page,
        $nav_active,
        $nav_link,
        $icon
    ); ?>

    <!-- Management: admin and above only -->
    <?php if (getRoleLevel($role) >= ROLE_ADMIN): ?>
        <p style="<?php echo $section_label; ?>">Management</p>

        <?php navLink(
            'user.php',
            'User Management',
            'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z',
            $current_page,
            $nav_active,
            $nav_link,
            $icon
        );

        navLink(
            'classes.php',
            'Gym Classes',
            'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2',
            $current_page,
            $nav_active,
            $nav_link,
            $icon
        );

        navLink(
            'payments_manage.php',
            'Payment Management',
            'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z',
            $current_page,
            $nav_active,
            $nav_link,
            $icon
        );

        if (($_SESSION['user_role'] ?? '') === 'super_admin' || ($_SESSION['user_role'] ?? '') === 'admin'):
        navLink(
            'logs.php',
            'Activity Logs',
            'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
            $current_page,
            $nav_active,
            $nav_link,
            $icon
        );
        endif;

        navLink(
            'approval.php',
            'User Account Approvals',
            'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
            $current_page,
            $nav_active,
            $nav_link,
            $icon
        ); ?>
    <?php endif; ?>

    <!-- Administration: super_admin only -->
    <?php if (getRoleLevel($role) >= ROLE_SUPER_ADMIN): ?>
        <p style="<?php echo $section_label; ?>">Administration</p>

        <?php navLink(
            'admin.php',
            'Admin Privileges',
            'M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0z',
            $current_page,
            $nav_active,
            $nav_link,
            $icon
        );

        navLink(
            'del_req.php',
            'Deletion Requests',
            'M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16',
            $current_page,
            $nav_active,
            $nav_link,
            $icon
        );

        navLink(
            'req.php',
            'Access Requests',
            'M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z',
            $current_page,
            $nav_active,
            $nav_link,
            $icon
        );

        navLink(
            'promotion.php',
            'Promotion Requests',
            'M5 10l7-7m0 0l7 7m-7-7v18',
            $current_page,
            $nav_active,
            $nav_link,
            $icon
        ); ?>
    <?php endif; ?>

    <!-- System: super_admin only -->
    <?php if (getRoleLevel($role) >= ROLE_SUPER_ADMIN): ?>
        <p style="<?php echo $section_label; ?>">System</p>

        <?php navLink(
            'db.php',
            'Database Management',
            'M4 7v10c0 2 1 3 3 3h10c2 0 3-1 3-3V7M4 7c0-2 1-3 3-3h10c2 0 3 1 3 3M4 7h16M10 11h4',
            $current_page,
            $nav_active,
            $nav_link,
            $icon
        );

        navLink(
            'archieve.php',
            'Archive',
            'M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16',
            $current_page,
            $nav_active,
            $nav_link,
            $icon
        ); ?>
    <?php endif; ?>

    <!-- Access Requests: visible to all roles -->
    <?php if (getRoleLevel($role) < ROLE_SUPER_ADMIN): ?>
        <p style="<?php echo $section_label; ?>">Access</p>
        <?php
        // Activity Logs for users only (admin/super_admin have it in Management)
        if ($role === 'user'):
        navLink(
            'logs.php',
            'Activity Logs',
            'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
            $current_page,
            $nav_active,
            $nav_link,
            $icon
        );
        endif;

        navLink(
            'req.php',
            'Access Requests',
            'M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z',
            $current_page,
            $nav_active,
            $nav_link,
            $icon
        );

        navLink(
            'promotion.php',
            'Promotion Requests',
            'M5 10l7-7m0 0l7 7m-7-7v18',
            $current_page,
            $nav_active,
            $nav_link,
            $icon
        ); ?>
    <?php endif; ?>

    <!-- Gym Features: members only (non-admin) -->
    <?php if (getRoleLevel($role) < ROLE_ADMIN): ?>
        <p style="<?php echo $section_label; ?>">Gym</p>
        <?php
        navLink(
            'my_class.php',
            'My Class',
            'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2',
            $current_page,
            $nav_active,
            $nav_link,
            $icon
        );

        navLink(
            'schedule.php',
            'My Schedule',
            'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z',
            $current_page,
            $nav_active,
            $nav_link,
            $icon
        );

        navLink(
            'progress.php',
            'My Progress',
            'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
            $current_page,
            $nav_active,
            $nav_link,
            $icon
        );

        navLink(
            'payment.php',
            'Payment Status',
            'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z',
            $current_page,
            $nav_active,
            $nav_link,
            $icon
        );
        ?>
    <?php endif; ?>

    <!-- Account: visible to all roles -->
    <p style="<?php echo $section_label; ?>">Account</p>

    <?php navLink(
        'prof.php',
        'My Profile',
        'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z',
        $current_page,
        $nav_active,
        $nav_link,
        $icon
    );

    navLink(
        'setting.php',
        'Settings',
        'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z',
        $current_page,
        $nav_active,
        $nav_link,
        $icon
    ); ?>

    <a href="#" style="<?php echo $nav_link; ?>" id="logoutBtn"
        onmouseover="this.style.background='#991b1b';this.style.color='#fff'"
        onmouseout="this.style.background='';this.style.color='#000000ff'">
        <svg style="<?php echo $icon; ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
        </svg>
        Logout
    </a>

    <!-- Logout Confirmation Modal -->
    <div id="logoutModal" class="hidden fixed inset-0 bg-black/70 items-center justify-center" style="z-index:9999;backdrop-filter:blur(6px);-webkit-backdrop-filter:blur(6px);">
        <div class="modal-box" style="width:100%;max-width:420px;border-radius:18px;overflow:hidden;">
            <div class="modal-header">
                <h3 class="modal-title">Confirm Logout</h3>
                <button type="button" id="logoutClose" class="modal-close">&times;</button>
            </div>
            <div class="modal-body">
                <div class="modal-icon">&#9888;</div>
                <h4 style="font-size:16px;font-weight:700;color:#111827;margin-bottom:10px;text-align:center;">
                    Logout now?
                </h4>
                <p style="margin:0;color:#4b5563;">Are you sure you want to logout from your account?</p>
            </div>
            <div class="modal-footer">
                <button id="cancelLogout" type="button" class="btn-ghost">Cancel</button>
                <button id="confirmLogout" type="button" class="btn-primary" style="background:#dc2626;">Yes, Logout</button>
            </div>
        </div>
    </div>
</nav>