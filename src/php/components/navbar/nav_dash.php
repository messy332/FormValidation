<?php $user = htmlspecialchars($_SESSION['username'] ?? 'User'); ?>

<!-- Profile -->
<div style="display:flex;flex-direction:column;align-items:center;padding:16px 0;border-bottom:1px solid #374151;">
    <div style="width:48px;height:48px;border-radius:50%;border:2px solid #f87171;background:#374151;display:flex;align-items:center;justify-content:center;margin-bottom:8px;">
        <svg style="width:30px;height:30px;color:#d1d5db;" fill="currentColor" viewBox="0 0 24 24">
            <path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z" />
        </svg>
    </div>
    <p style="color:#fff;font-weight:600;font-size:13px;"><?php echo $user; ?></p>
    <p style="color:#f87171;font-size:11px;margin-top:4px;">Member</p>
</div>

<!-- Nav -->
<nav style="padding:12px 8px;font-size:13px;">

    <?php
    $nav_link = 'display:flex;align-items:center;gap:10px;padding:7px 10px;border-radius:8px;color:#d1d5db;text-decoration:none;transition:background 0.2s;';
    $nav_active = 'display:flex;align-items:center;gap:10px;padding:7px 10px;border-radius:8px;color:#fff;background:#7f1d1d;text-decoration:none;font-weight:500;';
    $section_label = 'font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:0.08em;color:#6b7280;padding:14px 10px 4px;';
    $icon = 'width:16px;height:16px;flex-shrink:0;';
    ?>

    <?php
    // Exxtract the  name of the file
    $current_page = basename($_SERVER['PHP_SELF']);

    if ($current_page == 'dashboard.php') { ?>
        <a href="dashboard.php" style="<?php echo $nav_active; ?>">
            <svg style="<?php echo $icon; ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
            </svg>
            Dashboard
        </a>
    <?php
    } else { ?>

        <a href="dashboard.php" style="<?php echo $nav_link; ?>" onmouseover="this.style.background='#1f2937';this.style.color='#fff'" onmouseout="this.style.background='';this.style.color='#d1d5db'">
            <svg style="<?php echo $icon; ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
            </svg>
            Dashboard
        </a>
    <?php }
    ?>


    <p style="<?php echo $section_label; ?>">Management</p>

    <?php
    // Exxtract the  name of the file
    $current_page = basename($_SERVER['PHP_SELF']);

    if ($current_page == 'user.php') { ?>
        <a href="user.php" style="<?php echo $nav_active; ?>">
            <svg style="<?php echo $icon; ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            User Management
        </a>
    <?php
    } else { ?>

        <a href="user.php" style="<?php echo $nav_link; ?>" onmouseover="this.style.background='#1f2937';this.style.color='#fff'" onmouseout="this.style.background='';this.style.color='#d1d5db'">
            <svg style="<?php echo $icon; ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            User Management
        </a>
    <?php }
    ?>

    <?php
    // Exxtract the  name of the file
    $current_page = basename($_SERVER['PHP_SELF']);

    if ($current_page == 'logs.php') { ?>
        <a href="logs.php" style="<?php echo $nav_active; ?>">
            <svg style="<?php echo $icon; ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            Activity Logs
        </a>
    <?php
    } else { ?>

        <a href="logs.php" style="<?php echo $nav_link; ?>" onmouseover="this.style.background='#1f2937';this.style.color='#fff'" onmouseout="this.style.background='';this.style.color='#d1d5db'">
            <svg style="<?php echo $icon; ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            Activity Logs
        </a>
    <?php }
    ?>

    <?php
    // Exxtract the  name of the file
    $current_page = basename($_SERVER['PHP_SELF']);

    if ($current_page == 'approval.php') { ?>
        <a href="approval.php" style="<?php echo $nav_active; ?>">
            <svg style="<?php echo $icon; ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            User Account Approvals
        </a>
    <?php
    } else { ?>

        <a href="approval.php" style="<?php echo $nav_link; ?>" onmouseover="this.style.background='#1f2937';this.style.color='#fff'" onmouseout="this.style.background='';this.style.color='#d1d5db'">
            <svg style="<?php echo $icon; ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            User Account Approvals
        </a>
    <?php }
    ?>

    <p style="<?php echo $section_label; ?>">Administration</p>

    <?php
    // Exxtract the  name of the file
    $current_page = basename($_SERVER['PHP_SELF']);

    if ($current_page == 'admin.php') { ?>
        <a href="admin.php" style="<?php echo $nav_active; ?>">
            <svg style="<?php echo $icon; ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            Admin Privileges
        </a>
    <?php
    } else { ?>

        <a href="admin.php" style="<?php echo $nav_link; ?>" onmouseover="this.style.background='#1f2937';this.style.color='#fff'" onmouseout="this.style.background='';this.style.color='#d1d5db'">
            <svg style="<?php echo $icon; ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            Admin Privileges
        </a>
    <?php }
    ?>

    <?php
    // Exxtract the  name of the file
    $current_page = basename($_SERVER['PHP_SELF']);

    if ($current_page == 'req.php') { ?>
        <a href="req.php" style="<?php echo $nav_active; ?>">
            <svg style="<?php echo $icon; ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z" />
            </svg>
            Access Requests
        </a>
    <?php
    } else { ?>

        <a href="req.php" style="<?php echo $nav_link; ?>" onmouseover="this.style.background='#1f2937';this.style.color='#fff'" onmouseout="this.style.background='';this.style.color='#d1d5db'">
            <svg style="<?php echo $icon; ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z" />
            </svg>
            Access Requests
        </a>
    <?php }
    ?>

    <?php
    // Exxtract the  name of the file
    $current_page = basename($_SERVER['PHP_SELF']);

    if ($current_page == 'promotion.php') { ?>
        <a href="promotion.php" style="<?php echo $nav_active; ?>">
            <svg style="<?php echo $icon; ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18" />
            </svg>
            Promotion Requests
        </a>
    <?php
    } else { ?>

        <a href="promotion.php" style="<?php echo $nav_link; ?>" onmouseover="this.style.background='#1f2937';this.style.color='#fff'" onmouseout="this.style.background='';this.style.color='#d1d5db'">
            <svg style="<?php echo $icon; ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18" />
            </svg>
            Promotion Requests
        </a>
    <?php }
    ?>
    <p style="<?php echo $section_label; ?>">System</p>

    <?php
    // Exxtract the  name of the file
    $current_page = basename($_SERVER['PHP_SELF']);

    if ($current_page == 'db.php') { ?>
        <a href="db.php" style="<?php echo $nav_active; ?>">
            <svg style="<?php echo $icon; ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2 1 3 3 3h10c2 0 3-1 3-3V7M4 7c0-2 1-3 3-3h10c2 0 3 1 3 3M4 7h16M10 11h4" />
            </svg>
            Database Management
        </a>
    <?php
    } else { ?>

        <a href="db.php" style="<?php echo $nav_link; ?>" onmouseover="this.style.background='#1f2937';this.style.color='#fff'" onmouseout="this.style.background='';this.style.color='#d1d5db'">
            <svg style="<?php echo $icon; ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2 1 3 3 3h10c2 0 3-1 3-3V7M4 7c0-2 1-3 3-3h10c2 0 3 1 3 3M4 7h16M10 11h4" />
            </svg>
            Database Management
        </a>
    <?php }
    ?>

    <?php
    // Exxtract the  name of the file
    $current_page = basename($_SERVER['PHP_SELF']);

    if ($current_page == 'archieve.php') { ?>
        <a href="archieve.php" style="<?php echo $nav_active; ?>">
            <svg style="<?php echo $icon; ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
            </svg>
            Trash </a>
    <?php
    } else { ?>

        <a href="archieve.php" style="<?php echo $nav_link; ?>" onmouseover="this.style.background='#1f2937';this.style.color='#fff'" onmouseout="this.style.background='';this.style.color='#d1d5db'">
            <svg style="<?php echo $icon; ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
            </svg>
            Trash </a>
    <?php }
    ?>

    <p style="<?php echo $section_label; ?>">Account</p>

    <?php
    // Exxtract the  name of the file
    $current_page = basename($_SERVER['PHP_SELF']);

    if ($current_page == 'prof.php') { ?>
        <a href="prof.php" style="<?php echo $nav_active; ?>">
            <svg style="<?php echo $icon; ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
            My Profile </a>
    <?php
    } else { ?>

        <a href="prof.php" style="<?php echo $nav_link; ?>" onmouseover="this.style.background='#1f2937';this.style.color='#fff'" onmouseout="this.style.background='';this.style.color='#d1d5db'">
            <svg style="<?php echo $icon; ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
            My Profile </a>
    <?php }
    ?>

    <?php
    // Exxtract the  name of the file
    $current_page = basename($_SERVER['PHP_SELF']);

    if ($current_page == 'setting.php') { ?>
        <a href="setting.php" style="<?php echo $nav_active; ?>">
            <svg style="<?php echo $icon; ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            Settings </a>
    <?php
    } else { ?>

        <a href="setting.php" style="<?php echo $nav_link; ?>" onmouseover="this.style.background='#1f2937';this.style.color='#fff'" onmouseout="this.style.background='';this.style.color='#d1d5db'">
            <svg style="<?php echo $icon; ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            Settings</a>
    <?php }
    ?>

    <!-- <a  href="../../db/db_login.php?logout=1"
        onclick="window.location.replace('../../db/db_login.php?logout=1'); return false;" ? -->
    <a href="#" class="flex items-center gap-2"
    style="<?php echo $nav_link; ?>" id="logoutBtn" onmouseover="this.style.background='#1f2937';this.style.color='#fff'" onmouseout="this.style.background='';this.style.color='#d1d5db'">
        <svg style="<?php echo $icon; ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
        </svg>
        Logout
    </a>

    <!-- Logout Confirmation Modal -->
    <div id="logoutModal" class="hidden fixed inset-0 bg-black/40 items-center justify-center" style="z-index:9999;backdrop-filter:blur(6px);-webkit-backdrop-filter:blur(6px);">
        <div class="bg-white rounded-2xl shadow-2xl transform transition-all text-center" style="width:320px;padding-top:36px;">
            <!-- Avatar -->
            <div style="width:72px;height:72px;background:#fee2e2;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
                <svg style="width:38px;height:38px;color:#dc2626;" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z" />
                </svg>
            </div>
            <h3 style="font-size:17px;font-weight:700;color:#111827;margin-bottom:8px;">Confirm Logout</h3>
            <p style="font-size:13px;color:#6b7280;padding:0 24px 24px;">Are you sure you want to logout from your account?</p>
            <!-- Buttons -->
            <div class="flex gap-4" style="padding:0 24px 28px;">
                <button id="cancelLogout" class="flex-1 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition text-sm font-medium">
                    Cancel
                </button>
                <button id="confirmLogout" class="flex-1 py-3 bg-red-600 hover:bg-red-700 text-white rounded-lg transition text-sm font-medium">
                    Yes, Logout
                </button>
            </div>
        </div>
    </div>