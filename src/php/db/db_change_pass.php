<?php
header('Content-Type: application/json'); // Set JSON response format
try {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        require_once __DIR__ . '/../db/db_connection.php';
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
                'message' => 'Unauthorized or session expired. Please re-verify via Forgot Password.'
            ]);
            exit;
        }
        $user_id = (int) $_SESSION['user_id'];
        // Sanitize input data
        $password = trim($_POST['password']);
        $re_password = trim($_POST['re-password']);
        // Prevent password reuse (security measure)
        $stmt = $pdo_conn->prepare("SELECT password FROM signup WHERE id = :id");
        $stmt->bindValue(':id', $user_id, PDO::PARAM_INT);
        $stmt->execute();
        $currentHash = $stmt->fetch(PDO::FETCH_COLUMN);
        if ($currentHash && password_verify($password, $currentHash)) {
            echo json_encode(['status' => 'error', 'message' => 'New password must be different from your current password.']);
            exit;
        }
        // Update password in database
        $hpass = password_hash($password, PASSWORD_DEFAULT);
        $sql = "UPDATE `signup` SET `password` = :password WHERE `id` = :id";
        $stmt = $pdo_conn->prepare($sql);
        $stmt->bindValue(':password', $hpass, PDO::PARAM_STR);
        $stmt->bindValue(':id', $user_id, PDO::PARAM_INT);
        if ($stmt->execute() && $stmt->rowCount() > 0) {
            // Fetch email for notification — prefer session-stored email (set during forgot-password flow)
            // to avoid hitting a scrubbed @deleted.local address on archived accounts
            $userEmail = $_SESSION['temp_email'] ?? null;
            if (!$userEmail) {
                $stmtEmail = $pdo_conn->prepare("SELECT email_address FROM signup WHERE id = :id LIMIT 1");
                $stmtEmail->bindValue(':id', $user_id, PDO::PARAM_INT);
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

            // Clear temporary session data after successful password change
            unset($_SESSION['user_id']);
            unset($_SESSION['temp_username']);
            unset($_SESSION['temp_email']);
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
    $mailPassword = 'twyo ttcc wsyr dpok';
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
        $mail->Body    = "
<div style='font-family:Arial,sans-serif;max-width:480px;margin:auto;padding:24px;border:1px solid #e5e7eb;border-radius:8px;'>
  <h2 style='color:#7f1d1d;margin-bottom:8px;'>Password Changed</h2>
  <p style='color:#374151;'>Your password for <strong>{$gymName}</strong> has been changed successfully.</p>
  <p style='color:#374151;'>The change was made on <strong>" . date('F j, Y \a\t g:i A') . "</strong>.</p>
  <p style='color:#6b7280;font-size:.85rem;'>If you did not make this change, please contact support immediately.</p>
  <hr style='border:none;border-top:1px solid #e5e7eb;margin:16px 0;'>
  <p style='color:#9ca3af;font-size:.75rem;'>&copy; " . date('Y') . " {$gymName}.</p>
</div>";
        $mail->AltBody = "Your password for {$gymName} was changed on " . date('F j, Y \a\t g:i A') . ". If you did not do this, contact support immediately.";
        $mail->send();
        return ['ok' => true];
    } catch (\Exception $e) {
        error_log('[Password Change Mailer Error] ' . $e->getMessage());
        return ['ok' => false, 'error' => $e->getMessage()];
    }
}
?>
