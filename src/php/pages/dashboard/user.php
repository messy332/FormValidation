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
                        style="width:100%;padding:9px 10px 9px 32px;border:1px solid #d1d5db;border-radius:8px;font-size:13px;color:#374151;box-sizing:border-box;">
                </div>

                <!-- Role filter -->
                <select id="filterRole" onchange="applyFilters()"
                    style="padding:9px 12px;border:1px solid #d1d5db;border-radius:8px;font-size:13px;color:#374151;background:#fff;cursor:pointer;flex-shrink:0;">
                    <option value="">All Roles</option>
                    <option value="user">Member</option>
                    <option value="admin">Admin</option>
                    <option value="super_admin">Super Admin</option>
                </select>

                <!-- Status filter -->
                <select id="filterStatus" onchange="applyFilters()"
                    style="padding:9px 12px;border:1px solid #d1d5db;border-radius:8px;font-size:13px;color:#374151;background:#fff;cursor:pointer;flex-shrink:0;">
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
                        style="padding:9px 10px;border:1px solid #d1d5db;border-radius:8px;font-size:13px;color:#374151;">
                </div>

                <!-- Date range: To -->
                <div style="display:flex;align-items:center;gap:6px;flex-shrink:0;">
                    <label style="font-size:12px;color:#6b7280;white-space:nowrap;">To:</label>
                    <input id="filterDateTo" type="date" onchange="applyFilters()"
                        style="padding:9px 10px;border:1px solid #d1d5db;border-radius:8px;font-size:13px;color:#374151;">
                </div>

                <!-- Clear filters -->

            </div>

            <!-- Table card -->
            <div style="background:#fff;border-radius:12px;overflow:hidden;border:1px solid #e5e7eb;">

                <div style="padding:16px 20px;border-bottom:1px solid #e5e7eb;display:flex;align-items:center;justify-content:space-between;">
                    <span style="color:#111827;font-weight:600;font-size:14px;">All Users</span>
                    <div style="display:flex;align-items:center;gap:8px;">
                        <label style="font-size:12px;color:#6b7280;">Rows per page:</label>
                        <select id="pageLimitSelect" onchange="changePageLimit()" style="padding:5px 10px;border:1px solid #d1d5db;border-radius:6px;font-size:13px;color:#374151;background:#fff;cursor:pointer;">
                            <option value="5" selected>5</option>
                            <option value="10">10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                        </select>
                    </div>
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

            <?php require_once __DIR__ . '/../../components/footer/footer.php' ?>
        </main>
    </div>
</div>

<!-- View Modal -->
<div id="viewModal" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,0.5);backdrop-filter:blur(4px);align-items:center;justify-content:center;">
    <div style="background:#fff;border-radius:16px;width:90%;max-width:500px;max-height:85vh;overflow-y:auto;border:1px solid #e5e7eb;box-shadow:0 20px 60px rgba(0,0,0,.15);">
        <div style="background:#7f1d1d;padding:16px 20px;display:flex;align-items:center;justify-content:space-between;border-radius:16px 16px 0 0;">
            <span style="color:#fff;font-weight:700;font-size:15px;">User Details</span>
            <button onclick="closeModal('viewModal')" style="background:none;border:none;cursor:pointer;color:#fff;font-size:20px;line-height:1;">&times;</button>
        </div>
        <div id="viewContent" style="padding:24px;"></div>
    </div>
</div>

<!-- Add / Edit Modal -->
<div id="editModal" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,0.5);backdrop-filter:blur(4px);align-items:flex-start;justify-content:center;overflow-y:auto;padding:24px 0;">
    <div style="background:#fff;border-radius:16px;width:90%;max-width:580px;border:1px solid #e5e7eb;box-shadow:0 20px 60px rgba(0,0,0,.15);margin:auto;">
        <div style="background:#7f1d1d;padding:16px 20px;display:flex;align-items:center;justify-content:space-between;border-radius:16px 16px 0 0;">
            <span id="editModalTitle" style="color:#fff;font-weight:700;font-size:15px;">Edit User</span>
            <button onclick="closeModal('editModal')" style="background:none;border:none;cursor:pointer;color:#fff;font-size:20px;line-height:1;">&times;</button>
        </div>
        <div style="padding:24px;">
            <form id="editForm" onsubmit="submitEdit(event)">
                <input type="hidden" id="editUserId">

                <!-- Personal Info -->
                <p style="font-size:11px;font-weight:700;color:#7f1d1d;text-transform:uppercase;letter-spacing:.05em;margin:0 0 10px;">Personal Information</p>
                <div style="display:grid;grid-template-columns:1fr 1fr 60px;gap:10px;margin-bottom:10px;">
                    <div>
                        <label style="font-size:12px;color:#6b7280;display:block;margin-bottom:4px;">First Name</label>
                        <input id="ef_first" type="text" style="width:100%;padding:8px 10px;border:1px solid #d1d5db;border-radius:6px;font-size:13px;color:#111827;box-sizing:border-box;">
                    </div>
                    <div>
                        <label style="font-size:12px;color:#6b7280;display:block;margin-bottom:4px;">Last Name</label>
                        <input id="ef_last" type="text" style="width:100%;padding:8px 10px;border:1px solid #d1d5db;border-radius:6px;font-size:13px;color:#111827;box-sizing:border-box;">
                    </div>
                    <div>
                        <label style="font-size:12px;color:#6b7280;display:block;margin-bottom:4px;">M.I.</label>
                        <input id="ef_middle" type="text" maxlength="1" style="width:100%;padding:8px 10px;border:1px solid #d1d5db;border-radius:6px;font-size:13px;color:#111827;box-sizing:border-box;">
                    </div>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:10px;">
                    <div>
                        <label style="font-size:12px;color:#6b7280;display:block;margin-bottom:4px;">Extension Name</label>
                        <input id="ef_ext" type="text" placeholder="Jr., Sr., III..." style="width:100%;padding:8px 10px;border:1px solid #d1d5db;border-radius:6px;font-size:13px;color:#111827;box-sizing:border-box;">
                    </div>
                    <div>
                        <label style="font-size:12px;color:#6b7280;display:block;margin-bottom:4px;">Sex</label>
                        <select id="ef_sex" style="width:100%;padding:8px 10px;border:1px solid #d1d5db;border-radius:6px;font-size:13px;color:#111827;background:#fff;box-sizing:border-box;">
                            <option value="">Select</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </div>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:16px;">
                    <div>
                        <label style="font-size:12px;color:#6b7280;display:block;margin-bottom:4px;">Birthdate</label>
                        <input id="ef_birthdate" type="date" style="width:100%;padding:8px 10px;border:1px solid #d1d5db;border-radius:6px;font-size:13px;color:#111827;box-sizing:border-box;">
                    </div>
                    <div>
                        <label style="font-size:12px;color:#6b7280;display:block;margin-bottom:4px;">Age</label>
                        <input id="ef_age" type="number" min="1" max="120" style="width:100%;padding:8px 10px;border:1px solid #d1d5db;border-radius:6px;font-size:13px;color:#111827;box-sizing:border-box;">
                    </div>
                </div>

                <!-- Address -->
                <p style="font-size:11px;font-weight:700;color:#7f1d1d;text-transform:uppercase;letter-spacing:.05em;margin:0 0 10px;">Address</p>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:10px;">
                    <div>
                        <label style="font-size:12px;color:#6b7280;display:block;margin-bottom:4px;">Purok</label>
                        <input id="ef_purok" type="text" style="width:100%;padding:8px 10px;border:1px solid #d1d5db;border-radius:6px;font-size:13px;color:#111827;box-sizing:border-box;">
                    </div>
                    <div>
                        <label style="font-size:12px;color:#6b7280;display:block;margin-bottom:4px;">Barangay</label>
                        <input id="ef_barangay" type="text" style="width:100%;padding:8px 10px;border:1px solid #d1d5db;border-radius:6px;font-size:13px;color:#111827;box-sizing:border-box;">
                    </div>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:10px;">
                    <div>
                        <label style="font-size:12px;color:#6b7280;display:block;margin-bottom:4px;">City</label>
                        <input id="ef_city" type="text" style="width:100%;padding:8px 10px;border:1px solid #d1d5db;border-radius:6px;font-size:13px;color:#111827;box-sizing:border-box;">
                    </div>
                    <div>
                        <label style="font-size:12px;color:#6b7280;display:block;margin-bottom:4px;">Province</label>
                        <input id="ef_province" type="text" style="width:100%;padding:8px 10px;border:1px solid #d1d5db;border-radius:6px;font-size:13px;color:#111827;box-sizing:border-box;">
                    </div>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:16px;">
                    <div>
                        <label style="font-size:12px;color:#6b7280;display:block;margin-bottom:4px;">Country</label>
                        <input id="ef_country" type="text" style="width:100%;padding:8px 10px;border:1px solid #d1d5db;border-radius:6px;font-size:13px;color:#111827;box-sizing:border-box;">
                    </div>
                    <div>
                        <label style="font-size:12px;color:#6b7280;display:block;margin-bottom:4px;">Zip Code</label>
                        <input id="ef_zip" type="text" style="width:100%;padding:8px 10px;border:1px solid #d1d5db;border-radius:6px;font-size:13px;color:#111827;box-sizing:border-box;">
                    </div>
                </div>

                <!-- Account -->
                <p style="font-size:11px;font-weight:700;color:#7f1d1d;text-transform:uppercase;letter-spacing:.05em;margin:0 0 10px;">Account</p>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:10px;">
                    <div>
                        <label style="font-size:12px;color:#6b7280;display:block;margin-bottom:4px;">Email</label>
                        <input id="ef_email" type="email" style="width:100%;padding:8px 10px;border:1px solid #d1d5db;border-radius:6px;font-size:13px;color:#111827;box-sizing:border-box;">
                    </div>
                    <div>
                        <label style="font-size:12px;color:#6b7280;display:block;margin-bottom:4px;">Username</label>
                        <input id="ef_username" type="text" style="width:100%;padding:8px 10px;border:1px solid #d1d5db;border-radius:6px;font-size:13px;color:#111827;box-sizing:border-box;">
                    </div>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:20px;">
                    <div>
                        <label style="font-size:12px;color:#6b7280;display:block;margin-bottom:4px;">Role</label>
                        <select id="ef_role" style="width:100%;padding:8px 10px;border:1px solid #d1d5db;border-radius:6px;font-size:13px;color:#111827;background:#fff;box-sizing:border-box;">
                            <option value="user">Member</option>
                            <option value="admin">Admin</option>
                            <option value="super_admin">Super Admin</option>
                        </select>
                    </div>
                    <div>
                        <label style="font-size:12px;color:#6b7280;display:block;margin-bottom:4px;">Status</label>
                        <select id="ef_status" style="width:100%;padding:8px 10px;border:1px solid #d1d5db;border-radius:6px;font-size:13px;color:#111827;background:#fff;box-sizing:border-box;">
                            <option value="approved">Approved</option>
                            <option value="pending">Pending</option>
                            <option value="rejected">Rejected</option>
                            <option value="blocked">Suspended</option>
                        </select>
                    </div>
                </div>

                <div style="display:flex;gap:10px;">
                    <button type="button" onclick="closeModal('editModal')" style="flex:1;padding:10px;background:#f3f4f6;color:#374151;border:1px solid #e5e7eb;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;">Cancel</button>
                    <button type="submit" style="flex:1;padding:10px;background:#7f1d1d;color:#fff;border:none;border-radius:8px;font-size:13px;font-weight:700;cursor:pointer;">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Confirm Modal -->
<div id="deleteModal" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,0.5);backdrop-filter:blur(4px);align-items:center;justify-content:center;">
    <div style="background:#fff;border-radius:16px;width:90%;max-width:380px;padding:28px 24px;text-align:center;border:1px solid #e5e7eb;box-shadow:0 20px 60px rgba(0,0,0,.15);">
        <div style="width:60px;height:60px;border-radius:50%;background:#fee2e2;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
            <svg width="28" height="28" fill="none" stroke="#dc2626" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
            </svg>
        </div>
        <h3 style="font-size:17px;font-weight:700;color:#111827;margin-bottom:8px;">Delete User?</h3>
        <p id="deleteMsg" style="font-size:13px;color:#6b7280;margin-bottom:24px;"></p>
        <div style="display:flex;gap:12px;">
            <button onclick="closeModal('deleteModal')" style="flex:1;padding:10px;background:#f3f4f6;color:#374151;border:1px solid #e5e7eb;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;">Cancel</button>
            <button id="deleteConfirmBtn" style="flex:1;padding:10px;background:#dc2626;color:#fff;border:none;border-radius:8px;font-size:13px;font-weight:700;cursor:pointer;">Yes, Delete</button>
        </div>
    </div>
</div>

<!-- Block Confirm Modal -->
<div id="blockModal" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,0.5);backdrop-filter:blur(4px);align-items:center;justify-content:center;">
    <div style="background:#fff;border-radius:16px;width:90%;max-width:380px;padding:28px 24px;text-align:center;border:1px solid #e5e7eb;box-shadow:0 20px 60px rgba(0,0,0,.15);">
        <div id="blockIcon" style="width:60px;height:60px;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;"></div>
        <h3 id="blockTitle" style="font-size:17px;font-weight:700;color:#111827;margin-bottom:8px;"></h3>
        <p id="blockMsg" style="font-size:13px;color:#6b7280;margin-bottom:24px;"></p>
        <div style="display:flex;gap:12px;">
            <button onclick="closeModal('blockModal')" style="flex:1;padding:10px;background:#f3f4f6;color:#374151;border:1px solid #e5e7eb;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;">Cancel</button>
            <button id="blockConfirmBtn" style="flex:1;padding:10px;border:none;border-radius:8px;font-size:13px;font-weight:700;cursor:pointer;color:#fff;"></button>
        </div>
    </div>
</div>

<!-- Toast -->
<div id="toast" style="display:none;position:fixed;bottom:24px;right:24px;z-index:9999;padding:12px 20px;border-radius:8px;font-size:13px;font-weight:600;color:#fff;box-shadow:0 4px 20px rgba(0,0,0,0.3);"></div>

<script src="../../../js/dashboard.js?v=<?php echo time(); ?>"></script>
<script>
var currentPage   = 1;
var currentFilters = { search: '', role: '', status: '', date_from: '', date_to: '' };
var currentLimit  = 5; // default rows per page
var pendingDelete = null;
var pendingBlock  = null;
var sessionRole = '<?php echo htmlspecialchars($_SESSION['user_role'] ?? 'user'); ?>';

// Load first page on DOM ready
document.addEventListener('DOMContentLoaded', function() {
    fetchUsers(1);
});

// Collect filter values and re-fetch from page 1
function applyFilters() {
    currentFilters.search    = document.getElementById('filterSearch').value.trim();
    currentFilters.role      = document.getElementById('filterRole').value;
    currentFilters.status    = document.getElementById('filterStatus').value;
    currentFilters.date_from = document.getElementById('filterDateFrom').value;
    currentFilters.date_to   = document.getElementById('filterDateTo').value;
    fetchUsers(1);
}

// Reset all filters and reload
function clearFilters() {
    document.getElementById('filterSearch').value   = '';
    document.getElementById('filterRole').value     = '';
    document.getElementById('filterStatus').value   = '';
    document.getElementById('filterDateFrom').value = '';
    document.getElementById('filterDateTo').value   = '';
    currentFilters = { search: '', role: '', status: '', date_from: '', date_to: '' };
    fetchUsers(1);
}

// Change rows per page
function changePageLimit() {
    currentLimit = parseInt(document.getElementById('pageLimitSelect').value, 10);
    fetchUsers(1); // reset to first page when limit changes
}

// Fetch users from the backend with current filters and page
function fetchUsers(page) {
    currentPage = page;
    var params = '?fetch=1&page=' + page
        + '&limit='     + currentLimit
        + '&search='    + encodeURIComponent(currentFilters.search)
        + '&role='      + encodeURIComponent(currentFilters.role)
        + '&status='    + encodeURIComponent(currentFilters.status)
        + '&date_from=' + encodeURIComponent(currentFilters.date_from)
        + '&date_to='   + encodeURIComponent(currentFilters.date_to);

    fetch('../../db/db_users.php' + params)
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data.status !== 'success') return;
            renderTable(data.users);
            renderPagination(data.page, data.total_pages);
            document.getElementById('pagination-info').textContent =
                'Page ' + data.page + ' of ' + (data.total_pages || 1) +
                ' (' + data.total + ' user' + (data.total !== 1 ? 's' : '') + ')';
        })
        .catch(function() { showToast('Failed to load users.', 'error'); });
}

// Role label helper
function roleLabel(role) {
    if (role === 'super_admin') return '<span style="background:#fef3c7;color:#92400e;padding:2px 8px;border-radius:999px;font-size:11px;font-weight:700;">Super Admin</span>';
    if (role === 'admin')       return '<span style="background:#dbeafe;color:#1e40af;padding:2px 8px;border-radius:999px;font-size:11px;font-weight:700;">Admin</span>';
    return '<span style="background:#f3f4f6;color:#374151;padding:2px 8px;border-radius:999px;font-size:11px;font-weight:700;">Member</span>';
}

// Status badge helper
function statusBadge(status) {
    var map = {
        approved:  'background:#dcfce7;color:#166534;',
        pending:   'background:#fef9c3;color:#854d0e;',
        rejected:  'background:#fee2e2;color:#991b1b;',
        blocked:   'background:#f3f4f6;color:#374151;',
        suspended: 'background:#fef3c7;color:#92400e;'
    };
    // Show "Suspended" label when status is blocked
    var label = status === 'blocked' ? 'Suspended' : status.charAt(0).toUpperCase() + status.slice(1);
    var s = map[status] || 'background:#f3f4f6;color:#374151;';
    return '<span style="' + s + 'padding:2px 8px;border-radius:999px;font-size:11px;font-weight:700;">' + esc(label) + '</span>';
}

// Build table rows
function renderTable(users) {
    var tbody = document.getElementById('user-tbody');
    if (!users || users.length === 0) {
        tbody.innerHTML = '<tr><td colspan="7" style="padding:48px;text-align:center;color:#9ca3af;">No users found.</td></tr>';
        return;
    }
    var rows = '';
    for (var i = 0; i < users.length; i++) {
        var u = users[i];
        var fullName = [u.first_name, u.middle_initial ? u.middle_initial + '.' : '', u.last_name]
            .filter(Boolean).join(' ') || '-';
        var isBlocked   = u.status === 'blocked';
        var blockLabel  = isBlocked ? 'Unblock' : 'Block';
        var blockColor  = isBlocked ? '#059669' : '#d97706';

        rows += '<tr style="border-bottom:1px solid #e5e7eb;" onmouseover="this.style.background=\'#f9fafb\'" onmouseout="this.style.background=\'\'">'
            // ID
            + '<td style="padding:12px 16px;color:#6b7280;font-size:12px;">' + esc(u.id) + '</td>'
            // Identity
            + '<td style="padding:12px 16px;">'
            +   '<div style="font-weight:600;color:#111827;font-size:13px;">' + esc(fullName) + '</div>'
            +   '<div style="color:#9ca3af;font-size:11px;">' + esc(u.sex || '') + (u.age ? ' &bull; Age ' + esc(u.age) : '') + '</div>'
            + '</td>'
            // Contact
            + '<td style="padding:12px 16px;">'
            +   '<div style="color:#374151;font-size:13px;">' + esc(u.email_address) + '</div>'
            +   '<div style="color:#9ca3af;font-size:11px;">' + esc([u.city, u.province].filter(Boolean).join(', ') || '') + '</div>'
            + '</td>'
            // Credentials
            + '<td style="padding:12px 16px;">'
            +   '<div style="color:#111827;font-size:13px;font-weight:500;">' + esc(u.username) + '</div>'
            +   '<div style="color:#9ca3af;font-size:11px;">Joined ' + (u.created_time ? new Date(u.created_time).toLocaleDateString('en-PH', {year:'numeric',month:'short',day:'numeric'}) : '-') + '</div>'
            + '</td>'
            // Role
            + '<td style="padding:12px 16px;">' + roleLabel(u.role) + '</td>'
            // Status
            + '<td style="padding:12px 16px;">' + statusBadge(u.status) + '</td>'
            // Actions
            + '<td style="padding:12px 16px;text-align:center;">'
            +   '<div style="display:inline-flex;gap:6px;flex-wrap:wrap;justify-content:center;">'
            // View
            +     '<button onclick="openViewModal(\'' + esc(u.id) + '\')" title="View" '
            +       'style="background:#1d4ed8;color:#fff;border:none;border-radius:6px;padding:5px 10px;font-size:12px;font-weight:600;cursor:pointer;">View</button>'
            // Edit — only super_admin can edit all information
            + (sessionRole === 'super_admin'
                ? '<button onclick="openEditModal(\'' + esc(u.id) + '\')" title="Edit" '
                +   'style="background:#16a34a;color:#fff;border:none;border-radius:6px;padding:5px 10px;font-size:12px;font-weight:600;cursor:pointer;">Edit</button>'
                : '')
            // Block / Unblock
            +     '<button onclick="openBlockModal(\'' + esc(u.id) + '\',\'' + esc(u.status) + '\',\'' + esc(fullName) + '\')" title="' + blockLabel + '" '
            +       'style="background:' + (isBlocked ? '#059669' : '#d97706') + ';color:#fff;border:none;border-radius:6px;padding:5px 10px;font-size:12px;font-weight:600;cursor:pointer;">' + blockLabel + '</button>'
            // Delete
            +     '<button onclick="openDeleteModal(\'' + esc(u.id) + '\',\'' + esc(fullName) + '\')" title="Delete" '
            +       'style="background:#dc2626;color:#fff;border:none;border-radius:6px;padding:5px 10px;font-size:12px;font-weight:600;cursor:pointer;">Delete</button>'
            +   '</div>'
            + '</td>'
            + '</tr>';
    }
    tbody.innerHTML = rows;
}

// Build pagination controls
function renderPagination(page, totalPages) {
    var list = document.getElementById('pagination-list');
    if (totalPages <= 1) { list.innerHTML = ''; return; }

    var base   = 'display:flex;align-items:center;justify-content:center;width:36px;height:36px;background:#fff;color:#374151;border:1px solid #d1d5db;font-size:13px;font-weight:500;text-decoration:none;';
    var active = 'display:flex;align-items:center;justify-content:center;width:36px;height:36px;background:#fff;color:#7f1d1d;border:1px solid #d1d5db;font-size:13px;font-weight:700;text-decoration:none;';
    var html = '';

    var prevDis = page === 1 ? 'pointer-events:none;opacity:.4;' : '';
    html += '<li><a href="#" onclick="fetchUsers(' + (page-1) + ');return false;" style="' + base + 'border-radius:6px 0 0 6px;' + prevDis + '">'
          + '<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m15 19-7-7 7-7"/></svg></a></li>';

    for (var p = 1; p <= totalPages; p++) {
        html += '<li><a href="#" onclick="fetchUsers(' + p + ');return false;" style="' + (p === page ? active : base) + '"'
              + (p === page ? ' aria-current="page"' : '') + '>' + p + '</a></li>';
    }

    var nextDis = page === totalPages ? 'pointer-events:none;opacity:.4;' : '';
    html += '<li><a href="#" onclick="fetchUsers(' + (page+1) + ');return false;" style="' + base + 'border-radius:0 6px 6px 0;' + nextDis + '">'
          + '<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7"/></svg></a></li>';

    list.innerHTML = html;
}

// ── View Modal ────────────────────────────────────────────────────────────
function openViewModal(userId) {
    fetch('../../db/db_users.php?get=1&id=' + encodeURIComponent(userId))
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data.status !== 'success') { showToast('User not found.', 'error'); return; }
            var u = data.user;
            var fullName = [u.first_name, u.middle_initial ? u.middle_initial + '.' : '', u.last_name, u.ex_name]
                .filter(Boolean).join(' ');
            var rows = [
                ['ID', u.id],
                ['Full Name', fullName || '-'],
                ['Sex', u.sex],
                ['Birthdate', u.birthdate],
                ['Age', u.age],
                ['Email', u.email_address],
                ['Username', u.username],
                ['Address', [u.purok, u.barangay, u.city, u.province, u.country, u.zip_code].filter(Boolean).join(', ')],
                ['Role', u.role],
                ['Status', u.status],
                ['Registered', u.created_time],
                ['Reviewed By', u.reviewed_by || '-'],
                ['Approved By', u.approved_by || '-'],
            ];
            var html = '<table style="width:100%;font-size:13px;border-collapse:collapse;">';
            rows.forEach(function(r) {
                html += '<tr style="border-bottom:1px solid #f3f4f6;">'
                    + '<td style="padding:8px 0;color:#9ca3af;width:120px;vertical-align:top;">' + r[0] + '</td>'
                    + '<td style="padding:8px 0;color:#111827;font-weight:500;">' + esc(String(r[1] ?? '-')) + '</td>'
                    + '</tr>';
            });
            html += '</table>';
            document.getElementById('viewContent').innerHTML = html;
            openModal('viewModal');
        });
}

// ── Add Modal ─────────────────────────────────────────────────────────────
function openAddModal() {
    document.getElementById('editModalTitle').textContent = 'Add New User';
    document.getElementById('editUserId').value = '';
    document.getElementById('editForm').reset();
    openModal('editModal');
}

// ── Edit Modal ────────────────────────────────────────────────────────────
function openEditModal(userId) {
    fetch('../../db/db_users.php?get=1&id=' + encodeURIComponent(userId))
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data.status !== 'success') { showToast('User not found.', 'error'); return; }
            var u = data.user;
            document.getElementById('editModalTitle').textContent = 'Edit User';
            document.getElementById('editUserId').value    = u.id;
            document.getElementById('ef_first').value      = u.first_name       || '';
            document.getElementById('ef_last').value       = u.last_name        || '';
            document.getElementById('ef_middle').value     = u.middle_initial   || '';
            document.getElementById('ef_ext').value        = u.ex_name          || '';
            document.getElementById('ef_sex').value        = u.sex              || '';
            document.getElementById('ef_birthdate').value  = u.birthdate        || '';
            document.getElementById('ef_age').value        = u.age              || '';
            document.getElementById('ef_purok').value      = u.purok            || '';
            document.getElementById('ef_barangay').value   = u.barangay         || '';
            document.getElementById('ef_city').value       = u.city             || '';
            document.getElementById('ef_province').value   = u.province         || '';
            document.getElementById('ef_country').value    = u.country          || '';
            document.getElementById('ef_zip').value        = u.zip_code         || '';
            document.getElementById('ef_email').value      = u.email_address    || '';
            document.getElementById('ef_username').value   = u.username         || '';
            document.getElementById('ef_role').value       = u.role             || 'user';
            document.getElementById('ef_status').value     = u.status           || 'pending';
            openModal('editModal');
        });
}

// Submit edit form — sends all fields to db_users.php
function submitEdit(e) {
    e.preventDefault();
    var form   = new FormData();
    var userId = document.getElementById('editUserId').value;
    form.append('action',         userId ? 'edit' : 'add');
    form.append('user_id',        userId);
    form.append('first_name',     document.getElementById('ef_first').value.trim());
    form.append('last_name',      document.getElementById('ef_last').value.trim());
    form.append('middle_initial', document.getElementById('ef_middle').value.trim());
    form.append('ex_name',        document.getElementById('ef_ext').value.trim());
    form.append('sex',            document.getElementById('ef_sex').value);
    form.append('birthdate',      document.getElementById('ef_birthdate').value);
    form.append('age',            document.getElementById('ef_age').value);
    form.append('purok',          document.getElementById('ef_purok').value.trim());
    form.append('barangay',       document.getElementById('ef_barangay').value.trim());
    form.append('city',           document.getElementById('ef_city').value.trim());
    form.append('province',       document.getElementById('ef_province').value.trim());
    form.append('country',        document.getElementById('ef_country').value.trim());
    form.append('zip_code',       document.getElementById('ef_zip').value.trim());
    form.append('email_address',  document.getElementById('ef_email').value.trim());
    form.append('username',       document.getElementById('ef_username').value.trim());
    form.append('role',           document.getElementById('ef_role').value);
    form.append('status',         document.getElementById('ef_status').value);

    fetch('../../db/db_users.php', { method: 'POST', body: form })
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data.status === 'success') {
                closeModal('editModal');
                showToast(data.message, 'success');
                fetchUsers(currentPage);
            } else {
                showToast(data.message || 'Failed.', 'error');
            }
        });
}

// ── Delete Modal ──────────────────────────────────────────────────────────
function openDeleteModal(userId, name) {
    pendingDelete = userId;
    document.getElementById('deleteMsg').textContent = 'This will permanently delete "' + name + '". This cannot be undone.';
    document.getElementById('deleteConfirmBtn').onclick = executeDelete;
    openModal('deleteModal');
}

function executeDelete() {
    if (!pendingDelete) return;
    var form = new FormData();
    form.append('action',  'delete');
    form.append('user_id', pendingDelete);
    pendingDelete = null;
    closeModal('deleteModal');
    fetch('../../db/db_users.php', { method: 'POST', body: form })
        .then(function(r) { return r.json(); })
        .then(function(data) {
            showToast(data.message || 'Done.', data.status === 'success' ? 'success' : 'error');
            if (data.status === 'success') fetchUsers(currentPage);
        });
}

// ── Block / Unblock Modal ────────────────────────────────────────────────
function openBlockModal(userId, currentStatus, name) {
    var isBlocked  = currentStatus === 'blocked';
    var action     = isBlocked ? 'unblock' : 'block';
    pendingBlock   = { user_id: userId, action: action };

    var icon  = document.getElementById('blockIcon');
    var title = document.getElementById('blockTitle');
    var msg   = document.getElementById('blockMsg');
    var btn   = document.getElementById('blockConfirmBtn');

    icon.style.background = isBlocked ? '#dcfce7' : '#fef3c7';
    icon.innerHTML = isBlocked
        ? '<svg width="28" height="28" fill="none" stroke="#16a34a" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'
        : '<svg width="28" height="28" fill="none" stroke="#d97706" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>';

    title.textContent = isBlocked ? 'Unblock User?' : 'Block User?';
    msg.textContent   = 'Are you sure you want to ' + action + ' "' + name + '"?';
    btn.style.background = isBlocked ? '#059669' : '#d97706';
    btn.textContent      = isBlocked ? 'Yes, Unblock' : 'Yes, Block';
    btn.onclick          = executeBlock;
    openModal('blockModal');
}

function executeBlock() {
    if (!pendingBlock) return;
    var form = new FormData();
    form.append('action',  pendingBlock.action);
    form.append('user_id', pendingBlock.user_id);
    pendingBlock = null;
    closeModal('blockModal');
    fetch('../../db/db_users.php', { method: 'POST', body: form })
        .then(function(r) { return r.json(); })
        .then(function(data) {
            showToast(data.message || 'Done.', data.status === 'success' ? 'success' : 'error');
            if (data.status === 'success') fetchUsers(currentPage);
        });
}

// ── Modal helpers ─────────────────────────────────────────────────────────
function openModal(id) {
    document.getElementById(id).style.display = 'flex';
}
function closeModal(id) {
    document.getElementById(id).style.display = 'none';
}

// ── Toast ─────────────────────────────────────────────────────────────────
function showToast(msg, type) {
    var toast  = document.getElementById('toast');
    var colors = { success: '#059669', error: '#dc2626' };
    toast.style.background = colors[type] || '#374151';
    toast.textContent      = msg;
    toast.style.display    = 'block';
    setTimeout(function() { toast.style.display = 'none'; }, 3000);
}

// ── XSS escape ────────────────────────────────────────────────────────────
function esc(str) {
    return String(str == null ? '' : str)
        .replace(/&/g,  '&amp;')
        .replace(/</g,  '&lt;')
        .replace(/>/g,  '&gt;')
        .replace(/"/g,  '&quot;')
        .replace(/'/g,  '&#39;');53
}
</script>
</body>
</html>
