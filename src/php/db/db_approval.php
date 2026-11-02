<?php
// Backend handler for the User Account Approval page
// Fetches from pending_registrations, moves to signup on approve, deletes on reject

session_start();
require_once __DIR__ . '/roles.php';
requireMinRole('admin');

header('Content-Type: application/json');
require_once __DIR__ . '/db_connection.php';
require_once __DIR__ . '/../lib/AccountEmail.php';
require_once __DIR__ . '/../lib/Grants.php';

try {
    // GET — fetch paginated list from pending_registrations AND signup accounts set back to pending
    if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['fetch'])) {
        requireFeaturePrivilege($pdo_conn, 'account_approvals', 'view');
        $page     = max(1, (int)($_GET['page']  ?? 1));
        $per_page = max(1, min(100, (int)($_GET['limit'] ?? 10)));
        $offset   = ($page - 1) * $per_page;

        $search    = '%' . trim($_GET['search']    ?? '') . '%';
        $sex       = trim($_GET['sex']       ?? '');
        $date_from = trim($_GET['date_from'] ?? '');
        $date_to   = trim($_GET['date_to']   ?? '');

        // Build filter conditions applied to both sub-queries in the UNION
        $filterWhere  = '';
        $params = [];

        if (trim($_GET['search'] ?? '') !== '') {
            $filterWhere .= ' AND (id LIKE :search OR first_name LIKE :search2 OR last_name LIKE :search3
                          OR username LIKE :search4 OR email_address LIKE :search5)';
            $params[':search']  = $search;
            $params[':search2'] = $search;
            $params[':search3'] = $search;
            $params[':search4'] = $search;
            $params[':search5'] = $search;
        }

        if ($sex !== '') {
            $filterWhere .= ' AND sex = :sex';
            $params[':sex'] = $sex;
        }

        if ($date_from !== '') {
            $filterWhere .= ' AND DATE(submitted_at) >= :date_from';
            $params[':date_from'] = $date_from;
        }

        if ($date_to !== '') {
            $filterWhere .= ' AND DATE(submitted_at) <= :date_to';
            $params[':date_to'] = $date_to;
        }

        // UNION: new registrations from pending_registrations + accounts set back to pending in signup
        // Each side needs its own filter with separate param names to avoid PDO named-param conflicts.
        $params1 = [];
        $params2 = [];
        foreach ($params as $k => $v) {
            $params1[$k]        = $v;
            $params2[$k . '_b'] = $v;
        }

        // Build the signup side filter — uses created_time instead of submitted_at
        $filterWhere1 = $filterWhere;
        $filterWhere2 = str_replace(
            array_keys($params),
            array_keys($params2),
            str_replace('submitted_at', 'created_time', $filterWhere)
        );

        $unionSql = "
            (SELECT id, first_name, middle_initial, last_name, email_address, username,
                    submitted_at AS created_time, 'new' AS source
             FROM pending_registrations WHERE 1=1 $filterWhere1)
            UNION ALL
            (SELECT id, first_name, middle_initial, last_name, email_address, username,
                    created_time, 'resubmit' AS source
             FROM signup WHERE status = 'pending' AND is_deleted = 0 $filterWhere2)
        ";

        $allParams = array_merge($params1, $params2);

        $count_stmt = $pdo_conn->prepare("SELECT COUNT(*) FROM ($unionSql) AS combined");
        foreach ($allParams as $k => $v) $count_stmt->bindValue($k, $v);
        $count_stmt->execute();
        $total       = (int)$count_stmt->fetchColumn();
        $total_pages = (int)ceil($total / $per_page);

        $stmt = $pdo_conn->prepare(
            "SELECT id, first_name, middle_initial, last_name, email_address, username, created_time, source
             FROM ($unionSql) AS combined
             ORDER BY created_time ASC
             LIMIT :limit OFFSET :offset"
        );
        foreach ($allParams as $k => $v) $stmt->bindValue($k, $v);
        $stmt->bindValue(':limit',  $per_page, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset,   PDO::PARAM_INT);
        $stmt->execute();
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode([
            'status'      => 'success',
            'users'       => $users,
            'total'       => $total,
            'page'        => $page,
            'total_pages' => $total_pages,
        ]);
        exit;
    }

    // POST — approve or reject
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        requireNotSuspended($pdo_conn);
        $action        = trim($_POST['action']        ?? '');
        $user_id       = trim($_POST['user_id']       ?? '');
        $admin_message = trim($_POST['admin_message'] ?? '');

        if (!in_array($action, ['approve', 'reject']) || empty($user_id)) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid request.']);
            exit;
        }
        requireFeaturePrivilege($pdo_conn, 'account_approvals', $action);
        if (!isValidActionReason($admin_message)) {
            echo json_encode(['status' => 'error', 'message' => 'Special characters are not allowed']);
            exit;
        }
        requireActionActorPassword($pdo_conn, $_POST['actor_password'] ?? '');

        // Fetch the pending record — check pending_registrations first, then signup (status=pending)
        $fetch = $pdo_conn->prepare("SELECT * FROM pending_registrations WHERE id = :id LIMIT 1");
        $fetch->bindValue(':id', $user_id);
        $fetch->execute();
        $pending = $fetch->fetch(PDO::FETCH_ASSOC);
        $fromSignup = false;

        if (!$pending) {
            // Check if this is an already-approved account set back to pending
            $fetch2 = $pdo_conn->prepare("SELECT * FROM signup WHERE id = :id AND status = 'pending' AND is_deleted = 0 LIMIT 1");
            $fetch2->bindValue(':id', $user_id);
            $fetch2->execute();
            $pending = $fetch2->fetch(PDO::FETCH_ASSOC);
            if ($pending) {
                $fromSignup = true;
            }
        }

        if (!$pending) {
            echo json_encode(['status' => 'error', 'message' => 'Pending registration not found or already processed.']);
            exit;
        }

        $reviewed_by   = $_SESSION['username'];
        $reviewed_time = date('Y-m-d H:i:s');

        // Capture email data before DB changes
        $email_to   = $pending['email_address'];
        $email_name = $pending['first_name'] . ' ' . $pending['last_name'];
        $email_user = $pending['username'];

        if ($action === 'approve') {
            $pdo_conn->beginTransaction();

            if ($fromSignup) {
                // Account already exists in signup — just set it back to approved
                $upd = $pdo_conn->prepare(
                    "UPDATE signup SET status = 'approved', reviewed_by = :reviewed_by, approved_by = :approved_by,
                     reviewed_time = :reviewed_time, approval_time = :approval_time
                     WHERE id = :id AND status = 'pending' AND is_deleted = 0"
                );
                $upd->bindValue(':reviewed_by',   $reviewed_by);
                $upd->bindValue(':approved_by',   $reviewed_by);
                $upd->bindValue(':reviewed_time', $reviewed_time);
                $upd->bindValue(':approval_time', $reviewed_time);
                $upd->bindValue(':id',            $user_id);
                $upd->execute();
                if ($upd->rowCount() === 0) {
                    $pdo_conn->rollBack();
                    echo json_encode(['status' => 'error', 'message' => 'Account not found or already processed.']);
                    exit;
                }
            } else {
            $pendingLock = $pdo_conn->prepare(
                'SELECT id FROM pending_registrations WHERE id = :id FOR UPDATE'
            );
            $pendingLock->execute([':id' => $user_id]);
            if (!$pendingLock->fetchColumn()) {
                $pdo_conn->rollBack();
                echo json_encode(['status' => 'error', 'message' => 'Pending registration not found or already processed.']);
                exit;
            }

            $idConflict = $pdo_conn->prepare('SELECT 1 FROM signup WHERE id = :id LIMIT 1');
            $idConflict->execute([':id' => $pending['id']]);
            if ($idConflict->fetchColumn()) {
                $pdo_conn->rollBack();
                echo json_encode([
                    'status' => 'error',
                    'message' => 'This pending registration ID conflicts with an existing account. The records were left unchanged and require review.'
                ]);
                exit;
            }

            // Move the record into signup with status = approved
            $insert = $pdo_conn->prepare(
                "INSERT INTO `signup`
                    (`id`,`first_name`,`middle_initial`,`last_name`,`ex_name`,`sex`,
                     `birthdate`,`age`,`purok`,`barangay`,`city`,`province`,`country`,`zip_code`,
                     `email_address`,`username`,`password`,`auth1`,`auth2`,`auth3`,
                     `sq1_id`,`sq2_id`,`sq3_id`,
                     `role`,`status`,`reviewed_by`,`approved_by`,`reviewed_time`,`approval_time`)
                 VALUES
                    (:id,:first_name,:middle_initial,:last_name,:ex_name,:sex,
                     :birthdate,:age,:purok,:barangay,:city,:province,:country,:zip_code,
                     :email_address,:username,:password,:auth1,:auth2,:auth3,
                     :sq1_id,:sq2_id,:sq3_id,
                     'user','approved',:reviewed_by,:approved_by,:reviewed_time,:approval_time)"
            );
            $insert->bindValue(':id',             $pending['id']);
            $insert->bindValue(':first_name',     $pending['first_name']);
            $insert->bindValue(':middle_initial', $pending['middle_initial']);
            $insert->bindValue(':last_name',      $pending['last_name']);
            $insert->bindValue(':ex_name',        $pending['ex_name']);
            $insert->bindValue(':sex',            $pending['sex']);
            $insert->bindValue(':birthdate',      $pending['birthdate']);
            $insert->bindValue(':age',            $pending['age']);
            $insert->bindValue(':purok',          $pending['purok']);
            $insert->bindValue(':barangay',       $pending['barangay']);
            $insert->bindValue(':city',           $pending['city']);
            $insert->bindValue(':province',       $pending['province']);
            $insert->bindValue(':country',        $pending['country']);
            $insert->bindValue(':zip_code',       $pending['zip_code']);
            $insert->bindValue(':email_address',  $pending['email_address']);
            $insert->bindValue(':username',       $pending['username']);
            $insert->bindValue(':password',       $pending['password']);
            $insert->bindValue(':auth1',          $pending['auth1']);
            $insert->bindValue(':auth2',          $pending['auth2']);
            $insert->bindValue(':auth3',          $pending['auth3']);
            $insert->bindValue(':sq1_id',         (int)($pending['sq1_id'] ?? 1), PDO::PARAM_INT);
            $insert->bindValue(':sq2_id',         (int)($pending['sq2_id'] ?? 2), PDO::PARAM_INT);
            $insert->bindValue(':sq3_id',         (int)($pending['sq3_id'] ?? 3), PDO::PARAM_INT);
            $insert->bindValue(':reviewed_by',    $reviewed_by);
            $insert->bindValue(':approved_by',    $reviewed_by);
            $insert->bindValue(':reviewed_time',  $reviewed_time);
            $insert->bindValue(':approval_time',  $reviewed_time);
            $insert->execute();

            // Remove from pending_registrations
            $del = $pdo_conn->prepare("DELETE FROM pending_registrations WHERE id = :id");
            $del->bindValue(':id', $user_id);
            $del->execute();
            } // end else (from pending_registrations)
            $pdo_conn->commit();

            // Log action
            require_once __DIR__ . '/db_activity_log.php';
            logActivity(
                $pdo_conn,
                $_SESSION['user_id'] ?? 0,
                $_SESSION['username'] ?? 'system',
                $_SESSION['user_role'] ?? 'admin',
                'Account Approved',
                'Account approved by admin',
                'approve',
                $reviewed_by . ' approved account ID: ' . $user_id,
                $admin_message
            );

            $emailSent = sendApprovalEmail($email_to, $email_name, $email_user, $admin_message);
            echo json_encode([
                'status' => 'success',
                'message' => $emailSent
                    ? 'Account approved and notification email sent.'
                    : 'Account approved, but the notification email could not be sent. Check the server mail log.',
                'email_sent' => $emailSent
            ]);

        } else {
            // Reject
            if ($fromSignup) {
                // Account is in signup — soft-delete it so it no longer appears in the system.
                // The rejection reason is preserved in the activity log.
                $upd = $pdo_conn->prepare(
                    "UPDATE signup SET status = 'rejected', is_deleted = 1,
                     reviewed_by = :reviewed_by, reviewed_time = :reviewed_time
                     WHERE id = :id AND status = 'pending' AND is_deleted = 0"
                );
                $upd->bindValue(':reviewed_by',   $reviewed_by);
                $upd->bindValue(':reviewed_time', $reviewed_time);
                $upd->bindValue(':id',            $user_id);
                $upd->execute();
            } else {
            // Reject — delete from pending_registrations
            $del = $pdo_conn->prepare("DELETE FROM pending_registrations WHERE id = :id");
            $del->bindValue(':id', $user_id);
            $del->execute();
            }

            // Log action
            require_once __DIR__ . '/db_activity_log.php';
            logActivity(
                $pdo_conn,
                $_SESSION['user_id'] ?? 0,
                $_SESSION['username'] ?? 'system',
                $_SESSION['user_role'] ?? 'admin',
                'Account Rejected',
                'Account rejected by admin',
                'reject',
                $reviewed_by . ' rejected account ID: ' . $user_id,
                $admin_message
            );

            $emailSent = sendRejectionEmail($email_to, $email_name, $admin_message);
            echo json_encode([
                'status' => 'success',
                'message' => $emailSent
                    ? 'Account rejected and notification email sent.'
                    : 'Account rejected, but the notification email could not be sent. Check the server mail log.',
                'email_sent' => $emailSent
            ]);
        }
        exit;
    }

    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);

} catch (PDOException $e) {
    if (isset($pdo_conn) && $pdo_conn->inTransaction()) {
        $pdo_conn->rollBack();
    }
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
} finally {
    $pdo_conn = null;
}

// ── Email helpers ──────────────────────────────────────────────────────────────

function sendApprovalEmail($to_email, $full_name, $username, $admin_message = '') {
    $gym_name = 'Prem Fitness Gym';
    $year     = date('Y');

    $admin_block = '';
    if (!empty($admin_message)) {
        $safe_msg    = nl2br(htmlspecialchars($admin_message, ENT_QUOTES, 'UTF-8'));
        $admin_block = '
        <tr>
            <td style="padding:0 32px 24px;">
                <div style="background:#f9fafb;border-left:4px solid #7f1d1d;border-radius:6px;padding:14px 16px;">
                    <p style="margin:0 0 6px;font-size:12px;font-weight:700;color:#7f1d1d;text-transform:uppercase;letter-spacing:.05em;">Message from Administration</p>
                    <p style="margin:0;font-size:14px;color:#374151;line-height:1.6;">' . $safe_msg . '</p>
                </div>
            </td>
        </tr>';
    }

    $html = '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"></head>
<body style="margin:0;padding:0;background:#f3f4f6;font-family:Arial,sans-serif;">
<table width="100%" cellpadding="0" cellspacing="0" style="background:#f3f4f6;padding:40px 0;">
  <tr><td align="center">
    <table width="560" cellpadding="0" cellspacing="0" style="background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,.08);">
      <tr><td style="background:#7f1d1d;padding:28px 32px;text-align:center;">
        <h1 style="margin:0;color:#fff;font-size:22px;font-weight:700;">' . htmlspecialchars($gym_name) . '</h1>
        <p style="margin:6px 0 0;color:#fca5a5;font-size:13px;">Account Approval Notification</p>
      </td></tr>
      <tr><td style="padding:32px 32px 8px;">
        <h2 style="margin:0 0 8px;font-size:20px;color:#111827;">Account Approved!</h2>
        <p style="margin:0;font-size:15px;color:#374151;">Hello <strong>' . htmlspecialchars($full_name) . '</strong>,</p>
        <p style="margin:12px 0 0;font-size:14px;color:#6b7280;line-height:1.7;">
          Your account at <strong>' . htmlspecialchars($gym_name) . '</strong> has been approved. You can now log in and start your fitness journey!
        </p>
      </td></tr>
      ' . $admin_block . '
      <tr><td style="padding:8px 32px 24px;">
        <div style="background:#f9fafb;border:1px solid #e5e7eb;border-radius:8px;padding:18px 20px;">
          <p style="margin:0 0 4px;font-size:12px;font-weight:700;color:#9ca3af;text-transform:uppercase;letter-spacing:.05em;">Your Login Credentials</p>
          <table cellpadding="0" cellspacing="0" style="margin-top:10px;width:100%;">
            <tr>
              <td style="font-size:13px;color:#6b7280;padding:4px 0;width:90px;">Username</td>
              <td style="font-size:14px;font-weight:700;color:#111827;padding:4px 0;">: ' . htmlspecialchars($username) . '</td>
            </tr>
            <tr>
              <td style="font-size:13px;color:#6b7280;padding:4px 0;">Email</td>
              <td style="font-size:14px;color:#111827;padding:4px 0;">: ' . htmlspecialchars($to_email) . '</td>
            </tr>
          </table>
        </div>
      </td></tr>
      <tr><td style="background:#f9fafb;border-top:1px solid #e5e7eb;padding:20px 32px;text-align:center;">
        <p style="margin:0;font-size:12px;color:#9ca3af;">&copy; ' . $year . ' ' . htmlspecialchars($gym_name) . '. All rights reserved.</p>
      </td></tr>
    </table>
  </td></tr>
</table>
</body></html>';

    return AccountEmail::sendHtml(
        $to_email,
        $full_name,
        'Account Approved! - ' . $gym_name,
        $html,
        'Hello ' . $full_name . ', your account at ' . $gym_name . ' has been approved. Your username is: ' . $username . '.'
    );
}

function sendRejectionEmail($to_email, $full_name, $admin_message = '') {
    $gym_name = 'Prem Fitness Gym';
    $year     = date('Y');

    $admin_block = '';
    if (!empty($admin_message)) {
        $safe_msg    = nl2br(htmlspecialchars($admin_message, ENT_QUOTES, 'UTF-8'));
        $admin_block = '
        <tr>
            <td style="padding:0 32px 24px;">
                <div style="background:#f9fafb;border-left:4px solid #7f1d1d;border-radius:6px;padding:14px 16px;">
                    <p style="margin:0 0 6px;font-size:12px;font-weight:700;color:#7f1d1d;text-transform:uppercase;letter-spacing:.05em;">Message from Administration</p>
                    <p style="margin:0;font-size:14px;color:#374151;line-height:1.6;">' . $safe_msg . '</p>
                </div>
            </td>
        </tr>';
    }

    $html = '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"></head>
<body style="margin:0;padding:0;background:#f3f4f6;font-family:Arial,sans-serif;">
<table width="100%" cellpadding="0" cellspacing="0" style="background:#f3f4f6;padding:40px 0;">
  <tr><td align="center">
    <table width="560" cellpadding="0" cellspacing="0" style="background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,.08);">
      <tr><td style="background:#7f1d1d;padding:28px 32px;text-align:center;">
        <h1 style="margin:0;color:#fff;font-size:22px;font-weight:700;">' . htmlspecialchars($gym_name) . '</h1>
        <p style="margin:6px 0 0;color:#fca5a5;font-size:13px;">Account Registration Update</p>
      </td></tr>
      <tr><td style="padding:32px 32px 8px;">
        <h2 style="margin:0 0 8px;font-size:20px;color:#111827;">Registration Not Approved</h2>
        <p style="margin:0;font-size:15px;color:#374151;">Hello <strong>' . htmlspecialchars($full_name) . '</strong>,</p>
        <p style="margin:12px 0 0;font-size:14px;color:#6b7280;line-height:1.7;">
          After reviewing your registration at <strong>' . htmlspecialchars($gym_name) . '</strong>, we are unable to approve your account at this time.
          If you believe this is a mistake, please contact us directly.
        </p>
      </td></tr>
      ' . $admin_block . '
      <tr><td style="background:#f9fafb;border-top:1px solid #e5e7eb;padding:20px 32px;text-align:center;">
        <p style="margin:0;font-size:12px;color:#9ca3af;">&copy; ' . $year . ' ' . htmlspecialchars($gym_name) . '. All rights reserved.</p>
      </td></tr>
    </table>
  </td></tr>
</table>
</body></html>';

    return AccountEmail::sendHtml(
        $to_email,
        $full_name,
        'Registration Update - ' . $gym_name,
        $html,
        'Hello ' . $full_name . ', your registration at ' . $gym_name . ' was not approved. Please contact us for more information.'
    );
}
?>
