<?php
require_once __DIR__ . '/../../db/db_promotion.php';

function esc($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function statusStyles($status) {
    switch ($status) {
        case 'approved': return ['bg' => '#dcfce7', 'fg' => '#166534', 'label' => 'Approved'];
        case 'rejected': return ['bg' => '#fee2e2', 'fg' => '#991b1b', 'label' => 'Rejected'];
        default: return ['bg' => '#fef3c7', 'fg' => '#92400e', 'label' => 'Pending'];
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
                <h2 style="font-size:24px;font-weight:700;margin-bottom:6px;">Promotion Requests</h2>
                <p style="color:#9ca3af;">Request a role upgrade or review promotion workflow.</p>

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
                    <div style="display:flex;align-items:center;gap:8px;margin-bottom:12px;flex-wrap:wrap;width:100%;">
                                <?php if ($role === 'user' || $role === 'admin'): ?>
                        <button type="button" onclick="openPromoModal()" class="btn-primary">+ Submit Request</button>
                        <?php endif; ?>
                        <?php if ($is_super_admin): ?>
                        <button type="button" onclick="openRoleModal(null,null,null)" class="btn-primary">+ Change User Role</button>
                        <?php endif; ?>
                        
                        <div style="position:relative;flex:1;min-width:120px;">
                            <svg style="position:absolute;left:9px;top:50%;transform:translateY(-50%);width:13px;height:13px;color:#9ca3af;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/>
                            </svg>
                            <input id="promo-search" type="text" placeholder="Search..." oninput="filterPromos()"
                                style="padding:7px 10px 7px 28px;border:1px solid #000;border-radius:8px;font-size:13px;outline:none;width:100%;">
                        </div>
                        
                        <select id="promo-filter-status" onchange="filterPromos()" style="padding:7px 10px;border:1px solid #000;border-radius:8px;font-size:13px;outline:none;">
                            <option value="">All Status</option>
                            <option value="pending">Pending</option>
                            <option value="approved">Approved</option>
                            <option value="rejected">Rejected</option>
                        </select>
                        
                        <select id="promo-filter-role" onchange="filterPromos()" style="padding:7px 10px;border:1px solid #000;border-radius:8px;font-size:13px;outline:none;">
                            <option value="">All Roles</option>
                            <option value="user">Member</option>
                            <option value="admin">Admin</option>
                            <option value="super_admin">Super Admin</option>
                        </select>
                        
                    </div>

                    <div style="background:#fff;border:1px solid #e5e7eb;border-radius:14px;overflow:hidden;">
                        <!-- Table header bar: title left, rows per page static text right -->
                        <div style="display:flex;align-items:center;justify-content:space-between;padding:10px 16px;border-bottom:1px solid #e5e7eb;">
                            <span style="font-size:13px;font-weight:700;color:#111827;"><?php echo $is_privileged ? 'Promotion Requests' : 'My Promotion Requests'; ?></span>
                            <span style="font-size:12px;color:#6b7280;white-space:nowrap;">Rows per page: 5</span>
                        </div>
                        <div style="overflow-x:auto;">
                            <table style="width:100%;border-collapse:collapse;font-size:13px;">
                                <thead>
                                    <tr style="background:#f9fafb;color:#6b7280;text-transform:uppercase;font-size:11px;letter-spacing:.05em;">
                                        <th style="padding:12px 16px;text-align:left;">User</th>
                                        <th style="padding:12px 16px;text-align:left;">Current Role</th>
                                        <th style="padding:12px 16px;text-align:left;">Requested Role</th>
                                        <th style="padding:12px 16px;text-align:left;">Reason</th>
                                        <th style="padding:12px 16px;text-align:left;">Status</th>
                                        <th style="padding:12px 16px;text-align:left;">Created</th>
                                        <th style="padding:12px 16px;text-align:center;">Actions</th>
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
                                            data-text="<?php echo esc(strtolower(($request['full_name'] ?? '') . ' ' . ($request['username'] ?? '') . ' ' . ($request['current_role'] ?? '') . ' ' . ($request['requested_role'] ?? ''))); ?>"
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
                                                    <?php if (($request['status'] ?? 'pending') === 'pending'): ?>
                                                    <form method="post" style="display:inline-block;margin-right:6px;">
                                                        <input type="hidden" name="action" value="review_request">
                                                        <input type="hidden" name="request_id" value="<?php echo esc($request['id']); ?>">
                                                        <input type="hidden" name="user_id" value="<?php echo esc($request['user_id']); ?>">
                                                        <input type="hidden" name="review_action" value="approved">
                                                        <button type="submit" style="padding:8px 12px;border:none;border-radius:8px;background:#059669;color:#fff;font-size:12px;font-weight:700;cursor:pointer;">Approve</button>
                                                    </form>
                                                    <form method="post" style="display:inline-block;margin-right:6px;">
                                                        <input type="hidden" name="action" value="review_request">
                                                        <input type="hidden" name="request_id" value="<?php echo esc($request['id']); ?>">
                                                        <input type="hidden" name="user_id" value="<?php echo esc($request['user_id']); ?>">
                                                        <input type="hidden" name="review_action" value="rejected">
                                                        <button type="submit" style="padding:8px 12px;border:1px solid #fecaca;border-radius:8px;background:#fff;color:#dc2626;font-size:12px;font-weight:700;cursor:pointer;">Reject</button>
                                                    </form>
                                                    <?php else: ?>
                                                    <span style="color:#9ca3af;font-size:12px;margin-right:6px;">No actions</span>
                                                    <?php endif; ?>
                                                    <button
                                                        onclick="openRoleModal('<?php echo esc($request['user_id']); ?>','<?php echo esc($request['full_name'] ?: $request['username']); ?>','<?php echo esc($request['current_role']); ?>')"
                                                        style="padding:8px 12px;border:1px solid #dbeafe;border-radius:8px;background:#fff;color:#1d4ed8;font-size:12px;font-weight:700;cursor:pointer;">
                                                        Change Role
                                                    </button>
                                                <?php else: ?>
                                                    <span style="color:#9ca3af;font-size:12px;margin-right:6px;">No actions</span>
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
    <!-- Change Role Modal (super admin only) -->
    <?php if ($is_super_admin): ?>
    <div id="roleModal" class="modal-backdrop" onclick="if(event.target===this)closeRoleModal()">
        <div class="modal-box" style="border-radius:18px;overflow:hidden;">
            <div class="modal-header">
                <h3 class="modal-title">Change User Role</h3>
                <button type="button" onclick="closeRoleModal()" class="modal-close">&times;</button>
            </div>
            <div class="modal-body">
                <p style="font-size:13px;color:#6b7280;margin:0 0 20px;">Directly assign a new role to a user.</p>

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

                <!-- User info pill — shown after selection -->
                <div id="modal-user-info" style="display:none;background:#f9fafb;border:1px solid #e5e7eb;border-radius:10px;padding:12px 14px;margin-bottom:16px;display:none;align-items:center;gap:12px;">
                    <div id="modal-initials" style="width:40px;height:40px;border-radius:50%;background:#7f1d1d;color:#fff;display:flex;align-items:center;justify-content:center;font-size:14px;font-weight:700;flex-shrink:0;"></div>
                    <div>
                        <div id="modal-name" style="font-weight:700;color:#111827;font-size:14px;"></div>
                        <div id="modal-current-role" style="font-size:12px;color:#6b7280;margin-top:2px;"></div>
                    </div>
                </div>

                <label class="form-label" for="modal-role-select">New Role <span class="required">*</span></label>
                <select name="new_role" id="modal-role-select" class="form-input" style="margin-bottom:20px;">
                    <?php foreach ($roleOptions as $key => $label): ?>
                    <option value="<?php echo esc($key); ?>"><?php echo esc($label); ?></option>
                    <?php endforeach; ?>
                </select>

                <div class="modal-footer">
                    <button type="button" onclick="closeRoleModal()" class="btn-ghost">Cancel</button>
                    <button type="submit" id="modal-submit-btn" class="btn-primary" disabled style="opacity:0.5;">Save Role</button>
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
                <p style="font-size:13px;color:#6b7280;margin:0 0 20px;">Choose the role you wish to be promoted to and explain your reasons. A Super Admin will review your request.</p>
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
    <!-- <script> -->
    // function openPromoModal() {
    //     // Reset form and clear error markers
    //     document.getElementById('promoForm').reset();
    //     document.querySelectorAll('#promoForm .af-err').forEach(function(el) {
    //         el.textContent = ''; el.classList.remove('visible');
    //     });
    //     document.querySelectorAll('#promoForm select, #promoForm textarea').forEach(function(el) {
    //         el.classList.remove('form-error');
    //     });
    //     document.getElementById('promoModal').style.display = 'flex';
    // }
    // function closePromoModal() {
    //     document.getElementById('promoModal').style.display = 'none';
    // }

    // function promoShowErr(inputId, errId, msg) {
    //     var inp = document.getElementById(inputId);
    //     var err = document.getElementById(errId);
    //     if (inp) inp.classList.add('form-error');
    //     if (err) { err.textContent = msg; err.classList.add('visible'); }
    //     if (inp) {
    //         var onInputHandler = function() {
    //             inp.classList.remove('form-error');
    //             if (err) { err.textContent = ''; err.classList.remove('visible'); }
    //             inp.removeEventListener('input', onInputHandler);
    //             inp.removeEventListener('change', onInputHandler);
    //         };
    //         inp.addEventListener('input', onInputHandler);
    //         inp.addEventListener('change', onInputHandler);
    //     }
    // }

    // function validatePromoForm(event) {
    //     var V = window.Validation || {};
    //     var spaces_only = V.spaces_only || /^\s+$/;
    //     var repeat_seq  = V.repeat_seq  || /(.)\1{3,}/;
    //     var lead_space  = V.lead_space  || /^\s/;
    //     var trailing_space = V.trailing_space || /\s$/;
    //     var double_space = V.double_space || /  /;
    //     var cons_spaces  = V.cons_spaces || /\s{2,}/;
    //     var consecutive_letters = V.consecutive_letters || /(.)\1\1/;

    //     // Clear previous errors
    //     document.querySelectorAll('#promoForm .af-err').forEach(function(el) {
    //         el.textContent = ''; el.classList.remove('visible');
    //     });
    //     document.querySelectorAll('#promoForm select, #promoForm textarea').forEach(function(el) {
    //         el.classList.remove('form-error');
    //     });

    //     var roleVal = document.getElementById('promo-role').value;
    //     var reasonVal = document.getElementById('promo-reason').value;
    //     var errors = [];

    //     // Validate role
    //     if (!roleVal) {
    //         errors.push({ id: 'promo-role', errId: 'promo-err-role', msg: 'Please select a role.' });
    //     }

    //     // Validate reason
    //     if (!reasonVal) {
    //         errors.push({ id: 'promo-reason', errId: 'promo-err-reason', msg: 'Input field required.' });
    //     } else if (spaces_only.test(reasonVal)) {
    //         errors.push({ id: 'promo-reason', errId: 'promo-err-reason', msg: 'Cannot be whitespace.' });
    //     } else if (lead_space.test(reasonVal)) {
    //         errors.push({ id: 'promo-reason', errId: 'promo-err-reason', msg: 'Must not contain leading spaces.' });
    //     } else if (trailing_space.test(reasonVal)) {
    //         errors.push({ id: 'promo-reason', errId: 'promo-err-reason', msg: 'Must not contain trailing spaces.' });
    //     } else if (double_space.test(reasonVal) || cons_spaces.test(reasonVal)) {
    //         errors.push({ id: 'promo-reason', errId: 'promo-err-reason', msg: 'Must not contain double or multiple consecutive spaces.' });
    //     } else if (repeat_seq.test(reasonVal)) {
    //         errors.push({ id: 'promo-reason', errId: 'promo-err-reason', msg: 'Must not contain a repeated sequence.' });
    //     } else if (consecutive_letters.test(reasonVal)) {
    //         errors.push({ id: 'promo-reason', errId: 'promo-err-reason', msg: 'Cannot contain repeated letters.' });
    //     } else if (reasonVal.trim().length < 10) {
    //         errors.push({ id: 'promo-reason', errId: 'promo-err-reason', msg: 'Please explain your reason with at least 10 characters.' });
    //     } else if (reasonVal.trim().length > 300) {
    //         errors.push({ id: 'promo-reason', errId: 'promo-err-reason', msg: 'Maximum 300 characters allowed.' });
    //     }

    //     if (errors.length > 0) {
    //         event.preventDefault();
    //         errors.forEach(function(err) {
    //             promoShowErr(err.id, err.errId, err.msg);
    //         });
    //         return false;
    //     }
    //     return true;
    // }
    // </script>
    <?php endif; ?>
    <script id="promo-page-data" type="application/json">
        <?php echo json_encode(['roleLabels' => $roleOptions]); ?>
    </script>

    <!-- Js Path -->
    <script src="../../../js/dashboard.js?v=<?php echo time(); ?>"></script>
    <script src="../../../js/promotion.js?v=<?php echo time(); ?>"></script>

</body>

</html>