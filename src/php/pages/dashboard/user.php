<?php
session_start();
require_once __DIR__ . '/../../db/roles.php';
requireMinRole('admin'); // admin and above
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
    <title>User Management</title>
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
        <aside id="sidebar">
            <?php require_once __DIR__ . '/../../components/navbar/nav_dash.php' ?>
        </aside>

        <main id="main-content">
            <h2 style="font-size:24px;font-weight:700;margin-bottom:4px;">User Management</h2>
            <p style="color:#9ca3af;margin-bottom:24px;">Manage all registered members and their account status.</p>

            <!-- Toolbar: Add New User + Filters -->
            <div style="display:flex;flex-wrap:nowrap;align-items:center;gap:10px;margin-bottom:16px;">

                <!-- Add New User button -->
                <button onclick="openAddModal()" style="display:flex;align-items:center;gap:6px;background:#7f1d1d;color:#fff;border:none;border-radius:8px;padding:9px 18px;font-size:13px;font-weight:600;cursor:pointer;white-space:nowrap;flex-shrink:0;">
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                    </svg>
                    Add New User
                </button>

                <!-- Search -->
                <div style="position:relative;flex:1;min-width:0;">
                    <svg style="position:absolute;left:10px;top:50%;transform:translateY(-50%);width:14px;height:14px;color:#9ca3af;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
                    </svg>
                    <input id="filterSearch" type="text" placeholder="Search name, username, email..."
                        oninput="applyFilters()"
                        style="width:100%;padding:9px 10px 9px 32px;border:1px solid #000;border-radius:8px;font-size:13px;color:#374151;box-sizing:border-box;">
                </div>

                <!-- Role filter -->
                <select id="filterRole" onchange="applyFilters()"
                    style="padding:9px 12px;border:1px solid #000;border-radius:8px;font-size:13px;color:#374151;background:#fff;cursor:pointer;flex-shrink:0;">
                    <option value="">All Roles</option>
                    <option value="user">Member</option>
                    <option value="admin">Admin</option>
                    <option value="super_admin">Super Admin</option>
                </select>

                <!-- Status filter -->
                <select id="filterStatus" onchange="applyFilters()"
                    style="padding:9px 12px;border:1px solid #000;border-radius:8px;font-size:13px;color:#374151;background:#fff;cursor:pointer;flex-shrink:0;">
                    <option value="">All Status</option>
                    <option value="approved">Approved</option>
                    <option value="pending">Pending</option>
                    <option value="rejected">Rejected</option>
                    <option value="blocked">Suspended</option>
                </select>

                <!-- Date range: From -->
                <div style="display:flex;align-items:center;gap:6px;flex-shrink:0;">
                    <label style="font-size:12px;color:#6b7280;white-space:nowrap;">From:</label>
                    <input id="filterDateFrom" type="date" onchange="applyFilters()"
                        style="padding:9px 10px;border:1px solid #000;border-radius:8px;font-size:13px;color:#374151;">
                </div>

                <!-- Date range: To -->
                <div style="display:flex;align-items:center;gap:6px;flex-shrink:0;">
                    <label style="font-size:12px;color:#6b7280;white-space:nowrap;">To:</label>
                    <input id="filterDateTo" type="date" onchange="applyFilters()"
                        style="padding:9px 10px;border:1px solid #000;border-radius:8px;font-size:13px;color:#374151;">
                </div>
            </div>

            <!-- Table card -->
            <div style="background:#fff;border-radius:12px;overflow:hidden;border:1px solid #e5e7eb;">
                <div style="padding:16px 20px;border-bottom:1px solid #e5e7eb;display:flex;align-items:center;justify-content:space-between;">
                    <span style="color:#111827;font-weight:600;font-size:14px;">All Users</span>
                    <span style="font-size:12px;color:#6b7280;">Rows per page: 5</span>
                </div>
                <div style="overflow-x:auto;">
                    <table style="width:100%;border-collapse:collapse;font-size:13px;">
                        <thead>
                            <tr style="background:#f9fafb;color:#6b7280;text-transform:uppercase;font-size:11px;letter-spacing:.05em;">
                                <th style="padding:12px 16px;text-align:left;">ID</th>
                                <th style="padding:12px 16px;text-align:left;">Identity</th>
                                <th style="padding:12px 16px;text-align:left;">Contact</th>
                                <th style="padding:12px 16px;text-align:left;">Credentials</th>
                                <th style="padding:12px 16px;text-align:left;">Role</th>
                                <th style="padding:12px 16px;text-align:left;">Status</th>
                                <th style="padding:12px 16px;text-align:center;">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="user-tbody">
                            <tr>
                                <td colspan="7" style="padding:40px;text-align:center;color:#6b7280;">Loading...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div style="padding:14px 20px;border-top:1px solid #e5e7eb;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;">
                    <span id="pagination-info" style="color:#6b7280;font-size:12px;"></span>
                    <nav aria-label="User pagination">
                        <ul id="pagination-list" class="flex -space-x-px text-sm"></ul>
                    </nav>
                </div>
            </div>
            <!-- Path Footer -->
            <?php require_once __DIR__ . '/../../components/footer/footer.php' ?>
        </main>
    </div>
</div>

<div id="addModal" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,0.5);backdrop-filter:blur(4px);align-items:flex-start;justify-content:center;overflow-y:auto;padding:24px 0;">
    <div class="modal-box" style="width:95%;max-width:700px;border:2px solid #7f1d1d;box-shadow:0 20px 60px rgba(0,0,0,.2);margin:auto;">
        <!-- Header -->
        <div style="background:#7f1d1d;padding:10px 16px;display:flex;align-items:center;justify-content:space-between;border-radius:10px 10px 0 0;">
            <span style="color:#fff;font-weight:700;font-size:15px;text-transform:uppercase;letter-spacing:.05em;">Registration Form</span>
            <button onclick="closeAddModal()" style="background:none;border:none;cursor:pointer;color:#fff;font-size:22px;line-height:1;">&times;</button>
        </div>

        <div style="padding:16px 20px 20px;">
            <form id="addForm" onsubmit="submitAdd(event)" novalidate>

                <!-- ── Personal Details ── -->
                <p class="af-section">Personal Details</p>
                <!-- Row 1: ID | First Name | Middle Initial | Last Name -->
                <div style="display:grid;grid-template-columns:1fr 1fr 1fr 1fr;gap:10px;margin-bottom:10px;">
                    <div>
                        <label class="af-label">ID No.<span class="af-required">*</span></label>
                        <input id="af_id" class="af-input-ro" type="text" readonly tabindex="-1" placeholder="xxxx-xxxx">
                    </div>
                    <div>
                        <label class="af-label">First Name<span class="af-required">*</span></label>
                        <input id="af_first" class="af-input" type="text" placeholder="ex., Juan">
                        <div id="af_err_first" class="af-err"></div>
                    </div>
                    <div>
                        <label class="af-label">Middle Initial<span class="af-optional">(Optional)</span></label>
                        <input id="af_middle" class="af-input" type="text" maxlength="1" placeholder="ex., X.">
                        <div id="af_err_middle" class="af-err"></div>
                    </div>
                    <div>
                        <label class="af-label">Last Name<span class="af-required">*</span></label>
                        <input id="af_last" class="af-input" type="text" placeholder="ex., Carlos">
                        <div id="af_err_last" class="af-err"></div>
                    </div>
                </div>
                <!-- Row 2: Extension | Sex | Birthdate | Age -->
                <div style="display:grid;grid-template-columns:1fr 1fr 1fr 1fr;gap:10px;margin-bottom:12px;">
                    <div>
                        <label class="af-label">Extension Name<span class="af-optional">(Optional)</span></label>
                        <input id="af_ext" class="af-input" type="text" placeholder="ex., Jr., Sr., I-X">
                        <div id="af_err_ext" class="af-err"></div>
                    </div>
                    <div>
                        <label class="af-label">Sex<span class="af-required">*</span></label>
                        <select id="af_sex" class="af-input" style="appearance:auto;">
                            <option value="">Select Sex</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                        <div id="af_err_sex" class="af-err"></div>
                    </div>
                    <div>
                        <label class="af-label">Birthdate<span class="af-required">*</span></label>
                        <input id="af_birthdate" class="af-input" type="date" onchange="afCalcAge()">
                        <div id="af_err_birthdate" class="af-err"></div>
                    </div>
                    <div>
                        <label class="af-label">Age<span class="af-required">*</span></label>
                        <input id="af_age" class="af-input-ro" type="text" readonly tabindex="-1" style="caret-color:transparent;">
                    </div>
                </div>

                <!-- ── Credentials ── -->
                <p class="af-section">Credentials</p>
                <!-- Row: Email | Username | Password | Re-enter Password -->
                <div style="display:grid;grid-template-columns:1fr 1fr 1fr 1fr;gap:10px;margin-bottom:12px;">
                    <div>
                        <label class="af-label">Email Address<span class="af-required">*</span></label>
                        <input id="af_email" class="af-input" type="text" placeholder="ex., xxxxxxx@gmail.com">
                        <div id="af_err_email" class="af-err"></div>
                    </div>
                    <div>
                        <label class="af-label">Username<span class="af-required">*</span></label>
                        <input id="af_username" class="af-input" type="text" placeholder="ex., Xxxxx_1">
                        <div id="af_err_username" class="af-err"></div>
                    </div>
                    <div>
                        <label class="af-label">Password<span class="af-required">*</span></label>
                        <div class="af-eye-wrap">
                            <input id="af_password" class="af-input" type="password" style="padding-right:30px;" oninput="afCheckPass()">
                            <button type="button" class="af-eye-btn" id="af_tog_pass">
                                <img id="af_eye_pass" src="../../../images/icons/eye-slash.png" style="width:18px;height:18px;" alt="toggle">
                            </button>
                        </div>
                        <div id="af_pass_strength"></div>
                        <div id="af_err_password" class="af-err"></div>
                    </div>
                    <div>
                        <label class="af-label">Re-enter Password<span class="af-required">*</span></label>
                        <div class="af-eye-wrap">
                            <input id="af_repassword" class="af-input" type="password" style="padding-right:30px;" oninput="afCheckPassMatch()">
                            <button type="button" class="af-eye-btn" id="af_tog_repass">
                                <img id="af_eye_repass" src="../../../images/icons/eye-slash.png" style="width:18px;height:18px;" alt="toggle">
                            </button>
                        </div>
                        <div id="af_pass_match"></div>
                        <div id="af_err_repassword" class="af-err"></div>
                    </div>
                </div>

                <!-- ── Address Information ── -->
                <p class="af-section">Address Information</p>
                <!-- Row 1: Purok | Barangay | Municipality | Province -->
                <div style="display:grid;grid-template-columns:1fr 1fr 1fr 1fr;gap:10px;margin-bottom:10px;">
                    <div>
                        <label class="af-label">Purok/Street<span class="af-required">*</span></label>
                        <input id="af_purok" class="af-input" type="text" placeholder="ex., Purok-x">
                        <div id="af_err_purok" class="af-err"></div>
                    </div>
                    <div>
                        <label class="af-label">Barangay<span class="af-required">*</span></label>
                        <input id="af_barangay" class="af-input" type="text" placeholder="ex., Xxxxx">
                        <div id="af_err_barangay" class="af-err"></div>
                    </div>
                    <div>
                        <label class="af-label">Municipality/City<span class="af-required">*</span></label>
                        <input id="af_city" class="af-input" type="text" placeholder="ex., Xxxxx">
                        <div id="af_err_city" class="af-err"></div>
                    </div>
                    <div>
                        <label class="af-label">Province<span class="af-required">*</span></label>
                        <input id="af_province" class="af-input" type="text" placeholder="ex., Xxxxx">
                        <div id="af_err_province" class="af-err"></div>
                    </div>
                </div>
                <!-- Row 2: Country (half) | Zip Code (half) -->
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:12px;">
                    <div>
                        <label class="af-label">Country<span class="af-required">*</span></label>
                        <input id="af_country" class="af-input" type="text" placeholder="ex., Xxxxx">
                        <div id="af_err_country" class="af-err"></div>
                    </div>
                    <div>
                        <label class="af-label">Zip Code<span class="af-required">*</span></label>
                        <input id="af_zip" class="af-input" type="text" placeholder="ex., xxxx">
                        <div id="af_err_zip" class="af-err"></div>
                    </div>
                </div>

                <!-- ── Security Questions ── -->
                <p class="af-section">Security Questions</p>
                <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px;margin-bottom:16px;align-items:end;">
                    <div style="display:flex;flex-direction:column;">
                        <label class="af-label" style="min-height:2.6em;">Q1. What is the name of your companion?<span class="af-required">*</span></label>
                        <div class="af-eye-wrap">
                            <input id="af_auth1" class="af-input" type="password" style="padding-right:30px;" placeholder="ex., Xxxxx">
                            <button type="button" class="af-eye-btn" id="af_tog_auth1">
                                <img src="../../../images/icons/eye-slash.png" style="width:18px;height:18px;" alt="toggle">
                            </button>
                        </div>
                        <div id="af_err_auth1" class="af-err"></div>
                    </div>
                    <div style="display:flex;flex-direction:column;">
                        <label class="af-label" style="min-height:2.6em;">Q2. First school's name?<span class="af-required">*</span></label>
                        <div class="af-eye-wrap">
                            <input id="af_auth2" class="af-input" type="password" style="padding-right:30px;" placeholder="ex., Xxxxx">
                            <button type="button" class="af-eye-btn" id="af_tog_auth2">
                                <img src="../../../images/icons/eye-slash.png" style="width:18px;height:18px;" alt="toggle">
                            </button>
                        </div>
                        <div id="af_err_auth2" class="af-err"></div>
                    </div>
                    <div style="display:flex;flex-direction:column;">
                        <label class="af-label" style="min-height:2.6em;">Q3. Favorite childhood book?<span class="af-required">*</span></label>
                        <div class="af-eye-wrap">
                            <input id="af_auth3" class="af-input" type="password" style="padding-right:30px;" placeholder="ex., Xxxxx">
                            <button type="button" class="af-eye-btn" id="af_tog_auth3">
                                <img src="../../../images/icons/eye-slash.png" style="width:18px;height:18px;" alt="toggle">
                            </button>
                        </div>
                        <div id="af_err_auth3" class="af-err"></div>
                    </div>
                </div>

                <div style="display:flex;gap:10px;">
                    <button type="button" onclick="closeAddModal()" style="flex:1;padding:10px;background:#f3f4f6;color:#374151;border:1px solid black;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;">Cancel</button>
                    <button type="submit" style="flex:1;padding:10px;background:#7f1d1d;color:#fff;border:none;border-radius:8px;font-size:13px;font-weight:700;cursor:pointer;">Register User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View Modal -->
<div id="viewModal" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,0.5);backdrop-filter:blur(4px);align-items:center;justify-content:center;">
    <div class="modal-box" style="width:90%;max-width:500px;max-height:85vh;overflow-y:auto;border:2px solid #7f1d1d;box-shadow:0 20px 60px rgba(0,0,0,.2);">
        <div style="background:#7f1d1d;padding:10px 16px;display:flex;align-items:center;justify-content:space-between;border-radius:10px 10px 0 0;">
            <span style="color:#fff;font-weight:700;font-size:15px;text-transform:uppercase;letter-spacing:.05em;">User Details</span>
            <button onclick="closeModal('viewModal')" style="background:none;border:none;cursor:pointer;color:#fff;font-size:22px;line-height:1;">&times;</button>
        </div>
        <div id="viewContent" style="padding:20px;"></div>
    </div>
</div>

<!-- Add / Edit Modal -->
<div id="editModal" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,0.5);backdrop-filter:blur(4px);align-items:flex-start;justify-content:center;overflow-y:auto;padding:24px 0;">
    <div class="modal-box" style="width:95%;max-width:700px;border:2px solid #7f1d1d;box-shadow:0 20px 60px rgba(0,0,0,.2);margin:auto;">
        <div style="background:#7f1d1d;padding:10px 16px;display:flex;align-items:center;justify-content:space-between;border-radius:10px 10px 0 0;">
            <span id="editModalTitle" style="color:#fff;font-weight:700;font-size:15px;text-transform:uppercase;letter-spacing:.05em;">Edit User</span>
            <button onclick="closeModal('editModal')" style="background:none;border:none;cursor:pointer;color:#fff;font-size:22px;line-height:1;">&times;</button>
        </div>

        <div style="padding:16px 20px 20px;">
            <form id="editForm" onsubmit="submitEdit(event)" novalidate>
                <input type="hidden" id="editUserId">

                <!-- Personal Details -->
                <p class="af-section">Personal Details</p>
                <!-- Row 1: First Name | Middle Initial | Last Name | Extension -->
                <div style="display:grid;grid-template-columns:1fr 1fr 1fr 1fr;gap:10px;margin-bottom:10px;">
                    <div>
                        <label class="af-label">First Name<span class="af-required">*</span></label>
                        <input id="ef_first" class="af-input" type="text" placeholder="ex., Juan">
                        <div id="ef_err_first" class="af-err"></div>
                    </div>
                    <div>
                        <label class="af-label">Middle Initial<span class="af-optional">(Optional)</span></label>
                        <input id="ef_middle" class="af-input" type="text" maxlength="1" placeholder="ex., X.">
                        <div id="ef_err_middle" class="af-err"></div>
                    </div>
                    <div>
                        <label class="af-label">Last Name<span class="af-required">*</span></label>
                        <input id="ef_last" class="af-input" type="text" placeholder="ex., Carlos">
                        <div id="ef_err_last" class="af-err"></div>
                    </div>
                    <div>
                        <label class="af-label">Extension Name<span class="af-optional">(Optional)</span></label>
                        <input id="ef_ext" class="af-input" type="text" placeholder="Jr., Sr., I-X">
                        <div id="ef_err_ext" class="af-err"></div>
                    </div>
                </div>
                <!-- Row 2: Sex | Birthdate | Age -->
                <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px;margin-bottom:12px;">
                    <div>
                        <label class="af-label">Sex<span class="af-required">*</span></label>
                        <select id="ef_sex" class="af-input" style="appearance:auto;">
                            <option value="">Select Sex</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                        <div id="ef_err_sex" class="af-err"></div>
                    </div>
                    <div>
                        <label class="af-label">Birthdate<span class="af-required">*</span></label>
                        <input id="ef_birthdate" class="af-input" type="date" onchange="efCalcAge()">
                        <div id="ef_err_birthdate" class="af-err"></div>
                    </div>
                    <div>
                        <label class="af-label">Age<span class="af-required">*</span></label>
                        <input id="ef_age" class="af-input-ro" type="text" readonly tabindex="-1" style="caret-color:transparent;">
                    </div>
                </div>

                <!-- Address Information -->
                <p class="af-section">Address Information</p>
                <!-- Row 1: Purok | Barangay | City | Province -->
                <div style="display:grid;grid-template-columns:1fr 1fr 1fr 1fr;gap:10px;margin-bottom:10px;">
                    <div>
                        <label class="af-label">Purok/Street<span class="af-required">*</span></label>
                        <input id="ef_purok" class="af-input" type="text" placeholder="ex., Purok-x">
                        <div id="ef_err_purok" class="af-err"></div>
                    </div>
                    <div>
                        <label class="af-label">Barangay<span class="af-required">*</span></label>
                        <input id="ef_barangay" class="af-input" type="text" placeholder="ex., Xxxxx">
                        <div id="ef_err_barangay" class="af-err"></div>
                    </div>
                    <div>
                        <label class="af-label">Municipality/City<span class="af-required">*</span></label>
                        <input id="ef_city" class="af-input" type="text" placeholder="ex., Xxxxx">
                        <div id="ef_err_city" class="af-err"></div>
                    </div>
                    <div>
                        <label class="af-label">Province<span class="af-required">*</span></label>
                        <input id="ef_province" class="af-input" type="text" placeholder="ex., Xxxxx">
                        <div id="ef_err_province" class="af-err"></div>
                    </div>
                </div>
                <!-- Row 2: Country | Zip Code -->
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:12px;">
                    <div>
                        <label class="af-label">Country<span class="af-required">*</span></label>
                        <input id="ef_country" class="af-input" type="text" placeholder="ex., Xxxxx">
                        <div id="ef_err_country" class="af-err"></div>
                    </div>
                    <div>
                        <label class="af-label">Zip Code<span class="af-required">*</span></label>
                        <input id="ef_zip" class="af-input" type="text" placeholder="ex., xxxx">
                        <div id="ef_err_zip" class="af-err"></div>
                    </div>
                </div>

                <!-- Credentials -->
                <p class="af-section">Credentials</p>
                <!-- Row 1: Email | Username -->
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:10px;">
                    <div>
                        <label class="af-label">Email Address<span class="af-required">*</span></label>
                        <input id="ef_email" class="af-input" type="text" placeholder="ex., x@gmail.com">
                        <div id="ef_err_email" class="af-err"></div>
                    </div>
                    <div>
                        <label class="af-label">Username<span class="af-required">*</span></label>
                        <input id="ef_username" class="af-input" type="text" placeholder="ex., Xxxxx_1">
                        <div id="ef_err_username" class="af-err"></div>
                    </div>
                </div>
                <!-- Row 2: Password | Retype Password -->
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:12px;">
                    <div>
                        <label class="af-label">Password<span class="af-required">*</span></label>
                        <div class="af-eye-wrap">
                            <input id="ef_password" class="af-input" type="password" style="padding-right:30px;" placeholder="Enter password" oninput="efCheckPass()">
                            <button type="button" class="af-eye-btn" id="ef_tog_pass">
                                <img id="ef_eye_pass" src="../../../images/icons/eye-slash.png" style="width:18px;height:18px;" alt="toggle">
                            </button>
                        </div>
                        <div id="ef_pass_strength"></div>
                        <div id="ef_err_password" class="af-err"></div>
                    </div>
                    <div>
                        <label class="af-label">Retype Password<span class="af-required">*</span></label>
                        <div class="af-eye-wrap">
                            <input id="ef_repassword" class="af-input" type="password" style="padding-right:30px;" placeholder="Retype password" oninput="efCheckPassMatch()">
                            <button type="button" class="af-eye-btn" id="ef_tog_repass">
                                <img id="ef_eye_repass" src="../../../images/icons/eye-slash.png" style="width:18px;height:18px;" alt="toggle">
                            </button>
                        </div>
                        <div id="ef_pass_match"></div>
                        <div id="ef_err_repassword" class="af-err"></div>
                    </div>
                </div>

                <!-- Account -->
                <p class="af-section">Account</p>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:20px;">
                    <div>
                        <label class="af-label">Role<span class="af-required">*</span></label>
                        <select id="ef_role" class="af-input" style="appearance:auto;">
                            <option value="user">Member</option>
                            <option value="admin">Admin</option>
                            <option value="super_admin">Super Admin</option>
                        </select>
                    </div>
                    <div>
                        <label class="af-label">Status<span class="af-required">*</span></label>
                        <select id="ef_status" class="af-input" style="appearance:auto;">
                            <option value="approved">Approved</option>
                            <option value="pending">Pending</option>
                            <option value="rejected">Rejected</option>
                            <option value="blocked">Suspended</option>
                        </select>
                    </div>
                </div>

                <div style="display:flex;gap:10px;">
                    <button type="button" onclick="closeModal('editModal')" style="flex:1;padding:10px;background:#f3f4f6;color:#374151;border:1px solid black;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;">Cancel</button>
                    <button type="submit" style="flex:1;padding:10px;background:#7f1d1d;color:#fff;border:none;border-radius:8px;font-size:13px;font-weight:700;cursor:pointer;">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div> 

<!-- Block Confirm Modal -->
<div id="blockModal" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,0.5);backdrop-filter:blur(4px);align-items:center;justify-content:center;">
    <div class="modal-box" style="width:90%;max-width:380px;padding:0;border:2px solid #7f1d1d;box-shadow:0 20px 60px rgba(0,0,0,.2);overflow:hidden;">
        <div style="background:#7f1d1d;padding:10px 16px;display:flex;align-items:center;justify-content:space-between;">
            <span id="blockHeaderTitle" style="color:#fff;font-weight:700;font-size:15px;text-transform:uppercase;letter-spacing:.05em;">Block User</span>
            <button onclick="closeModal('blockModal')" style="background:none;border:none;cursor:pointer;color:#fff;font-size:22px;line-height:1;">&times;</button>
        </div>
        <div style="padding:24px 20px;text-align:center;">
            <div id="blockIcon" style="width:60px;height:60px;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;"></div>
            <h3 id="blockTitle" style="font-size:17px;font-weight:700;color:#111827;margin-bottom:8px;"></h3>
            <p id="blockMsg" style="font-size:13px;color:#6b7280;margin-bottom:24px;"></p>
            <div style="display:flex;gap:12px;">
                <button onclick="closeModal('blockModal')" style="flex:1;padding:10px;background:#f3f4f6;color:#374151;border:1px solid black;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;">Cancel</button>
                <button id="blockConfirmBtn" style="flex:1;padding:10px;border:none;border-radius:8px;font-size:13px;font-weight:700;cursor:pointer;color:#fff;"></button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirm Modal -->
<div id="deleteModal" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,0.5);backdrop-filter:blur(4px);align-items:center;justify-content:center;">
    <div class="modal-box" style="width:90%;max-width:420px;padding:0;border:2px solid #7f1d1d;box-shadow:0 20px 60px rgba(0,0,0,.2);overflow:hidden;">
        <div style="background:#7f1d1d;padding:14px 18px;display:flex;align-items:center;justify-content:space-between;border-radius:12px 12px 0 0;">
            <span style="color:#fff;font-weight:700;font-size:15px;letter-spacing:.08em;text-transform:uppercase;">Remove User</span>
            <button onclick="closeModal('deleteModal')" style="background:none;border:none;cursor:pointer;color:#fff;font-size:22px;line-height:1;">&times;</button>
        </div>
        <div style="padding:28px 24px 24px;text-align:center;background:#f8fafc;">
            <div style="width:72px;height:72px;border-radius:50%;background:#fff;border:2px solid rgba(185,28,28,0.15);display:flex;align-items:center;justify-content:center;margin:0 auto 18px;">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#b91c1c" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18" /><path d="M8 6v14c0 .55.45 1 1 1h6c.55 0 1-.45 1-1V6" /><path d="M10 11v6" /><path d="M14 11v6" /><path d="M9 6V4h6v2" /></svg>
            </div>
            <h3 style="margin:0 0 8px;font-size:18px;font-weight:700;color:#111827;">Remove User?</h3>
            <p id="deleteMsg" style="margin:0 0 26px;font-size:14px;color:#6b7280;line-height:1.7;">Move this user to archive? This action cannot be undone.</p>
            <div style="display:flex;gap:12px;">
                <button onclick="closeModal('deleteModal')" style="flex:1;padding:12px 16px;background:#f3f4f6;color:#374151;border:1px solid #d1d5db;border-radius:10px;font-size:13px;font-weight:700;cursor:pointer;">Cancel</button>
                <button id="deleteConfirmBtn" style="flex:1;padding:12px 16px;background:#b91c1c;color:#fff;border:none;border-radius:10px;font-size:13px;font-weight:700;cursor:pointer;">Yes, Remove</button>
            </div>
        </div>
    </div>
</div>

<!-- Toast -->
<div id="toast" style="display:none;position:fixed;bottom:24px;right:24px;z-index:9999;padding:12px 20px;border-radius:8px;font-size:13px;font-weight:600;color:#fff;box-shadow:0 4px 20px rgba(0,0,0,.3);"></div>

<script>
    var sessionRole = '<?php echo htmlspecialchars($_SESSION['user_role'] ?? 'user'); ?>';
</script>
<script src="../../../js/validation/validation.js?v=<?php echo time(); ?>"></script>
<script src="../../../js/add_user.js?v=<?php echo time(); ?>"></script> 
<script src="../../../js/dashboard.js?v=<?php echo time(); ?>"></script>

</body>
</html>
