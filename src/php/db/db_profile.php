<?php
// Backend for My Profile and Settings pages
// Handles: get profile, update personal info, change password

session_start();
require_once __DIR__ . '/roles.php';
requireLogin();

header('Content-Type: application/json');
require_once __DIR__ . '/db_connection.php';

try {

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
    // Duplicate entry (email_address unique constraint)
    if ($e->getCode() === '23000' || strpos($e->getMessage(), '1062') !== false) {
        echo json_encode(['status' => 'error', 'field' => 'email', 'message' => 'Email address is already in use.']);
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
    } catch (\Exception $e) {
        error_log('[Settings Password Change Mailer Error] ' . $e->getMessage());
    }
}
?>
