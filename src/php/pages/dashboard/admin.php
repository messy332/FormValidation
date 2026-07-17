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

            <!-- Search + Filter -->
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:24px;flex-wrap:nowrap;">
                <!-- Search box -->
                <div style="position:relative;flex:1;min-width:0;">
                    <svg style="position:absolute;left:10px;top:50%;transform:translateY(-50%);width:14px;height:14px;color:#9ca3af;pointer-events:none;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/>
                    </svg>
                    <input id="admin-search" type="text" placeholder="Search admin..." oninput="filterAdmins()"
                        style="padding:9px 10px 9px 32px;border:1px solid #000;border-radius:8px;font-size:13px;outline:none;width:100%;">
                </div>
                <!-- Access filter -->
                <div style="position:relative;flex-shrink:0;">
                    <svg style="position:absolute;left:10px;top:50%;transform:translateY(-50%);width:14px;height:14px;color:#9ca3af;pointer-events:none;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z"/>
                    </svg>
                    <select id="admin-filter" onchange="filterAdmins()"
                        style="padding:9px 32px 9px 32px;border:1px solid #d1d5db;border-radius:8px;font-size:13px;outline:none;background:#fff;cursor:pointer;appearance:none;white-space:nowrap;">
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

            <!-- Privileges Table Card -->
            <div style="background:#fff;border-radius:12px;overflow:hidden;border:1px solid #e5e7eb;">
                <div style="padding:16px 20px;border-bottom:1px solid #e5e7eb;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;">
                    <span style="color:#111827;font-weight:600;font-size:14px;">Privilege Matrix</span>
                    <span style="font-size:12px;color:#9ca3af;">Toggle switches save automatically</span>
                </div>
                <div style="overflow-x:auto;">
                    <table style="width:100%;border-collapse:collapse;font-size:13px;">
                        <thead>
                            <tr id="table-head" style="background:#f9fafb;">
                                <th style="padding:12px 16px;text-align:left;color:#6b7280;font-size:11px;text-transform:uppercase;letter-spacing:.05em;white-space:nowrap;">Privilege</th>
                                <!-- Admin columns injected by JS -->
                            </tr>
                        </thead>
                        <tbody id="priv-tbody">
                            <tr><td colspan="10" style="padding:40px;text-align:center;color:#6b7280;">Loading...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <?php require_once __DIR__ . '/../../components/footer/footer.php' ?>
        </main>
    </div>
</div>

<!-- Toast -->
<div id="toast" style="display:none;position:fixed;bottom:24px;right:24px;z-index:9999;padding:12px 20px;border-radius:8px;font-size:13px;font-weight:600;color:#fff;box-shadow:0 4px 20px rgba(0,0,0,0.3);"></div>
<script src="../../../js/dashboard.js?v=<?php echo time(); ?>"></script>
<script>
var PRIVILEGES = [
    { key:'can_manage_users',           label:'User Management'      },
    { key:'can_view_activity_logs',     label:'Activity Logs'        },
    { key:'can_approve_accounts',       label:'Account Approvals'    },
    { key:'can_manage_access_requests', label:'Access Requests'      },
    { key:'can_manage_promotions',      label:'Promotion Requests'   },
    { key:'can_manage_deletions',       label:'Delete Requests'      },
    { key:'can_manage_database',        label:'Database Management'  },
    { key:'can_manage_trash',           label:'Trash'                }
];

var adminsData = [];

function filterAdmins() {
    var q      = document.getElementById('admin-search').value.toLowerCase();
    var access = document.getElementById('admin-filter').value;

    var filtered = adminsData.filter(function(a) {
        // Search match
        var name = ((a.first_name || '') + ' ' + (a.last_name || '')).trim().toLowerCase();
        var user = (a.username || '').toLowerCase();
        if (q && !name.includes(q) && !user.includes(q)) return false;

        // Access filter
        if (access !== 'all') {
            var privs  = a.privileges || {};
            var total  = PRIVILEGES.length;
            var active = PRIVILEGES.filter(function(p) { return privs[p.key] == 1; }).length;
            if (access === 'full'    && active !== total) return false;
            if (access === 'none'    && active !== 0)     return false;
            if (access === 'partial' && (active === 0 || active === total)) return false;
        }
        return true;
    });
    renderTable(filtered);
    updateStats(filtered);
}

document.addEventListener('DOMContentLoaded', function() { loadAdmins(); });

function loadAdmins() {
    fetch('../../db/db_admin_privileges.php?fetch=1')
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data.status !== 'success') { showToast('Failed to load.', 'error'); return; }
            adminsData = data.admins;
            // Re-apply any active search/filter instead of rendering the raw list
            filterAdmins();
        })
        .catch(function() { showToast('Failed to load.', 'error'); });
}

// Build matrix table: rows = privileges, columns = admins
function renderTable(admins) {
    var head  = document.getElementById('table-head');
    var tbody = document.getElementById('priv-tbody');

    if (!admins || admins.length === 0) {
        var emptyMsg = adminsData.length > 0
            ? 'No admins match your search or filter.'
            : 'No admin accounts found.';
        tbody.innerHTML = '<tr><td colspan="10" style="padding:48px;text-align:center;color:#9ca3af;">' + emptyMsg + '</td></tr>';
        // Reset header to just the Privilege column when no results
        document.getElementById('table-head').innerHTML = '<th style="padding:12px 16px;text-align:left;color:#6b7280;font-size:11px;text-transform:uppercase;letter-spacing:.05em;white-space:nowrap;">Privilege</th>';
        return;
    }

    // Build header columns — one per admin
    var headHtml = '<th style="padding:12px 16px;text-align:left;color:#6b7280;font-size:11px;text-transform:uppercase;letter-spacing:.05em;white-space:nowrap;">Privilege</th>';
    for (var i = 0; i < admins.length; i++) {
        var a        = admins[i];
        var fullName = ((a.first_name || '') + ' ' + (a.last_name || '')).trim() || 'Unknown';
        var initials = ((a.first_name || '?').charAt(0) + (a.last_name || '?').charAt(0)).toUpperCase();

        headHtml += '<th style="padding:12px 16px;text-align:center;min-width:130px;">'
                  +   '<div style="display:flex;flex-direction:column;align-items:center;gap:4px;">'
                  +     '<span style="font-size:12px;font-weight:600;color:#111827;">' + esc(fullName) + '</span>'
                  +     '<span style="font-size:11px;color:#9ca3af;">@' + esc(a.username || '') + '</span>'
                  +     '<div style="display:flex;gap:4px;margin-top:4px;">'
                  +       '<button onclick="setAll(\'' + esc(a.id) + '\',1)" style="font-size:10px;padding:2px 8px;border-radius:6px;border:1px solid #bbf7d0;color:#059669;background:#fff;cursor:pointer;">All</button>'
                  +       '<button onclick="setAll(\'' + esc(a.id) + '\',0)" style="font-size:10px;padding:2px 8px;border-radius:6px;border:1px solid #fecaca;color:#dc2626;background:#fff;cursor:pointer;">None</button>'
                  +     '</div>'
                  +     '<span id="save-' + esc(a.id) + '" style="display:none;font-size:10px;color:#059669;font-weight:600;">Saved</span>'
                  +   '</div>'
                  + '</th>';
    }
    head.innerHTML = headHtml;

    // Build rows — one per privilege
    var rowsHtml = '';
    for (var j = 0; j < PRIVILEGES.length; j++) {
        var p   = PRIVILEGES[j];
        var alt = j % 2 === 0 ? '#fff' : '#f9fafb';

        rowsHtml += '<tr style="border-bottom:1px solid #e5e7eb;background:' + alt + ';">'
                  +   '<td style="padding:12px 16px;font-weight:500;color:#111827;white-space:nowrap;">' + esc(p.label) + '</td>';

        for (var k = 0; k < admins.length; k++) {
            var ad  = admins[k];
            var on  = (ad.privileges || {})[p.key] == 1;
            var sliderBg  = on ? '#059669' : '#d1d5db';
            var knobLeft  = on ? '22px'    : '2px';

            rowsHtml += '<td style="padding:12px 16px;text-align:center;">'
                      +   '<label style="position:relative;width:42px;height:22px;cursor:pointer;display:inline-block;">'
                      +     '<input type="checkbox" data-admin="' + esc(ad.id) + '" data-priv="' + p.key + '" onchange="togglePrivilege(this)"'
                      +     (on ? ' checked' : '') + ' style="opacity:0;position:absolute;width:0;height:0;">'
                      +     '<span id="slider-' + esc(ad.id) + '-' + p.key + '" style="position:absolute;inset:0;border-radius:22px;background:' + sliderBg + ';transition:.25s;">'
                      +       '<span style="position:absolute;top:2px;left:' + knobLeft + ';width:18px;height:18px;background:#fff;border-radius:50%;transition:.25s;box-shadow:0 1px 3px rgba(0,0,0,.2);"></span>'
                      +     '</span>'
                      +   '</label>'
                      + '</td>';
        }
        rowsHtml += '</tr>';
    }
    tbody.innerHTML = rowsHtml;
}

function togglePrivilege(cb) {
    var adminId = cb.dataset.admin;
    var priv    = cb.dataset.priv;
    var enabled = cb.checked ? 1 : 0;
    updateSlider(adminId, priv, enabled);
    updateStats(adminsData);

    var form = new FormData();
    form.append('admin_id',  adminId);
    form.append('privilege', priv);
    form.append('enabled',   enabled);

    fetch('../../db/db_admin_privileges.php', { method: 'POST', body: form })
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data.status === 'success') {
                showSave(adminId);
            } else {
                cb.checked = !cb.checked;
                updateSlider(adminId, priv, cb.checked ? 1 : 0);
                showToast(data.message || 'Failed.', 'error');
            }
        })
        .catch(function() {
            cb.checked = !cb.checked;
            updateSlider(adminId, priv, cb.checked ? 1 : 0);
            showToast('Network error.', 'error');
        });
}

function setAll(adminId, enabled) {
    // Update all toggles for this admin
    document.querySelectorAll('input[data-admin="' + adminId + '"]').forEach(function(cb) {
        cb.checked = !!enabled;
        updateSlider(adminId, cb.dataset.priv, enabled);
    });
    updateStats(adminsData);

    var form = new FormData();
    form.append('admin_id', adminId);
    form.append('bulk',     1);
    form.append('enabled',  enabled);

    fetch('../../db/db_admin_privileges.php', { method: 'POST', body: form })
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data.status === 'success') { showSave(adminId); }
            else { showToast(data.message || 'Failed.', 'error'); loadAdmins(); }
        })
        .catch(function() { showToast('Network error.', 'error'); loadAdmins(); });
}

function updateSlider(adminId, priv, enabled) {
    var slider = document.getElementById('slider-' + adminId + '-' + priv);
    if (!slider) return;
    slider.style.background = enabled ? '#059669' : '#d1d5db';
    var knob = slider.querySelector('span');
    if (knob) knob.style.left = enabled ? '22px' : '2px';
}

// Recalculate and display summary stats from live checkbox states
function updateStats(admins) {
    // stats panel removed; no-op kept for compatibility
}

function showSave(adminId) {
    var el = document.getElementById('save-' + adminId);
    if (!el) return;
    el.style.display = 'inline-block';
    setTimeout(function() { el.style.display = 'none'; }, 2000);
}

function showToast(msg, type) {
    var toast = document.getElementById('toast');
    toast.style.background = type === 'error' ? '#dc2626' : '#059669';
    toast.textContent = msg;
    toast.style.display = 'block';
    setTimeout(function() { toast.style.display = 'none'; }, 3000);
}

function esc(str) {
    return String(str == null ? '' : str)
        .replace(/&/g,'&amp;').replace(/</g,'&lt;')
        .replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#39;');
}
</script>
</body>
</html>
