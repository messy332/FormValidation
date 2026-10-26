<?php
ini_set('session.cookie_httponly', '1');
ini_set('session.cookie_secure', (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? '1' : '0');
ini_set('session.use_strict_mode', '1');
session_start();
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../lib/CsrfToken.php';
require_once __DIR__ . '/../lib/PasswordPolicy.php';

function respond($payload, $status = 200) { http_response_code($status); echo json_encode($payload); exit; }
function postValue($key) { return is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : ''; }

function registrationErrors(array $data, $includeAddress) {
    $errors = [];
    foreach (['first_name' => 10, 'last_name' => 10, 'middle_initial' => 2, 'extension_name' => 10, 'username' => 10] as $field => $limit) {
        if (($field === 'middle_initial' || $field === 'extension_name') && $data[$field] === '') continue;
        if ($data[$field] === '') $errors[$field] = 'This field is required.';
        elseif (mb_strlen($data[$field]) > $limit) $errors[$field] = "Maximum {$limit} characters allowed.";
    }
    if ($data['first_name'] !== '' && !preg_match("/^[\p{L}][\p{L}' -]*$/u", $data['first_name'])) $errors['first_name'] = 'Enter a valid first name.';
    if ($data['last_name'] !== '' && !preg_match("/^[\p{L}][\p{L}' -]*$/u", $data['last_name'])) $errors['last_name'] = 'Enter a valid last name.';
    if ($data['middle_initial'] !== '' && !preg_match('/^[\p{L}]\.?$/u', $data['middle_initial'])) $errors['middle_initial'] = 'Enter a valid middle initial.';
    if (!in_array($data['sex'], ['Male', 'Female'], true)) $errors['sex'] = 'Select a valid sex.';
    $birthdate = DateTime::createFromFormat('Y-m-d', $data['birthdate']);
    if (!$birthdate || $birthdate->format('Y-m-d') !== $data['birthdate'] || $birthdate > new DateTime('today')) $errors['birthdate'] = 'Enter a valid birthdate.';
    elseif (($age = $birthdate->diff(new DateTime('today'))->y) < 13 || $age > 120) $errors['birthdate'] = 'You must be between 13 and 120 years old.';
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($data['email']) > 45) $errors['email'] = 'Enter a valid email address.';
    if (!preg_match('/^[A-Za-z][A-Za-z0-9_]{2,9}$/', $data['username'])) $errors['username'] = 'Username must be 3–10 characters and use only letters, numbers, or underscores.';
    if (strlen($data['password']) < 8 || strlen($data['password']) > 72) $errors['password'] = 'Password must be 8–72 characters.';
    elseif (!preg_match('/[A-Z]/', $data['password']) || !preg_match('/[a-z]/', $data['password']) || !preg_match('/\d/', $data['password'])) $errors['password'] = 'Password must include uppercase, lowercase, and a number.';
    if (!hash_equals($data['password'], $data['re_password'])) $errors['re_password'] = 'Passwords do not match.';
    if ($includeAddress) {
        foreach (['purok' => 50, 'barangay' => 50, 'city' => 50, 'province' => 50, 'country' => 50, 'zipcode' => 10] as $field => $limit) {
            if ($data[$field] === '') $errors[$field] = 'This field is required.';
            elseif (mb_strlen($data[$field]) > $limit) $errors[$field] = "Maximum {$limit} characters allowed.";
        }
        foreach (['auth1', 'auth2', 'auth3'] as $field) if ($data[$field] === '' || mb_strlen($data[$field]) > 64) $errors[$field] = 'Enter an answer of up to 64 characters.';
        $validQids = ['1','2','3','4','5'];
        foreach (['sq1_id','sq2_id','sq3_id'] as $field) if (!in_array($data[$field], $validQids, true)) $errors[$field] = 'Please select a valid security question.';
        if (empty($errors['sq1_id']) && empty($errors['sq2_id']) && empty($errors['sq3_id'])) {
            $ids = [$data['sq1_id'], $data['sq2_id'], $data['sq3_id']];
            if (count($ids) !== count(array_unique($ids))) {
                $errors['sq1_id'] = 'Each security question must be different.';
                $errors['sq2_id'] = 'Each security question must be different.';
                $errors['sq3_id'] = 'Each security question must be different.';
            }
        }
    }
    return $errors;
}

function readRegistrationData($includeAddress) {
    $fields = ['first_name', 'middle_initial', 'last_name', 'extension_name', 'sex', 'birthdate', 'email', 'username', 'password', 're_password'];
    if ($includeAddress) $fields = array_merge($fields, ['purok', 'barangay', 'city', 'province', 'country', 'zipcode', 'auth1', 'auth2', 'auth3', 'sq1_id', 'sq2_id', 'sq3_id']);
    return array_combine($fields, array_map('postValue', $fields));
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['get_session'])) {
    if (empty($_SESSION['registration_data'])) respond(['status' => 'error', 'message' => 'No registration data found.'], 404);
    $data = $_SESSION['registration_data']; unset($data['password'], $data['re_password']);
    respond(['status' => 'success', 'data' => $data]);
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !CsrfToken::validate($_POST['csrf_token'] ?? '')) respond(['status' => 'error', 'message' => 'Invalid request token. Refresh the page and try again.'], 403);
if (isset($_POST['clear_session'])) { unset($_SESSION['registration_data']); CsrfToken::regenerate(); respond(['status' => 'success']); }

require_once __DIR__ . '/db_connection.php';
try {
    // Keep first-use registration functional on installations that predate the approval queue.
    $pdo_conn->exec("CREATE TABLE IF NOT EXISTS pending_registrations (
        id varchar(10) NOT NULL PRIMARY KEY, first_name varchar(10) NOT NULL, middle_initial varchar(2) NOT NULL,
        last_name varchar(10) NOT NULL, ex_name varchar(10) NOT NULL, sex varchar(8) NOT NULL, birthdate date NOT NULL,
        age int NOT NULL, purok varchar(50) NOT NULL, barangay varchar(50) NOT NULL, city varchar(50) NOT NULL,
        province varchar(50) NOT NULL, country varchar(50) NOT NULL, zip_code varchar(10) NOT NULL,
        email_address varchar(45) NOT NULL, username varchar(10) NOT NULL, password varchar(255) NOT NULL,
        auth1 varchar(255) NOT NULL, auth2 varchar(255) NOT NULL, auth3 varchar(255) NOT NULL,
        sq1_id int NOT NULL DEFAULT 1, sq2_id int NOT NULL DEFAULT 2, sq3_id int NOT NULL DEFAULT 3,
        submitted_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");
    // Widen address columns on existing installations that used the old narrow limits
    $pdo_conn->exec("ALTER TABLE pending_registrations
        MODIFY COLUMN purok    varchar(50) NOT NULL,
        MODIFY COLUMN barangay varchar(50) NOT NULL,
        MODIFY COLUMN city     varchar(50) NOT NULL,
        MODIFY COLUMN province varchar(50) NOT NULL,
        MODIFY COLUMN country  varchar(50) NOT NULL");
    // Also widen the same columns on the main signup table
    $pdo_conn->exec("ALTER TABLE signup
        MODIFY COLUMN purok    varchar(50) NOT NULL,
        MODIFY COLUMN barangay varchar(50) NOT NULL,
        MODIFY COLUMN city     varchar(50) NOT NULL,
        MODIFY COLUMN province varchar(50) NOT NULL,
        MODIFY COLUMN country  varchar(50) NOT NULL");
    if (isset($_POST['check_email']) || isset($_POST['check_username'])) {
        $field = isset($_POST['check_email']) ? 'email' : 'username'; $value = postValue($field);
        if (($field === 'email' && !filter_var($value, FILTER_VALIDATE_EMAIL)) || ($field === 'username' && !preg_match('/^[A-Za-z][A-Za-z0-9_]{2,9}$/', $value))) respond(['status' => 'success', 'valid' => false, 'exists' => false]);
        $column = $field === 'email' ? 'email_address' : 'username'; $comparison = $field === 'username' ? "BINARY {$column}" : $column;
        $stmt = $pdo_conn->prepare("SELECT 1 FROM signup WHERE {$comparison} = :value UNION ALL SELECT 1 FROM pending_registrations WHERE {$comparison} = :value2 LIMIT 1");
        $stmt->execute([':value' => $value, ':value2' => $value]); respond(['status' => 'success', 'valid' => true, 'exists' => (bool) $stmt->fetchColumn()]);
    }
    if (isset($_POST['check_password'])) {
        $password = postValue('password');
        respond(['status' => 'success', 'exists' => $password !== '' && passwordIsUsed($pdo_conn, $password)]);
    }
    if (isset($_POST['store_session'])) {
        $data = readRegistrationData(false); $errors = registrationErrors($data, false);
        if (!$errors && passwordIsUsed($pdo_conn, $data['password'])) {
            $errors['password'] = PASSWORD_IN_USE_MESSAGE;
        }
        if ($errors) respond(['status' => 'error', 'message' => 'Please correct the highlighted fields.', 'errors' => $errors], 422);
        $_SESSION['registration_data'] = $data; respond(['status' => 'success']);
    }
    $firstPage = $_SESSION['registration_data'] ?? null;
    if (!$firstPage) respond(['status' => 'error', 'message' => 'Your registration session has expired.'], 409);
    $data = array_merge($firstPage, readRegistrationData(true));
    foreach (['first_name', 'middle_initial', 'last_name', 'extension_name', 'sex', 'birthdate', 'email', 'username', 'password', 're_password'] as $field) $data[$field] = $firstPage[$field];
    $errors = registrationErrors($data, true); if ($errors) respond(['status' => 'error', 'message' => 'Please correct the highlighted fields.', 'errors' => $errors], 422);
    if (passwordIsUsed($pdo_conn, $data['password'])) {
        respond(['status' => 'error', 'message' => 'Please correct the highlighted fields.', 'errors' => ['password' => PASSWORD_IN_USE_MESSAGE]], 422);
    }
    $duplicate = $pdo_conn->prepare('SELECT 1 FROM signup WHERE email_address = :email OR BINARY username = :username UNION ALL SELECT 1 FROM pending_registrations WHERE email_address = :email2 OR BINARY username = :username2 LIMIT 1');
    $duplicate->execute([':email' => $data['email'], ':username' => $data['username'], ':email2' => $data['email'], ':username2' => $data['username']]);
    if ($duplicate->fetchColumn()) respond(['status' => 'error', 'message' => 'That email address or username is already registered.'], 409);
    $pdo_conn->beginTransaction();
    // Find the lowest available sequence number for the current year.
    // This reuses gaps left by deleted records instead of always appending after the highest.
    // The FOR UPDATE lock prevents two concurrent transactions from claiming the same number.
    $sequence = $pdo_conn->query("
        SELECT MIN(n) AS next_sequence
        FROM (
            SELECT seq + 1 AS n
            FROM (
                SELECT 0 AS seq
                UNION ALL
                SELECT CAST(SUBSTRING(id, 6) AS UNSIGNED) FROM signup             WHERE SUBSTRING(id, 1, 4) = YEAR(CURDATE())
                UNION ALL
                SELECT CAST(SUBSTRING(id, 6) AS UNSIGNED) FROM pending_registrations WHERE SUBSTRING(id, 1, 4) = YEAR(CURDATE())
            ) AS all_seqs
        ) AS candidates
        WHERE n NOT IN (
            SELECT CAST(SUBSTRING(id, 6) AS UNSIGNED) FROM signup             WHERE SUBSTRING(id, 1, 4) = YEAR(CURDATE())
            UNION ALL
            SELECT CAST(SUBSTRING(id, 6) AS UNSIGNED) FROM pending_registrations WHERE SUBSTRING(id, 1, 4) = YEAR(CURDATE())
        )
        FOR UPDATE
    ")->fetchColumn();
    $id = date('Y') . '-' . str_pad((string) $sequence, 4, '0', STR_PAD_LEFT); $birthdate = new DateTime($data['birthdate']);
    $insert = $pdo_conn->prepare('INSERT INTO pending_registrations (id, first_name, middle_initial, last_name, ex_name, sex, birthdate, age, purok, barangay, city, province, country, zip_code, email_address, username, password, auth1, auth2, auth3, sq1_id, sq2_id, sq3_id) VALUES (:id, :first_name, :middle_initial, :last_name, :extension_name, :sex, :birthdate, :age, :purok, :barangay, :city, :province, :country, :zipcode, :email, :username, :password, :auth1, :auth2, :auth3, :sq1_id, :sq2_id, :sq3_id)');
    $insert->execute([':id' => $id, ':first_name' => $data['first_name'], ':middle_initial' => $data['middle_initial'], ':last_name' => $data['last_name'], ':extension_name' => $data['extension_name'], ':sex' => $data['sex'], ':birthdate' => $data['birthdate'], ':age' => $birthdate->diff(new DateTime('today'))->y, ':purok' => $data['purok'], ':barangay' => $data['barangay'], ':city' => $data['city'], ':province' => $data['province'], ':country' => $data['country'], ':zipcode' => $data['zipcode'], ':email' => $data['email'], ':username' => $data['username'], ':password' => password_hash($data['password'], PASSWORD_DEFAULT), ':auth1' => password_hash($data['auth1'], PASSWORD_DEFAULT), ':auth2' => password_hash($data['auth2'], PASSWORD_DEFAULT), ':auth3' => password_hash($data['auth3'], PASSWORD_DEFAULT), ':sq1_id' => (int)$data['sq1_id'], ':sq2_id' => (int)$data['sq2_id'], ':sq3_id' => (int)$data['sq3_id']]);
    $pdo_conn->commit(); unset($_SESSION['registration_data']); CsrfToken::regenerate();

    // Log registration submitted
    require_once __DIR__ . '/db_activity_log.php';
    logActivity($pdo_conn, $id, $data['username'],
        'user', 'Registration Submitted', 'New member registration submitted for approval',
        'register', $data['username'] . ' submitted registration (ID: ' . $id . ') — awaiting approval');

    respond(['status' => 'success', 'message' => 'Registration submitted. Awaiting admin approval.']);
} catch (PDOException $e) {
    if (isset($pdo_conn) && $pdo_conn->inTransaction()) $pdo_conn->rollBack(); error_log('Registration error: ' . $e->getMessage()); respond(['status' => 'error', 'message' => 'Unable to complete registration. Please try again.'], 500);
}
