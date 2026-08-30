<?php
// Backend for My Profile and Settings pages
// Handles: get profile, update personal info, change password

session_start();
require_once __DIR__ . '/roles.php';
requireLogin();

header('Content-Type: application/json');
require_once __DIR__ . '/db_connection.php';

try {

    // ── GET: check if a plain-text password is already used by any account ──
    if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['check_password'])) {
        $plain = trim($_GET['password'] ?? '');
        if ($plain === '') {
            echo json_encode(['status' => 'success', 'exists' => false]);
            exit;
        }
        // Exclude the current user so they can keep their own password (handled by reuse check later)
        $stmt = $pdo_conn->prepare("SELECT password FROM signup WHERE is_deleted = 0 AND id != :id");
        $stmt->bindValue(':id', $_SESSION['user_id']);
        $stmt->execute();
        $exists = false;
        while ($hash = $stmt->fetchColumn()) {
            if (password_verify($plain, $hash)) { $exists = true; break; }
        }
        echo json_encode(['status' => 'success', 'exists' => $exists]);
        exit;
    }

    // ── GET profile data ──────────────────────────────────────────────────
    if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['get'])) {
        $stmt = $pdo_conn->prepare(
            "SELECT id, first_name, middle_initial, last_name, ex_name, sex, birthdate, age,
                    purok, barangay, city, province, country, zip_code,
                    email_address, username, role, status, created_time
             FROM signup WHERE id = :id AND is_deleted = 0 LIMIT 1"
        );
        $stmt->bindValue(':id', $_SESSION['user_id']);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            echo json_encode(['status' => 'error', 'message' => 'User not found.']);
            exit;
        }
        echo json_encode(['status' => 'success', 'user' => $user]);
        exit;
    }

    // ── POST: update personal info ────────────────────────────────────────
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update_profile') {
        $first_name     = htmlspecialchars(trim($_POST['first_name']     ?? ''));
        $last_name      = htmlspecialchars(trim($_POST['last_name']      ?? ''));
        $middle_initial = htmlspecialchars(trim($_POST['middle_initial'] ?? ''));
        $ex_name        = htmlspecialchars(trim($_POST['ex_name']        ?? ''));
        $sex            = htmlspecialchars(trim($_POST['sex']            ?? ''));
        $birthdate      = trim($_POST['birthdate'] ?? '');
        $age            = (int)($_POST['age'] ?? 0);
        $purok          = htmlspecialchars(trim($_POST['purok']          ?? ''));
        $barangay       = htmlspecialchars(trim($_POST['barangay']       ?? ''));
        $city           = htmlspecialchars(trim($_POST['city']           ?? ''));
        $province       = htmlspecialchars(trim($_POST['province']       ?? ''));
        $country        = htmlspecialchars(trim($_POST['country']        ?? ''));
        $zip_code       = htmlspecialchars(trim($_POST['zip_code']       ?? ''));
        $email_address  = htmlspecialchars(trim($_POST['email_address']  ?? ''));

        $stmt = $pdo_conn->prepare(
            "UPDATE signup SET
                first_name = :fn, last_name = :ln, middle_initial = :mi, ex_name = :en,
                sex = :sex, birthdate = :bd, age = :age,
                purok = :purok, barangay = :barangay, city = :city,
                province = :province, country = :country, zip_code = :zip,
                email_address = :email
             WHERE id = :id AND is_deleted = 0"
        );
        $stmt->execute([
            ':fn' => $first_name, ':ln' => $last_name, ':mi' => $middle_initial,
            ':en' => $ex_name,    ':sex' => $sex,       ':bd' => $birthdate,
            ':age' => $age,       ':purok' => $purok,   ':barangay' => $barangay,
            ':city' => $city,     ':province' => $province, ':country' => $country,
            ':zip' => $zip_code,  ':email' => $email_address, ':id' => $_SESSION['user_id'],
        ]);

        // Log the profile update
        require_once __DIR__ . '/db_activity_log.php';
        logActivity($pdo_conn, $_SESSION['user_id'], $_SESSION['username'],
            $_SESSION['user_role'] ?? 'user', 'Profile Updated', 'Updated personal information',
            'update', $_SESSION['username'] . ' updated their profile');

        echo json_encode(['status' => 'success', 'message' => 'Profile updated successfully.']);
        exit;
    }

    // ── POST: change password ─────────────────────────────────────────────
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'change_password') {
        $current  = trim($_POST['current_password']  ?? '');
        $new      = trim($_POST['new_password']      ?? '');
        $confirm  = trim($_POST['confirm_password']  ?? '');

        if (empty($current) || empty($new) || empty($confirm)) {
            echo json_encode(['status' => 'error', 'message' => 'All password fields are required.']);
            exit;
        }
        if ($new !== $confirm) {
            echo json_encode(['status' => 'error', 'message' => 'New passwords do not match.']);
            exit;
        }
        if (strlen($new) < 8) {
            echo json_encode(['status' => 'error', 'message' => 'Password must be at least 8 characters.']);
            exit;
        }

        // Verify current password
        $stmt = $pdo_conn->prepare("SELECT password FROM signup WHERE id = :id LIMIT 1");
        $stmt->bindValue(':id', $_SESSION['user_id']);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row || !password_verify($current, $row['password'])) {
            echo json_encode(['status' => 'error', 'message' => 'Current password is incorrect.']);
            exit;
        }

        // Prevent password reuse
        if (password_verify($new, $row['password'])) {
            echo json_encode(['status' => 'error', 'message' => 'New password must be different from your current password.']);
            exit;
        }

        // Check if the new password is already used by another account
        $allStmt = $pdo_conn->prepare("SELECT password FROM signup WHERE is_deleted = 0 AND id != :id");
        $allStmt->bindValue(':id', $_SESSION['user_id']);
        $allStmt->execute();
        while ($existingHash = $allStmt->fetchColumn()) {
            if (password_verify($new, $existingHash)) {
                echo json_encode(['status' => 'error', 'message' => 'This password is already in use by another account. Please choose a unique password.']);
                exit;
            }
        }

        // Update to new hashed password
        $hashed = password_hash($new, PASSWORD_DEFAULT);
        $stmt = $pdo_conn->prepare("UPDATE signup SET password = :pw WHERE id = :id");
        $stmt->bindValue(':pw', $hashed);
        $stmt->bindValue(':id', $_SESSION['user_id']);
        $stmt->execute();

        require_once __DIR__ . '/db_activity_log.php';
        logActivity($pdo_conn, $_SESSION['user_id'], $_SESSION['username'],
            $_SESSION['user_role'] ?? 'user', 'Password Changed', 'Changed account password',
            'update', $_SESSION['username'] . ' changed their password');

        // Send email notification to the registered email address
        $stmtEmail = $pdo_conn->prepare("SELECT email_address FROM signup WHERE id = :id LIMIT 1");
        $stmtEmail->bindValue(':id', $_SESSION['user_id']);
        $stmtEmail->execute();
        $userEmail = $stmtEmail->fetchColumn();
        if ($userEmail) {
            sendSettingsPasswordChangedEmail($userEmail);
        }

        echo json_encode(['status' => 'success', 'message' => 'Password changed successfully.']);
        exit;
    }

    echo json_encode(['status' => 'error', 'message' => 'Invalid request.']);

} catch (PDOException $e) {
    // Duplicate entry — parse the constraint name to give a precise field message
    if ($e->getCode() === '23000' || strpos($e->getMessage(), '1062') !== false) {
        $msg = $e->getMessage();
        if (strpos($msg, 'username') !== false) {
            echo json_encode(['status' => 'error', 'field' => 'username', 'message' => 'Username is already in use.']);
        } else {
            echo json_encode(['status' => 'error', 'field' => 'email', 'message' => 'Email address is already in use.']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'An error occurred. Please try again.']);
    }
} finally {
    $pdo_conn = null;
}

function sendSettingsPasswordChangedEmail(string $toEmail): void {
    require_once __DIR__ . '/../lib/PHPMailer/PHPMailer.php';
    require_once __DIR__ . '/../lib/PHPMailer/SMTP.php';
    require_once __DIR__ . '/../lib/PHPMailer/Exception.php';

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
    } catch (\Exception $e) {
        error_log('[Settings Password Change Mailer Error] ' . $e->getMessage());
    }
}
?>
