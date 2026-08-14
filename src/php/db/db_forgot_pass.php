<?php
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 1);
ini_set('session.use_strict_mode', 1);
session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/../config/env.php';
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
        $stmt = $pdo_conn->prepare("SELECT `id`, `email_address` FROM `signup` WHERE `id` = :id LIMIT 1");
        $stmt->bindValue(':id', $inputId, PDO::PARAM_STR);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            echo json_encode(['status' => 'error', 'field' => 'id', 'message' => 'ID number not found.']);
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
            echo json_encode(['status' => 'error', 'message' => 'Failed to send OTP. Please try again.']);
            exit;
        }
        // Mask email for display
        $parts       = explode('@', $row['email_address']);
        $maskedLocal = substr($parts[0], 0, 1) . str_repeat('*', max(1, strlen($parts[0]) - 1));
        $maskedEmail = $maskedLocal . '@' . ($parts[1] ?? '');
        echo json_encode(['status' => 'success', 'masked_email' => $maskedEmail, 'expires_in' => 300]);
        exit;
    }

    // STEP 2: Verify OTP
    if ($action === 'verify_otp') {
        $otpInput = trim($_POST['otp'] ?? '');
        if (!isset($_SESSION['fp_otp_hash'], $_SESSION['otp_expires'], $_SESSION['fp_id'])) {
            echo json_encode(['status' => 'error', 'message' => 'Session expired. Please start again.']);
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
            echo json_encode(['status' => 'error', 'message' => 'Unauthorized. Complete OTP verification first.']);
            exit;
        }
        
        // CRITICAL FIX: Add security question attempt rate limiting
        if (!isset($_SESSION['sec_attempts'])) {
            $_SESSION['sec_attempts'] = 0;
        }
        
        $_SESSION['sec_attempts']++;
        
        // Lock after 3 failed attempts
        if ($_SESSION['sec_attempts'] > 3) {
            unset($_SESSION['fp_id'], $_SESSION['otp_verified'], $_SESSION['otp_expires'], $_SESSION['sec_attempts']);
            echo json_encode([
                'status' => 'error',
                'message' => 'Too many failed attempts. Please start the password reset process again.'
            ]);
            exit;
        }
        
        $auth1  = trim($_POST['auth1'] ?? '');
        $auth2  = trim($_POST['auth2'] ?? '');
        $auth3  = trim($_POST['auth3'] ?? '');
        $errors = [];
        if ($auth1 === '') $errors['auth1'] = 'Input field is required.';
        if ($auth2 === '') $errors['auth2'] = 'Input field is required.';
        if ($auth3 === '') $errors['auth3'] = 'Input field is required.';
        if (!empty($errors)) {
            echo json_encode(['status' => 'error', 'errors' => $errors]);
            exit;
        }
        $stmt = $pdo_conn->prepare("SELECT `id`, `username`, `auth1`, `auth2`, `auth3` FROM `signup` WHERE `id` = :id LIMIT 1");
        $stmt->bindValue(':id', $_SESSION['fp_id'], PDO::PARAM_STR);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            echo json_encode(['status' => 'error', 'message' => 'User not found.']);
            exit;
        }
        $m1 = password_verify($auth1, $row['auth1']);
        $m2 = password_verify($auth2, $row['auth2']);
        $m3 = password_verify($auth3, $row['auth3']);
        
        // CRITICAL FIX: Require ALL 3 questions correct (was >= 2)
        if ($m1 && $m2 && $m3) {
            // CRITICAL FIX: Regenerate session BEFORE setting sensitive data
            session_regenerate_id(true);
            $_SESSION['user_id']       = $row['id'];
            $_SESSION['temp_username'] = $row['username'];
            unset($_SESSION['otp_verified'], $_SESSION['fp_id'], $_SESSION['fp_email'],
                  $_SESSION['otp_sent_at'], $_SESSION['otp_expires'], $_SESSION['sec_attempts']);
            echo json_encode(['status' => 'success', 'message' => 'Authentication matched.']);
            exit;
        }
        
        // All questions must be answered correctly
        $fieldErrors = [];
        if (!$m1) $fieldErrors['auth1'] = 'Incorrect answer.';
        if (!$m2) $fieldErrors['auth2'] = 'Incorrect answer.';
        if (!$m3) $fieldErrors['auth3'] = 'Incorrect answer.';
        echo json_encode([
            'status' => 'error',
            'errors' => $fieldErrors,
            'attempts_remaining' => 3 - $_SESSION['sec_attempts']
        ]);
        exit;
    }

    echo json_encode(['status' => 'error', 'message' => 'Unknown action.']);

} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
} finally {
    $pdo_conn = null;
}

// Send OTP Email via PHPMailer
function sendOtpEmail(string $toEmail, string $otp): array {
    require_once __DIR__ . '/../lib/PHPMailer/PHPMailer.php';
    require_once __DIR__ . '/../lib/PHPMailer/SMTP.php';
    require_once __DIR__ . '/../lib/PHPMailer/Exception.php';
    require_once __DIR__ . '/../config/env.php';
    
    $gymName = 'Prem Fitness Gym';
    $mail    = new PHPMailer\PHPMailer\PHPMailer(true);
    try {
        // CRITICAL FIX: Load credentials from environment variables
        $mailHost = env('MAIL_HOST', 'smtp.gmail.com');
        $mailPort = env('MAIL_PORT', 587);
        $mailUsername = env('MAIL_USERNAME');
        $mailPassword = env('MAIL_PASSWORD');
        $mailEncryption = env('MAIL_ENCRYPTION', 'tls');
        
        if (!$mailUsername || !$mailPassword) {
            throw new Exception('Email credentials not configured in .env file');
        }
        
        $mail->isSMTP();
        $mail->Host       = $mailHost;
        $mail->SMTPAuth   = true;
        $mail->Username   = $mailUsername;
        $mail->Password   = $mailPassword;
        $mail->SMTPSecure = ($mailEncryption === 'tls') 
            ? PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS 
            : PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = intval($mailPort);
        $mail->setFrom($mailUsername, $gymName);
        $mail->addAddress($toEmail);
        $mail->isHTML(true);
        $mail->Subject = "Your OTP Code - $gymName";
        $mail->Body    = "
<div style='font-family:Arial,sans-serif;max-width:480px;margin:auto;padding:24px;border:1px solid #e5e7eb;border-radius:8px;'>
  <h2 style='color:#7f1d1d;margin-bottom:8px;'>Password Reset OTP</h2>
  <p style='color:#374151;'>Your one-time password for <strong>{$gymName}</strong>:</p>
  <div style='font-size:2.2rem;font-weight:700;letter-spacing:.4rem;color:#1e3a4a;text-align:center;padding:16px 0;'>{$otp}</div>
  <p style='color:#6b7280;font-size:.85rem;'>Expires in <strong>5 minutes</strong>. Do not share this code.</p>
  <hr style='border:none;border-top:1px solid #e5e7eb;margin:16px 0;'>
  <p style='color:#9ca3af;font-size:.75rem;'>&copy; " . date('Y') . " {$gymName}.</p>
</div>";
        $mail->AltBody = "Your OTP is: {$otp}. Expires in 5 minutes.";
        $mail->send();
        return ['ok' => true];
    } catch (\Exception $e) {
        return ['ok' => false, 'error' => $e->getMessage()];
    }
}
?>
