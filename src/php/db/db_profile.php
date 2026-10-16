<?php
// Backend for My Profile and Settings pages
// Handles: get profile, update personal info, change password

session_start();
require_once __DIR__ . '/roles.php';
requireLogin();

header('Content-Type: application/json');
require_once __DIR__ . '/db_connection.php';
require_once __DIR__ . '/../lib/PasswordPolicy.php';

try {

    // Complete the first-login setup in one transaction so partial setup cannot
    // clear the account gate or leave profile credentials out of sync.
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'complete_first_login_setup') {
        requireNotSuspended($pdo_conn);
        $userId = (string) $_SESSION['user_id'];
        $firstName = trim($_POST['first_name'] ?? '');
        $lastName = trim($_POST['last_name'] ?? '');
        $middleInitial = trim($_POST['middle_initial'] ?? '');
        $extensionName = trim($_POST['extension_name'] ?? '');
        $sex = trim($_POST['sex'] ?? '');
        $birthdate = trim($_POST['birthdate'] ?? '');
        $age = (int) ($_POST['age'] ?? 0);
        $email = trim($_POST['email'] ?? '');
        $purok = trim($_POST['purok'] ?? '');
        $barangay = trim($_POST['barangay'] ?? '');
        $city = trim($_POST['city'] ?? '');
        $province = trim($_POST['province'] ?? '');
        $country = trim($_POST['country'] ?? '');
        $zip = trim($_POST['zip_code'] ?? '');
        $newPassword = trim($_POST['new_password'] ?? '');
        $confirmPassword = trim($_POST['confirm_password'] ?? '');
        $questionIds = [(int) ($_POST['sq1_id'] ?? 0), (int) ($_POST['sq2_id'] ?? 0), (int) ($_POST['sq3_id'] ?? 0)];
        $answers = [trim($_POST['auth1'] ?? ''), trim($_POST['auth2'] ?? ''), trim($_POST['auth3'] ?? '')];
        $errors = [];

        foreach (['first_name' => $firstName, 'last_name' => $lastName, 'sex' => $sex, 'birthdate' => $birthdate,
                  'email' => $email, 'purok' => $purok, 'barangay' => $barangay, 'city' => $city,
                  'province' => $province, 'country' => $country, 'zip_code' => $zip,
                  'new_password' => $newPassword, 'confirm_password' => $confirmPassword] as $field => $value) {
            if ($value === '') $errors[$field] = 'Input field required.';
        }
        if (!in_array($sex, ['Male', 'Female'], true)) $errors['sex'] = 'Please select a valid Sex.';
        $birth = DateTime::createFromFormat('Y-m-d', $birthdate);
        if (!$birth || $birth->format('Y-m-d') !== $birthdate || $birth > new DateTime('today')) $errors['birthdate'] = 'Please enter a valid birthdate.';
        if ($birth) {
            $age = $birth->diff(new DateTime('today'))->y;
        }
        if ($age < 18 || $age > 120) $errors['age'] = 'Age must be between 18 and 120.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Enter a valid email address.';
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailStmt = $pdo_conn->prepare('SELECT 1 FROM signup WHERE email_address = :email AND id != :id AND is_deleted = 0 LIMIT 1');
            $emailStmt->execute([':email' => $email, ':id' => $userId]);
            if ($emailStmt->fetchColumn()) $errors['email'] = 'Email already exists.';
        }
        if (strlen($newPassword) < 8 || strlen($newPassword) > 20 || !preg_match('/[A-Z]/', $newPassword) || !preg_match('/[a-z]/', $newPassword) || !preg_match('/\d/', $newPassword) || !preg_match('/[\W_]/', $newPassword) || preg_match('/\s/', $newPassword)) {
            $errors['new_password'] = 'Password must be 8-20 characters with uppercase, lowercase, number, and special character.';
        }
        if ($newPassword !== $confirmPassword) $errors['confirm_password'] = 'Passwords do not match.';
        $duplicateQuestionIds = [];
        $questionIdCounts = array_count_values(array_filter($questionIds, fn($id) => $id > 0));
        foreach ($questionIds as $index => $questionId) {
            if ($questionId > 0 && ($questionIdCounts[$questionId] ?? 0) > 1) {
                $duplicateQuestionIds[] = 'sq' . ($index + 1) . '_id';
            }
        }
        if ($duplicateQuestionIds !== []) {
            foreach (array_unique($duplicateQuestionIds) as $field) {
                $errors[$field] = 'Each security question must be different.';
            }
        }
        if (count(array_unique(array_filter($questionIds, fn($id) => $id > 0))) !== 3 || array_diff($questionIds, [1, 2, 3, 4, 5])) {
            foreach ($questionIds as $index => $questionId) {
                if ($questionId > 0 && in_array($questionId, [1, 2, 3, 4, 5], true)) {
                    $errors['sq' . ($index + 1) . '_id'] = 'Each security question must be different.';
                }
            }
        }
        foreach ($answers as $index => $answer) if ($answer === '') $errors['auth' . ($index + 1)] = 'Input field required.';

        $currentStmt = $pdo_conn->prepare('SELECT password, force_setup FROM signup WHERE id = :id AND is_deleted = 0 LIMIT 1');
        $currentStmt->execute([':id' => $userId]);
        $current = $currentStmt->fetch(PDO::FETCH_ASSOC);
        if (!$current || !(int) $current['force_setup']) {
            echo json_encode(['status' => 'error', 'message' => 'First-login setup is not required.']);
            exit;
        }
        if (password_verify($newPassword, $current['password'])) $errors['new_password'] = 'New password must be different from your current password.';
        if ($newPassword !== '' && passwordIsUsed($pdo_conn, $newPassword, $userId)) $errors['new_password'] = PASSWORD_IN_USE_MESSAGE;
        if ($errors) {
            echo json_encode(['status' => 'error', 'errors' => $errors]);
            exit;
        }

        $pdo_conn->beginTransaction();
        $update = $pdo_conn->prepare('UPDATE signup SET first_name = :first_name, last_name = :last_name, middle_initial = :middle_initial, ex_name = :extension_name, sex = :sex, birthdate = :birthdate, age = :age, email_address = :email, purok = :purok, barangay = :barangay, city = :city, province = :province, country = :country, zip_code = :zip, password = :password, auth1 = :auth1, auth2 = :auth2, auth3 = :auth3, sq1_id = :sq1_id, sq2_id = :sq2_id, sq3_id = :sq3_id, force_setup = 0 WHERE id = :id AND is_deleted = 0 AND force_setup = 1');
        $update->execute([
            ':first_name' => htmlspecialchars($firstName), ':last_name' => htmlspecialchars($lastName), ':middle_initial' => htmlspecialchars($middleInitial), ':extension_name' => htmlspecialchars($extensionName), ':sex' => $sex, ':birthdate' => $birthdate, ':age' => $age, ':email' => htmlspecialchars($email), ':purok' => htmlspecialchars($purok), ':barangay' => htmlspecialchars($barangay), ':city' => htmlspecialchars($city), ':province' => htmlspecialchars($province), ':country' => htmlspecialchars($country), ':zip' => htmlspecialchars($zip), ':password' => password_hash($newPassword, PASSWORD_DEFAULT), ':auth1' => password_hash($answers[0], PASSWORD_DEFAULT), ':auth2' => password_hash($answers[1], PASSWORD_DEFAULT), ':auth3' => password_hash($answers[2], PASSWORD_DEFAULT), ':sq1_id' => $questionIds[0], ':sq2_id' => $questionIds[1], ':sq3_id' => $questionIds[2], ':id' => $userId
        ]);
        $pdo_conn->commit();
        require_once __DIR__ . '/db_activity_log.php';
        logActivity(
            $pdo_conn,
            $userId,
            $_SESSION['username'],
            $_SESSION['user_role'] ?? 'user',
            'First Login Setup Completed',
            'Completed personal information, address, password, and security question setup',
            'update',
            $_SESSION['username'] . ' completed first-login account setup: personal information, address, password, and security questions'
        );
        echo json_encode(['status' => 'success', 'message' => 'Account setup completed successfully.']);
        exit;
    }

    // ── GET: check if a plain-text password is already used by any account ──
    if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['check_password'])) {
        $plain = trim($_GET['password'] ?? '');
        if ($plain === '') {
            echo json_encode(['status' => 'success', 'exists' => false]);
            exit;
        }
        $currentStmt = $pdo_conn->prepare('SELECT password FROM signup WHERE id = :id AND is_deleted = 0 LIMIT 1');
        $currentStmt->execute([':id' => $_SESSION['user_id']]);
        $currentHash = $currentStmt->fetchColumn();
        $isCurrent = $currentHash && password_verify($plain, $currentHash);
        $exists = !$isCurrent && passwordIsUsed($pdo_conn, $plain, $_SESSION['user_id']);
        echo json_encode([
            'status' => 'success',
            'exists' => $exists,
            'is_current' => $isCurrent,
        ]);
        exit;
    }

    // ── GET: check setup status (force_setup flag + whether profile is filled) ─
    if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['setup_status'])) {
        $stmt = $pdo_conn->prepare(
            "SELECT force_setup, first_name, last_name, sex, birthdate, email_address,
                    purok, barangay, city, province, country, zip_code,
                    auth1, auth2, auth3
             FROM signup WHERE id = :id AND is_deleted = 0 LIMIT 1"
        );
        $stmt->bindValue(':id', $_SESSION['user_id']);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            echo json_encode(['status' => 'error', 'message' => 'User not found.']);
            exit;
        }

        // Check if required profile fields are filled (not empty / placeholder)
        $profileDone = (
            !empty($row['first_name']) &&
            !empty($row['last_name']) &&
            !empty($row['sex']) && $row['sex'] !== 'unknown' &&
            !empty($row['birthdate']) && $row['birthdate'] !== '2000-01-01' &&
            !empty($row['email_address']) &&
            !empty($row['purok']) && !empty($row['barangay']) && !empty($row['city']) &&
            !empty($row['province']) && !empty($row['country']) && !empty($row['zip_code'])
        );

        // Password changed = not the temp password; we can't check directly,
        // but we track it via force_setup. If force_setup still = 1, password not changed yet.
        // Security questions are saved separately — check for placeholder hash
        // auth1 being NULL means questions were never set; placeholder hash = not yet done
        $securityDone = !empty($row['auth1']) && !password_verify('__SETUP_REQUIRED__' . $_SESSION['user_id'], $row['auth1']);

        echo json_encode([
            'status'        => 'success',
            'force_setup'   => (bool)(int)$row['force_setup'],
            'profile_done'  => $profileDone,
            'security_done' => $securityDone,
        ]);
        exit;
    }

    // ── GET profile data ──────────────────────────────────────────────────
    if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['get'])) {
        $stmt = $pdo_conn->prepare(
            "SELECT id, first_name, middle_initial, last_name, ex_name, sex, birthdate, age,
                    purok, barangay, city, province, country, zip_code,
                    email_address, email_address AS email, username, role, status, created_time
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
        requireNotSuspended($pdo_conn);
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

        // Check if force_setup can now be cleared
        checkAndClearForceSetup($pdo_conn, $_SESSION['user_id']);

        echo json_encode(['status' => 'success', 'message' => 'Profile updated successfully.']);
        exit;
    }

    // ── POST: save security questions (one-time, locked after first save) ──
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'save_security_questions') {
        requireNotSuspended($pdo_conn);
        // Check if security questions are already set (not a placeholder)
        $chkStmt = $pdo_conn->prepare("SELECT auth1 FROM signup WHERE id = :id AND is_deleted = 0 LIMIT 1");
        $chkStmt->bindValue(':id', $_SESSION['user_id']);
        $chkStmt->execute();
        $existingHash = $chkStmt->fetchColumn();

        // Block editing if already set (not a placeholder)
        if ($existingHash && !password_verify('__SETUP_REQUIRED__' . $_SESSION['user_id'], $existingHash)) {
            echo json_encode(['status' => 'error', 'message' => 'Security questions have already been set and cannot be changed.']);
            exit;
        }

        $auth1  = trim($_POST['auth1'] ?? '');
        $auth2  = trim($_POST['auth2'] ?? '');
        $auth3  = trim($_POST['auth3'] ?? '');
        $sq1_id = (int)($_POST['sq1_id'] ?? 0);
        $sq2_id = (int)($_POST['sq2_id'] ?? 0);
        $sq3_id = (int)($_POST['sq3_id'] ?? 0);

        $validQids = [1, 2, 3, 4, 5];
        if (empty($auth1) || empty($auth2) || empty($auth3)) {
            echo json_encode(['status' => 'error', 'message' => 'All three security answers are required.']);
            exit;
        }
        if (!in_array($sq1_id, $validQids) || !in_array($sq2_id, $validQids) || !in_array($sq3_id, $validQids)) {
            echo json_encode(['status' => 'error', 'message' => 'Please select a valid security question for each field.']);
            exit;
        }
        if ($sq1_id === $sq2_id || $sq2_id === $sq3_id || $sq1_id === $sq3_id) {
            echo json_encode(['status' => 'error', 'message' => 'Each security question must be different.']);
            exit;
        }

        $h1 = password_hash($auth1, PASSWORD_DEFAULT);
        $h2 = password_hash($auth2, PASSWORD_DEFAULT);
        $h3 = password_hash($auth3, PASSWORD_DEFAULT);

        $stmt = $pdo_conn->prepare(
            "UPDATE signup SET auth1 = :a1, auth2 = :a2, auth3 = :a3,
             sq1_id = :sq1, sq2_id = :sq2, sq3_id = :sq3
             WHERE id = :id AND is_deleted = 0"
        );
        $stmt->execute([':a1' => $h1, ':a2' => $h2, ':a3' => $h3,
                        ':sq1' => $sq1_id, ':sq2' => $sq2_id, ':sq3' => $sq3_id,
                        ':id' => $_SESSION['user_id']]);

        // Check if force_setup can now be cleared (profile + password + security all done)
        checkAndClearForceSetup($pdo_conn, $_SESSION['user_id']);

        require_once __DIR__ . '/db_activity_log.php';
        logActivity($pdo_conn, $_SESSION['user_id'], $_SESSION['username'],
            $_SESSION['user_role'] ?? 'user', 'Security Questions Set', 'Set security questions for account',
            'update', $_SESSION['username'] . ' set security questions');

        echo json_encode(['status' => 'success', 'message' => 'Security questions saved successfully.']);
        exit;
    }

    // ── POST: change password ─────────────────────────────────────────────
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'change_password') {
        requireNotSuspended($pdo_conn);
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
        if (strlen($new) < 8 || strlen($new) > 20 ||
            !preg_match('/[A-Z]/', $new) || !preg_match('/[a-z]/', $new) ||
            !preg_match('/\d/', $new) || !preg_match('/[\W_]/', $new) || preg_match('/\s/', $new)) {
            echo json_encode(['status' => 'error', 'message' => 'Password must be 8-20 characters with uppercase, lowercase, number, and special character.']);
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
            echo json_encode(['status' => 'error', 'field' => 'new_password', 'message' => 'New password cannot be the same as your current password.']);
            exit;
        }

        if (passwordIsUsed($pdo_conn, $new, $_SESSION['user_id'])) {
            echo json_encode(['status' => 'error', 'field' => 'new_password', 'message' => PASSWORD_IN_USE_MESSAGE]);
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

        // Check if force_setup can now be cleared
        checkAndClearForceSetup($pdo_conn, $_SESSION['user_id']);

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
    } catch (\Exception $e) {
        error_log('[Settings Password Change Mailer Error] ' . $e->getMessage());
    }
}

// ── Helper: clear force_setup once profile + password + security are all done ─
function checkAndClearForceSetup(PDO $pdo, string $userId): void {
    $stmt = $pdo->prepare(
        "SELECT force_setup, first_name, last_name, sex, birthdate, email_address,
                purok, barangay, city, province, country, zip_code, auth1
         FROM signup WHERE id = :id AND is_deleted = 0 LIMIT 1"
    );
    $stmt->bindValue(':id', $userId);
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$row || !(int)$row['force_setup']) return;

    $profileDone = (
        !empty($row['first_name']) &&
        !empty($row['last_name']) &&
        !empty($row['sex']) && $row['sex'] !== 'unknown' &&
        !empty($row['birthdate']) && $row['birthdate'] !== '2000-01-01' &&
        !empty($row['email_address']) &&
        !empty($row['purok']) && !empty($row['barangay']) && !empty($row['city']) &&
        !empty($row['province']) && !empty($row['country']) && !empty($row['zip_code'])
    );
    $securityDone = $row['auth1'] && !password_verify('__SETUP_REQUIRED__' . $userId, $row['auth1']);

    if ($profileDone && $securityDone) {
        $upd = $pdo->prepare("UPDATE signup SET force_setup = 0 WHERE id = :id");
        $upd->bindValue(':id', $userId);
        $upd->execute();
    }
}
?>
