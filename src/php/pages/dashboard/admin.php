<?php
session_start();
require_once __DIR__ . '/../../db/roles.php';
requireMinRole('super_admin'); // super_admin only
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
    <title>Admin Privileges</title>
</head>
<body>
<div id="layout">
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
            <h2 style="font-size:24px;font-weight:700;margin-bottom:4px;">Admin Privileges</h2>
            <p style="color:#9ca3af;margin-bottom:24px;">Manage what each administrator can access and control.</p>

            <!-- Toolbar -->
            <div style="display:flex;flex-wrap:nowrap;align-items:center;gap:10px;margin-bottom:16px;">
                <!-- Search -->
                <div style="position:relative;flex:1;min-width:0;">
                    <svg style="position:absolute;left:10px;top:50%;transform:translateY(-50%);width:14px;height:14px;color:#9ca3af;pointer-events:none;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/>
                    </svg>
                    <input id="admin-search" type="text" placeholder="Search admin..." oninput="filterAdmins()"
                        style="width:100%;padding:9px 10px 9px 32px;border:1px solid #000;border-radius:8px;font-size:13px;outline:none;">
                </div>
                <!-- Access filter -->
                <div style="position:relative;flex-shrink:0;">
                    <svg style="position:absolute;left:10px;top:50%;transform:translateY(-50%);width:14px;height:14px;color:#9ca3af;pointer-events:none;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z"/>
                    </svg>
                    <select id="admin-filter" onchange="filterAdmins()"
                        style="padding:9px 32px 9px 32px;border:1px solid #000;border-radius:8px;font-size:13px;outline:none;background:#fff;cursor:pointer;appearance:none;white-space:nowrap;">
                        <option value="all">All Admins</option>
                        <option value="full">Full Access</option>
                        <option value="partial">Partial Access</option>
                        <option value="none">No Access</option>
                    </select>
                    <svg style="position:absolute;right:10px;top:50%;transform:translateY(-50%);width:12px;height:12px;color:#9ca3af;pointer-events:none;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                    </svg>
                </div>
            </div>

            <!-- Table Card -->
            <div style="background:#fff;border-radius:12px;overflow:hidden;border:1px solid #e5e7eb;">
                <div style="padding:16px 20px;border-bottom:1px solid #e5e7eb;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;">
                    <span style="color:#111827;font-weight:600;font-size:14px;">Privilege Matrix</span>
                    <span style="font-size:12px;color:#6b7280;">Rows per page: 5</span>
                </div>
                <div style="overflow-x:auto;">
                    <table style="width:100%;border-collapse:collapse;font-size:13px;">
                        <thead>
                            <tr style="background:#f9fafb;">
                                <th style="padding:12px 16px;text-align:left;color:#6b7280;font-size:11px;text-transform:uppercase;letter-spacing:.05em;white-space:nowrap;min-width:200px;">Administrator</th>
                                <th style="padding:12px 16px;text-align:center;color:#6b7280;font-size:11px;text-transform:uppercase;letter-spacing:.05em;white-space:nowrap;">User Mgmt</th>
                                <th style="padding:12px 16px;text-align:center;color:#6b7280;font-size:11px;text-transform:uppercase;letter-spacing:.05em;white-space:nowrap;">Activity Logs</th>
                                <th style="padding:12px 16px;text-align:center;color:#6b7280;font-size:11px;text-transform:uppercase;letter-spacing:.05em;white-space:nowrap;">Approvals</th>
                                <th style="padding:12px 16px;text-align:center;color:#6b7280;font-size:11px;text-transform:uppercase;letter-spacing:.05em;white-space:nowrap;">Access Req.</th>
                                <th style="padding:12px 16px;text-align:center;color:#6b7280;font-size:11px;text-transform:uppercase;letter-spacing:.05em;white-space:nowrap;">Promotions</th>
                                <th style="padding:12px 16px;text-align:center;color:#6b7280;font-size:11px;text-transform:uppercase;letter-spacing:.05em;white-space:nowrap;">Deletions</th>
                                <th style="padding:12px 16px;text-align:center;color:#6b7280;font-size:11px;text-transform:uppercase;letter-spacing:.05em;white-space:nowrap;">Database</th>
                                <th style="padding:12px 16px;text-align:center;color:#6b7280;font-size:11px;text-transform:uppercase;letter-spacing:.05em;white-space:nowrap;">Trash</th>
                                <th style="padding:12px 16px;text-align:center;color:#6b7280;font-size:11px;text-transform:uppercase;letter-spacing:.05em;white-space:nowrap;">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="priv-tbody">
                            <tr><td colspan="11" style="padding:40px;text-align:center;color:#6b7280;">Loading...</td></tr>
                        </tbody>
                    </table>
                </div>
                <!-- Pagination footer -->
                <div style="padding:14px 20px;border-top:1px solid #e5e7eb;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;">
                    <span id="page-info" style="font-size:12px;color:#6b7280;"></span>
                    <nav aria-label="Admin pagination">
                        <ul id="pagination-list" style="display:flex;align-items:center;list-style:none;margin:0;padding:0;gap:0;border:1px solid #e5e7eb;border-radius:8px;overflow:hidden;"></ul>
                    </nav>
                </div>
            </div>

            <?php require_once __DIR__ . '/../../components/footer/footer.php' ?>
        </main>
    </div>
</div>

<!-- Toast -->
<div id="toast" style="display:none;position:fixed;top:24px;right:24px;z-index:9999;padding:12px 20px;border-radius:8px;font-size:13px;font-weight:600;color:#fff;box-shadow:0 4px 20px rgba(0,0,0,0.3);"></div>

<script src="../../../js/dashboard.js?v=<?php echo time(); ?>"></script>
<script>
var PRIVILEGES = [
    { key:'can_manage_users'            },
    { key:'can_view_activity_logs'      },
    { key:'can_approve_accounts'        },
    { key:'can_manage_access_requests'  },
    { key:'can_manage_promotions'       },
    { key:'can_manage_deletions'        },
    { key:'can_manage_database'         },
    { key:'can_manage_trash'            }
];

var adminsData   = [];
var filteredData = [];
var currentPage  = 1;
var ROWS_PER_PAGE = 5;

document.addEventListener('DOMContentLoaded', function(){ loadAdmins(); });

function loadAdmins() {
    fetch('../../db/db_admin_privileges.php?fetch=1')
        .then(function(r){ return r.json(); })
        .then(function(data){
            if (data.status !== 'success'){ showToast('Failed to load.', 'error'); return; }
            adminsData   = data.admins;
            filteredData = adminsData.slice();
            filterAdmins();
        })
        .catch(function(){ showToast('Failed to load.', 'error'); });
}

function filterAdmins() {
    var q      = document.getElementById('admin-search').value.toLowerCase();
    var access = document.getElementById('admin-filter').value;

    filteredData = adminsData.filter(function(a) {
        var name = ((a.first_name||'') + ' ' + (a.last_name||'')).trim().toLowerCase();
        var user = (a.username||'').toLowerCase();
        if (q && !name.includes(q) && !user.includes(q)) return false;

        if (access !== 'all') {
            var privs  = a.privileges || {};
            var total  = PRIVILEGES.length;
            var active = PRIVILEGES.filter(function(p){ return privs[p.key] == 1; }).length;
            if (access === 'full'    && active !== total) return false;
            if (access === 'none'    && active !== 0)     return false;
            if (access === 'partial' && (active === 0 || active === total)) return false;
        }
        return true;
    });

    currentPage = 1;
    renderPage();
}

function renderPage() {
    var totalPages = Math.max(1, Math.ceil(filteredData.length / ROWS_PER_PAGE));
    if (currentPage > totalPages) currentPage = totalPages;

    var start = (currentPage - 1) * ROWS_PER_PAGE;
    var slice = filteredData.slice(start, start + ROWS_PER_PAGE);

    renderTable(slice);
    renderPagination(totalPages);

    var infoEl = document.getElementById('page-info');
    if (infoEl) {
        infoEl.textContent = filteredData.length === 0
            ? 'No results'
            : 'Page ' + currentPage + ' of ' + totalPages;
    }
}

function renderTable(admins) {
    var tbody = document.getElementById('priv-tbody');

    if (!admins || admins.length === 0) {
        var msg = adminsData.length > 0
            ? 'No admins match your search or filter.'
            : 'No admin accounts found.';
        tbody.innerHTML = '<tr><td colspan="10" style="padding:48px;text-align:center;color:#9ca3af;">' + msg + '</td></tr>';
        renderPagination(1);
        var infoEl = document.getElementById('page-info');
        if (infoEl) infoEl.textContent = 'Page 1 of 1';
        return;
    }

    var html = '';
    for (var i = 0; i < admins.length; i++) {
        var a        = admins[i];
        var privs    = a.privileges || {};
        var fullName = ((a.first_name||'') + ' ' + (a.last_name||'')).trim() || 'Unknown';
        var alt      = i % 2 === 0 ? '#fff' : '#f9fafb';

        html += '<tr style="border-bottom:1px solid #e5e7eb;background:' + alt + ';">';

        // Administrator cell
        html += '<td style="padding:12px 16px;">'
              +   '<div style="font-weight:600;color:#111827;font-size:13px;">' + esc(fullName) + '</div>'
              +   '<div style="font-size:11px;color:#9ca3af;">@' + esc(a.username||'') + '</div>'
              + '</td>';

        // Toggle cells — one per privilege
        for (var j = 0; j < PRIVILEGES.length; j++) {
            var priv     = PRIVILEGES[j];
            var on       = privs[priv.key] == 1;
            var sliderBg = on ? '#059669' : '#d1d5db';
            var knobLeft = on ? '22px' : '2px';

            html += '<td style="padding:12px 16px;text-align:center;">'
                  +   '<label style="position:relative;width:42px;height:22px;cursor:pointer;display:inline-block;">'
                  +     '<input type="checkbox" data-admin="' + esc(a.id) + '" data-priv="' + priv.key + '" onchange="togglePrivilege(this)"'
                  +     (on ? ' checked' : '') + ' style="opacity:0;position:absolute;width:0;height:0;">'
                  +     '<span id="slider-' + esc(a.id) + '-' + priv.key + '" style="position:absolute;inset:0;border-radius:22px;background:' + sliderBg + ';transition:.25s;">'
                  +       '<span style="position:absolute;top:2px;left:' + knobLeft + ';width:18px;height:18px;background:#fff;border-radius:50%;transition:.25s;box-shadow:0 1px 3px rgba(0,0,0,.2);"></span>'
                  +     '</span>'
                  +   '</label>'
                  + '</td>';
        }

        // Actions cell
        html += '<td style="padding:12px 16px;text-align:center;">'
              +   '<div style="display:flex;align-items:center;justify-content:center;gap:6px;">'
              +     '<button onclick="setAll(\'' + esc(a.id) + '\',1)" style="font-size:11px;padding:4px 10px;border-radius:6px;border:1px solid #bbf7d0;color:#059669;background:#fff;cursor:pointer;font-weight:600;white-space:nowrap;">All</button>'
              +     '<button onclick="setAll(\'' + esc(a.id) + '\',0)" style="font-size:11px;padding:4px 10px;border-radius:6px;border:1px solid #fecaca;color:#dc2626;background:#fff;cursor:pointer;font-weight:600;white-space:nowrap;">None</button>'
              +   '</div>'
              + '</td>';

        html += '</tr>';
    }
    tbody.innerHTML = html;
}

function renderPagination(totalPages) {
    var ul = document.getElementById('pagination-list');
    if (!ul) return;

    var base     = 'display:flex;align-items:center;justify-content:center;min-width:36px;height:34px;padding:0 10px;font-size:13px;cursor:pointer;background:#fff;border:none;border-right:1px solid #e5e7eb;color:#374151;';
    var active   = base + 'color:#7f1d1d;font-weight:700;';
    var disabled = base + 'color:#d1d5db;cursor:default;';
    var last     = base.replace('border-right:1px solid #e5e7eb;', '');
    var lastDis  = disabled.replace('border-right:1px solid #e5e7eb;', '');

    var pages = buildPageRange(currentPage, totalPages);
    var html  = '';

    html += '<li><button onclick="goToPage(' + (currentPage - 1) + ')" '
          + (currentPage === 1 ? 'disabled style="' + disabled + '"' : 'style="' + base + '"') + '>'
          + '<svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>'
          + '</button></li>';

    for (var i = 0; i < pages.length; i++) {
        var pg = pages[i];
        if (pg === '...') {
            html += '<li><span style="' + base + 'cursor:default;">…</span></li>';
        } else {
            html += '<li><button onclick="goToPage(' + pg + ')" style="' + (pg === currentPage ? active : base) + '">' + pg + '</button></li>';
        }
    }

    html += '<li><button onclick="goToPage(' + (currentPage + 1) + ')" '
          + (currentPage === totalPages ? 'disabled style="' + lastDis + '"' : 'style="' + last + '"') + '>'
          + '<svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>'
          + '</button></li>';

    ul.innerHTML = html;
}

function buildPageRange(current, total) {
    if (total <= 7) {
        var arr = [];
        for (var i = 1; i <= total; i++) arr.push(i);
        return arr;
    }
    var set = [1, 2, current - 1, current, current + 1, total - 1, total]
        .filter(function(p){ return p >= 1 && p <= total; })
        .filter(function(v, i, a){ return a.indexOf(v) === i; })
        .sort(function(a, b){ return a - b; });

    var result = [];
    for (var j = 0; j < set.length; j++) {
        if (j > 0 && set[j] - set[j-1] > 1) result.push('...');
        result.push(set[j]);
    }
    return result;
}

function goToPage(p) {
    var totalPages = Math.max(1, Math.ceil(filteredData.length / ROWS_PER_PAGE));
    if (p < 1 || p > totalPages) return;
    currentPage = p;
    renderPage();
}

function togglePrivilege(cb) {
    var adminId = cb.dataset.admin;
    var priv    = cb.dataset.priv;
    var enabled = cb.checked ? 1 : 0;
    updateSlider(adminId, priv, enabled);

    var form = new FormData();
    form.append('admin_id',  adminId);
    form.append('privilege', priv);
    form.append('enabled',   enabled);

    fetch('../../db/db_admin_privileges.php', { method:'POST', body:form })
        .then(function(r){ return r.json(); })
        .then(function(data){
            if (data.status === 'success') {
                showToast('Privilege saved.', 'success');
            } else {
                cb.checked = !cb.checked;
                updateSlider(adminId, priv, cb.checked ? 1 : 0);
                showToast(data.message || 'Failed.', 'error');
            }
        })
        .catch(function(){
            cb.checked = !cb.checked;
            updateSlider(adminId, priv, cb.checked ? 1 : 0);
            showToast('Network error.', 'error');
        });
}

function setAll(adminId, enabled) {
    document.querySelectorAll('input[data-admin="' + adminId + '"]').forEach(function(cb){
        cb.checked = !!enabled;
        updateSlider(adminId, cb.dataset.priv, enabled);
    });

    var form = new FormData();
    form.append('admin_id', adminId);
    form.append('bulk',     1);
    form.append('enabled',  enabled);

    fetch('../../db/db_admin_privileges.php', { method:'POST', body:form })
        .then(function(r){ return r.json(); })
        .then(function(data){
            if (data.status === 'success') { showToast('Privileges updated.', 'success'); }
            else { showToast(data.message || 'Failed.', 'error'); loadAdmins(); }
        })
        .catch(function(){ showToast('Network error.', 'error'); loadAdmins(); });
}

function updateSlider(adminId, priv, enabled) {
    var slider = document.getElementById('slider-' + adminId + '-' + priv);
    if (!slider) return;
    slider.style.background = enabled ? '#059669' : '#d1d5db';
    var knob = slider.querySelector('span');
    if (knob) knob.style.left = enabled ? '22px' : '2px';
}

function showToast(msg, type) {
    var toast = document.getElementById('toast');
    toast.style.background = type === 'error' ? '#dc2626' : '#059669';
    toast.textContent = msg;
    toast.style.display = 'block';
    setTimeout(function(){ toast.style.display = 'none'; }, 3000);
}

function esc(str) {
    return String(str == null ? '' : str)
        .replace(/&/g,'&amp;').replace(/</g,'&lt;')
        .replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#39;');
}
</script>
</body>
</html>
