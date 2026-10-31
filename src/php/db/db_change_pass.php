<?php
header('Content-Type: application/json'); // Set JSON response format
try {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        require_once __DIR__ . '/../db/db_connection.php';
            require_once __DIR__ . '/../lib/PasswordPolicy.php';
        // SECURITY CONFIGURATIONS (must match forgot password flow)
        ini_set('session.cookie_httponly', 1);
        ini_set('session.use_strict_mode', 1);  
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
        // Validate required input fields
        $required_fields = ['password', 're-password'];
        $missing_fields = [];
        foreach ($required_fields as $field) {
            if (!isset($_POST[$field]) || trim($_POST[$field]) == '') {
                $missing_fields[] = $field;
            }
        }
        if (!empty($missing_fields)) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Missing required fields: ' . implode(', ', $missing_fields)
            ]);
            exit;
        }
        // Verify user authorization (must come from forgot password process)
        if (!isset($_SESSION['user_id']) || !isset($_SESSION['temp_username'])) {
            echo json_encode([
                'status' => 'error',
                'code' => 'RESET_SESSION_REQUIRED',
                'message' => 'Unauthorized or session expired. Please re-verify via Forgot Password.'
            ]);
            exit;
        }
        $user_id = (string) $_SESSION['user_id'];
        $statusStmt = $pdo_conn->prepare('SELECT role, status FROM signup WHERE id = :id AND is_deleted = 0 LIMIT 1');
        $statusStmt->execute([':id' => $user_id]);
        $status = $statusStmt->fetch(PDO::FETCH_ASSOC);
        if (!$status || $status['status'] !== 'approved') {
            $message = ($status['role'] ?? '') === 'super_admin' && ($status['status'] ?? '') === 'blocked'
                ? 'Your account has been suspended because a new Super Admin has been assigned.'
                : 'Account is blocked. You cannot change your password.';
            echo json_encode(['status' => 'error', 'field' => 'password', 'message' => $message]);
            exit;
        }
        // Sanitize input data
        $password = trim($_POST['password']);
        $re_password = trim($_POST['re-password']);
        if (strlen($password) < 8 || strlen($password) > 12) {
            echo json_encode(['status' => 'error', 'field' => 'password', 'message' => 'Password must be 8-12 characters.']);
            exit;
        }
        if ($password !== $re_password) {
            echo json_encode(['status' => 'error', 'field' => 're-password', 'message' => 'Passwords do not match.']);
            exit;
        }
        // Prevent password reuse (security measure)
        $stmt = $pdo_conn->prepare("SELECT password FROM signup WHERE id = :id");
        $stmt->bindValue(':id', $user_id, PDO::PARAM_STR);
        $stmt->execute();
        $currentHash = $stmt->fetch(PDO::FETCH_COLUMN);
        if ($currentHash && password_verify($password, $currentHash)) {
            echo json_encode(['status' => 'error', 'field' => 'password', 'message' => 'New password cannot be the same as your current password.']);
            exit;
        }
        if (passwordIsUsed($pdo_conn, $password, (string) $user_id)) {
            echo json_encode(['status' => 'error', 'field' => 'password', 'message' => PASSWORD_IN_USE_MESSAGE]);
            exit;
        }
        // Update password in database
        $hpass = password_hash($password, PASSWORD_DEFAULT);
        $sql = "UPDATE `signup` SET `password` = :password WHERE `id` = :id";
        $stmt = $pdo_conn->prepare($sql);
        $stmt->bindValue(':password', $hpass, PDO::PARAM_STR);
            $stmt->bindValue(':id', $user_id, PDO::PARAM_STR);
        if ($stmt->execute() && $stmt->rowCount() > 0) {
            // Fetch email for notification — prefer session-stored email (set during forgot-password flow)
            // to avoid hitting a scrubbed @deleted.local address on archived accounts
            $userEmail = $_SESSION['temp_email'] ?? null;
            if (!$userEmail) {
                $stmtEmail = $pdo_conn->prepare("SELECT email_address FROM signup WHERE id = :id LIMIT 1");
                $stmtEmail->bindValue(':id', $user_id, PDO::PARAM_STR);
                $stmtEmail->execute();
                $userEmail = $stmtEmail->fetchColumn() ?: null;
            }

            // Send password change confirmation email
            $mailResult = ['ok' => false, 'error' => 'No email found'];
            if ($userEmail) {
                $mailResult = sendPasswordChangedEmail($userEmail);
            }
            // Write result to log file for debugging
            file_put_contents(
                __DIR__ . '/mail_debug.log',
                date('Y-m-d H:i:s') . ' | email: ' . $userEmail . ' | ok: ' . ($mailResult['ok'] ? 'true' : 'false') . ' | error: ' . ($mailResult['error'] ?? 'none') . PHP_EOL,
                FILE_APPEND
            );

            // Capture username before clearing the session
            $logUsername = $_SESSION['temp_username'] ?? 'unknown';

            // Clear session data after successful password change
            unset($_SESSION['user_id']);
            unset($_SESSION['temp_username']);
            unset($_SESSION['temp_email']);

            // Log the password reset via forgot password
            require_once __DIR__ . '/../db/db_activity_log.php';
            logActivity($pdo_conn, $user_id, $logUsername,
                'user', 'Password Reset', 'Password changed via forgot password flow',
                'update', 'User ID: ' . $user_id . ' reset their password via forgot password');

            echo json_encode([
                'status' => 'success',
                'message' => 'Password changed successfully.',
                'mail_sent' => $mailResult['ok'],
                'mail_error' => $mailResult['ok'] ? null : ($mailResult['error'] ?? 'unknown')
            ]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'No changes applied or database update failed.']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
    }
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
} finally {
    $pdo_conn = null;
}

function sendPasswordChangedEmail(string $toEmail): array {
    require_once __DIR__ . '/../lib/PHPMailer/PHPMailer.php';
    require_once __DIR__ . '/../lib/PHPMailer/SMTP.php';
    require_once __DIR__ . '/../lib/PHPMailer/Exception.php';

    date_default_timezone_set('Asia/Manila');
    $gymName      = 'Prem Fitness Gym';
    $mailUsername = 'parmindercristoria@gmail.com';
    $mailPassword = str_replace(' ', '', 'twyo ttcc wsyr dpok');
    $mail         = new PHPMailer\PHPMailer\PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = $mailUsername;
        $mail->Password   = $mailPassword;
        $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->setFrom($mailUsername, $gymName);
        $mail->addAddress($toEmail);
        $mail->isHTML(true);
        $mail->Subject = "Password Changed Successfully - $gymName";
        $mail->Body    = "<!DOCTYPE html><html lang='en'><head><meta charset='UTF-8'></head>
<body style='margin:0;padding:0;background:#f3f4f6;font-family:Arial,sans-serif;'>
<table width='100%' cellpadding='0' cellspacing='0' style='background:#f3f4f6;padding:40px 0;'>
  <tr><td align='center'>
    <table width='560' cellpadding='0' cellspacing='0' style='background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,.08);'>
      <tr><td style='background:#7f1d1d;padding:28px 32px;text-align:center;'>
        <h1 style='margin:0;color:#fff;font-size:22px;font-weight:700;'>{$gymName}</h1>
        <p style='margin:6px 0 0;color:#fca5a5;font-size:13px;'>Security Notification</p>
      </td></tr>
      <tr><td style='padding:32px 32px 8px;'>
        <h2 style='margin:0 0 8px;font-size:20px;color:#111827;'>Password Changed</h2>
        <p style='margin:0;font-size:14px;color:#374151;line-height:1.7;'>Your password for <strong>{$gymName}</strong> has been changed successfully.</p>
        <p style='margin:12px 0 0;font-size:14px;color:#374151;line-height:1.7;'>The change was made on <strong>" . date('F j, Y \a\t g:i A') . "</strong>.</p>
      </td></tr>
      <tr><td style='padding:8px 32px 24px;'>
        <div style='background:#f9fafb;border-left:4px solid #7f1d1d;border-radius:6px;padding:14px 16px;'>
          <p style='margin:0;font-size:13px;color:#374151;line-height:1.6;'>If you did not make this change, please contact support immediately.</p>
        </div>
      </td></tr>
      <tr><td style='background:#f9fafb;border-top:1px solid #e5e7eb;padding:20px 32px;text-align:center;'>
        <p style='margin:0;font-size:12px;color:#9ca3af;'>&copy; " . date('Y') . " {$gymName}. All rights reserved.</p>
      </td></tr>
    </table>
  </td></tr>
</table>
</body></html>";
        $mail->AltBody = "Your password for {$gymName} was changed on " . date('F j, Y \a\t g:i A') . ". If you did not do this, contact support immediately.";
        $mail->send();
        return ['ok' => true];
    } catch (\Exception $e) {
        error_log('[Password Change Mailer Error] ' . $e->getMessage());
        return ['ok' => false, 'error' => $e->getMessage()];
    }
}
?>
