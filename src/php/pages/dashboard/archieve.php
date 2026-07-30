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
        <!-- Top Bar -->
        <header id="topbar">
            <button onclick="toggleSidebar()" style="background:none;border:none;cursor:pointer;padding:4px;margin-right:12px;">
                <svg width="22" height="22" fill="none" stroke="#fff" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
            <span style="color:#fff;font-weight:600;font-size:15px;">Prem Fitness Gym</span>
        </header>
        <div id="page-body">

            <!-- Path Sidebar -->
            <aside id="sidebar">
                <?php require_once __DIR__ . '/../../components/navbar/nav_dash.php' ?>
            </aside>

            <!-- Main Content -->
            <main id="main-content">
                <h2 style="font-size:24px;font-weight:700;margin-bottom:6px;">Archive</h2>
                <p style="color:#9ca3af;margin-bottom:24px;">View and restore recently deleted items.</p>

                <!-- Tabs -->
                <div style="display:flex;gap:8px;margin-bottom:20px;border-bottom:2px solid #e5e7eb;">
                    <button id="tab-users" onclick="switchTab('users')" style="padding:10px 20px;font-size:13px;font-weight:600;border:none;background:none;cursor:pointer;color:#7f1d1d;border-bottom:2px solid #7f1d1d;margin-bottom:-2px;">Deleted Users</button>
                    <button id="tab-classes" onclick="switchTab('classes')" style="padding:10px 20px;font-size:13px;font-weight:600;border:none;background:none;cursor:pointer;color:#6b7280;border-bottom:2px solid transparent;margin-bottom:-2px;">Archived Classes</button>
                    <button id="tab-payments" onclick="switchTab('payments')" style="padding:10px 20px;font-size:13px;font-weight:600;border:none;background:none;cursor:pointer;color:#6b7280;border-bottom:2px solid transparent;margin-bottom:-2px;">Archived Payments</button>
                </div>
                <!-- Users Section -->
                <div id="section-users" style="background:#fff;border-radius:12px;overflow:hidden;border:1px solid #e5e7eb;">

                    <div style="padding:16px 20px;border-bottom:1px solid #e5e7eb;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;">
                        <span style="color:#111827;font-weight:600;font-size:14px;">Deleted Users</span>
                        <div style="display:flex;align-items:center;gap:8px;">
                            <span style="font-size:12px;color:#6b7280;">Rows per page: 5</span>
                        </div>
                    </div>

                    <div style="overflow-x:auto;">
                        <table style="width:100%;border-collapse:collapse;font-size:13px;">
                            <thead>
                                <tr style="background:#f9fafb;color:#6b7280;text-transform:uppercase;font-size:11px;letter-spacing:.05em;">
                                    <th style="padding:12px 16px;text-align:left;">ID</th>
                                    <th style="padding:12px 16px;text-align:left;">Name</th>
                                    <th style="padding:12px 16px;text-align:left;">Email</th>
                                    <th style="padding:12px 16px;text-align:left;">Username</th>
                                    <th style="padding:12px 16px;text-align:left;">Role</th>
                                    <th style="padding:12px 16px;text-align:left;">Deleted Date</th>
                                    <th style="padding:12px 16px;text-align:center;">Actions</th>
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
                    <div id="pagination" style="display:flex;align-items:center;justify-content:space-between;margin-top:16px;flex-wrap:wrap;gap:8px;">
                        <span id="page-info" style="font-size:13px;color:#6b7280;"></span>
                        <div id="page-btns" style="display:flex;gap:6px;"></div>
                    </div>
                </div>

                <!-- Classes Section -->
                <div id="section-classes" style="display:none;background:#fff;border-radius:12px;overflow:hidden;border:1px solid #e5e7eb;">
                    <div style="padding:16px 20px;border-bottom:1px solid #e5e7eb;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;">
                        <span style="color:#111827;font-weight:600;font-size:14px;">Archived Gym Classes</span>
                        <span style="font-size:12px;color:#6b7280;white-space:nowrap;">Rows per page: 5</span>
                    </div>
                    <div style="overflow-x:auto;">
                        <table style="width:100%;border-collapse:collapse;font-size:13px;">
                            <thead>
                                <tr style="background:#f9fafb;color:#6b7280;text-transform:uppercase;font-size:11px;letter-spacing:.05em;">
                                    <th style="padding:12px 16px;text-align:left;">Class Name</th>
                                    <th style="padding:12px 16px;text-align:left;">Coach</th>
                                    <th style="padding:12px 16px;text-align:left;">Day</th>
                                    <th style="padding:12px 16px;text-align:left;">Time</th>
                                    <th style="padding:12px 16px;text-align:left;">Max Slots</th>
                                    <th style="padding:12px 16px;text-align:left;">Deleted On</th>
                                    <th style="padding:12px 16px;text-align:center;">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="classes-tbody">
                                <tr><td colspan="7" style="padding:40px;text-align:center;color:#6b7280;">Loading...</td></tr>
                            </tbody>
                        </table>
                    </div>
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-top:16px;flex-wrap:wrap;gap:8px;padding:14px 20px;">
                        <span id="classes-page-info" style="font-size:13px;color:#6b7280;"></span>
                        <div id="classes-page-btns" style="display:flex;gap:6px;"></div>
                    </div>
                </div>

                <!-- Payments Section -->
                <div id="section-payments" style="display:none;background:#fff;border-radius:12px;overflow:hidden;border:1px solid #e5e7eb;">
                    <div style="padding:16px 20px;border-bottom:1px solid #e5e7eb;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;">
                        <span style="color:#111827;font-weight:600;font-size:14px;">Archived Payments</span>
                        <span style="font-size:12px;color:#6b7280;white-space:nowrap;">Rows per page: 5</span>
                    </div>
                    <div style="overflow-x:auto;">
                        <table style="width:100%;border-collapse:collapse;font-size:13px;">
                            <thead>
                                <tr style="background:#f9fafb;color:#6b7280;text-transform:uppercase;font-size:11px;letter-spacing:.05em;">
                                    <th style="padding:12px 16px;text-align:left;">Member</th>
                                    <th style="padding:12px 16px;text-align:left;">Plan</th>
                                    <th style="padding:12px 16px;text-align:left;">Amount</th>
                                    <th style="padding:12px 16px;text-align:left;">Due Date</th>
                                    <th style="padding:12px 16px;text-align:left;">Paid On</th>
                                    <th style="padding:12px 16px;text-align:center;">Status</th>
                                    <th style="padding:12px 16px;text-align:left;">Deleted On</th>
                                    <th style="padding:12px 16px;text-align:center;">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="payments-tbody">
                                <tr><td colspan="8" style="padding:40px;text-align:center;color:#6b7280;">Loading...</td></tr>
                            </tbody>
                        </table>
                    </div>
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-top:16px;flex-wrap:wrap;gap:8px;padding:14px 20px;">
                        <span id="payments-page-info" style="font-size:13px;color:#6b7280;"></span>
                        <div id="payments-page-btns" style="display:flex;gap:6px;"></div>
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
        var pageLimit = 5;
        var allDeletedUsers = [];
        var allArchivedClasses = [];
        var allArchivedPayments = [];
        var pendingRestoreId = null;

        // Fetch deleted users from database
        function fetchDeletedUsers() {
            var form = new FormData();
            form.append('action', 'getDeleted');
            form.append('page', currentPage);
            form.append('limit', pageLimit);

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
            renderDeletedUsers(allDeletedUsers);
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
                    + '<button onclick="openRestoreModal(\'' + escAttr(u.id) + '\',\'' + escAttr(u.first_name + ' ' + u.last_name) + '\')" style="background:#059669;color:#fff;border:none;border-radius:6px;padding:5px 10px;font-size:12px;font-weight:600;cursor:pointer;">Restore</button>'
                    + '</td>'
                    + '</tr>';
            });
            tbody.innerHTML = html;
        }

        // Update pagination
        function updatePagination(total) {
            var totalPages = Math.ceil(total / pageLimit) || 1;
            var start = (currentPage - 1) * pageLimit + 1;
            var end   = Math.min(currentPage * pageLimit, total);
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
            var toast = document.createElement('div');
            toast.style.position = 'fixed';
            toast.style.bottom = '20px';
            toast.style.right = '20px';
            toast.style.background = type === 'success' ? '#10b981' : '#ef4444';
            toast.style.color = '#fff';
            toast.style.padding = '12px 20px';
            toast.style.borderRadius = '8px';
            toast.style.fontSize = '13px';
            toast.style.zIndex = '9999';
            toast.textContent = message;
            document.body.appendChild(toast);
            setTimeout(function() { document.body.removeChild(toast); }, 3000);
        }

        // Initialize on page load
        window.addEventListener('DOMContentLoaded', function() {
            fetchDeletedUsers();
        });

        /* -------- TABS -------- */
        function switchTab(tab) {
            var isUsers = tab === 'users';
            var isClasses = tab === 'classes';
            var isPayments = tab === 'payments';

            document.getElementById('section-users').style.display   = isUsers ? 'block' : 'none';
            document.getElementById('section-classes').style.display = isClasses ? 'block' : 'none';
            document.getElementById('section-payments').style.display = isPayments ? 'block' : 'none';

            document.getElementById('tab-users').style.color         = isUsers ? '#7f1d1d' : '#6b7280';
            document.getElementById('tab-users').style.borderBottomColor   = isUsers ? '#7f1d1d' : 'transparent';

            document.getElementById('tab-classes').style.color       = isClasses ? '#7f1d1d' : '#6b7280';
            document.getElementById('tab-classes').style.borderBottomColor = isClasses ? '#7f1d1d' : 'transparent';

            document.getElementById('tab-payments').style.color       = isPayments ? '#7f1d1d' : '#6b7280';
            document.getElementById('tab-payments').style.borderBottomColor = isPayments ? '#7f1d1d' : 'transparent';

            if (isClasses) fetchDeletedClasses();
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
                });
        }

        function applyPaymentSearch() {
            var total = allArchivedPayments.length;
            var tbody = document.getElementById('payments-tbody');
            if (!total) {
                tbody.innerHTML = '<tr><td colspan="8" style="padding:40px;text-align:center;color:#6b7280;">No archived payments.</td></tr>';
                updatePaymentPagination(0);
                return;
            }
            var pages = Math.ceil(total / pageLimit) || 1;
            if (paymentsCurrentPage > pages) paymentsCurrentPage = pages;
            var start = (paymentsCurrentPage - 1) * pageLimit;
            var filtered = allArchivedPayments.slice(start, start + pageLimit);
            var colors = {
                paid:    { bg:'#dcfce7', text:'#15803d' },
                unpaid:  { bg:'#fef9c3', text:'#a16207' },
                overdue: { bg:'#fef2f2', text:'#dc2626' }
            };
            var html = '';
            filtered.forEach(function(p){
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
                        '<button onclick="openPaymentModal(' + p.id + ',\'' + escAttr(name + ' - ' + p.plan_name) + '\')" style="background:#059669;color:#fff;border:none;border-radius:6px;padding:5px 10px;font-size:12px;font-weight:600;cursor:pointer;">Restore</button>' +
                    '</td></tr>';
            });
            tbody.innerHTML = html;
            updatePaymentPagination(total);
        }

        function updatePaymentPagination(total) {
            var totalPages = Math.ceil(total / pageLimit) || 1;
            var start = (paymentsCurrentPage - 1) * pageLimit + 1;
            var end = Math.min(paymentsCurrentPage * pageLimit, total);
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
                });
        }

        function applyClassSearch() {
            var total = allArchivedClasses.length;
            var tbody = document.getElementById('classes-tbody');
            if (!total) {
                tbody.innerHTML = '<tr><td colspan="7" style="padding:40px;text-align:center;color:#6b7280;">No archived classes.</td></tr>';
                updateClassPagination(0);
                return;
            }
            var pages = Math.ceil(total / pageLimit) || 1;
            if (classesCurrentPage > pages) classesCurrentPage = pages;
            var start = (classesCurrentPage - 1) * pageLimit;
            var filtered = allArchivedClasses.slice(start, start + pageLimit);
            var html = '';
            filtered.forEach(function(c){
                var del = c.deleted_at ? new Date(c.deleted_at).toLocaleDateString('en-US',{month:'short',day:'numeric',year:'numeric'}) : '-';
                var start = fmtT(c.schedule_time), end = fmtT(c.schedule_end_time);
                html += '<tr style="border-bottom:1px solid #e5e7eb;">' +
                    '<td style="padding:12px 16px;font-weight:600;color:#111827;">' + escHtml(c.class_name) + '</td>' +
                    '<td style="padding:12px 16px;">' + escHtml(c.coach_name) + '</td>' +
                    '<td style="padding:12px 16px;">' + escHtml(c.schedule_day) + '</td>' +
                    '<td style="padding:12px 16px;white-space:nowrap;">' + start + ' – ' + end + '</td>' +
                    '<td style="padding:12px 16px;">' + c.max_slots + '</td>' +
                    '<td style="padding:12px 16px;font-size:12px;color:#6b7280;">' + del + '</td>' +
                    '<td style="padding:12px 16px;text-align:center;">' +
                        '<button onclick="openClassModal(' + c.id + ',\'' + escAttr(c.class_name) + '\')" style="background:#059669;color:#fff;border:none;border-radius:6px;padding:5px 10px;font-size:12px;font-weight:600;cursor:pointer;">Restore</button>' +
                    '</td></tr>';
            });
            tbody.innerHTML = html;
            updateClassPagination(total);
        }

        function updateClassPagination(total) {
            var totalPages = Math.ceil(total / pageLimit) || 1;
            var start = (classesCurrentPage - 1) * pageLimit + 1;
            var end = Math.min(classesCurrentPage * pageLimit, total);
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
    </script>

</body>

</html>