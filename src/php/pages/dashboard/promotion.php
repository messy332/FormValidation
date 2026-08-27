<?php
require_once __DIR__ . '/../../db/db_promotion.php';

function esc($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

function roleBadge($role) {
    switch ($role) {
        case 'super_admin': return ['bg' => '#ede9fe', 'fg' => '#5b21b6', 'label' => 'Super Admin'];
        case 'admin':       return ['bg' => '#dbeafe', 'fg' => '#1d4ed8', 'label' => 'Admin'];
        default:            return ['bg' => '#f3f4f6', 'fg' => '#374151', 'label' => 'Member'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="../../../images/logo/logo.png">
    <link rel="stylesheet" href="../../../css/tailwind.min.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../../../css/dashboard.css?v=<?php echo time(); ?>">
    <title>Role Management</title>
</head>
<body>
<div id="layout">
    <?php require_once __DIR__ . '/../../components/navbar/nav_topbar.php'; ?>
    <div id="page-body">
        <aside id="sidebar">
            <?php require_once __DIR__ . '/../../components/navbar/nav_dash.php'; ?>
        </aside>

        <main id="main-content">
            <h2 class="page-title">Role Management</h2>
            <p class="page-subtitle">Assign or revoke user roles.</p>

            <?php if ($flash): ?>
                <div id="flashModal" class="modal-backdrop" style="display:flex;">
                    <div class="modal-box" style="border-radius:18px;overflow:hidden;">
                        <div class="modal-header">
                            <h3 class="modal-title"><?php echo $flash['type'] === 'success' ? 'Success' : 'Attention'; ?></h3>
                            <button type="button" onclick="closeFlashModal()" class="modal-close">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="modal-icon" style="background:<?php echo $flash['type'] === 'success' ? '#dcfce7' : '#fee2e2'; ?>;color:<?php echo $flash['type'] === 'success' ? '#166534' : '#991b1b'; ?>;">
                                <?php echo $flash['type'] === 'success' ? '&#10003;' : '&#10005;'; ?>
                            </div>
                            <p style="text-align:center;"><?php echo esc($flash['message']); ?></p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" onclick="closeFlashModal()" class="btn-primary">OK</button>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <section style="margin-top:20px;">
                <!-- Toolbar -->
                <div class="toolbar-wrap" style="margin-bottom:20px;">
                    <button type="button" onclick="openRoleModal()" class="btn-primary">+ Promote User</button>
                    <div class="toolbar-search">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/>
                        </svg>
                        <input id="promo-search" type="text" placeholder="Search name, username..." oninput="filterPromos()" class="toolbar-input">
                    </div>
                    <select id="promo-filter-role" onchange="filterPromos()" class="toolbar-select">
                        <option value="">All Roles</option>
                        <option value="user">Member</option>
                        <option value="admin">Admin</option>
                        <option value="super_admin">Super Admin</option>
                    </select>
                </div>

                <div class="table-card">
                    <div class="table-card-header">
                        <span class="table-card-title">Users</span>
                        <span class="table-card-meta">Rows per page: 5</span>
                    </div>
                    <div class="table-scroll">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>User</th>
                                    <th>Current Role</th>
                                    <th>Joined</th>
                                    <th class="center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($all_users)): ?>
                                    <tr>
                                        <td colspan="4" style="padding:38px;text-align:center;color:#6b7280;">No users found.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($all_users as $u):
                                        $uName = trim(($u['first_name'] ?? '') . ' ' . ($u['last_name'] ?? '')) ?: $u['username'];
                                        $badge = roleBadge($u['role']);
                                    ?>
                                    <tr class="promo-row"
                                        data-role="<?php echo esc($u['role']); ?>"
                                        data-text="<?php echo esc(strtolower($uName . ' ' . $u['username'] . ' ' . $u['role'])); ?>"
                                        style="border-top:1px solid #e5e7eb;">
                                        <td style="padding:14px 16px;">
                                            <div style="font-weight:700;color:#111827;"><?php echo esc($uName); ?></div>
                                            <div style="font-size:12px;color:#6b7280;">@<?php echo esc($u['username']); ?></div>
                                        </td>
                                        <td style="padding:14px 16px;">
                                            <span style="display:inline-flex;align-items:center;padding:5px 12px;border-radius:999px;background:<?php echo $badge['bg']; ?>;color:<?php echo $badge['fg']; ?>;font-size:11px;font-weight:700;">
                                                <?php echo esc($badge['label']); ?>
                                            </span>
                                        </td>
                                        <td style="padding:14px 16px;color:#6b7280;white-space:nowrap;">
                                            <?php echo esc(date('M d, Y', strtotime($u['created_time']))); ?>
                                        </td>
                                        <td style="padding:14px 16px;text-align:center;">
                                            <?php if ($u['role'] !== 'user'): ?>
                                                <button type="button"
                                                    onclick="openRevokeConfirm('<?php echo esc($u['id']); ?>','<?php echo esc(addslashes($uName)); ?>','<?php echo esc($u['role']); ?>')"
                                                    style="display:inline-flex;align-items:center;gap:5px;padding:7px 16px;border:1px solid #dc2626;border-radius:8px;background:#dc2626;color:#fff;font-size:12px;font-weight:700;cursor:pointer;">
                                                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 12h12m0 0l-4-4m4 4l-4 4M20 5v14"/></svg>
                                                    Revoke
                                                </button>
                                            <?php else: ?>
                                                <span style="color:#d1d5db;font-size:13px;">—</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div style="padding:10px 16px;background:#fff;border:1px solid #e5e7eb;border-top:none;border-radius:0 0 14px 14px;display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;">
                    <span id="promo-page-info" style="font-size:12px;color:#6b7280;"></span>
                    <div id="promo-pager-btns" style="display:flex;align-items:center;gap:0;"></div>
                </div>
            </section>

            <?php require_once __DIR__ . '/../../components/footer/footer.php'; ?>
        </main>
    </div>
</div>

<!-- Promote / Change Role Modal -->
<div id="roleModal" class="modal-backdrop" style="display:none;" onclick="if(event.target===this)closeRoleModal()">
    <div class="modal-box" style="border-radius:18px;overflow:hidden;">
        <div class="modal-header">
            <h3 class="modal-title">Promote User</h3>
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

                <label class="form-label" for="modal-role-select">Promote To <span class="required">*</span></label>
                <select name="new_role" id="modal-role-select" class="form-input" style="margin-bottom:6px;" onchange="checkRoleSameWarning()">
                    <?php foreach ($roleOptions as $key => $label): ?>
                        <option value="<?php echo esc($key); ?>"><?php echo esc($label); ?></option>
                    <?php endforeach; ?>
                </select>
                <div id="modal-role-warn" style="display:none;color:#dc2626;font-size:12px;margin-bottom:14px;"></div>

                <div class="modal-footer">
                    <button type="button" onclick="closeRoleModal()" class="btn-ghost">Cancel</button>
                    <button type="submit" id="modal-submit-btn" class="btn-primary" disabled>Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Revoke Confirm Modal -->
<div id="revokeModal" class="modal-backdrop" style="display:none;" onclick="if(event.target===this)closeRevokeConfirm()">
    <div class="modal-box" style="border-radius:18px;overflow:hidden;max-width:420px;">
        <div class="modal-header">
            <h3 class="modal-title">Revoke Role</h3>
            <button type="button" onclick="closeRevokeConfirm()" class="modal-close">&times;</button>
        </div>
        <div class="modal-body" style="text-align:center;">
            <div class="modal-icon" style="background:#fee2e2;color:#991b1b;">&#10005;</div>
            <p id="revokeMsg" style="margin-top:10px;font-size:14px;color:#374151;"></p>
        </div>
        <div class="modal-footer">
            <button type="button" onclick="closeRevokeConfirm()" class="btn-ghost">Cancel</button>
            <form method="post" style="display:inline;">
                <input type="hidden" name="action" value="revoke_role">
                <input type="hidden" name="target_user_id" id="revokeUserId">
                <button type="submit" class="btn-primary" style="display:inline-flex;align-items:center;justify-content:center;gap:5px;background:#dc2626;"><svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 12h12m0 0l-4-4m4 4l-4 4M20 5v14"/></svg>Revoke</button>
            </form>
        </div>
    </div>
</div>

<script src="../../../js/dashboard.js?v=<?php echo time(); ?>"></script>
<script src="../../../js/promotion.js?v=<?php echo time(); ?>"></script>
</body>
</html>
