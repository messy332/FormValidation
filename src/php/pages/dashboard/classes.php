<?php
session_start();
require_once __DIR__ . '/../../db/roles.php';
requireMinRole('admin');
header('Cache-Control: no-cache, no-store, must-revalidate');

require_once __DIR__ . '/../../db/db_connection.php';
require_once __DIR__ . '/../../lib/Grants.php';
$grants = new Grants($pdo_conn, $_SESSION['user_id'] ?? '', $_SESSION['user_role'] ?? 'user');

if (!$grants->can('gym_classes', 'view')) {
    http_response_code(403);
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"><title>Access Denied</title><style>*{margin:0;padding:0;box-sizing:border-box;}body{font-family:sans-serif;background:#f3f4f6;display:flex;align-items:center;justify-content:center;min-height:100vh;}.card{background:#fff;border-radius:16px;box-shadow:0 4px 32px rgba(0,0,0,.10);padding:48px 40px;text-align:center;max-width:400px;width:90%;}.logo{width:72px;height:72px;object-fit:contain;margin-bottom:20px;}.icon-wrap{width:72px;height:72px;border-radius:50%;background:#fee2e2;border:2px solid #dc2626;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;font-size:32px;font-weight:700;color:#dc2626;}h1{font-size:22px;font-weight:700;color:#7f1d1d;margin-bottom:10px;}p{font-size:14px;color:#6b7280;margin-bottom:28px;line-height:1.6;}.btn{display:inline-block;padding:10px 28px;background:#7f1d1d;color:#fff;border-radius:8px;font-size:14px;font-weight:600;text-decoration:none;}</style></head><body><div class="card"><img src="../../../images/logo/logo.png" alt="Logo" class="logo" onerror="this.style.display=\'none\'"><div class="icon-wrap">!</div><h1>Access Denied</h1><p>You do not have permission to view Gym Classes.</p><a href="dashboard.php" class="btn">Go to Dashboard</a></div></body></html>';
    exit;
}

$can_add_class    = $grants->can('gym_classes', 'add');
$can_edit_class   = $grants->can('gym_classes', 'edit');
$can_delete_class = $grants->can('gym_classes', 'delete');
$can_delete_permanently_class = $grants->can('gym_classes', 'delete_permanently');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="../../../images/logo/logo.png">
    <link rel="stylesheet" href="../../../css/tailwind.min.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../../../css/dashboard.css?v=<?php echo time(); ?>">
    <title>Gym Classes</title>
    <script src="../../../js/validation/validation.js?v=<?php echo time(); ?>"></script>
</head>
<body>
<div id="layout">
    <?php require_once __DIR__ . '/../../components/navbar/nav_topbar.php'; ?>
    <div id="page-body">
        <aside id="sidebar">
            <?php require_once __DIR__ . '/../../components/navbar/nav_dash.php'; ?>
        </aside>
        <main id="main-content">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:12px;">
                <div>
                    <h2 class="page-title">Gym Classes</h2>
                    <p class="page-subtitle-dark" style="margin-bottom:0;">Manage all gym classes — add, edit, view, or remove.</p>
                </div>
            </div>

            <!-- Filter Bar -->
            <div class="toolbar-wrap" style="margin-bottom:20px;">
                <?php if ($can_add_class): ?>
                <button class="btn-primary" onclick="openAdd()">+ Add Class</button>
                <?php endif; ?>
                <div class="toolbar-search">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
                    </svg>
                    <input id="search" type="text" placeholder="Search ID, class name, coach, day..." oninput="applyFilters()" class="toolbar-input">
                </div>
                <div class="toolbar-date-group">
                    <label class="toolbar-date-label">From:</label>
                    <input id="filter-date-from" type="date" onchange="applyFilters()" class="toolbar-date-input">
                </div>
                <div class="toolbar-date-group">
                    <label class="toolbar-date-label">To:</label>
                    <input id="filter-date-to" type="date" onchange="applyFilters()" class="toolbar-date-input">
                </div>
                <select id="filter-status" onchange="applyFilters()" class="toolbar-select">
                    <option value="">All Status</option>
                    <option value="1">Active</option>
                    <option value="0">Blocked</option>
                </select>
                <select id="filter-day" onchange="applyFilters()" class="toolbar-select">
                    <option value="">All Days</option>
                    <?php foreach (['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'] as $d): ?>
                    <option><?php echo $d; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Table -->
            <div class="table-card">
                <div class="table-card-header">
                    <span class="table-card-title">All Classes</span>
                    <span id="result-count" style="display:none;"></span>
                </div>
                <div class="table-scroll">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Class Name</th>
                                <th>Coach</th>
                                <th>Day</th>
                                <th>Time</th>
                                <th class="center">Slots</th>
                                <th class="center">Enrolled</th>
                                <th class="center">Status</th>
                                <th class="center" aria-label="Action" title="Action">Action</th>
                            </tr>
                        </thead>
                        <tbody id="classes-tbody">
                            <tr><td colspan="9" style="padding:40px;text-align:center;color:#9ca3af;">Loading...</td></tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div id="pagination" class="table-footer">
                    <span style="display:flex;align-items:center;gap:8px;font-size:13px;color:#6b7280;">
                        <span id="page-info"></span>
                        &nbsp;|&nbsp; Rows per page:
                        <select id="classRowsPerPage" onchange="changeClassLimit(this.value)"
                            style="border:1px solid #d1d5db;border-radius:6px;padding:2px 6px;font-size:13px;color:#374151;background:#fff;cursor:pointer;">
                            <option value="5" selected>5</option>
                            <option value="10">10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="all">All</option>
                        </select>
                    </span>
                    <div id="page-btns" style="display:flex;gap:6px;"></div>
                </div>
            </div>

            <?php require_once __DIR__ . '/../../components/footer/footer.php'; ?>
        </main>
    </div>
</div>

<!-- Add/Edit Modal -->
<div id="form-modal" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,0.5);backdrop-filter:blur(4px);align-items:center;justify-content:center;">
    <div style="background:#e5e7eb;border-radius:12px;width:90%;max-width:500px;padding:0;border:2px solid #7f1d1d;box-shadow:0 20px 60px rgba(0,0,0,.2);overflow:hidden;">
        <div style="background:#7f1d1d;padding:10px 16px;display:flex;align-items:center;justify-content:space-between;">
            <span id="modal-title" style="color:#fff;font-weight:700;font-size:15px;text-transform:uppercase;letter-spacing:.05em;"></span>
            <button onclick="closeModal('form-modal')" style="background:none;border:none;cursor:pointer;color:#fff;font-size:22px;line-height:1;">&times;</button>
        </div>
        <div style="padding:20px;">
        <input type="hidden" id="f-id">
        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px;">
            <div>
                <label class="form-label">Class Name<span class="af-required">*</span></label>
                <input class="af-input" id="f-name" placeholder="e.g. Morning Cardio">
                <div id="f-err-name" class="af-err"></div>
            </div>
            <div>
                <label class="form-label">Coach Name<span class="af-required">*</span></label>
                <input class="af-input" id="f-coach" placeholder="Coach name">
                <div id="f-err-coach" class="af-err"></div>
            </div>
            <div>
                <label class="form-label">Day<span class="af-required">*</span></label>
                <select class="af-input" id="f-day">
                    <?php foreach (['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'] as $d): ?>
                    <option><?php echo $d; ?></option>
                    <?php endforeach; ?>
                </select>
                <div id="f-err-day" class="af-err"></div>
            </div>
            <div>
                <label class="form-label">Start Time<span class="af-required">*</span></label>
                <input class="af-input" id="f-start" type="time">
                <div id="f-err-start" class="af-err"></div>
            </div>
            <div>
                <label class="form-label">End Time<span class="af-required">*</span></label>
                <input  class="af-input" id="f-end" type="time">
                <div id="f-err-end" class="af-err"></div>
            </div>
            <div>
                <label class="form-label">Max Slots<span class="af-required">*</span></label>
                <input class="af-input" id="f-slots" type="number" min="1" placeholder="20">
                <div id="f-err-slots" class="af-err"></div>
            </div>
            <div>
                <label class="form-label">Status<span class="af-required">*</span></label>
                <select  class="af-input" id="f-active">
                    <option value="1">Active</option>
                    <option value="0">Blocked</option>
                </select>
                <div id="f-err-active" class="af-err"></div>
            </div>
            <div>
                <label class="form-label">Description<span class="af-required">(Optional)</span></label>
                <textarea  class="af-input" id="f-desc" rows="1" placeholder="Short description..."></textarea>
                <div id="f-err-desc" class="af-err"></div>
            </div>
            <!-- Enroll a client (Add only) -->
            <div id="enroll-section">
                <label class="form-label">Enroll a Client<span class="af-required">(Optional)</span></label>
                <select  class="af-input" id="f-client-id">
                    <option value="">-- Select a member --</option>
                </select>
                <div id="f-err-client-id" class="af-err"></div>
            </div>
        </div><!-- end grid -->
        <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:16px;">
            <button onclick="closeModal('form-modal')" style="padding:10px 16px;background:#f3f4f6;color:#374151;border:1px solid #d1d5db;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;">Cancel</button>
            <button onclick="submitForm()" style="padding:10px 16px;background:#7f1d1d;color:#fff;border:none;border-radius:8px;font-size:13px;font-weight:700;cursor:pointer;">Save</button>
        </div>
        </div><!-- end padding div -->
    </div><!-- end modal inner -->
</div><!-- end form-modal -->

<!-- View Modal -->
<div id="view-modal" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,0.5);backdrop-filter:blur(4px);align-items:center;justify-content:center;">
    <div style="background:#e5e7eb;border-radius:12px;width:90%;max-width:500px;padding:0;border:2px solid #7f1d1d;box-shadow:0 20px 60px rgba(0,0,0,.2);overflow:hidden;">
        <div style="background:#7f1d1d;padding:10px 16px;display:flex;align-items:center;justify-content:space-between;">
            <span id="view-name" style="color:#fff;font-weight:700;font-size:15px;text-transform:uppercase;letter-spacing:.05em;"></span>
            <button onclick="closeModal('view-modal')" style="background:none;border:none;cursor:pointer;color:#fff;font-size:22px;line-height:1;">&times;</button>
        </div>
        <div style="padding:20px;">
            <p id="view-status" style="margin-bottom:16px;font-size:14px;"></p>
            <div id="view-body" style="display:grid;gap:8px;font-size:13px;color:#374151;"></div>
        </div>
    </div>
</div>

<!-- Delete Confirm Modal -->
<div id="del-modal" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,0.5);backdrop-filter:blur(4px);align-items:center;justify-content:center;">
    <div style="background:#e5e7eb;border-radius:12px;width:90%;max-width:380px;padding:0;border:2px solid #7f1d1d;box-shadow:0 20px 60px rgba(0,0,0,.2);overflow:hidden;">
        <div style="background:#7f1d1d;padding:10px 16px;display:flex;align-items:center;justify-content:space-between;">
            <span style="color:#fff;font-weight:700;font-size:15px;text-transform:uppercase;letter-spacing:.05em;">Remove Class</span>
            <button onclick="closeModal('del-modal')" style="background:none;border:none;cursor:pointer;color:#fff;font-size:22px;line-height:1;">&times;</button>
        </div>
        <div style="padding:24px 20px;text-align:left;">
            <div style="width:60px;height:60px;border-radius:50%;background:#fee2e2;border:2px solid #dc2626;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
                <svg width="28" height="28" fill="none" stroke="#dc2626" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
            </div>
            <h3 style="font-size:17px;font-weight:700;color:#111827;margin-bottom:8px;">Remove Class?</h3>
            <p id="del-msg" style="font-size:13px;color:#6b7280;margin-bottom:16px;text-align:center;"></p>
            <label for="delete-reason" style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:6px;">Reason <span style="color:#dc2626;">*</span></label>
            <textarea id="delete-reason" rows="3" required placeholder="Explain why this class should be deleted..."
                style="width:100%;border:1px solid #d1d5db;border-radius:8px;padding:8px 10px;font-size:13px;resize:vertical;box-sizing:border-box;"></textarea>
            <div id="delete-reason-err" class="field-error" role="alert" aria-live="polite" style="margin-bottom:16px;"></div>
            <div style="display:flex;gap:12px;">
                <button onclick="closeModal('del-modal')" style="flex:1;padding:10px;background:#f3f4f6;color:#374151;border:1px solid #d1d5db;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;">Cancel</button>
                <button onclick="confirmDelete()" style="flex:1;padding:10px;background:#dc2626;color:#fff;border:none;border-radius:8px;font-size:13px;font-weight:700;cursor:pointer;">Yes, Remove</button>
            </div>
        </div>
    </div>
</div>

<div id="toast" class="toast"></div>

<!-- Delete Request Modal (admin only) -->
<div id="del-req-modal" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,0.5);backdrop-filter:blur(4px);align-items:center;justify-content:center;">
    <div style="background:#e5e7eb;border-radius:12px;width:90%;max-width:420px;padding:0;border:2px solid #7f1d1d;box-shadow:0 20px 60px rgba(0,0,0,.2);overflow:hidden;">
        <div style="background:#7f1d1d;padding:10px 16px;display:flex;align-items:center;justify-content:space-between;">
            <span style="color:#fff;font-weight:700;font-size:15px;text-transform:uppercase;letter-spacing:.05em;">Request Deletion</span>
            <button onclick="closeModal('del-req-modal')" style="background:none;border:none;cursor:pointer;color:#fff;font-size:22px;line-height:1;">&times;</button>
        </div>
        <div style="padding:24px 20px;">
            <p style="font-size:13px;color:#374151;margin-bottom:16px;">Submit a deletion request for <strong id="del-req-class-name"></strong> to the Super Admin for approval.</p>
            <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:6px;">Reason <span style="color:#dc2626;">*</span></label>
            <textarea id="del-req-reason" rows="3" required placeholder="Explain why this class should be deleted..."
                style="width:100%;border:1px solid #d1d5db;border-radius:8px;padding:8px 10px;font-size:13px;resize:vertical;box-sizing:border-box;"></textarea>
            <div id="del-req-reason-err" class="field-error" role="alert" aria-live="polite"></div>
            <div style="display:flex;gap:12px;margin-top:20px;">
                <button onclick="closeModal('del-req-modal')" style="flex:1;padding:10px;background:#f3f4f6;color:#374151;border:1px solid #d1d5db;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;">Cancel</button>
                <button onclick="submitDeleteRequest()" style="flex:1;padding:10px;background:#dc2626;color:#fff;border:none;border-radius:8px;font-size:13px;font-weight:700;cursor:pointer;">Submit Request</button>
            </div>
        </div>
    </div>
</div>

<script>
var sessionRole = '<?php echo htmlspecialchars($_SESSION['user_role'] ?? 'user'); ?>';
var classGrants = {
    canAdd:    <?php echo $can_add_class    ? 'true' : 'false'; ?>,
    canEdit:   <?php echo $can_edit_class   ? 'true' : 'false'; ?>,
    canDelete: <?php echo $can_delete_class ? 'true' : 'false'; ?>,
    canDeletePermanently: <?php echo $can_delete_permanently_class ? 'true' : 'false'; ?>,
};
</script>
<script src="../../../js/dashboard.js?v=<?php echo time(); ?>"></script>
<script src="../../../js/classes.js?v=<?php echo time(); ?>"></script>
</body>
</html>
