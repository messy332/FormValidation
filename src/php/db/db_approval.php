<?php
// Backend handler for the User Account Approval page
// Handles: fetching pending users (with pagination), approving, and rejecting accounts

session_start();
require_once __DIR__ . '/roles.php';
requireMinRole('admin'); // only admin and above can approve/reject accounts

header('Content-Type: application/json');

require_once __DIR__ . '/db_connection.php';

try {
    // GET — fetch paginated list of pending users
    if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['fetch'])) {
        $page     = max(1, (int)($_GET['page'] ?? 1)); // current page, minimum 1
        $per_page = max(1, min(100, (int)($_GET['limit'] ?? 5))); // rows per page, default 5
        $offset   = ($page - 1) * $per_page;          // SQL offset for pagination

        $search    = '%' . trim($_GET['search'] ?? '') . '%';
        $sex       = trim($_GET['sex']       ?? '');
        $date_from = trim($_GET['date_from'] ?? '');
        $date_to   = trim($_GET['date_to']   ?? '');

        // Base WHERE — always pending and not deleted
        $where  = "WHERE status = 'pending' AND is_deleted = 0";
        $params = [];

        // Search filter across id, name, username, email
        if (trim($_GET['search'] ?? '') !== '') {
            $where .= ' AND (id LIKE :search OR first_name LIKE :search2 OR last_name LIKE :search3
                          OR username LIKE :search4 OR email_address LIKE :search5)';
            $params[':search']  = $search;
            $params[':search2'] = $search;
            $params[':search3'] = $search;
            $params[':search4'] = $search;
            $params[':search5'] = $search;
        }

        // Sex filter
        if ($sex !== '') {
            $where .= ' AND sex = :sex';
            $params[':sex'] = $sex;
        }

        // Date from — registered on or after this date
        if ($date_from !== '') {
            $where .= ' AND DATE(created_time) >= :date_from';
            $params[':date_from'] = $date_from;
        }

        // Date to — registered on or before this date
        if ($date_to !== '') {
            $where .= ' AND DATE(created_time) <= :date_to';
            $params[':date_to'] = $date_to;
        }

        // Count total matching pending records for pagination controls
        $count_stmt = $pdo_conn->prepare("SELECT COUNT(*) FROM signup $where");
        foreach ($params as $k => $v) $count_stmt->bindValue($k, $v);
        $count_stmt->execute();
        $total = (int)$count_stmt->fetchColumn();
        $total_pages = (int)ceil($total / $per_page); // total number of pages

        // Fetch the pending users for the current page
        $stmt = $pdo_conn->prepare(
            "SELECT id, first_name, middle_initial, last_name, email_address, username, created_time
             FROM signup
             $where
             ORDER BY created_time ASC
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

    // POST — approve or reject a user account
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action       = trim($_POST['action']        ?? ''); // 'approve' or 'reject'
        $user_id      = trim($_POST['user_id']       ?? ''); // target user's ID
        $admin_message = trim($_POST['admin_message'] ?? ''); // optional personal message from admin

        // Validate input
        if (!in_array($action, ['approve', 'reject']) || empty($user_id)) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid request.']);
            exit;
        }

        $new_status    = ($action === 'approve') ? 'approved' : 'rejected'; // map action to status value
        $reviewed_by   = $_SESSION['username'];                              // who reviewed this account
        $reviewed_time = date('Y-m-d H:i:s');                               // timestamp of the review action

        if ($action === 'approve') {
            // For approval, also record the approved_by and approval_time columns
            $stmt = $pdo_conn->prepare(
                "UPDATE signup
                 SET status = :status,
                     reviewed_by = :reviewed_by,
                     reviewed_time = :reviewed_time,
                     approved_by = :approved_by,
                     approval_time = :approval_time
                 WHERE id = :id AND status = 'pending'"
            );
            $stmt->bindValue(':approved_by',   $reviewed_by);
            $stmt->bindValue(':approval_time', $reviewed_time);
        } else {
            // For rejection, only fill reviewed_by and reviewed_time
            $stmt = $pdo_conn->prepare(
                "UPDATE signup
                 SET status = :status,
                     reviewed_by = :reviewed_by,
                     reviewed_time = :reviewed_time
                 WHERE id = :id AND status = 'pending'"
            );
        }

        $stmt->bindValue(':status',        $new_status);
        $stmt->bindValue(':reviewed_by',   $reviewed_by);
        $stmt->bindValue(':reviewed_time', $reviewed_time);
        $stmt->bindValue(':id',            $user_id);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            // If approved, fetch user details and send approval email
            if ($action === 'approve') {
                $user_stmt = $pdo_conn->prepare(
                    "SELECT first_name, last_name, email_address, username FROM signup WHERE id = :id LIMIT 1"
                );
                $user_stmt->bindValue(':id', $user_id);
                $user_stmt->execute();
                $user = $user_stmt->fetch(PDO::FETCH_ASSOC);

                if ($user) {
                    sendApprovalEmail(
                        $user['email_address'],
                        $user['first_name'] . ' ' . $user['last_name'],
                        $user['username'],
                        $admin_message
                    );
                }
            }

            // Log the approve/reject action
            require_once __DIR__ . '/db_activity_log.php';
            logActivity(
                $pdo_conn,
                $_SESSION['user_id'] ?? 0,
                $_SESSION['username'] ?? 'system',
                $_SESSION['user_role'] ?? 'admin',
                'Account ' . ucfirst($new_status),
                'Account ' . $action . 'd by admin',
                $action,
                ($_SESSION['username'] ?? 'Admin') . ' ' . $action . 'd account ID: ' . $user_id
            );

            echo json_encode(['status' => 'success', 'message' => 'Account ' . $new_status . '.']);
        } else {
            // Row not found or already processed
            echo json_encode(['status' => 'error', 'message' => 'User not found or already processed.']);
        }
        exit;
    }

    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);

} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
} finally {
    $pdo_conn = null; // close the connection
}

/**
 * Sends an HTML approval email to the newly approved user via PHPMailer + Gmail SMTP.
 *
 * @param string $to_email      Recipient email address
 * @param string $full_name     User's full name for the greeting
 * @param string $username      User's login username
 * @param string $admin_message Optional personal message from the admin (may be empty)
 */
function sendApprovalEmail($to_email, $full_name, $username, $admin_message = '') {
    // Load PHPMailer from the local lib folder (no Composer needed)
    require_once __DIR__ . '/../lib/PHPMailer/PHPMailer.php';
    require_once __DIR__ . '/../lib/PHPMailer/SMTP.php';
    require_once __DIR__ . '/../lib/PHPMailer/Exception.php';

    $gym_name = 'Prem Fitness Gym';
    $year     = date('Y');

    // Build the optional admin message block — only included when the admin wrote something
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

    // HTML email body
    $html = '<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"></head>
<body style="margin:0;padding:0;background:#f3f4f6;font-family:Arial,sans-serif;">
<table width="100%" cellpadding="0" cellspacing="0" style="background:#f3f4f6;padding:40px 0;">
  <tr><td align="center">
    <table width="560" cellpadding="0" cellspacing="0" style="background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,.08);">

      <!-- Header -->
      <tr>
        <td style="background:#7f1d1d;padding:28px 32px;text-align:center;">
          <h1 style="margin:0;color:#fff;font-size:22px;font-weight:700;">' . htmlspecialchars($gym_name) . '</h1>
          <p style="margin:6px 0 0;color:#fca5a5;font-size:13px;">Account Approval Notification</p>
        </td>
      </tr>

      <!-- Greeting -->
      <tr>
        <td style="padding:32px 32px 8px;">
          <h2 style="margin:0 0 8px;font-size:20px;color:#111827;">Account Approved!</h2>
          <p style="margin:0;font-size:15px;color:#374151;line-height:1.6;">
            Hello <strong>' . htmlspecialchars($full_name) . '</strong>,
          </p>
          <p style="margin:12px 0 0;font-size:14px;color:#6b7280;line-height:1.7;">
            Your account at <strong>' . htmlspecialchars($gym_name) . '</strong> has been approved by our administration.
            You can now log in and start your fitness journey with us!
          </p>
        </td>
      </tr>

      ' . $admin_block . '

      <!-- Credentials box -->
      <tr>
        <td style="padding:8px 32px 24px;">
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
        </td>
      </tr>

      <!-- CTA note -->
      <tr>
        <td style="padding:0 32px 28px;">
          <p style="margin:0;font-size:14px;color:#6b7280;line-height:1.7;">
            You can now <strong>log in to your account</strong> using the credentials above.
            If you have any questions, feel free to contact us - we are happy to help.
          </p>
        </td>
      </tr>

      <!-- Footer -->
      <tr>
        <td style="background:#f9fafb;border-top:1px solid #e5e7eb;padding:20px 32px;text-align:center;">
          <p style="margin:0;font-size:12px;color:#9ca3af;">
            &copy; ' . $year . ' ' . htmlspecialchars($gym_name) . '. All rights reserved.
          </p>
          <p style="margin:6px 0 0;font-size:12px;color:#d1d5db;">
            This is an automated message. Please do not reply directly to this email.
          </p>
        </td>
      </tr>

    </table>
  </td></tr>
</table>
</body>
</html>';

    // ── PHPMailer send ────────────────────────────────────────────────────────
    $mail = new PHPMailer\PHPMailer\PHPMailer(true); // true = throw exceptions on error
    try {
        // Gmail SMTP settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';           // Gmail SMTP server
        $mail->SMTPAuth   = true;
        $mail->Username   = 'parparcristoria902@gmail.com';     // ← replace with your Gmail address
        $mail->Password   = 'znsx uhrb wzcy zpqy';        // ← replace with your Gmail App Password (16 chars)
        $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;                        // TLS port

        // Sender and recipient
        $mail->setFrom('parparcristoria902@gmail.com', $gym_name); // ← same Gmail address
        $mail->addAddress($to_email, $full_name);

        // Email content
        $mail->CharSet = 'UTF-8';                                  // ensure proper encoding so no garbled characters
        $mail->isHTML(true);
        $mail->Subject = 'Account Approved! - ' . $gym_name;       // plain hyphen avoids encoding issues
        $mail->Body    = $html;
        // Plain text fallback for email clients that don't render HTML
        $mail->AltBody = 'Hello ' . $full_name . ', your account at ' . $gym_name
            . ' has been approved. Your username is: ' . $username
            . '. Log in at ' . (isset($_SERVER['HTTP_HOST']) ? 'http://' . $_SERVER['HTTP_HOST'] : $gym_name) . '.';

        $mail->send();
    } catch (Exception $e) {
        // Log the error but don't block the approval — email failure shouldn't roll back the DB update
        error_log('Approval email failed for ' . $to_email . ': ' . $mail->ErrorInfo);
    }
}
?>
