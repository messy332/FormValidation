<?php
session_start();
require_once __DIR__ . '/../../db/roles.php';
requireLogin();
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
    <link rel="stylesheet" href="../../../css/tailwind.min.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../../../css/dashboard.css?v=<?php echo time(); ?>">
    <title>Settings</title>
</head>

<body>
    <div id="layout">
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
                <h2 style="font-size:24px;font-weight:700;margin-bottom:4px;">Settings</h2>
                <p style="color:#9ca3af;margin-bottom:24px;">Update your personal information and change your password.</p>

                <!-- Toast -->
                <div id="toast" style="display:none;position:fixed;top:24px;right:24px;z-index:9999;padding:12px 20px;border-radius:8px;font-size:13px;font-weight:600;color:#fff;box-shadow:0 4px 20px rgba(0,0,0,0.3);"></div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;align-items:start;">

                    <!-- Edit Profile Form -->
                    <div style="background:#fff;border-radius:12px;border:1px solid #e5e7eb;overflow:hidden;">
                        <div style="background:#f3f4f6;padding:14px 20px;border-bottom:1px solid #e5e7eb;">
                            <span style="color:#111827;font-weight:600;font-size:14px;">Edit Profile</span>
                        </div>
                        <form id="profileForm" novalidate onsubmit="submitProfile(event)" style="padding:20px;">

                            <p style="font-size:11px;font-weight:700;color:#7f1d1d;text-transform:uppercase;letter-spacing:.05em;margin:0 0 10px;">Personal Information</p>
                            <div style="display:grid;grid-template-columns:1fr 1fr 60px;gap:10px;align-items:start;margin-bottom:10px;">
                                <div>
                                    <label style="font-size:12px;color:#6b7280;display:block;margin-bottom:4px;">First Name<span class="af-required">*</span></label>
                                    <input id="s_first" type="text" style="width:100%;padding:8px 10px;border:1px solid #d1d5db;border-radius:6px;font-size:13px;color:#111827;box-sizing:border-box;">
                                    <div id="s_err_first" class="af-err"></div>
                                </div>
                                <div>
                                    <label style="font-size:12px;color:#6b7280;display:block;margin-bottom:4px;">Last Name<span class="af-required">*</span></label>
                                    <input id="s_last" type="text" style="width:100%;padding:8px 10px;border:1px solid #d1d5db;border-radius:6px;font-size:13px;color:#111827;box-sizing:border-box;">
                                    <div id="s_err_last" class="af-err"></div>
                                </div>
                                <div>
                                    <label style="font-size:12px;color:#6b7280;display:block;margin-bottom:4px;">M.I.<span class="af-required">(Optional)</span></label>
                                    <input id="s_middle" type="text" maxlength="1" style="width:100%;padding:8px 10px;border:1px solid #d1d5db;border-radius:6px;font-size:13px;color:#111827;box-sizing:border-box;">
                                    <div id="s_err_middle" class="af-err"></div>
                                </div>
                            </div>
                            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;align-items:start;margin-bottom:10px;">
                                <div>
                                    <label style="font-size:12px;color:#6b7280;display:block;margin-bottom:4px;">Extension<span class="af-required">(Optional)</span></label>
                                    <input id="s_ext" type="text" placeholder="Jr., Sr...." style="width:100%;padding:8px 10px;border:1px solid #d1d5db;border-radius:6px;font-size:13px;color:#111827;box-sizing:border-box;">
                                    <div id="s_err_ext" class="af-err"></div>
                                </div>
                                <div>
                                    <label style="font-size:12px;color:#6b7280;display:block;margin-bottom:4px;">Sex<span class="af-required">*</span></label>
                                    <select id="s_sex" style="width:100%;padding:8px 10px;border:1px solid #d1d5db;border-radius:6px;font-size:13px;color:#111827;background:#fff;box-sizing:border-box;">
                                        <option value="">Select</option>
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                    </select>
                                    <div id="s_err_sex" class="af-err"></div>
                                </div>
                            </div>
                            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;align-items:start;margin-bottom:16px;">
                                <div>
                                    <label style="font-size:12px;color:#6b7280;display:block;margin-bottom:4px;">Birthdate<span class="af-required">*</span></label>
                                    <input id="s_birthdate" type="date" style="width:100%;padding:8px 10px;border:1px solid #d1d5db;border-radius:6px;font-size:13px;color:#111827;box-sizing:border-box;">
                                    <div id="s_err_birthdate" class="af-err"></div>
                                </div>
                                <div>
                                    <label style="font-size:12px;color:#6b7280;display:block;margin-bottom:4px;">Age<span class="af-required">*</span></label>
                                    <input id="s_age" type="number" min="1" max="120" style="width:100%;padding:8px 10px;border:1px solid #d1d5db;border-radius:6px;font-size:13px;color:#111827;box-sizing:border-box;">
                                    <div id="s_err_age" class="af-err"></div>
                                </div>
                            </div>

                            <p style="font-size:11px;font-weight:700;color:#7f1d1d;text-transform:uppercase;letter-spacing:.05em;margin:0 0 10px;">Address</p>
                            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;align-items:start;margin-bottom:10px;">
                                <div>
                                    <label style="font-size:12px;color:#6b7280;display:block;margin-bottom:4px;">Purok<span class="af-required">*</span></label>
                                    <input id="s_purok" type="text" style="width:100%;padding:8px 10px;border:1px solid #d1d5db;border-radius:6px;font-size:13px;color:#111827;box-sizing:border-box;">
                                    <div id="s_err_purok" class="af-err"></div>
                                </div>
                                <div>
                                    <label style="font-size:12px;color:#6b7280;display:block;margin-bottom:4px;">Barangay<span class="af-required">*</span></label>
                                    <input id="s_barangay" type="text" style="width:100%;padding:8px 10px;border:1px solid #d1d5db;border-radius:6px;font-size:13px;color:#111827;box-sizing:border-box;">
                                    <div id="s_err_barangay" class="af-err"></div>
                                </div>
                            </div>
                            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;align-items:start;margin-bottom:10px;">
                                <div>
                                    <label style="font-size:12px;color:#6b7280;display:block;margin-bottom:4px;">City<span class="af-required">*</span></label>
                                    <input id="s_city" type="text" style="width:100%;padding:8px 10px;border:1px solid #d1d5db;border-radius:6px;font-size:13px;color:#111827;box-sizing:border-box;">
                                    <div id="s_err_city" class="af-err"></div>
                                </div>
                                <div>
                                    <label style="font-size:12px;color:#6b7280;display:block;margin-bottom:4px;">Province<span class="af-required">*</span></label>
                                    <input id="s_province" type="text" style="width:100%;padding:8px 10px;border:1px solid #d1d5db;border-radius:6px;font-size:13px;color:#111827;box-sizing:border-box;">
                                    <div id="s_err_province" class="af-err"></div>
                                </div>
                            </div>
                            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;align-items:start;margin-bottom:16px;">
                                <div>
                                    <label style="font-size:12px;color:#6b7280;display:block;margin-bottom:4px;">Country<span class="af-required">*</span></label>
                                    <input id="s_country" type="text" style="width:100%;padding:8px 10px;border:1px solid #d1d5db;border-radius:6px;font-size:13px;color:#111827;box-sizing:border-box;">
                                    <div id="s_err_country" class="af-err"></div>
                                </div>
                                <div>
                                    <label style="font-size:12px;color:#6b7280;display:block;margin-bottom:4px;">Zip Code<span class="af-required">*</span></label>
                                    <input id="s_zip" type="text" style="width:100%;padding:8px 10px;border:1px solid #d1d5db;border-radius:6px;font-size:13px;color:#111827;box-sizing:border-box;">
                                    <div id="s_err_zip" class="af-err"></div>
                                </div>
                            </div>

                            <p style="font-size:11px;font-weight:700;color:#7f1d1d;text-transform:uppercase;letter-spacing:.05em;margin:0 0 10px;">Contact</p>
                            <div style="margin-bottom:20px;">
                                <label style="font-size:12px;color:#6b7280;display:block;margin-bottom:4px;">Email<span class="af-required">*</span></label>
                                <input id="s_email" type="text" style="width:100%;padding:8px 10px;border:1px solid #d1d5db;border-radius:6px;font-size:13px;color:#111827;box-sizing:border-box;">
                                <div id="s_err_email" class="af-err"></div>
                            </div>

                            <button type="submit" style="width:100%;padding:11px;background:#e5e7eb;color:#111827;border:none;border-radius:8px;font-size:13px;font-weight:700;cursor:pointer;">
                                Save Changes
                            </button>
                        </form>
                    </div>

                    <!-- Change Password Form -->
                    <div style="background:#fff;border-radius:12px;border:1px solid #e5e7eb;overflow:hidden;">
                        <div style="background:#f3f4f6;padding:14px 20px;border-bottom:1px solid #e5e7eb;">
                            <span style="color:#111827;font-weight:600;font-size:14px;">Change Password</span>
                        </div>
                        <form id="passwordForm" novalidate onsubmit="submitPassword(event)" style="padding:20px;">
                            <div style="margin-bottom:12px;">
                                <label style="font-size:12px;color:#6b7280;display:block;margin-bottom:4px;">
                                    Current Password<span class="af-required">*</span>
                                </label>

                                <input id="pw_current" type="password"
                                    style="width:100%;padding:8px 10px;border:1px solid #d1d5db;border-radius:6px;font-size:13px;color:#111827;box-sizing:border-box;">

                                <div id="pw_err_current" class="af-err"></div>
                            </div>

                            <div style="margin-bottom:12px;">
                                <label style="font-size:12px;color:#6b7280;display:block;margin-bottom:4px;">
                                    New Password<span class="af-required">*</span>
                                </label>

                                <input id="pw_new" type="password"
                                    style="width:100%;padding:8px 10px;border:1px solid #d1d5db;border-radius:6px;font-size:13px;color:#111827;box-sizing:border-box;">

                                <div id="pw_err_new" class="af-err"></div>

                                <!-- Optional: Password strength -->
                                <div id="pw_pass_strength" style="font-size:11px;font-weight:600;"></div>
                            </div>

                            <div style="margin-bottom:20px;">
                                <label style="font-size:12px;color:#6b7280;display:block;margin-bottom:4px;">
                                    Confirm New Password<span class="af-required">*</span>
                                </label>

                                <input id="pw_confirm" type="password"
                                    style="width:100%;padding:8px 10px;border:1px solid #d1d5db;border-radius:6px;font-size:13px;color:#111827;box-sizing:border-box;">

                                <div id="pw_err_confirm" class="af-err"></div>

                                <!-- Optional: Password match -->
                                <div id="pw_pass_match" style="font-size:11px;font-weight:600;"></div>
                            </div>

                            <button type="submit" style="width:100%;padding:11px;background:#e5e7eb;color:#111827;border:none;border-radius:8px;font-size:13px;font-weight:700;cursor:pointer;">
                                Change Password
                            </button>
                        </form>
                    </div>
                </div>

                <?php require_once __DIR__ . '/../../components/footer/footer.php' ?>
            </main>
        </div>
    </div>

    <script src="../../../js/validation/validation.js?v=<?php echo time(); ?>"></script>
    <script src="../../../js/dashboard.js?v=<?php echo time(); ?>"></script>
    <script src="../../../js/setting_validation.js?v=<?php echo time(); ?>"></script>
</body>

</html>