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

        echo json_encode(['status' => 'success', 'message' => 'Password changed successfully.']);
        exit;
    }

    echo json_encode(['status' => 'error', 'message' => 'Invalid request.']);

} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
} finally {
    $pdo_conn = null;
}
?>
