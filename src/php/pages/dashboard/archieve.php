<?php
session_start();
require_once __DIR__ . '/../../db/roles.php';
requireMinRole('super_admin'); // restrict to super_admin only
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

    <!-- Path Css -->
    <link rel="stylesheet" href="../../../css/tailwind.min.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../../../css/dashboard.css?v=<?php echo time(); ?>">
    <title>Archive - Deleted Items</title>

</head>

<body>

    <div id="layout">
    <?php require_once __DIR__ . '/../../components/navbar/nav_topbar.php'; ?>
        <div id="page-body">

            <!-- Path Sidebar -->
            <aside id="sidebar">
                <?php require_once __DIR__ . '/../../components/navbar/nav_dash.php' ?>
            </aside>

            <!-- Main Content -->
            <main id="main-content">
                <h2 class="page-title">Archive</h2>
                <p class="page-subtitle">View and restore recently deleted items.</p>

                <!-- Tabs -->
                <div class="tab-bar">
                    <button id="tab-users" onclick="switchTab('users')" class="tab-btn active">Deleted Users</button>
                    <button id="tab-classes" onclick="switchTab('classes')" class="tab-btn inactive">Archived Classes</button>
                    <button id="tab-payments" onclick="switchTab('payments')" class="tab-btn inactive">Archived Payments</button>
                </div>
                <!-- Users Section -->
                <div id="section-users">
                    <div class="toolbar-wrap">
                        <div class="toolbar-search">
                            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
                            </svg>
                            <input id="users-search" type="text" placeholder="Search ID, name, username, email..." oninput="applyUsersFilter()" class="toolbar-input">
                        </div>
                        <div class="toolbar-date-group">
                            <label class="toolbar-date-label">From:</label>
                            <input id="users-from" type="date" onchange="applyUsersFilter()" class="toolbar-date-input">
                        </div>
                        <div class="toolbar-date-group">
                            <label class="toolbar-date-label">To:</label>
                            <input id="users-to" type="date" onchange="applyUsersFilter()" class="toolbar-date-input">
                        </div>
                        <select id="users-role" onchange="applyUsersFilter()" class="toolbar-select">
                            <option value="">All Roles</option>
                            <option value="super_admin">Super Admin</option>
                            <option value="admin">Admin</option>
                            <option value="member">Member</option>
                        </select>
                    </div>
                <div class="table-card">

                    <div class="table-card-header">
                        <span class="table-card-title">Deleted Users</span>
                        <span class="table-card-meta">Rows per page:
                            <select id="archiveRowsPerPage" onchange="changeArchiveLimit(this.value)"
                                style="border:1px solid #d1d5db;border-radius:6px;padding:2px 6px;font-size:13px;color:#374151;background:#fff;cursor:pointer;">
                                <option value="5">5</option>
                                <option value="10" selected>10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                                <option value="all">All</option>
                            </select>
                        </span>
                    </div>

                    <div class="table-scroll">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Username</th>
                                    <th>Role</th>
                                    <th>Deleted Date</th>
                                    <th class="center" aria-label="Action" title="Action">Action</th>
                                </tr>
                            </thead>
                            <tbody id="archive-tbody">
                                <tr>
                                    <td colspan="7" style="padding:40px;text-align:center;color:#6b7280;">Loading...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div id="pagination" class="table-footer">
                        <span style="display:flex;align-items:center;gap:8px;font-size:13px;color:#6b7280;">
                            <span id="page-info"></span>
                            &nbsp;|&nbsp; Rows per page:
                            <select id="archiveRowsPerPage" onchange="changeArchiveLimit(this.value)"
                                style="border:1px solid #d1d5db;border-radius:6px;padding:2px 6px;font-size:13px;color:#374151;background:#fff;cursor:pointer;">
                                <option value="5">5</option>
                                <option value="10" selected>10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                                <option value="all">All</option>
                            </select>
                        </span>
                        <div id="page-btns" style="display:flex;gap:6px;"></div>
                    </div>
                </div>
                </div>

                <!-- Classes Section -->
                <div id="section-classes" style="display:none;">
                    <div class="toolbar-wrap">
                        <div class="toolbar-search">
                            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
                            </svg>
                            <input id="classes-search" type="text" placeholder="Search ID, class, coach..." oninput="applyClassFilter()" class="toolbar-input">
                        </div>
                        <div class="toolbar-date-group">
                            <label class="toolbar-date-label">From:</label>
                            <input id="classes-from" type="date" onchange="applyClassFilter()" class="toolbar-date-input">
                        </div>
                        <div class="toolbar-date-group">
                            <label class="toolbar-date-label">To:</label>
                            <input id="classes-to" type="date" onchange="applyClassFilter()" class="toolbar-date-input">
                        </div>
                        <select id="classes-day" onchange="applyClassFilter()" class="toolbar-select">
                            <option value="">All Days</option>
                            <option value="Monday">Monday</option>
                            <option value="Tuesday">Tuesday</option>
                            <option value="Wednesday">Wednesday</option>
                            <option value="Thursday">Thursday</option>
                            <option value="Friday">Friday</option>
                            <option value="Saturday">Saturday</option>
                            <option value="Sunday">Sunday</option>
                        </select>
                    </div>
                    <div class="table-card">
                        <div class="table-card-header">
                            <span class="table-card-title">Archived Gym Classes</span>
                            <span class="table-card-meta">Rows per page:
                                <select onchange="changeArchiveLimit(this.value)"
                                    style="border:1px solid #d1d5db;border-radius:6px;padding:2px 6px;font-size:13px;color:#374151;background:#fff;cursor:pointer;">
                                    <option value="5">5</option>
                                    <option value="10" selected>10</option>
                                    <option value="25">25</option>
                                    <option value="50">50</option>
                                    <option value="all">All</option>
                                </select>
                            </span>
                        </div>
                    <div class="table-scroll">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Class Name</th>
                                    <th>Coach</th>
                                    <th>Day</th>
                                    <th>Time</th>
                                    <th>Max Slots</th>
                                    <th>Deleted On</th>
                                    <th class="center" aria-label="Action" title="Action">Action</th>
                                </tr>
                            </thead>
                            <tbody id="classes-tbody">
                                <tr><td colspan="7" style="padding:40px;text-align:center;color:#6b7280;">Loading...</td></tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="table-footer">
                        <span style="display:flex;align-items:center;gap:8px;font-size:13px;color:#6b7280;">
                            <span id="classes-page-info"></span>
                            &nbsp;|&nbsp; Rows per page:
                            <select onchange="changeArchiveLimit(this.value)"
                                style="border:1px solid #d1d5db;border-radius:6px;padding:2px 6px;font-size:13px;color:#374151;background:#fff;cursor:pointer;">
                                <option value="5">5</option>
                                <option value="10" selected>10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                                <option value="all">All</option>
                            </select>
                        </span>
                        <div id="classes-page-btns" style="display:flex;gap:6px;"></div>
                    </div>
                    </div>
                </div>

                <!-- Payments Section -->
                <div id="section-payments" style="display:none;">
                    <div class="toolbar-wrap">
                        <div class="toolbar-search">
                            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
                            </svg>
                            <input id="payments-search" type="text" placeholder="Search ID, member, plan..." oninput="applyPaymentFilter()" class="toolbar-input">
                        </div>
                        <div class="toolbar-date-group">
                            <label class="toolbar-date-label">From:</label>
                            <input id="payments-from" type="date" onchange="applyPaymentFilter()" class="toolbar-date-input">
                        </div>
                        <div class="toolbar-date-group">
                            <label class="toolbar-date-label">To:</label>
                            <input id="payments-to" type="date" onchange="applyPaymentFilter()" class="toolbar-date-input">
                        </div>
                        <select id="payments-status" onchange="applyPaymentFilter()" class="toolbar-select">
                            <option value="">All Status</option>
                            <option value="paid">Paid</option>
                            <option value="unpaid">Unpaid</option>
                            <option value="overdue">Overdue</option>
                        </select>
                    </div>
                    <div class="table-card">
                        <div class="table-card-header">
                            <span class="table-card-title">Archived Payments</span>
                            <span class="table-card-meta">Rows per page:
                                <select onchange="changeArchiveLimit(this.value)"
                                    style="border:1px solid #d1d5db;border-radius:6px;padding:2px 6px;font-size:13px;color:#374151;background:#fff;cursor:pointer;">
                                    <option value="5">5</option>
                                    <option value="10" selected>10</option>
                                    <option value="25">25</option>
                                    <option value="50">50</option>
                                    <option value="all">All</option>
                                </select>
                            </span>
                        </div>
                        <div class="table-scroll">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>Member</th>
                                        <th>Plan</th>
                                        <th>Amount</th>
                                        <th>Due Date</th>
                                        <th>Paid On</th>
                                        <th class="center">Status</th>
                                        <th>Deleted On</th>
                                        <th class="center" aria-label="Actions" title="Actions">⋮</th>
                                    </tr>
                                </thead>
                                <tbody id="payments-tbody">
                                    <tr><td colspan="8" style="padding:40px;text-align:center;color:#6b7280;">Loading...</td></tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="table-footer">
                            <span style="display:flex;align-items:center;gap:8px;font-size:13px;color:#6b7280;">
                                <span id="payments-page-info"></span>
                                &nbsp;|&nbsp; Rows per page:
                                <select onchange="changeArchiveLimit(this.value)"
                                    style="border:1px solid #d1d5db;border-radius:6px;padding:2px 6px;font-size:13px;color:#374151;background:#fff;cursor:pointer;">
                                    <option value="5">5</option>
                                    <option value="10" selected>10</option>
                                    <option value="25">25</option>
                                    <option value="50">50</option>
                                    <option value="all">All</option>
                                </select>
                            </span>
                            <div id="payments-page-btns" style="display:flex;gap:6px;"></div>
                        </div>
                    </div>
                </div>

                <!-- Permanent Delete Class Modal -->
                <div id="permDeleteClassModal" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,0.5);backdrop-filter:blur(4px);align-items:center;justify-content:center;">
                    <div style="background:#fff;border-radius:12px;width:90%;max-width:380px;padding:0;border:2px solid #7f1d1d;box-shadow:0 20px 60px rgba(0,0,0,.2);overflow:hidden;">
                        <div style="background:#7f1d1d;padding:10px 16px;display:flex;align-items:center;justify-content:space-between;">
                            <span style="color:#fff;font-weight:700;font-size:15px;text-transform:uppercase;letter-spacing:.05em;">Delete Class Permanently</span>
                            <button onclick="closePermDeleteClassModal()" style="background:none;border:none;cursor:pointer;color:#fff;font-size:22px;line-height:1;">&times;</button>
                        </div>
                        <div style="padding:24px 20px;text-align:center;">
                            <div style="width:60px;height:60px;border-radius:50%;background:#fee2e2;border:2px solid #dc2626;color:#dc2626;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;font-size:26px;font-weight:700;">!</div>
                            <h3 style="font-size:17px;font-weight:700;color:#450a0a;margin-bottom:8px;">Delete Permanently?</h3>
                            <p id="permDeleteClassMsg" style="font-size:13px;color:#450a0a;margin-bottom:24px;"></p>
                            <div style="display:flex;gap:12px;">
                                <button onclick="closePermDeleteClassModal()" style="flex:1;padding:10px;background:#f3f4f6;color:#450a0a;border:1px solid #450a0a;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;">Cancel</button>
                                <button id="permDeleteClassConfirmBtn" style="flex:1;padding:10px;background:#dc2626;color:#fff;border:none;border-radius:8px;font-size:13px;font-weight:700;cursor:pointer;">Delete Permanently</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Permanent Delete Payment Modal -->
                <div id="permDeletePaymentModal" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,0.5);backdrop-filter:blur(4px);align-items:center;justify-content:center;">
                    <div style="background:#fff;border-radius:12px;width:90%;max-width:380px;padding:0;border:2px solid #7f1d1d;box-shadow:0 20px 60px rgba(0,0,0,.2);overflow:hidden;">
                        <div style="background:#7f1d1d;padding:10px 16px;display:flex;align-items:center;justify-content:space-between;">
                            <span style="color:#fff;font-weight:700;font-size:15px;text-transform:uppercase;letter-spacing:.05em;">Delete Payment Permanently</span>
                            <button onclick="closePermDeletePaymentModal()" style="background:none;border:none;cursor:pointer;color:#fff;font-size:22px;line-height:1;">&times;</button>
                        </div>
                        <div style="padding:24px 20px;text-align:center;">
                            <div style="width:60px;height:60px;border-radius:50%;background:#fee2e2;border:2px solid #dc2626;color:#dc2626;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;font-size:26px;font-weight:700;">!</div>
                            <h3 style="font-size:17px;font-weight:700;color:#450a0a;margin-bottom:8px;">Delete Permanently?</h3>
                            <p id="permDeletePaymentMsg" style="font-size:13px;color:#450a0a;margin-bottom:24px;"></p>
                            <div style="display:flex;gap:12px;">
                                <button onclick="closePermDeletePaymentModal()" style="flex:1;padding:10px;background:#f3f4f6;color:#450a0a;border:1px solid #450a0a;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;">Cancel</button>
                                <button id="permDeletePaymentConfirmBtn" style="flex:1;padding:10px;background:#dc2626;color:#fff;border:none;border-radius:8px;font-size:13px;font-weight:700;cursor:pointer;">Delete Permanently</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Restore Class Modal -->
                <div id="restoreClassModal" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,0.5);backdrop-filter:blur(4px);align-items:center;justify-content:center;">
                    <div style="background:#e5e7eb;border-radius:12px;width:90%;max-width:380px;padding:0;border:2px solid #7f1d1d;box-shadow:0 20px 60px rgba(0,0,0,.2);overflow:hidden;">
                        <div style="background:#7f1d1d;padding:10px 16px;display:flex;align-items:center;justify-content:space-between;">
                            <span style="color:#fff;font-weight:700;font-size:15px;text-transform:uppercase;letter-spacing:.05em;">Restore Class</span>
                            <button onclick="closeClassModal()" style="background:none;border:none;cursor:pointer;color:#fff;font-size:22px;line-height:1;">&times;</button>
                        </div>
                        <div style="padding:24px 20px;text-align:center;">
                            <div style="width:60px;height:60px;border-radius:50%;background:#d1fae5;border:2px solid #059669;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
                                <svg width="28" height="28" fill="none" stroke="#059669" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                </svg>
                            </div>
                            <h3 style="font-size:17px;font-weight:700;color:#111827;margin-bottom:8px;">Restore Class?</h3>
                            <p id="restoreClassMsg" style="font-size:13px;color:#6b7280;margin-bottom:24px;"></p>
                            <div style="display:flex;gap:12px;">
                                <button onclick="closeClassModal()" style="flex:1;padding:10px;background:#f3f4f6;color:#374151;border:1px solid #d1d5db;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;">Cancel</button>
                                <button id="restoreClassBtn" style="flex:1;padding:10px;background:#059669;color:#fff;border:none;border-radius:8px;font-size:13px;font-weight:700;cursor:pointer;">Yes, Restore</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Restore Payment Modal -->
                <div id="restorePaymentModal" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,0.5);backdrop-filter:blur(4px);align-items:center;justify-content:center;">
                    <div style="background:#e5e7eb;border-radius:12px;width:90%;max-width:380px;padding:0;border:2px solid #7f1d1d;box-shadow:0 20px 60px rgba(0,0,0,.2);overflow:hidden;">
                        <div style="background:#7f1d1d;padding:10px 16px;display:flex;align-items:center;justify-content:space-between;">
                            <span style="color:#fff;font-weight:700;font-size:15px;text-transform:uppercase;letter-spacing:.05em;">Restore Payment</span>
                            <button onclick="closePaymentModal()" style="background:none;border:none;cursor:pointer;color:#fff;font-size:22px;line-height:1;">&times;</button>
                        </div>
                        <div style="padding:24px 20px;text-align:center;">
                            <div style="width:60px;height:60px;border-radius:50%;background:#d1fae5;border:2px solid #059669;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
                                <svg width="28" height="28" fill="none" stroke="#059669" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                </svg>
                            </div>
                            <h3 style="font-size:17px;font-weight:700;color:#111827;margin-bottom:8px;">Restore Payment?</h3>
                            <p id="restorePaymentMsg" style="font-size:13px;color:#6b7280;margin-bottom:24px;"></p>
                            <div style="display:flex;gap:12px;">
                                <button onclick="closePaymentModal()" style="flex:1;padding:10px;background:#f3f4f6;color:#374151;border:1px solid #d1d5db;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;">Cancel</button>
                                <button id="restorePaymentConfirmBtn" style="flex:1;padding:10px;background:#059669;color:#fff;border:none;border-radius:8px;font-size:13px;font-weight:700;cursor:pointer;">Yes, Restore</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Restore Confirm Modal -->
                <div id="restoreModal" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,0.5);backdrop-filter:blur(4px);align-items:center;justify-content:center;">
                    <div style="background:#e5e7eb;border-radius:12px;width:90%;max-width:380px;padding:0;border:2px solid #7f1d1d;box-shadow:0 20px 60px rgba(0,0,0,.2);overflow:hidden;">
                        <div style="background:#7f1d1d;padding:10px 16px;display:flex;align-items:center;justify-content:space-between;">
                            <span style="color:#fff;font-weight:700;font-size:15px;text-transform:uppercase;letter-spacing:.05em;">Restore User</span>
                            <button onclick="closeRestoreModal()" style="background:none;border:none;cursor:pointer;color:#fff;font-size:22px;line-height:1;">&times;</button>
                        </div>
                        <div style="padding:24px 20px;text-align:center;">
                            <div style="width:60px;height:60px;border-radius:50%;background:#d1fae5;border:2px solid #059669;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
                                <svg width="28" height="28" fill="none" stroke="#059669" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                </svg>
                            </div>
                            <h3 style="font-size:17px;font-weight:700;color:#111827;margin-bottom:8px;">Restore User?</h3>
                            <p id="restoreMsg" style="font-size:13px;color:#6b7280;margin-bottom:24px;"></p>
                            <div style="display:flex;gap:12px;">
                                <button onclick="closeRestoreModal()" style="flex:1;padding:10px;background:#f3f4f6;color:#374151;border:1px solid #d1d5db;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;">Cancel</button>
                                <button id="restoreConfirmBtn" style="flex:1;padding:10px;background:#059669;color:#fff;border:none;border-radius:8px;font-size:13px;font-weight:700;cursor:pointer;">Yes, Restore</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Permanent Delete Confirm Modal -->
                <div id="permanentDeleteModal" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,0.5);backdrop-filter:blur(4px);align-items:center;justify-content:center;">
                    <div style="background:#fff;border-radius:12px;width:90%;max-width:380px;padding:0;border:2px solid #7f1d1d;box-shadow:0 20px 60px rgba(0,0,0,.2);overflow:hidden;">
                        <div style="background:#7f1d1d;padding:10px 16px;display:flex;align-items:center;justify-content:space-between;">
                            <span style="color:#fff;font-weight:700;font-size:15px;text-transform:uppercase;letter-spacing:.05em;">Permanent Delete</span>
                            <button id="permanentDeleteClose" onclick="closePermanentDeleteModal()" style="background:none;border:none;cursor:pointer;color:#fff;font-size:22px;line-height:1;">&times;</button>
                        </div>
                        <div style="padding:24px 20px;text-align:center;">
                            <div style="width:60px;height:60px;border-radius:50%;background:#fee2e2;border:2px solid #dc2626;color:#dc2626;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;font-size:26px;font-weight:700;">!</div>
                            <h3 style="font-size:17px;font-weight:700;color:#450a0a;margin-bottom:8px;">Delete Permanently?</h3>
                            <p id="permanentDeleteMsg" style="font-size:13px;color:#450a0a;margin-bottom:24px;"></p>
                            <div style="display:flex;gap:12px;">
                                <button onclick="closePermanentDeleteModal()" style="flex:1;padding:10px;background:#f3f4f6;color:#450a0a;border:1px solid #450a0a;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;">Cancel</button>
                                <button id="permanentDeleteConfirmBtn" style="flex:1;padding:10px;background:#dc2626;color:#fff;border:none;border-radius:8px;font-size:13px;font-weight:700;cursor:pointer;">Delete Permanently</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <?php require_once __DIR__ . '/../../components/footer/footer.php' ?>

            </main>
        </div>

    </div>
    <!-- Js Path -->
    <script src="../../../js/dashboard.js?v=<?php echo time(); ?>"></script>
    <script>
        var currentPage = 1;
        var classesCurrentPage = 1;
        var paymentsCurrentPage = 1;
        var pageLimit = 10;
        var allDeletedUsers = [];
        var allArchivedClasses = [];
        var allArchivedPayments = [];

        function changeArchiveLimit(val) {
            pageLimit = val === 'all' ? Infinity : parseInt(val, 10);
            // Sync all dropdowns
            document.querySelectorAll('[onchange^="changeArchiveLimit"]').forEach(function(el) { el.value = val; });
            currentPage = 1; classesCurrentPage = 1; paymentsCurrentPage = 1;
            applyUsersFilter();
            applyClassFilter();
            applyPaymentFilter();
        }

        function buildArchiveLimitOptions(total) {
            var current = pageLimit === Infinity ? 'all' : String(pageLimit);
            var ceiling = Math.ceil(total / 5) * 5;
            if (ceiling < 5) ceiling = 5;
            var html = '';
            for (var n = 5; n <= ceiling; n += 5) {
                html += '<option value="' + n + '"' + (current === String(n) ? ' selected' : '') + '>' + n + '</option>';
            }
            html += '<option value="all"' + (current === 'all' ? ' selected' : '') + '>All</option>';
            document.querySelectorAll('[onchange^="changeArchiveLimit"]').forEach(function(sel) {
                sel.innerHTML = html;
            });
        }

        function archiveActionIcon(type) {
            if (type === 'delete') {
                return '<svg class="archive-action-icon" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 6h18m-2 0v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2m-6 5v6m4-6v6"/></svg>';
            }
            return '<svg class="archive-action-icon" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9M4.582 9H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2M19.419 15H15"/></svg>';
        }
        var pendingRestoreId = null;

        // Fetch deleted users from database
        function fetchDeletedUsers() {
            var form = new FormData();
            form.append('action', 'getDeleted');
            form.append('page', currentPage);
            form.append('limit', pageLimit === Infinity ? 99999 : pageLimit);

            fetch('../../db/db_users.php', { method: 'POST', body: form })
                .then(function(r) { return r.json(); })
                .then(function(data) {
                    if (data.status === 'success') {
                        allDeletedUsers = data.users || [];
                        applyArchiveSearch();
                        // total for pagination is full count before client filter
                        updatePagination(data.total || 0);
                    }
                })
                .catch(function(e) { console.error('Fetch error:', e); });
        }

        function applyArchiveSearch() {
            applyUsersFilter();
        }

        function applyUsersFilter() {
            var q = (document.getElementById('users-search').value || '').toLowerCase();
            var from = document.getElementById('users-from').value;
            var to   = document.getElementById('users-to').value;
            var role = document.getElementById('users-role').value;

            var filtered = allDeletedUsers.filter(function(u) {
                var name = (u.first_name + ' ' + u.last_name).toLowerCase();
                var matchQ = !q || (u.id||'').toLowerCase().includes(q) || name.includes(q) || (u.email||'').toLowerCase().includes(q) || (u.username||'').toLowerCase().includes(q);
                var deleted = u.deleted_time ? u.deleted_time.substring(0,10) : '';
                var matchFrom = !from || deleted >= from;
                var matchTo   = !to   || deleted <= to;
                var matchRole = !role || u.role === role;
                return matchQ && matchFrom && matchTo && matchRole;
            });

            currentPage = 1;
            renderDeletedUsers(filtered);
            updatePagination(filtered.length);
        }

        // Render deleted users in table
        function renderDeletedUsers(users) {
            var tbody = document.getElementById('archive-tbody');
            if (users.length === 0) {
                tbody.innerHTML = '<tr><td colspan="7" style="padding:40px;text-align:center;color:#6b7280;">No deleted users found.</td></tr>';
                return;
            }

            var html = '';
            users.forEach(function(u) {
                var deletedDate = new Date(u.deleted_time).toLocaleDateString() + ' ' + new Date(u.deleted_time).toLocaleTimeString([], {hour:'2-digit', minute:'2-digit'});
                var roleLabel = u.role === 'super_admin' ? 'Super Admin' : (u.role === 'admin' ? 'Admin' : 'Member');

                html += '<tr style="border-bottom:1px solid #e5e7eb;">'
                    + '<td style="padding:12px 16px;">' + u.id + '</td>'
                    + '<td style="padding:12px 16px;">' + escHtml(u.first_name + ' ' + u.last_name) + '</td>'
                    + '<td style="padding:12px 16px;">' + escHtml(u.email) + '</td>'
                    + '<td style="padding:12px 16px;">' + escHtml(u.username) + '</td>'
                    + '<td style="padding:12px 16px;"><span style="background:#e0e7ff;color:#3730a3;padding:4px 8px;border-radius:4px;font-size:11px;font-weight:600;">' + roleLabel + '</span></td>'
                    + '<td style="padding:12px 16px;font-size:12px;color:#6b7280;">' + deletedDate + '</td>'
                    + '<td style="padding:12px 16px;text-align:center;">'
                    + '<details class="user-action-menu">'
                    + '<summary class="user-action-toggle" aria-label="Actions" title="Actions"></summary>'
                    + '<div class="user-action-list">'
                    + '<button class="is-active" onclick="openRestoreModal(\'' + escAttr(u.id) + '\',\'' + escAttr(u.first_name + ' ' + u.last_name) + '\')">' + archiveActionIcon('restore') + 'Restore</button>'
                    + '<button class="is-danger" onclick="openPermanentDeleteModal(\'' + escAttr(u.id) + '\',\'' + escAttr(u.first_name + ' ' + u.last_name) + '\')">' + archiveActionIcon('delete') + 'Delete Permanently</button>'
                    + '</div></details>'
                    + '</td>'
                    + '</tr>';
            });
            tbody.innerHTML = html;
        }

        // Update pagination
        function updatePagination(total) {
            buildArchiveLimitOptions(total);
            var lim = pageLimit === Infinity ? (total || 1) : pageLimit;
            var totalPages = Math.ceil(total / lim) || 1;
            var start = (currentPage - 1) * lim + 1;
            var end   = Math.min(currentPage * lim, total);
            document.getElementById('page-info').textContent =
                'Showing ' + (total ? start : 0) + '–' + (total ? end : 0) + ' of ' + total;

            renderPagination(totalPages);
        }

        function renderPagination(pages) {
            var btns = document.getElementById('page-btns');
            var base = 'display:flex;align-items:center;justify-content:center;width:36px;height:36px;background:#fff;color:#374151;border:1px solid #d1d5db;font-size:13px;font-weight:500;cursor:pointer;text-decoration:none;';
            var active = 'display:flex;align-items:center;justify-content:center;width:36px;height:36px;background:#fff;color:#7f1d1d;border:1px solid #d1d5db;font-size:13px;font-weight:700;cursor:pointer;text-decoration:none;';
            var svgL = '<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m15 19-7-7 7-7"/></svg>';
            var svgR = '<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7"/></svg>';
            var html = '<ul style="display:flex;list-style:none;margin:0;padding:0;">';
            var prevState = currentPage === 1 ? 'pointer-events:none;opacity:.4;' : '';
            html += '<li><a href="#" onclick="goToPage(' + (currentPage - 1) + ');return false;" style="' + base + 'border-radius:6px 0 0 6px;' + prevState + '">' + svgL + '</a></li>';

            for (var i = 1; i <= pages; i++) {
                html += '<li><a href="#" onclick="goToPage(' + i + ');return false;" style="' + (i === currentPage ? active : base) + '"' + (i === currentPage ? ' aria-current="page"' : '') + '>' + i + '</a></li>';
            }

            var nextState = currentPage === pages ? 'pointer-events:none;opacity:.4;' : '';
            html += '<li><a href="#" onclick="goToPage(' + (currentPage + 1) + ');return false;" style="' + base + 'border-radius:0 6px 6px 0;' + nextState + '">' + svgR + '</a></li>';
            html += '</ul>';
            btns.innerHTML = html;
        }

        // Go to page
        function goToPage(page) {
            currentPage = page;
            fetchDeletedUsers();
        }

        // Open restore modal
        function openRestoreModal(userId, name) {
            pendingRestoreId = userId;
            document.getElementById('restoreMsg').textContent = 'Restore "' + name + '" to active users?';
            document.getElementById('restoreConfirmBtn').onclick = executeRestore;
            document.getElementById('restoreModal').style.display = 'flex';
        }

        // Close restore modal
        function closeRestoreModal() {
            document.getElementById('restoreModal').style.display = 'none';
            pendingRestoreId = null;
        }

        // Execute restore
        function executeRestore() {
            if (!pendingRestoreId) return;
            var form = new FormData();
            form.append('action', 'restore');
            form.append('user_id', pendingRestoreId);

            fetch('../../db/db_users.php', { method: 'POST', body: form })
                .then(function(r) { return r.json(); })
                .then(function(data) {
                    if (data.status === 'success') {
                        showToast('User restored successfully.', 'success');
                        closeRestoreModal();
                        fetchDeletedUsers();
                    } else {
                        showToast(data.message || 'Failed to restore user.', 'error');
                    }
                });
        }

        var pendingPermanentDeleteId = null;

        function openPermanentDeleteModal(userId, name) {
            pendingPermanentDeleteId = userId;
            document.getElementById('permanentDeleteMsg').textContent = 'Permanently delete "' + name + '"? This cannot be undone.';
            document.getElementById('permanentDeleteConfirmBtn').onclick = executePermanentDelete;
            document.getElementById('permanentDeleteModal').style.display = 'flex';
        }

        function closePermanentDeleteModal() {
            document.getElementById('permanentDeleteModal').style.display = 'none';
            pendingPermanentDeleteId = null;
        }

        function executePermanentDelete() {
            if (!pendingPermanentDeleteId) return;
            var form = new FormData();
            form.append('action', 'permanentDelete');
            form.append('user_id', pendingPermanentDeleteId);

            fetch('../../db/db_users.php', { method: 'POST', body: form })
                .then(function(r) { return r.json(); })
                .then(function(data) {
                    if (data.status === 'success') {
                        closePermanentDeleteModal();
                        showToast('User permanently deleted.', 'success');
                        fetchDeletedUsers();
                    } else {
                        showToast(data.message || 'Failed to permanently delete user.', 'error');
                    }
                })
                .catch(function() { showToast('Failed to permanently delete user.', 'error'); });
        }

        // Helper: Escape HTML
        function escHtml(text) {
            var div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // Helper: Escape for attributes
        function escAttr(text) {
            return text.replace(/'/g, "\\'").replace(/"/g, '&quot;');
        }

        // Show toast notification
        function showToast(message, type) {
            showSystemMessage(message, type);
        }

        // Initialize on page load — support ?tab= from del_req.php
        window.addEventListener('DOMContentLoaded', function() {
            var params = new URLSearchParams(window.location.search);
            var tab = params.get('tab');
            if (tab === 'classes' || tab === 'payments') {
                switchTab(tab);
            } else {
                fetchDeletedUsers();
            }
        });

        /* -------- TABS -------- */
        function switchTab(tab) {
            var isUsers    = tab === 'users';
            var isClasses  = tab === 'classes';
            var isPayments = tab === 'payments';

            document.getElementById('section-users').style.display    = isUsers    ? 'block' : 'none';
            document.getElementById('section-classes').style.display  = isClasses  ? 'block' : 'none';
            document.getElementById('section-payments').style.display = isPayments ? 'block' : 'none';

            ['tab-users','tab-classes','tab-payments'].forEach(function(id) {
                var el = document.getElementById(id);
                el.classList.remove('active','inactive');
            });
            document.getElementById('tab-users').classList.add(isUsers ? 'active' : 'inactive');
            document.getElementById('tab-classes').classList.add(isClasses ? 'active' : 'inactive');
            document.getElementById('tab-payments').classList.add(isPayments ? 'active' : 'inactive');

            if (isClasses)  fetchDeletedClasses();
            if (isPayments) fetchDeletedPayments();
        }

        var allArchivedPayments = [];

        /* -------- ARCHIVED PAYMENTS -------- */
        function fetchDeletedPayments() {
            fetch('../../db/db_payments.php?action=deleted')
                .then(function(r){ return r.json(); })
                .then(function(d){
                    allArchivedPayments = d.payments || [];
                    applyPaymentSearch();
                })
                .catch(function(e){
                    document.getElementById('payments-tbody').innerHTML = '<tr><td colspan="8" style="padding:40px;text-align:center;color:#dc2626;">Failed to load archived payments.</td></tr>';
                });
        }

        function applyPaymentSearch() {
            applyPaymentFilter();
        }

        function applyPaymentFilter() {
            var q      = (document.getElementById('payments-search').value || '').toLowerCase();
            var from   = document.getElementById('payments-from').value;
            var to     = document.getElementById('payments-to').value;
            var status = document.getElementById('payments-status').value;

            var filtered = allArchivedPayments.filter(function(p) {
                var name = ((p.user_id || '') + ' ' + (p.full_name || '') + ' ' + (p.username || '') + ' ' + (p.plan_name || '')).toLowerCase();
                var matchQ = !q || name.includes(q);
                var deleted = p.deleted_at ? p.deleted_at.substring(0,10) : '';
                var matchFrom   = !from   || deleted >= from;
                var matchTo     = !to     || deleted <= to;
                var matchStatus = !status || p.status === status;
                return matchQ && matchFrom && matchTo && matchStatus;
            });

            var total = filtered.length;
            var tbody = document.getElementById('payments-tbody');
            if (!total) {
                tbody.innerHTML = '<tr><td colspan="8" style="padding:40px;text-align:center;color:#6b7280;">No archived payments.</td></tr>';
                updatePaymentPagination(0);
                return;
            }
            var pages = Math.ceil(total / (pageLimit === Infinity ? total : pageLimit)) || 1;
            if (paymentsCurrentPage > pages) paymentsCurrentPage = 1;
            var start = (paymentsCurrentPage - 1) * (pageLimit === Infinity ? total : pageLimit);
            var paged = filtered.slice(start, start + (pageLimit === Infinity ? total : pageLimit));
            var colors = {
                paid:    { bg:'#dcfce7', text:'#15803d' },
                unpaid:  { bg:'#fef9c3', text:'#a16207' },
                overdue: { bg:'#fef2f2', text:'#dc2626' }
            };
            var html = '';
            paged.forEach(function(p){
                var del = p.deleted_at ? new Date(p.deleted_at).toLocaleDateString('en-US',{month:'short',day:'numeric',year:'numeric'}) : '-';
                var due = p.due_date ? new Date(p.due_date).toLocaleDateString('en-US',{month:'short',day:'numeric',year:'numeric'}) : '-';
                var paid = p.paid_at ? new Date(p.paid_at).toLocaleDateString('en-US',{month:'short',day:'numeric',year:'numeric'}) : '-';
                var name = (p.full_name || '').trim() || p.username;
                var c = colors[p.status] || colors.unpaid;
                html += '<tr style="border-bottom:1px solid #e5e7eb;">' +
                    '<td style="padding:12px 16px;font-weight:600;color:#111827;">' + escHtml(name) + '<br><span style="font-size:11px;color:#9ca3af;">@' + escHtml(p.username) + '</span></td>' +
                    '<td style="padding:12px 16px;">' + escHtml(p.plan_name) + '</td>' +
                    '<td style="padding:12px 16px;font-weight:600;color:#111827;">₱' + parseFloat(p.amount).toFixed(2) + '</td>' +
                    '<td style="padding:12px 16px;">' + due + '</td>' +
                    '<td style="padding:12px 16px;">' + paid + '</td>' +
                    '<td style="padding:12px 16px;text-align:center;">' +
                        '<span style="padding:3px 10px;background:' + c.bg + ';color:' + c.text + ';border-radius:999px;font-size:11px;font-weight:600;">' +
                            p.status.charAt(0).toUpperCase() + p.status.slice(1) +
                        '</span>' +
                    '</td>' +
                    '<td style="padding:12px 16px;font-size:12px;color:#6b7280;">' + del + '</td>' +
                    '<td style="padding:12px 16px;text-align:center;">' +
                        '<details class="user-action-menu">' +
                        '<summary class="user-action-toggle" aria-label="Actions" title="Actions"></summary>' +
                        '<div class="user-action-list">' +
                        '<button class="is-active" onclick="openPaymentModal(' + p.id + ',\'' + escAttr(name + ' - ' + p.plan_name) + '\')">' + archiveActionIcon('restore') + 'Restore</button>' +
                        '<button class="is-danger" onclick="openPermDeletePaymentModal(' + p.id + ',\'' + escAttr(name + ' - ' + p.plan_name) + '\')">' + archiveActionIcon('delete') + 'Delete Permanently</button>' +
                        '</div></details>' +
                    '</td></tr>';
            });
            tbody.innerHTML = html;
            updatePaymentPagination(total);
        }

        function updatePaymentPagination(total) {
            buildArchiveLimitOptions(total);
            var lim = pageLimit === Infinity ? (total || 1) : pageLimit;
            var totalPages = Math.ceil(total / lim) || 1;
            var start = (paymentsCurrentPage - 1) * lim + 1;
            var end = Math.min(paymentsCurrentPage * lim, total);
            document.getElementById('payments-page-info').textContent =
                'Showing ' + (total ? start : 0) + '–' + (total ? end : 0) + ' of ' + total;
            renderPaymentPagination(totalPages);
        }

        function renderPaymentPagination(pages) {
            var btns = document.getElementById('payments-page-btns');
            var base = 'display:flex;align-items:center;justify-content:center;width:36px;height:36px;background:#fff;color:#374151;border:1px solid #d1d5db;font-size:13px;font-weight:500;cursor:pointer;text-decoration:none;';
            var active = 'display:flex;align-items:center;justify-content:center;width:36px;height:36px;background:#fff;color:#7f1d1d;border:1px solid #d1d5db;font-size:13px;font-weight:700;cursor:pointer;text-decoration:none;';
            var svgL = '<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m15 19-7-7 7-7"/></svg>';
            var svgR = '<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7"/></svg>';
            var html = '<ul style="display:flex;list-style:none;margin:0;padding:0;">';
            var prevState = paymentsCurrentPage === 1 ? 'pointer-events:none;opacity:.4;' : '';
            html += '<li><a href="#" onclick="goToPaymentPage(' + (paymentsCurrentPage - 1) + ');return false;" style="' + base + 'border-radius:6px 0 0 6px;' + prevState + '">' + svgL + '</a></li>';
            for (var i = 1; i <= pages; i++) {
                html += '<li><a href="#" onclick="goToPaymentPage(' + i + ');return false;" style="' + (i === paymentsCurrentPage ? active : base) + '"' + (i === paymentsCurrentPage ? ' aria-current="page"' : '') + '>' + i + '</a></li>';
            }
            var nextState = paymentsCurrentPage === pages ? 'pointer-events:none;opacity:.4;' : '';
            html += '<li><a href="#" onclick="goToPaymentPage(' + (paymentsCurrentPage + 1) + ');return false;" style="' + base + 'border-radius:0 6px 6px 0;' + nextState + '">' + svgR + '</a></li>';
            html += '</ul>';
            btns.innerHTML = html;
        }

        function goToPaymentPage(page) {
            if (page < 1) return;
            paymentsCurrentPage = page;
            applyPaymentSearch();
        }

        var pendingPaymentId = null;
        function openPaymentModal(id, desc) {
            pendingPaymentId = id;
            document.getElementById('restorePaymentMsg').textContent = 'Restore payment record for "' + desc + '"?';
            document.getElementById('restorePaymentConfirmBtn').onclick = executePaymentRestore;
            document.getElementById('restorePaymentModal').style.display = 'flex';
        }
        function closePaymentModal() {
            document.getElementById('restorePaymentModal').style.display = 'none';
            pendingPaymentId = null;
        }
        function executePaymentRestore() {
            if (!pendingPaymentId) return;
            fetch('../../db/db_payments.php?action=restore', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id: pendingPaymentId })
            })
            .then(function(r){ return r.json(); })
            .then(function(d){
                showToast(d.message, d.status === 'success' ? 'success' : 'error');
                if (d.status === 'success') { closePaymentModal(); fetchDeletedPayments(); }
            });
        }

        /* -------- ARCHIVED CLASSES -------- */
        function fetchDeletedClasses() {
            fetch('../../db/db_classes.php?action=deleted')
                .then(function(r){ return r.json(); })
                .then(function(d){
                    allArchivedClasses = d.classes || [];
                    applyClassSearch();
                })
                .catch(function(e){
                    document.getElementById('classes-tbody').innerHTML = '<tr><td colspan="7" style="padding:40px;text-align:center;color:#dc2626;">Failed to load archived classes.</td></tr>';
                });
        }

        function applyClassSearch() {
            applyClassFilter();
        }

        function applyClassFilter() {
            var q    = (document.getElementById('classes-search').value || '').toLowerCase();
            var from = document.getElementById('classes-from').value;
            var to   = document.getElementById('classes-to').value;
            var day  = document.getElementById('classes-day').value;

            var filtered = allArchivedClasses.filter(function(c) {
                var text = (String(c.id) + ' ' + (c.class_name||'') + ' ' + (c.coach_name||'')).toLowerCase();
                var matchQ   = !q   || text.includes(q);
                var deleted  = c.deleted_at ? c.deleted_at.substring(0,10) : '';
                var matchFrom = !from || deleted >= from;
                var matchTo   = !to   || deleted <= to;
                var matchDay  = !day  || (c.schedule_day||'') === day;
                return matchQ && matchFrom && matchTo && matchDay;
            });

            var total = filtered.length;
            var tbody = document.getElementById('classes-tbody');
            if (!total) {
                tbody.innerHTML = '<tr><td colspan="7" style="padding:40px;text-align:center;color:#6b7280;">No archived classes.</td></tr>';
                updateClassPagination(0);
                return;
            }
            var pages = Math.ceil(total / (pageLimit === Infinity ? total : pageLimit)) || 1;
            if (classesCurrentPage > pages) classesCurrentPage = 1;
            var start = (classesCurrentPage - 1) * (pageLimit === Infinity ? total : pageLimit);
            var paged = filtered.slice(start, start + (pageLimit === Infinity ? total : pageLimit));
            var html = '';
            paged.forEach(function(c){
                var del = c.deleted_at ? new Date(c.deleted_at).toLocaleDateString('en-US',{month:'short',day:'numeric',year:'numeric'}) : '-';
                var st = fmtT(c.schedule_time), en = fmtT(c.schedule_end_time);
                html += '<tr style="border-bottom:1px solid #e5e7eb;">' +
                    '<td style="padding:12px 16px;font-weight:600;color:#111827;">' + escHtml(c.class_name) + '</td>' +
                    '<td style="padding:12px 16px;">' + escHtml(c.coach_name) + '</td>' +
                    '<td style="padding:12px 16px;">' + escHtml(c.schedule_day) + '</td>' +
                    '<td style="padding:12px 16px;white-space:nowrap;">' + st + ' – ' + en + '</td>' +
                    '<td style="padding:12px 16px;">' + c.max_slots + '</td>' +
                    '<td style="padding:12px 16px;font-size:12px;color:#6b7280;">' + del + '</td>' +
                    '<td style="padding:12px 16px;text-align:center;">' +
                        '<details class="user-action-menu">' +
                        '<summary class="user-action-toggle" aria-label="Actions" title="Actions"></summary>' +
                        '<div class="user-action-list">' +
                        '<button class="is-active" onclick="openClassModal(' + c.id + ',\'' + escAttr(c.class_name) + '\')">' + archiveActionIcon('restore') + 'Restore</button>' +
                        '<button class="is-danger" onclick="openPermDeleteClassModal(' + c.id + ',\'' + escAttr(c.class_name) + '\')">' + archiveActionIcon('delete') + 'Delete Permanently</button>' +
                        '</div></details>' +
                    '</td></tr>';
            });
            tbody.innerHTML = html;
            updateClassPagination(total);
        }

        function updateClassPagination(total) {
            buildArchiveLimitOptions(total);
            var lim = pageLimit === Infinity ? (total || 1) : pageLimit;
            var totalPages = Math.ceil(total / lim) || 1;
            var start = (classesCurrentPage - 1) * lim + 1;
            var end = Math.min(classesCurrentPage * lim, total);
            document.getElementById('classes-page-info').textContent =
                'Showing ' + (total ? start : 0) + '–' + (total ? end : 0) + ' of ' + total;
            renderClassPagination(totalPages);
        }

        function renderClassPagination(pages) {
            var btns = document.getElementById('classes-page-btns');
            var base = 'display:flex;align-items:center;justify-content:center;width:36px;height:36px;background:#fff;color:#374151;border:1px solid #d1d5db;font-size:13px;font-weight:500;cursor:pointer;text-decoration:none;';
            var active = 'display:flex;align-items:center;justify-content:center;width:36px;height:36px;background:#fff;color:#7f1d1d;border:1px solid #d1d5db;font-size:13px;font-weight:700;cursor:pointer;text-decoration:none;';
            var svgL = '<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m15 19-7-7 7-7"/></svg>';
            var svgR = '<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7"/></svg>';
            var html = '<ul style="display:flex;list-style:none;margin:0;padding:0;">';
            var prevState = classesCurrentPage === 1 ? 'pointer-events:none;opacity:.4;' : '';
            html += '<li><a href="#" onclick="goToClassPage(' + (classesCurrentPage - 1) + ');return false;" style="' + base + 'border-radius:6px 0 0 6px;' + prevState + '">' + svgL + '</a></li>';
            for (var i = 1; i <= pages; i++) {
                html += '<li><a href="#" onclick="goToClassPage(' + i + ');return false;" style="' + (i === classesCurrentPage ? active : base) + '"' + (i === classesCurrentPage ? ' aria-current="page"' : '') + '>' + i + '</a></li>';
            }
            var nextState = classesCurrentPage === pages ? 'pointer-events:none;opacity:.4;' : '';
            html += '<li><a href="#" onclick="goToClassPage(' + (classesCurrentPage + 1) + ');return false;" style="' + base + 'border-radius:0 6px 6px 0;' + nextState + '">' + svgR + '</a></li>';
            html += '</ul>';
            btns.innerHTML = html;
        }

        function goToClassPage(page) {
            if (page < 1) return;
            classesCurrentPage = page;
            applyClassSearch();
        }

        var pendingClassId = null;
        function openClassModal(id, name) {
            pendingClassId = id;
            document.getElementById('restoreClassMsg').textContent = 'Restore "' + name + '" as an active class?';
            document.getElementById('restoreClassBtn').onclick = executeClassRestore;
            document.getElementById('restoreClassModal').style.display = 'flex';
        }
        function closeClassModal() {
            document.getElementById('restoreClassModal').style.display = 'none';
            pendingClassId = null;
        }
        function executeClassRestore() {
            if (!pendingClassId) return;
            fetch('../../db/db_classes.php?action=restore', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id: pendingClassId })
            })
            .then(function(r){ return r.json(); })
            .then(function(d){
                showToast(d.message, d.status === 'success' ? 'success' : 'error');
                if (d.status === 'success') { closeClassModal(); fetchDeletedClasses(); }
            });
        }

        function fmtT(t) {
            if (!t) return '-';
            var p = t.split(':'), h = parseInt(p[0]), m = p[1];
            return (h % 12 || 12) + ':' + m + ' ' + (h >= 12 ? 'PM' : 'AM');
        }

        /* -------- PERMANENT DELETE - CLASSES -------- */
        var pendingPermDeleteClassId = null;
        function openPermDeleteClassModal(id, name) {
            pendingPermDeleteClassId = id;
            document.getElementById('permDeleteClassMsg').textContent = 'Permanently delete "' + name + '"? This cannot be undone.';
            document.getElementById('permDeleteClassConfirmBtn').onclick = executePermDeleteClass;
            document.getElementById('permDeleteClassModal').style.display = 'flex';
        }
        function closePermDeleteClassModal() {
            document.getElementById('permDeleteClassModal').style.display = 'none';
            pendingPermDeleteClassId = null;
        }
        function executePermDeleteClass() {
            if (!pendingPermDeleteClassId) return;
            fetch('../../db/db_classes.php?action=permanentDelete', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id: pendingPermDeleteClassId })
            })
            .then(function(r){ return r.json(); })
            .then(function(d){
                showToast(d.message, d.status === 'success' ? 'success' : 'error');
                if (d.status === 'success') { closePermDeleteClassModal(); fetchDeletedClasses(); }
            });
        }

        /* -------- PERMANENT DELETE - PAYMENTS -------- */
        var pendingPermDeletePaymentId = null;
        function openPermDeletePaymentModal(id, desc) {
            pendingPermDeletePaymentId = id;
            document.getElementById('permDeletePaymentMsg').textContent = 'Permanently delete payment for "' + desc + '"? This cannot be undone.';
            document.getElementById('permDeletePaymentConfirmBtn').onclick = executePermDeletePayment;
            document.getElementById('permDeletePaymentModal').style.display = 'flex';
        }
        function closePermDeletePaymentModal() {
            document.getElementById('permDeletePaymentModal').style.display = 'none';
            pendingPermDeletePaymentId = null;
        }
        function executePermDeletePayment() {
            if (!pendingPermDeletePaymentId) return;
            fetch('../../db/db_payments.php?action=permanentDelete', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id: pendingPermDeletePaymentId })
            })
            .then(function(r){ return r.json(); })
            .then(function(d){
                showToast(d.message, d.status === 'success' ? 'success' : 'error');
                if (d.status === 'success') { closePermDeletePaymentModal(); fetchDeletedPayments(); }
            });
        }
    </script>

</body>

</html>