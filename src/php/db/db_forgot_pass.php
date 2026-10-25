<?php
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 0); // set to 1 in production (HTTPS only)
ini_set('session.use_strict_mode', 1);
session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/../db/db_connection.php';

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
        exit;
    }

    $action = trim($_POST['action'] ?? '');

    // STEP 1: Look up ID and send OTP
    if ($action === 'send_otp') {
        $inputId = trim($_POST['id'] ?? '');
        if ($inputId === '') {
            echo json_encode(['status' => 'error', 'field' => 'id', 'message' => 'Input field is required.']);
            exit;
        }
        $stmt = $pdo_conn->prepare("SELECT `id`, `email_address`, `role`, `status` FROM `signup` WHERE `id` = :id LIMIT 1");
        $stmt->bindValue(':id', $inputId, PDO::PARAM_STR);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            echo json_encode(['status' => 'error', 'field' => 'id', 'message' => 'ID number not found.']);
            exit;
        }
        if ($row['status'] !== 'approved') {
            unset($_SESSION['fp_id'], $_SESSION['fp_email'], $_SESSION['fp_otp_hash'], $_SESSION['otp_sent_at'], $_SESSION['otp_expires'], $_SESSION['otp_verified']);
            echo json_encode(['status' => 'error', 'field' => 'id', 'message' => suspendedAccountMessage($row['role'], $row['status'])]);
            exit;
        }
        // Rate-limit: prevent resend within 60 s
        if (isset($_SESSION['otp_sent_at']) && (time() - $_SESSION['otp_sent_at']) < 60) {
            $wait = 60 - (time() - $_SESSION['otp_sent_at']);
            echo json_encode(['status' => 'error', 'field' => 'id', 'message' => "Please wait {$wait}s before requesting another OTP."]);
            exit;
        }
        // Generate 6-digit OTP
        $otp     = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $otpHash = password_hash($otp, PASSWORD_DEFAULT);
        // Store in session
        $_SESSION['fp_id']        = $row['id'];
        $_SESSION['fp_email']     = $row['email_address'];
        $_SESSION['fp_otp_hash']  = $otpHash;
        $_SESSION['otp_sent_at']  = time();
        $_SESSION['otp_expires']  = time() + 300;
        $_SESSION['otp_verified'] = false;
        // Send email
        $emailResult = sendOtpEmail($row['email_address'], $otp);
        if (!$emailResult['ok']) {
            echo json_encode(['status' => 'error', 'message' => 'Failed to send OTP: ' . ($emailResult['error'] ?? 'Unknown error')]);
            exit;
        }
        // Mask email for display
        $parts       = explode('@', $row['email_address']);
        $maskedLocal = substr($parts[0], 0, 1) . str_repeat('*', max(1, strlen($parts[0]) - 1));
        $maskedEmail = $maskedLocal . '@' . ($parts[1] ?? '');
        require_once __DIR__ . '/../db/db_activity_log.php';
        logActivity($pdo_conn, $row['id'], 'unknown', 'user',
            'OTP Sent', 'Password reset OTP sent via email',
            'update', 'OTP sent to masked email for user ID: ' . $row['id']);
        echo json_encode(['status' => 'success', 'masked_email' => $maskedEmail, 'expires_in' => 300]);
        exit;
    }

    // STEP 1.5: Fetch the user's chosen security questions
    if ($action === 'get_questions') {
        if (empty($_SESSION['otp_verified']) || empty($_SESSION['fp_id'])) {
            echo json_encode(['status' => 'error', 'message' => 'Unauthorized.']);
            exit;
        }
        $statusStmt = $pdo_conn->prepare("SELECT role, status FROM signup WHERE id = :id AND is_deleted = 0 LIMIT 1");
        $statusStmt->execute([':id' => $_SESSION['fp_id']]);
        $status = $statusStmt->fetch(PDO::FETCH_ASSOC);
        if (!$status || $status['status'] !== 'approved') {
            unset($_SESSION['fp_id'], $_SESSION['fp_email'], $_SESSION['otp_verified'], $_SESSION['otp_expires']);
            echo json_encode(['status' => 'error', 'message' => suspendedAccountMessage($status['role'] ?? '', $status['status'] ?? '')]);
            exit;
        }
        $stmt = $pdo_conn->prepare(
            "SELECT s.sq1_id, s.sq2_id, s.sq3_id,
                    q1.question AS q1_text, q2.question AS q2_text, q3.question AS q3_text
             FROM signup s
             LEFT JOIN security_questions q1 ON q1.id = s.sq1_id
             LEFT JOIN security_questions q2 ON q2.id = s.sq2_id
             LEFT JOIN security_questions q3 ON q3.id = s.sq3_id
             WHERE s.id = :id LIMIT 1"
        );
        $stmt->bindValue(':id', $_SESSION['fp_id'], PDO::PARAM_STR);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            echo json_encode(['status' => 'error', 'message' => 'User not found.']);
            exit;
        }
        echo json_encode([
            'status' => 'success',
            'sq1_id' => (string)$row['sq1_id'],
            'sq2_id' => (string)$row['sq2_id'],
            'sq3_id' => (string)$row['sq3_id'],
        ]);
        exit;
    }

    // STEP 2: Verify OTP
    if ($action === 'verify_otp') {
        $otpInput = trim($_POST['otp'] ?? '');
        if (!isset($_SESSION['fp_otp_hash'], $_SESSION['otp_expires'], $_SESSION['fp_id'])) {
            echo json_encode(['status' => 'error', 'message' => 'Session expired. Please start again.']);
            exit;
        }
        $statusStmt = $pdo_conn->prepare("SELECT role, status FROM signup WHERE id = :id AND is_deleted = 0 LIMIT 1");
        $statusStmt->execute([':id' => $_SESSION['fp_id']]);
        $status = $statusStmt->fetch(PDO::FETCH_ASSOC);
        if (!$status || $status['status'] !== 'approved') {
            unset($_SESSION['fp_id'], $_SESSION['fp_email'], $_SESSION['fp_otp_hash'], $_SESSION['otp_expires'], $_SESSION['otp_verified']);
            echo json_encode(['status' => 'error', 'message' => suspendedAccountMessage($status['role'] ?? '', $status['status'] ?? '')]);
            exit;
        }
        
        // CRITICAL FIX: Add OTP attempt rate limiting
        if (!isset($_SESSION['otp_attempts'])) {
            $_SESSION['otp_attempts'] = 0;
            $_SESSION['otp_attempt_time'] = time();
        }
        
        // Reset attempt counter if 15 minutes have passed
        if (time() - $_SESSION['otp_attempt_time'] > 900) {
            $_SESSION['otp_attempts'] = 0;
            $_SESSION['otp_attempt_time'] = time();
        }
        
        // Lock after 3 failed attempts
        if ($_SESSION['otp_attempts'] >= 3) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Too many failed attempts. OTP has been invalidated. Request a new one.'
            ]);
            unset($_SESSION['fp_otp_hash'], $_SESSION['otp_expires'], $_SESSION['fp_id'], $_SESSION['otp_attempts']);
            exit;
        }
        
        if (time() > $_SESSION['otp_expires']) {
            unset($_SESSION['fp_otp_hash'], $_SESSION['otp_expires'], $_SESSION['otp_attempts']);
            echo json_encode(['status' => 'error', 'message' => 'OTP has expired. Request a new one.']);
            exit;
        }
        if ($otpInput === '' || strlen($otpInput) !== 6) {
            $_SESSION['otp_attempts']++;
            echo json_encode([
                'status' => 'error',
                'message' => 'Please enter the 6-digit OTP.',
                'attempts_remaining' => 3 - $_SESSION['otp_attempts']
            ]);
            exit;
        }
        if (!password_verify($otpInput, $_SESSION['fp_otp_hash'])) {
            $_SESSION['otp_attempts']++;
            echo json_encode([
                'status' => 'error',
                'message' => 'Invalid OTP. Please try again.',
                'attempts_remaining' => 3 - $_SESSION['otp_attempts']
            ]);
            exit;
        }
        $_SESSION['otp_verified'] = true;
        unset($_SESSION['fp_otp_hash'], $_SESSION['otp_attempts'], $_SESSION['otp_attempt_time']);

        // Log OTP verified
        require_once __DIR__ . '/../db/db_activity_log.php';
        logActivity($pdo_conn, $_SESSION['fp_id'] ?? 0, 'unknown',
            'user', 'OTP Verified', 'OTP verified during forgot password',
            'update', 'User ID: ' . ($_SESSION['fp_id'] ?? '') . ' completed OTP verification for password reset');

        // Fetch username to return to front-end for display
        $stmt2 = $pdo_conn->prepare("SELECT `username` FROM `signup` WHERE `id` = :id LIMIT 1");
        $stmt2->bindValue(':id', $_SESSION['fp_id'], PDO::PARAM_STR);
        $stmt2->execute();
        $uRow = $stmt2->fetch(PDO::FETCH_ASSOC);

        echo json_encode([
            'status'   => 'success',
            'message'  => 'OTP verified.',
            'user_id'  => $_SESSION['fp_id'],
            'username' => $uRow['username'] ?? ''
        ]);
        exit;
    }

    // STEP 3: Verify Security Questions
    if ($action === 'verify_security') {
        if (empty($_SESSION['otp_verified']) || empty($_SESSION['fp_id'])) {
            echo json_encode([
                'status' => 'error',
                'code' => 'OTP_VERIFICATION_REQUIRED',
                'message' => 'Your verification session has expired. Start the password reset process again.'
            ]);
            exit;
        }
        $statusStmt = $pdo_conn->prepare("SELECT role, status FROM signup WHERE id = :id AND is_deleted = 0 LIMIT 1");
        $statusStmt->execute([':id' => $_SESSION['fp_id']]);
        $status = $statusStmt->fetch(PDO::FETCH_ASSOC);
        if (!$status || $status['status'] !== 'approved') {
            unset($_SESSION['fp_id'], $_SESSION['fp_email'], $_SESSION['otp_verified'], $_SESSION['otp_expires'], $_SESSION['sec_attempts']);
            echo json_encode(['status' => 'error', 'message' => suspendedAccountMessage($status['role'] ?? '', $status['status'] ?? '')]);
            exit;
        }
        
        // CRITICAL FIX: Add security question attempt rate limiting
        if (!isset($_SESSION['sec_attempts'])) {
            $_SESSION['sec_attempts'] = 0;
        }
        
        // Lock after 3 failed attempts (check BEFORE incrementing)
        if ($_SESSION['sec_attempts'] >= 3) {
            unset($_SESSION['fp_id'], $_SESSION['otp_verified'], $_SESSION['otp_expires'], $_SESSION['sec_attempts']);
            echo json_encode([
                'status' => 'error',
                'code' => 'SECURITY_ATTEMPTS_EXCEEDED',
                'message' => 'Too many failed attempts. Please start the password reset process again.'
            ]);
            exit;
        }
        
        $_SESSION['sec_attempts']++;
        
        $sq1_id = trim((string)($_POST['sq1_id'] ?? ''));
        $sq2_id = trim((string)($_POST['sq2_id'] ?? ''));
        $sq3_id = trim((string)($_POST['sq3_id'] ?? ''));
        $auth1  = trim((string)($_POST['auth1'] ?? ''));
        $auth2  = trim((string)($_POST['auth2'] ?? ''));
        $auth3  = trim((string)($_POST['auth3'] ?? ''));
        $errors = [];
        foreach (['sq1_id' => $sq1_id, 'sq2_id' => $sq2_id, 'sq3_id' => $sq3_id] as $field => $questionId) {
            if (!in_array($questionId, ['1', '2', '3', '4', '5'], true)) $errors[$field] = 'Please select a valid security question.';
        }
        $questionIds = ['sq1_id' => $sq1_id, 'sq2_id' => $sq2_id, 'sq3_id' => $sq3_id];
        $questionCounts = array_count_values(array_filter(
            $questionIds,
            static fn($id) => in_array($id, ['1', '2', '3', '4', '5'], true)
        ));
        foreach ($questionIds as $field => $questionId) {
            if (
                in_array($questionId, ['1', '2', '3', '4', '5'], true)
                && $questionCounts[$questionId] > 1
            ) {
                $errors[$field] = 'Each security question must be different.';
            }
        }
        if ($auth1 === '') $errors['auth1'] = 'Input field is required.';
        if ($auth2 === '') $errors['auth2'] = 'Input field is required.';
        if ($auth3 === '') $errors['auth3'] = 'Input field is required.';
        if (!empty($errors)) {
            echo json_encode(['status' => 'error', 'errors' => $errors]);
            exit;
        }
        $stmt = $pdo_conn->prepare("SELECT `id`, `username`, `auth1`, `auth2`, `auth3`, `sq1_id`, `sq2_id`, `sq3_id` FROM `signup` WHERE `id` = :id LIMIT 1");
        $stmt->bindValue(':id', $_SESSION['fp_id'], PDO::PARAM_STR);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            echo json_encode(['status' => 'error', 'message' => 'User not found.']);
            exit;
        }
        $questionMatches = [
            $sq1_id === (string)$row['sq1_id'],
            $sq2_id === (string)$row['sq2_id'],
            $sq3_id === (string)$row['sq3_id'],
        ];
        $answerMatches = [
            $questionMatches[0] && password_verify($auth1, $row['auth1']),
            $questionMatches[1] && password_verify($auth2, $row['auth2']),
            $questionMatches[2] && password_verify($auth3, $row['auth3']),
        ];
        
        $correctCount = (int)$answerMatches[0] + (int)$answerMatches[1] + (int)$answerMatches[2];
        
        // Require at least 2 out of 3 correct
        if ($correctCount >= 2) {
            session_regenerate_id(true);
            $_SESSION['user_id']       = $row['id'];
            $_SESSION['temp_username'] = $row['username'];
            $_SESSION['temp_email']    = $_SESSION['fp_email'] ?? '';
            unset($_SESSION['otp_verified'], $_SESSION['fp_id'], $_SESSION['fp_email'],
                  $_SESSION['otp_sent_at'], $_SESSION['otp_expires'], $_SESSION['sec_attempts']);

            // Log security questions passed
            require_once __DIR__ . '/../db/db_activity_log.php';
            logActivity($pdo_conn, $row['id'], $row['username'],
                'user', 'Security Questions Verified', 'Security questions passed during password reset',
                'update', $row['username'] . ' verified security questions for password reset');

            echo json_encode(['status' => 'success', 'message' => 'Authentication matched.']);
            exit;
        }
        
        // Less than 2 complete question-and-answer pairs correct.
        $fieldErrors = [];
        foreach ([1, 2, 3] as $index) {
            $position = $index - 1;
            if (!$questionMatches[$position]) {
                $fieldErrors['sq' . $index . '_id'] = 'Select the question registered for this account.';
            } elseif (!$answerMatches[$position]) {
                $fieldErrors['auth' . $index] = 'Incorrect answer.';
            }
        }
        echo json_encode([
            'status' => 'error',
            'errors' => $fieldErrors,
            'attempts_remaining' => max(0, 3 - $_SESSION['sec_attempts'])
        ]);
        exit;
    }

    echo json_encode(['status' => 'error', 'message' => 'Unknown action.']);

} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
} finally {
    $pdo_conn = null;
}

function suspendedAccountMessage(string $role, string $status): string {
    return 'This account is blocked.';
}

// Send OTP Email via PHPMailer
function sendOtpEmail(string $toEmail, string $otp): array {
    require_once __DIR__ . '/../lib/PHPMailer/PHPMailer.php';
    require_once __DIR__ . '/../lib/PHPMailer/SMTP.php';
    require_once __DIR__ . '/../lib/PHPMailer/Exception.php';

    $gymName      = 'Prem Fitness Gym';
    $mailUsername = 'parmindercristoria@gmail.com'; // your Gmail address
    $mailPassword = str_replace(' ', '', 'twyo ttcc wsyr dpok'); // Gmail app password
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
        $mail->Subject = "Your OTP Code - $gymName";
        $mail->Body    = "<!DOCTYPE html><html lang='en'><head><meta charset='UTF-8'></head>
<body style='margin:0;padding:0;background:#f3f4f6;font-family:Arial,sans-serif;'>
<table width='100%' cellpadding='0' cellspacing='0' style='background:#f3f4f6;padding:40px 0;'>
  <tr><td align='center'>
    <table width='560' cellpadding='0' cellspacing='0' style='background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,.08);'>
      <tr><td style='background:#7f1d1d;padding:28px 32px;text-align:center;'>
        <h1 style='margin:0;color:#fff;font-size:22px;font-weight:700;'>{$gymName}</h1>
        <p style='margin:6px 0 0;color:#fca5a5;font-size:13px;'>Password Reset</p>
      </td></tr>
      <tr><td style='padding:32px 32px 8px;'>
        <h2 style='margin:0 0 8px;font-size:20px;color:#111827;'>Your OTP Code</h2>
        <p style='margin:0;font-size:14px;color:#374151;line-height:1.7;'>Use the one-time password below to reset your password for <strong>{$gymName}</strong>.</p>
      </td></tr>
      <tr><td style='padding:8px 32px 24px;'>
        <div style='background:#f9fafb;border:1px solid #e5e7eb;border-radius:8px;padding:24px 20px;text-align:center;'>
          <p style='margin:0 0 8px;font-size:12px;font-weight:700;color:#9ca3af;text-transform:uppercase;letter-spacing:.05em;'>One-Time Password</p>
          <div style='font-size:2.2rem;font-weight:700;letter-spacing:.4rem;color:#7f1d1d;'>{$otp}</div>
          <p style='margin:12px 0 0;font-size:12px;color:#6b7280;'>Expires in <strong>5 minutes</strong>. Do not share this code.</p>
        </div>
      </td></tr>
      <tr><td style='background:#f9fafb;border-top:1px solid #e5e7eb;padding:20px 32px;text-align:center;'>
        <p style='margin:0;font-size:12px;color:#9ca3af;'>&copy; " . date('Y') . " {$gymName}. All rights reserved.</p>
      </td></tr>
    </table>
  </td></tr>
</table>
</body></html>";
        $mail->AltBody = "Your OTP is: {$otp}. Expires in 5 minutes.";
        $mail->send();
        return ['ok' => true];
    } catch (\Exception $e) {
        error_log('[OTP Mailer Error] ' . $e->getMessage());
        return ['ok' => false, 'error' => $e->getMessage()];
    }
}
?>
