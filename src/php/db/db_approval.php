<?php
// Backend handler for the User Account Approval page
// Fetches from pending_registrations, moves to signup on approve, deletes on reject

session_start();
require_once __DIR__ . '/roles.php';
requireMinRole('admin');

header('Content-Type: application/json');
require_once __DIR__ . '/db_connection.php';

try {
    // GET — fetch paginated list from pending_registrations
    if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['fetch'])) {
        $page     = max(1, (int)($_GET['page']  ?? 1));
        $per_page = max(1, min(100, (int)($_GET['limit'] ?? 10)));
        $offset   = ($page - 1) * $per_page;

        $search    = '%' . trim($_GET['search']    ?? '') . '%';
        $sex       = trim($_GET['sex']       ?? '');
        $date_from = trim($_GET['date_from'] ?? '');
        $date_to   = trim($_GET['date_to']   ?? '');

        $where  = 'WHERE 1=1';
        $params = [];

        if (trim($_GET['search'] ?? '') !== '') {
            $where .= ' AND (id LIKE :search OR first_name LIKE :search2 OR last_name LIKE :search3
                          OR username LIKE :search4 OR email_address LIKE :search5)';
            $params[':search']  = $search;
            $params[':search2'] = $search;
            $params[':search3'] = $search;
            $params[':search4'] = $search;
            $params[':search5'] = $search;
        }

        if ($sex !== '') {
            $where .= ' AND sex = :sex';
            $params[':sex'] = $sex;
        }

        if ($date_from !== '') {
            $where .= ' AND DATE(submitted_at) >= :date_from';
            $params[':date_from'] = $date_from;
        }

        if ($date_to !== '') {
            $where .= ' AND DATE(submitted_at) <= :date_to';
            $params[':date_to'] = $date_to;
        }

        $count_stmt = $pdo_conn->prepare("SELECT COUNT(*) FROM pending_registrations $where");
        foreach ($params as $k => $v) $count_stmt->bindValue($k, $v);
        $count_stmt->execute();
        $total       = (int)$count_stmt->fetchColumn();
        $total_pages = (int)ceil($total / $per_page);

        $stmt = $pdo_conn->prepare(
            "SELECT id, first_name, middle_initial, last_name, email_address, username, submitted_at AS created_time
             FROM pending_registrations
             $where
             ORDER BY submitted_at ASC
             LIMIT :limit OFFSET :offset"
        );
        foreach ($params as $k => $v) $stmt->bindValue($k, $v);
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
        if (!isValidActionReason($admin_message)) {
            echo json_encode(['status' => 'error', 'message' => 'The reason must use uppercase letters, numbers, and single spaces only.']);
            exit;
        }

        // Fetch the pending record
        $fetch = $pdo_conn->prepare("SELECT * FROM pending_registrations WHERE id = :id LIMIT 1");
        $fetch->bindValue(':id', $user_id);
        $fetch->execute();
        $pending = $fetch->fetch(PDO::FETCH_ASSOC);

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

            // ── Send JSON response immediately, then send email in background ──
            $response = json_encode(['status' => 'success', 'message' => 'Account approved.']);
            flushResponseAndContinue($response);
            sendApprovalEmail($email_to, $email_name, $email_user, $admin_message);

        } else {
            // Reject — delete from pending_registrations
            $del = $pdo_conn->prepare("DELETE FROM pending_registrations WHERE id = :id");
            $del->bindValue(':id', $user_id);
            $del->execute();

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

            // ── Send JSON response immediately, then send email in background ──
            $response = json_encode(['status' => 'success', 'message' => 'Account rejected.']);
            flushResponseAndContinue($response);
            sendRejectionEmail($email_to, $email_name, $admin_message);
        }
        exit;
    }

    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);

} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
} finally {
    $pdo_conn = null;
}

// ── Background flush ──────────────────────────────────────────────────────────
// Sends the JSON response to the browser immediately, then continues running
// so the email is sent without the user waiting for SMTP.
function flushResponseAndContinue(string $json): void {
    // Disable any output compression so we can flush cleanly
    if (function_exists('apache_setenv')) {
        @apache_setenv('no-gzip', '1');
    }
    @ini_set('zlib.output_compression', '0');

    ignore_user_abort(true);          // keep running even if browser disconnects
    set_time_limit(60);               // give the email up to 60 s after flush

    header('Content-Type: application/json');
    header('Connection: close');
    header('Content-Length: ' . strlen($json));

    // Clear any existing output buffers, then write and flush our response
    while (ob_get_level() > 0) ob_end_clean();
    ob_start();
    echo $json;
    $size = ob_get_length();
    ob_end_flush();
    flush();

    // fastcgi_finish_request() works on PHP-FPM and releases the request slot
    if (function_exists('fastcgi_finish_request')) {
        fastcgi_finish_request();
    }
}

// ── Email helpers ──────────────────────────────────────────────────────────────

function sendApprovalEmail($to_email, $full_name, $username, $admin_message = '') {
    require_once __DIR__ . '/../lib/PHPMailer/PHPMailer.php';
    require_once __DIR__ . '/../lib/PHPMailer/SMTP.php';
    require_once __DIR__ . '/../lib/PHPMailer/Exception.php';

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

    $mail = new PHPMailer\PHPMailer\PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'parmindercristoria@gmail.com';
        $mail->Password   = str_replace(' ', '', 'twyo ttcc wsyr dpok');
        $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->setFrom('parmindercristoria@gmail.com', $gym_name);
        $mail->addAddress($to_email, $full_name);
        $mail->CharSet = 'UTF-8';
        $mail->isHTML(true);
        $mail->Subject = 'Account Approved! - ' . $gym_name;
        $mail->Body    = $html;
        $mail->AltBody = 'Hello ' . $full_name . ', your account at ' . $gym_name . ' has been approved. Your username is: ' . $username . '.';
        $mail->send();
    } catch (Exception $e) {
        error_log('Approval email failed for ' . $to_email . ': ' . $mail->ErrorInfo);
    }
}

function sendRejectionEmail($to_email, $full_name, $admin_message = '') {
    require_once __DIR__ . '/../lib/PHPMailer/PHPMailer.php';
    require_once __DIR__ . '/../lib/PHPMailer/SMTP.php';
    require_once __DIR__ . '/../lib/PHPMailer/Exception.php';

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

    $mail = new PHPMailer\PHPMailer\PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'parmindercristoria@gmail.com';
        $mail->Password   = str_replace(' ', '', 'twyo ttcc wsyr dpok');
        $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->setFrom('parmindercristoria@gmail.com', $gym_name);
        $mail->addAddress($to_email, $full_name);
        $mail->CharSet = 'UTF-8';
        $mail->isHTML(true);
        $mail->Subject = 'Registration Update - ' . $gym_name;
        $mail->Body    = $html;
        $mail->AltBody = 'Hello ' . $full_name . ', your registration at ' . $gym_name . ' was not approved. Please contact us for more information.';
        $mail->send();
    } catch (Exception $e) {
        error_log('Rejection email failed for ' . $to_email . ': ' . $mail->ErrorInfo);
    }
}
?>
