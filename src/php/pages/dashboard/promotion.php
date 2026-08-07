<?php
require_once __DIR__ . '/../../db/db_promotion.php';

function esc($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function statusStyles($status)
{
    switch ($status) {
        case 'approved':
            return ['bg' => '#dcfce7', 'fg' => '#166534', 'label' => 'Approved'];
        case 'rejected':
            return ['bg' => '#fee2e2', 'fg' => '#991b1b', 'label' => 'Rejected'];
        default:
            return ['bg' => '#fef3c7', 'fg' => '#92400e', 'label' => 'Pending'];
    }
}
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
    <title>Promotion Requests</title>
    <script src="../../../js/validation/validation.js?v=<?php echo time(); ?>"></script>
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
                <h2 class="page-title">Promotion Requests</h2>
                <p class="page-subtitle">Request a role upgrade or review promotion workflow.</p>

                <?php if ($flash): ?>
                    <div id="flashModal" class="modal-backdrop">
                        <div class="modal-box" style="border-radius:18px;overflow:hidden;">
                            <div class="modal-header">
                                <h3 class="modal-title"><?php echo $flash['type'] === 'success' ? 'Success' : 'Attention'; ?></h3>
                                <button type="button" onclick="closeFlashModal()" class="modal-close">&times;</button>
                            </div>
                            <div class="modal-body">
                                <div class="modal-icon" style="background:<?php echo $flash['type'] === 'success' ? '#dcfce7' : '#fee2e2'; ?>;color:<?php echo $flash['type'] === 'success' ? '#166534' : '#991b1b'; ?>;"><?php echo $flash['type'] === 'success' ? '&#10003;' : '&#10005;'; ?></div>
                                <p style="text-align:center;"><?php echo esc($flash['message']); ?></p>
                            </div>
                            <div class="modal-footer">
                                <button type="button" onclick="closeFlashModal()" class="btn-primary">OK</button>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <section style="margin-top:20px;">

                    <!-- Toolbar: filters + search — all inline grouped -->
                    <div class="toolbar-wrap" style="margin-bottom:20px;">
                        <?php if ($role === 'user' || $role === 'admin'): ?>
                            <button type="button" onclick="openPromoModal()" class="btn-primary">+ Submit Request</button>
                        <?php endif; ?>
                        <?php if ($is_super_admin || $is_admin): ?>
                            <button type="button" onclick="openRoleModal(null,null,null)" class="btn-primary">+ Change User Role</button>
                        <?php endif; ?>
                        <div class="toolbar-search">
                            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z" />
                            </svg>
                            <input id="promo-search" type="text" placeholder="Search..." oninput="filterPromos()" class="toolbar-input">
                        </div>
                        <div class="toolbar-date-group">
                            <label class="toolbar-date-label">From:</label>
                            <input id="promo-date-from" type="date" oninput="filterPromos()" class="toolbar-date-input">
                        </div>
                        <div class="toolbar-date-group">
                            <label class="toolbar-date-label">To:</label>
                            <input id="promo-date-to" type="date" oninput="filterPromos()" class="toolbar-date-input">
                        </div>
                        <select id="promo-filter-status" onchange="filterPromos()" class="toolbar-select">
                            <option value="">All Status</option>
                            <option value="pending">Pending</option>
                            <option value="approved">Approved</option>
                            <option value="rejected">Rejected</option>
                        </select>
                        <select id="promo-filter-role" onchange="filterPromos()" class="toolbar-select">
                            <option value="">All Roles</option>
                            <option value="user">Member</option>
                            <option value="admin">Admin</option>
                            <?php if ($is_super_admin): ?>
                            <option value="super_admin">Super Admin</option>
                            <?php endif; ?>
                        </select>
                    </div>
                    <!-- Submit Request button -->
                    <div class="table-card">

                        <!-- Table header bar: title left, rows per page static text right -->
                        <div class="table-card-header">
                            <span class="table-card-title"><?php echo $is_privileged ? 'Promotion Requests' : 'My Promotion Requests'; ?></span>
                            <span class="table-card-meta">Rows per page: 5</span>
                        </div>
                        <div class="table-scroll">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>User</th>
                                        <th>Current Role</th>
                                        <th>Requested Role</th>
                                        <th>Reason</th>
                                        <th>Status</th>
                                        <th>Created</th>
                                        <th class="center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($requests)): ?>
                                        <tr>
                                            <td colspan="7" style="padding:38px;text-align:center;color:#6b7280;">No requests found.</td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($requests as $request): ?>
                                            <?php $style = statusStyles($request['status'] ?? 'pending'); ?>
                                            <tr class="promo-row"
                                                data-status="<?php echo esc($request['status'] ?? 'pending'); ?>"
                                                data-requested="<?php echo esc(strtolower($request['requested_role'] ?? '')); ?>"
                                                data-date="<?php echo esc(substr($request['created_at'], 0, 10)); ?>"
                                                data-text="<?php echo esc(strtolower(($request['user_id'] ?? '') . ' ' . ($request['full_name'] ?? '') . ' ' . ($request['username'] ?? '') . ' ' . ($request['current_role'] ?? '') . ' ' . ($request['requested_role'] ?? ''))); ?>"
                                                style="border-top:1px solid #e5e7eb;">
                                                <td style="padding:14px 16px;color:#111827;">
                                                    <div style="font-weight:700;"><?php echo esc($request['full_name'] ?: $request['username']); ?></div>
                                                    <div style="font-size:12px;color:#6b7280;">@<?php echo esc($request['username']); ?></div>
                                                </td>
                                                <td style="padding:14px 16px;color:#111827;font-weight:600;">
                                                    <?php echo esc($roleOptions[$request['current_role']] ?? $request['current_role']); ?>
                                                </td>
                                                <td style="padding:14px 16px;color:#111827;font-weight:600;">
                                                    <?php echo esc($roleOptions[$request['requested_role']] ?? $request['requested_role']); ?>
                                                </td>
                                                <td style="padding:14px 16px;color:#6b7280;max-width:320px;">
                                                    <?php echo esc($request['reason'] ?: 'No reason provided.'); ?>
                                                </td>
                                                <td style="padding:14px 16px;">
                                                    <span style="display:inline-flex;align-items:center;padding:5px 10px;border-radius:999px;background:<?php echo $style['bg']; ?>;color:<?php echo $style['fg']; ?>;font-size:11px;font-weight:700;">
                                                        <?php echo esc($style['label']); ?>
                                                    </span>
                                                    <?php if (!empty($request['reviewed_by'])): ?>
                                                        <div style="margin-top:6px;font-size:11px;color:#9ca3af;">Reviewed by <?php echo esc($request['reviewed_by']); ?></div>
                                                    <?php endif; ?>
                                                </td>
                                                <td style="padding:14px 16px;color:#6b7280;white-space:nowrap;">
                                                    <?php echo esc(date('M d, Y h:i A', strtotime($request['created_at']))); ?>
                                                </td>
                                                <td style="padding:14px 16px;text-align:center;white-space:nowrap;">
                                                    <?php if ($is_super_admin): ?>
                                                        <?php if ($request['status'] === 'approved'): ?>
                                                            <button type="button"
                                                                onclick="openPromoConfirm('pending','<?php echo esc($request['id']); ?>','<?php echo esc($request['user_id']); ?>','<?php echo esc(addslashes($request['full_name'] ?: $request['username'])); ?>')"
                                                                style="padding:8px 12px;border:1px solid #a7f3d0;border-radius:8px;background:#fff;color:#059669;font-size:12px;font-weight:700;cursor:pointer;margin-right:6px;">Unapprove</button>
                                                        <?php else: ?>
                                                            <button type="button"
                                                                onclick="openPromoConfirm('approved','<?php echo esc($request['id']); ?>','<?php echo esc($request['user_id']); ?>','<?php echo esc(addslashes($request['full_name'] ?: $request['username'])); ?>')"
                                                                style="padding:8px 12px;border:none;border-radius:8px;background:#059669;color:#fff;font-size:12px;font-weight:700;cursor:pointer;margin-right:6px;">Approve</button>
                                                        <?php endif; ?>
                                                        <?php if ($request['status'] === 'rejected'): ?>
                                                            <button type="button"
                                                                onclick="openPromoConfirm('unreject','<?php echo esc($request['id']); ?>','<?php echo esc($request['user_id']); ?>','<?php echo esc(addslashes($request['full_name'] ?: $request['username'])); ?>')"
                                                                style="padding:8px 12px;border:1px solid #fed7aa;border-radius:8px;background:#fff;color:#ea580c;font-size:12px;font-weight:700;cursor:pointer;margin-right:6px;">Unreject</button>
                                                        <?php else: ?>
                                                            <button type="button"
                                                                onclick="openPromoConfirm('rejected','<?php echo esc($request['id']); ?>','<?php echo esc($request['user_id']); ?>','<?php echo esc(addslashes($request['full_name'] ?: $request['username'])); ?>')"
                                                                style="padding:8px 12px;border:1px solid #fecaca;border-radius:8px;background:#fff;color:#dc2626;font-size:12px;font-weight:700;cursor:pointer;margin-right:6px;">Reject</button>
                                                        <?php endif; ?>
                                                        <button
                                                            onclick="openRoleModal('<?php echo esc($request['user_id']); ?>','<?php echo esc($request['full_name'] ?: $request['username']); ?>','<?php echo esc($request['current_role']); ?>')"
                                                            style="padding:8px 12px;border:1px solid #dbeafe;border-radius:8px;background:#fff;color:#1d4ed8;font-size:12px;font-weight:700;cursor:pointer;">
                                                            Change Role
                                                        </button>
                                                    <?php elseif ($is_admin && ($request['current_role'] ?? '') !== 'super_admin'): ?>
                                                        <!-- Admin can only change role of user/admin rows -->
                                                        <button
                                                            onclick="openRoleModal('<?php echo esc($request['user_id']); ?>','<?php echo esc($request['full_name'] ?: $request['username']); ?>','<?php echo esc($request['current_role']); ?>')"
                                                            style="padding:8px 12px;border:1px solid #dbeafe;border-radius:8px;background:#fff;color:#1d4ed8;font-size:12px;font-weight:700;cursor:pointer;">
                                                            Change Role
                                                        </button>
                                                    <?php else: ?>
                                                        <span style="color:#9ca3af;font-size:12px;">No actions</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div style="margin-top:0;padding:10px 16px;background:#fff;border:1px solid #e5e7eb;border-top:none;border-radius:0 0 14px 14px;display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;">
                        <span id="promo-page-info" style="font-size:12px;color:#6b7280;"></span>
                        <div id="promo-pager-btns" style="display:flex;align-items:center;gap:0;"></div>
                    </div>
                </section>

                <!-- Footer -->
                <?php require_once __DIR__ . '/../../components/footer/footer.php' ?>

            </main>
        </div>

    </div>
    <!-- Change Role Modal (admin and super_admin) -->
    <?php if ($is_super_admin || $is_admin): ?>
        <div id="roleModal" class="modal-backdrop" onclick="if(event.target===this)closeRoleModal()">
            <div class="modal-box" style="border-radius:18px;overflow:hidden;">
                <div class="modal-header">
                    <h3 class="modal-title">Change User Role</h3>
                    <button type="button" onclick="closeRoleModal()" class="modal-close">&times;</button>
                </div>
                <div class="modal-body">
                    <form method="post">
                        <input type="hidden" name="action" value="change_role_direct">
                        <input type="hidden" name="target_user_id" id="modal-user-id">

                        <label class="form-label" for="modal-user-select">User <span class="required">*</span></label>
                        <select id="modal-user-select" onchange="onUserSelect(this)" class="form-input" style="margin-bottom:16px;">
                            <option value="">— Select a user —</option>
                            <?php foreach ($all_users as $u):
                                $uName = trim($u['first_name'] . ' ' . $u['last_name']) ?: $u['username'];
                            ?>
                                <option value="<?php echo esc($u['id']); ?>"
                                    data-role="<?php echo esc($u['role']); ?>"
                                    data-name="<?php echo esc($uName); ?>">
                                    <?php echo esc($uName); ?> (@<?php echo esc($u['username']); ?>) — <?php echo esc($roleOptions[$u['role']] ?? $u['role']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <label class="form-label" for="modal-role-select">New Role <span class="required">*</span></label>
                        <select name="new_role" id="modal-role-select" class="form-input" style="margin-bottom:20px;">
                            <?php foreach ($roleOptions as $key => $label):
                                // Admin can only assign user or admin — not super_admin
                                if ($is_admin && $key === 'super_admin') continue;
                            ?>
                                <option value="<?php echo esc($key); ?>"><?php echo esc($label); ?></option>
                            <?php endforeach; ?>
                        </select>

                        <div class="modal-footer">
                            <button type="button" onclick="closeRoleModal()" class="btn-ghost">Cancel</button>
                            <button type="submit" id="modal-submit-btn" class="btn-primary" disabled>Save Role</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($role === 'user' || $role === 'admin'): ?>
        <!-- Submit Promotion Request Modal (member only) -->
        <div id="promoModal" class="modal-backdrop" onclick="if(event.target===this)closePromoModal()">
            <div class="modal-box" style="border-radius:18px;overflow:hidden;">
                <div class="modal-header">
                    <h3 class="modal-title">Request a Role Upgrade</h3>
                    <button type="button" onclick="closePromoModal()" class="modal-close">&times;</button>
                </div>
                <div class="modal-body">
                    <form method="post" id="promoForm" onsubmit="return validatePromoForm(event)" novalidate>
                        <input type="hidden" name="action" value="submit_request">

                        <label class="form-label" for="promo-role">Requested Role <span class="required">*</span></label>
                        <select name="requested_role" id="promo-role" class="form-input" style="margin-bottom:16px;">
                            <option value="">Select a role</option>
                            <?php foreach ($roleOptions as $key => $label): ?>
                                <?php if (getRoleLevel($key) > $current_role_level): ?>
                                    <option value="<?php echo esc($key); ?>"><?php echo esc($label); ?></option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </select>
                        <div id="promo-err-role" class="af-err" style="margin-top:-12px;margin-bottom:12px;"></div>

                        <label class="form-label" for="promo-reason">Reason for Promotion <span class="required">*</span></label>
                        <textarea name="reason" id="promo-reason" rows="4" placeholder="Explain why you deserve this promotion..." class="form-input" style="resize:vertical;margin-bottom:20px;"></textarea>
                        <div id="promo-err-reason" class="af-err" style="margin-top:-16px;margin-bottom:16px;"></div>

                        <div class="modal-footer">
                            <button type="button" onclick="closePromoModal()" class="btn-ghost">Cancel</button>
                            <button type="submit" class="btn-primary">Submit Request</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php endif; ?>
    <script id="promo-page-data" type="application/json">
        <?php echo json_encode(['roleLabels' => $roleOptions]); ?>
    </script>

    <!-- Promo Confirm Modal -->
    <?php if ($is_super_admin): ?>
    <div id="promoConfirmModal" class="modal-backdrop" onclick="if(event.target===this)closePromoConfirm()">
        <div class="modal-box" style="border-radius:18px;overflow:hidden;max-width:400px;">
            <div class="modal-header">
                <h3 class="modal-title" id="promoConfirmTitle">Confirm Action</h3>
                <button type="button" onclick="closePromoConfirm()" class="modal-close">&times;</button>
            </div>
            <div class="modal-body" style="text-align:center;">
                <div id="promoConfirmIcon" class="modal-icon"></div>
                <p id="promoConfirmMsg" style="margin-top:10px;font-size:14px;color:#374151;"></p>
            </div>
            <div class="modal-footer">
                <button type="button" onclick="closePromoConfirm()" class="btn-ghost">Cancel</button>
                <form method="post" id="promoConfirmForm" style="display:inline;">
                    <input type="hidden" name="action" value="review_request">
                    <input type="hidden" name="request_id" id="promoConfirmRequestId">
                    <input type="hidden" name="user_id" id="promoConfirmUserId">
                    <input type="hidden" name="review_action" id="promoConfirmAction">
                    <button type="submit" id="promoConfirmBtn" class="btn-primary">Confirm</button>
                </form>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Js Path -->
    <script src="../../../js/dashboard.js?v=<?php echo time(); ?>"></script>
    <script src="../../../js/promotion.js?v=<?php echo time(); ?>"></script>

</body>

</html>