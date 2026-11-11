<?php
// Backend handler for the User Management page
// Handles: fetch (paginated + filtered), get single user, edit, add, delete, block, unblock

session_start();
require_once __DIR__ . '/roles.php';
requireMinRole('admin'); // admin and above only
require_once __DIR__ . '/../lib/Grants.php';
require_once __DIR__ . '/../lib/AccountId.php';

header('Content-Type: application/json');
require_once __DIR__ . '/db_connection.php';
require_once __DIR__ . '/../lib/PasswordPolicy.php';
require_once __DIR__ . '/../lib/AccountEmail.php';

function ensureDeletionAttachmentsTable(PDO $pdo): void {
    $pdo->exec("CREATE TABLE IF NOT EXISTS `deletion_attachments` (
        `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
        `request_id` INT NOT NULL,
        `original_name` VARCHAR(255) NOT NULL,
        `mime_type` VARCHAR(100) NOT NULL,
        `file_size` INT UNSIGNED NOT NULL,
        `file_data` MEDIUMBLOB NOT NULL,
        `created_by` VARCHAR(10) NOT NULL,
        `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY `uq_deletion_attachments_request` (`request_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
}

function ensureAccessRequestsTable(PDO $pdo): void {
    $pdo->exec("CREATE TABLE IF NOT EXISTS `access_requests` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `user_id` VARCHAR(10) NOT NULL,
        `username` VARCHAR(100) NOT NULL,
        `full_name` VARCHAR(200) DEFAULT NULL,
        `role` VARCHAR(20) NOT NULL DEFAULT 'user',
        `requested_feature` VARCHAR(120) NOT NULL,
        `message` TEXT DEFAULT NULL,
        `status` VARCHAR(20) NOT NULL DEFAULT 'pending',
        `reviewed_by` VARCHAR(100) DEFAULT NULL,
        `reviewed_at` DATETIME DEFAULT NULL,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX `idx_access_requests_status` (`status`),
        INDEX `idx_access_requests_user_id` (`user_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
}

function hasPendingDeleteRequest(PDO $pdo, string $targetUserId): bool {
    ensureAccessRequestsTable($pdo);
    $stmt = $pdo->prepare(
        "SELECT 1 FROM access_requests
         WHERE role = :target_id AND requested_feature = 'delete_user' AND status = 'pending'
         LIMIT 1"
    );
    $stmt->execute([':target_id' => $targetUserId]);
    return (bool)$stmt->fetchColumn();
}

function validateDeletionAttachment(array $file): array {
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        throw new InvalidArgumentException('Attach a supporting file before confirming the deletion.');
    }
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        throw new InvalidArgumentException('The supporting file could not be uploaded. Please try again.');
    }

    $tmpName = $file['tmp_name'] ?? '';
    if ($tmpName === '' || !is_uploaded_file($tmpName)) {
        throw new InvalidArgumentException('Select a valid supporting file.');
    }
    $fileSize = filesize($tmpName);
    if ($fileSize === false || $fileSize < 1) {
        throw new InvalidArgumentException('Select a valid supporting file.');
    }
    if ($fileSize > 5 * 1024 * 1024) {
        throw new InvalidArgumentException('The supporting file must be 5 MB or smaller.');
    }

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    if ($finfo === false) {
        throw new RuntimeException('Unable to verify the supporting file type.');
    }
    $mimeType = finfo_file($finfo, $tmpName);
    finfo_close($finfo);

    $allowedTypes = [
        'application/pdf' => ['pdf'],
        'image/jpeg' => ['jpg', 'jpeg'],
        'image/png' => ['png'],
    ];
    $extension = strtolower(pathinfo((string)($file['name'] ?? ''), PATHINFO_EXTENSION));
    if (!is_string($mimeType) || !isset($allowedTypes[$mimeType]) || !in_array($extension, $allowedTypes[$mimeType], true)) {
        throw new InvalidArgumentException('Attach a PDF, JPG, or PNG file.');
    }

    $contents = file_get_contents($tmpName);
    if ($contents === false) {
        throw new RuntimeException('Unable to read the supporting file.');
    }

    $originalName = basename((string)$file['name']);
    $originalName = preg_replace('/[\x00-\x1F\x7F]/', '', $originalName);
    $originalName = substr($originalName, 0, 255);

    return [
        'original_name' => $originalName,
        'mime_type' => $mimeType,
        'file_size' => $fileSize,
        'file_data' => $contents,
    ];
}

function saveDeletionAttachment(PDO $pdo, int $requestId, array $attachment): void {
    $stmt = $pdo->prepare(
        "INSERT INTO deletion_attachments
            (request_id, original_name, mime_type, file_size, file_data, created_by)
         VALUES (:request_id, :original_name, :mime_type, :file_size, :file_data, :created_by)"
    );
    $stmt->bindValue(':request_id', $requestId, PDO::PARAM_INT);
    $stmt->bindValue(':original_name', $attachment['original_name']);
    $stmt->bindValue(':mime_type', $attachment['mime_type']);
    $stmt->bindValue(':file_size', $attachment['file_size'], PDO::PARAM_INT);
    $stmt->bindValue(':file_data', $attachment['file_data'], PDO::PARAM_LOB);
    $stmt->bindValue(':created_by', (string)($_SESSION['user_id'] ?? ''));
    $stmt->execute();
}

try {

    // ── GET: securely download retained deletion evidence ────────────────
    if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['download_deletion_attachment'])) {
        if (($_SESSION['user_role'] ?? '') !== 'super_admin') {
            http_response_code(403);
            echo json_encode(['status' => 'error', 'message' => 'Insufficient permissions.']);
            exit;
        }

        $attachmentId = filter_var($_GET['download_deletion_attachment'], FILTER_VALIDATE_INT);
        if (!$attachmentId || $attachmentId < 1) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Invalid attachment ID.']);
            exit;
        }

        ensureDeletionAttachmentsTable($pdo_conn);
        $stmt = $pdo_conn->prepare(
            "SELECT da.original_name, da.mime_type, da.file_data
             FROM deletion_attachments da
             INNER JOIN access_requests ar ON ar.id = da.request_id
             WHERE da.id = :id AND ar.requested_feature IN ('delete_user', 'deleted_user_id')
             LIMIT 1"
        );
        $stmt->execute([':id' => $attachmentId]);
        $attachment = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$attachment) {
            http_response_code(404);
            echo json_encode(['status' => 'error', 'message' => 'Attachment not found.']);
            exit;
        }

        $fileData = $attachment['file_data'];
        if (is_resource($fileData)) {
            $fileData = stream_get_contents($fileData);
        }
        if (!is_string($fileData)) {
            throw new RuntimeException('Unable to read the stored supporting file.');
        }

        header('Content-Type: ' . $attachment['mime_type']);
        header('Content-Length: ' . strlen($fileData));
        header('Content-Disposition: attachment; filename="evidence"; filename*=UTF-8\'\'' . rawurlencode($attachment['original_name']));
        header('X-Content-Type-Options: nosniff');
        echo $fileData;
        exit;
    }

    // ── POST: check email/username uniqueness (no CSRF required — admin only) ──
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['check_email']) || isset($_POST['check_username']))) {
        requireFeaturePrivilege($pdo_conn, 'user_management', 'add');
        $isEmail  = isset($_POST['check_email']);
        $value    = trim($_POST[$isEmail ? 'email' : 'username'] ?? '');
        $column   = $isEmail ? 'email_address' : 'username';
        $cmp      = $isEmail ? $column : "BINARY {$column}";
        if ($value === '') {
            echo json_encode(['status' => 'success', 'valid' => false, 'exists' => false]);
            exit;
        }
        $stmt = $pdo_conn->prepare(
            "SELECT 1 FROM signup WHERE {$cmp} = :val AND is_deleted = 0
             UNION ALL SELECT 1 FROM pending_registrations WHERE {$cmp} = :val2 LIMIT 1"
        );
        $stmt->execute([':val' => $value, ':val2' => $value]);
        echo json_encode(['status' => 'success', 'valid' => true, 'exists' => (bool)$stmt->fetchColumn()]);
        exit;
    }

    // ── GET: check if a plain-text password is already in use ────────────
    // Fetches all bcrypt hashes and runs password_verify() — needed because
    // bcrypt hashes are non-deterministic and cannot be compared with SQL alone.
    if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['check_password'])) {        $plain = trim($_GET['password'] ?? '');
        requireFeaturePrivilege($pdo_conn, 'user_management', 'add');
        if ($plain === '') {
            echo json_encode(['status' => 'success', 'exists' => false]);
            exit;
        }
        $exists = passwordIsUsed($pdo_conn, $plain);
        echo json_encode(['status' => 'success', 'exists' => $exists]);
        exit;
    }

    // ── GET: fetch next auto-generated user ID ────────────────────────────
    if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['next_id'])) {
        requireFeaturePrivilege($pdo_conn, 'user_management', 'add');
        echo json_encode(['status' => 'success', 'next_id' => AccountId::previewNextId($pdo_conn)]);
        exit;
    }

    // ── GET: fetch single user by ID ──────────────────────────────────────
    if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['get'])) {
        requireFeaturePrivilege($pdo_conn, 'user_management', 'view');
        $id = trim($_GET['id'] ?? '');
        if (empty($id)) {
            echo json_encode(['status' => 'error', 'message' => 'Missing ID.']);
            exit;
        }
        $stmt = $pdo_conn->prepare(
            "SELECT id, first_name, middle_initial, last_name, ex_name, sex, birthdate, age,
                    purok, barangay, city, province, country, zip_code,
                    email_address, username, role, status,
                    reviewed_by, approved_by, created_time
             FROM signup WHERE id = :id AND is_deleted = 0 LIMIT 1"
        );
        $stmt->bindValue(':id', $id);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            echo json_encode(['status' => 'error', 'message' => 'User not found.']);
            exit;
        }
        if (($_SESSION['user_role'] ?? '') === 'admin' && $user['role'] === 'super_admin') {
            http_response_code(403);
            echo json_encode(['status' => 'error', 'message' => 'Admins cannot view Super Admin accounts.']);
            exit;
        }
        $response = ['status' => 'success', 'user' => $user];
        if (($_SESSION['user_role'] ?? '') === 'super_admin' && $user['role'] === 'admin') {
            $adminGrants = new Grants($pdo_conn, $id, 'admin');
            $response['additional_privileges'] = $adminGrants->additionalPrivileges();
            $response['assignable_roles'] = $adminGrants->assignableRoles();
        }
        echo json_encode($response);
        exit;
    }

    // ── GET: fetch paginated + filtered list ──────────────────────────────
    if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['fetch'])) {
        requireFeaturePrivilege($pdo_conn, 'user_management', 'view');
        ensureAccessRequestsTable($pdo_conn);
        $page     = max(1, (int)($_GET['page'] ?? 1)); // current page
        $per_page = max(1, min(99999, (int)($_GET['limit'] ?? 10))); // rows per page, default 10
        $offset   = ($page - 1) * $per_page;

        // Filter parameters — sanitized with LIKE wildcards
        $search    = '%' . trim($_GET['search'] ?? '') . '%';
        $role      = trim($_GET['role']      ?? '');
        $status    = trim($_GET['status']    ?? '');
        $date_from = trim($_GET['date_from'] ?? '');
        $date_to   = trim($_GET['date_to']   ?? '');

        // Base WHERE — always exclude soft-deleted records
        $where  = 'WHERE is_deleted = 0';
        $params = [];

        // Always exclude the logged-in user's own account
        $where .= " AND id != :self_id";
        $params[':self_id'] = $_SESSION['user_id'];

        // If the logged-in user is an admin (not super_admin), also hide super_admin accounts
        if (($_SESSION['user_role'] ?? '') === 'admin') {
            $where .= " AND role != 'super_admin'";
        }

        // Search across id, name, username, and email
        if (trim($_GET['search'] ?? '') !== '') {
            $where .= ' AND (id LIKE :search1 OR first_name LIKE :search2 OR last_name LIKE :search3
                           OR username LIKE :search4 OR email_address LIKE :search5)';
            $params[':search1'] = $search;
            $params[':search2'] = $search;
            $params[':search3'] = $search;
            $params[':search4'] = $search;
            $params[':search5'] = $search;
        }

        // Role filter
        if ($role !== '') {
            $where .= ' AND role = :role';
            $params[':role'] = $role;
        }

        // Status filter
        if ($status !== '') {
            $where .= ' AND status = :status';
            $params[':status'] = $status;
        }

        // Date from filter — registered on or after this date
        if ($date_from !== '') {
            $where .= ' AND DATE(created_time) >= :date_from';
            $params[':date_from'] = $date_from;
        }

        // Date to filter — registered on or before this date
        if ($date_to !== '') {
            $where .= ' AND DATE(created_time) <= :date_to';
            $params[':date_to'] = $date_to;
        }

        // Count total matching records for pagination
        $count_stmt = $pdo_conn->prepare("SELECT COUNT(*) FROM signup $where");
        foreach ($params as $k => $v) $count_stmt->bindValue($k, $v);
        $count_stmt->execute();
        $total       = (int)$count_stmt->fetchColumn();
        $total_pages = (int)ceil($total / $per_page);

        // Fetch the current page of results
        $stmt = $pdo_conn->prepare(
            "SELECT id, first_name, middle_initial, last_name, sex, age,
                    email_address, username, city, province, role, status, created_time,
                    force_setup,
                    EXISTS (
                        SELECT 1 FROM access_requests ar
                        WHERE ar.role = signup.id
                          AND ar.requested_feature = 'delete_user'
                          AND ar.status = 'pending'
                    ) AS pending_delete_request
             FROM signup $where
             ORDER BY created_time DESC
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

    // ── POST actions ──────────────────────────────────────────────────────
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action  = trim($_POST['action']  ?? '');
        $user_id = trim($_POST['user_id'] ?? '');

        // ── Add new user (minimal: ID, username, temp password, role) ──────
        if ($action === 'add') {
            requireFeaturePrivilege($pdo_conn, 'user_management', 'add');
            $sessionRole = $_SESSION['user_role'] ?? '';
            $hasAdminAccessInput = isset($_POST['manage_admin_access'])
                || array_key_exists('additional_privileges', $_POST)
                || array_key_exists('assignable_roles', $_POST);
            if ($sessionRole !== 'super_admin' && $hasAdminAccessInput) {
                http_response_code(403);
                echo json_encode(['status' => 'error', 'message' => 'Only the Super Admin can manage additional Admin privileges.']);
                exit;
            }
            requireNotSuspended($pdo_conn);
            $username    = htmlspecialchars(trim($_POST['username']  ?? ''));
            $password    = trim($_POST['password']    ?? '');
            $re_password = trim($_POST['re_password'] ?? '');
            $role        = trim($_POST['role']        ?? 'user');
            $email       = htmlspecialchars(trim($_POST['email']     ?? ''));
            $reason      = trim($_POST['reason']       ?? '');

            if (!isValidActionReason($reason)) {
                echo json_encode([
                    'status' => 'error',
                    'field' => 'reason',
                    'message' => 'Special characters are not allowed'
                ]);
                exit;
            }
            requireActionActorPassword($pdo_conn, $_POST['actor_password'] ?? '');

            if (empty($username)) {
                echo json_encode(['status' => 'error', 'field' => 'username', 'message' => 'Username is required.']);
                exit;
            }
            if (mb_strlen($username) > 15) {
                echo json_encode(['status' => 'error', 'field' => 'username', 'message' => 'Username must not exceed 15 characters.']);
                exit;
            }
            if (!preg_match('/^[A-Za-z][A-Za-z0-9]*_\d{3}$/', $username)) {
                echo json_encode(['status' => 'error', 'field' => 'username', 'message' => 'Username must end with an underscore followed by exactly 3 digits.']);
                exit;
            }
            $pdo_conn->exec('ALTER TABLE signup MODIFY COLUMN username VARCHAR(15) NOT NULL');
            $pdo_conn->exec('ALTER TABLE pending_registrations MODIFY COLUMN username VARCHAR(15) NOT NULL');
            if (empty($password)) {
                echo json_encode(['status' => 'error', 'field' => 'password', 'message' => 'Password is required.']);
                exit;
            }
            if (empty($email)) {
                echo json_encode(['status' => 'error', 'field' => 'email', 'message' => 'Email address is required.']);
                exit;
            }
            if ($password !== $re_password) {
                echo json_encode(['status' => 'error', 'field' => 'repassword', 'message' => 'Passwords do not match.']);
                exit;
            }
            if (strlen($password) < 8 || strlen($password) > 12) {
                echo json_encode(['status' => 'error', 'field' => 'password', 'message' => 'Password must be 8-12 characters.']);
                exit;
            }
            if (preg_match('/[A-Z]/', $password) !== 1
                || preg_match('/[a-z]/', $password) !== 1
                || preg_match('/\d/', $password) !== 1
                || preg_match('/[\W_]/', $password) !== 1
                || preg_match('/\s/', $password) === 1) {
                echo json_encode([
                    'status' => 'error',
                    'field' => 'password',
                    'message' => 'Password must include an uppercase letter, a lowercase letter, a digit, and a special character, with no spaces.'
                ]);
                exit;
            }

            // Validate role
            $allowedRoles = ['user', 'admin', 'super_admin'];
            if (!in_array($role, $allowedRoles)) {
                echo json_encode(['status' => 'error', 'field' => 'role', 'message' => 'Please select a valid role.']);
                exit;
            }
            $actorGrants = new Grants($pdo_conn, (string)($_SESSION['user_id'] ?? ''), $sessionRole);
            if ($sessionRole !== 'super_admin' && !$actorGrants->canAssignRole($role)) {
                http_response_code(403);
                echo json_encode(['status' => 'error', 'field' => 'role', 'message' => 'You are not allowed to assign this role.']);
                exit;
            }
            if ($hasAdminAccessInput && ($role !== 'admin' || $sessionRole !== 'super_admin')) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Additional privileges can only be set by the Super Admin when creating an Admin account.']);
                exit;
            }

            // Check if the plain-text password is already used by any existing account
            if (passwordIsUsed($pdo_conn, $password)) {
                echo json_encode(['status' => 'error', 'field' => 'password', 'message' => PASSWORD_IN_USE_MESSAGE]);
                exit;
            }

            // Check email uniqueness
            $chkEmailSignup  = $pdo_conn->prepare("SELECT COUNT(*) FROM signup WHERE email_address = :email AND is_deleted = 0");
            $chkEmailSignup->execute([':email' => $email]);
            $chkEmailPending = $pdo_conn->prepare("SELECT COUNT(*) FROM pending_registrations WHERE email_address = :email");
            $chkEmailPending->execute([':email' => $email]);
            if ((int)$chkEmailSignup->fetchColumn() > 0 || (int)$chkEmailPending->fetchColumn() > 0) {
                echo json_encode(['status' => 'error', 'field' => 'email', 'message' => 'Email already exists.']);
                exit;
            }

            // Check username uniqueness
            $chkUserSignup  = $pdo_conn->prepare("SELECT COUNT(*) FROM signup WHERE BINARY username = :username AND is_deleted = 0");
            $chkUserSignup->execute([':username' => $username]);
            $chkUserPending = $pdo_conn->prepare("SELECT COUNT(*) FROM pending_registrations WHERE BINARY username = :username");
            $chkUserPending->execute([':username' => $username]);
            if ((int)$chkUserSignup->fetchColumn() > 0 || (int)$chkUserPending->fetchColumn() > 0) {
                echo json_encode(['status' => 'error', 'field' => 'username', 'message' => 'Username already exists.']);
                exit;
            }

            $approved_by   = $_SESSION['username'] ?? 'super_admin';
            $approved_time = date('Y-m-d H:i:s');

            // Require the new account to complete its profile setup before using features.
            if ($role === 'admin') {
                Grants::ensureAdminAccessSchema($pdo_conn);
            }
            $pdo_conn->beginTransaction();
            $id = AccountId::reserveNextId($pdo_conn);
            $hpass = password_hash($password, PASSWORD_DEFAULT);
            // The account sets these security answers during first-login setup.
            $placeholder = password_hash('__SETUP_REQUIRED__' . $id, PASSWORD_DEFAULT);
            $stmt = $pdo_conn->prepare(
                "INSERT INTO `signup`
                    (`id`,`first_name`,`middle_initial`,`last_name`,`ex_name`,`sex`,
                     `birthdate`,`age`,`purok`,`barangay`,`city`,`province`,`country`,`zip_code`,
                     `email_address`,`username`,`password`,`auth1`,`auth2`,`auth3`,
                     `sq1_id`,`sq2_id`,`sq3_id`,
                     `role`,`status`,`force_setup`,`reviewed_by`,`approved_by`,`reviewed_time`,`approval_time`)
                 VALUES
                    (:id,'','','','','unknown',
                     '2000-01-01',0,'','','','','','',
                     :email,:username,:password,:auth1,:auth2,:auth3,
                     1,2,3,
                     :role,'approved',1,:reviewed_by,:approved_by,:reviewed_time,:approval_time)"
            );
            $stmt->bindValue(':id',           $id);
            $stmt->bindValue(':email',        $email);
            $stmt->bindValue(':username',     $username);
            $stmt->bindValue(':password',     $hpass);
            $stmt->bindValue(':auth1',        $placeholder);
            $stmt->bindValue(':auth2',        $placeholder);
            $stmt->bindValue(':auth3',        $placeholder);
            $stmt->bindValue(':role',         $role);
            $stmt->bindValue(':reviewed_by',  $approved_by);
            $stmt->bindValue(':approved_by',  $approved_by);
            $stmt->bindValue(':reviewed_time',$approved_time);
            $stmt->bindValue(':approval_time',$approved_time            );
            $stmt->execute();

            $createdId = $id;

            if ($role === 'admin' && $sessionRole === 'super_admin') {
                $additionalPrivileges = $_POST['additional_privileges'] ?? [];
                $assignableRoles = $_POST['assignable_roles'] ?? [];
                if (!is_array($additionalPrivileges) || !is_array($assignableRoles)) {
                    throw new InvalidArgumentException('Admin privileges must be submitted as valid selections.');
                }
                Grants::saveAdminAccess($pdo_conn, $createdId, $additionalPrivileges, $assignableRoles);
            }

            require_once __DIR__ . '/db_activity_log.php';
            logActivity($pdo_conn, $_SESSION['user_id'] ?? 0, $_SESSION['username'] ?? 'system',
                $_SESSION['user_role'] ?? 'super_admin', 'User Created', 'New account created — requires first-time setup',
                'insert', ($_SESSION['username'] ?? 'Super Admin') . ' created account for user: ' . $username, $reason);

            $handoff = $role === 'super_admin' && $sessionRole === 'super_admin';
            if ($handoff) {
                replaceActiveSuperAdmin($pdo_conn, $createdId, (string)$_SESSION['user_id']);
            }
            $pdo_conn->commit();
            if ($handoff) destroyCurrentSession();

            $emailSent = sendApprovalEmailFromUsers($email, $username, $username, $password);
            echo json_encode([
                'status' => 'success',
                'message' => $emailSent
                    ? 'Account created and notification email sent.'
                    : 'Account created, but the notification email could not be sent. Check the server mail log.',
                'email_sent' => $emailSent,
                'user_id' => $createdId,
                'force_logout' => $handoff
            ]);
            exit;
        }

        // ── Edit existing user ────────────────────────────────────────────
        if ($action === 'edit') {
            requireFeaturePrivilege($pdo_conn, 'user_management', 'edit');
            requireNotSuspended($pdo_conn);
            if (empty($user_id)) {
                echo json_encode(['status' => 'error', 'message' => 'Missing user ID.']);
                exit;
            }
            // Both admin and super_admin can edit users, but admin cannot edit super_admin accounts
            $sessionRole = $_SESSION['user_role'] ?? '';
            if ($sessionRole !== 'super_admin' && $sessionRole !== 'admin') {
                echo json_encode(['status' => 'error', 'message' => 'Insufficient permissions.']);
                exit;
            }
            $reason = trim($_POST['reason'] ?? '');
            if (!isValidActionReason($reason)) {
                echo json_encode([
                    'status' => 'error',
                    'field' => 'reason',
                    'message' => 'Special characters are not allowed'
                ]);
                exit;
            }
            requireActionActorPassword($pdo_conn, $_POST['actor_password'] ?? '');
            $hasAdminAccessInput = isset($_POST['manage_admin_access'])
                || array_key_exists('additional_privileges', $_POST)
                || array_key_exists('assignable_roles', $_POST);
            if ($sessionRole !== 'super_admin' && $hasAdminAccessInput) {
                http_response_code(403);
                echo json_encode(['status' => 'error', 'message' => 'Only the Super Admin can manage additional Admin privileges.']);
                exit;
            }
            $targetStmt = $pdo_conn->prepare(
                "SELECT role, status, force_setup, email_address, first_name, middle_initial, last_name, ex_name
                 FROM signup WHERE id = :id AND is_deleted = 0 LIMIT 1"
            );
            $targetStmt->execute([':id' => $user_id]);
            $targetAccount = $targetStmt->fetch(PDO::FETCH_ASSOC);
            if (!$targetAccount) {
                echo json_encode(['status' => 'error', 'message' => 'User not found.']);
                exit;
            }
            if (hasPendingDeleteRequest($pdo_conn, $user_id)) {
                http_response_code(409);
                echo json_encode(['status' => 'error', 'message' => 'This account cannot be edited while a deletion request is pending.']);
                exit;
            }
            if ($targetAccount['status'] === 'blocked') {
                http_response_code(409);
                echo json_encode(['status' => 'error', 'message' => 'Blocked accounts cannot be edited until they are unblocked.']);
                exit;
            }
            if ($targetAccount['status'] === 'pending') {
                echo json_encode(['status' => 'error', 'message' => 'Pending accounts are view-only and cannot be edited.']);
                exit;
            }
            // Block edit if the user has not completed their first-login setup
            if ((int)$targetAccount['force_setup'] === 1) {
                echo json_encode(['status' => 'error', 'message' => 'This account cannot be edited until the user completes their personal information setup.']);
                exit;
            }
            // Admin cannot edit a super_admin account
            if ($sessionRole === 'admin') {
                $targetRole = $targetAccount['role'];
                if ($targetRole === 'super_admin') {
                    echo json_encode(['status' => 'error', 'message' => 'Admins cannot edit Super Admin accounts.']);
                    exit;
                }
            }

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
            $username       = htmlspecialchars(trim($_POST['username']       ?? ''));
            $role           = trim($_POST['role']   ?? 'user');
            $status         = trim($_POST['status'] ?? 'pending');

            if (mb_strlen($username) > 15) {
                echo json_encode(['status' => 'error', 'field' => 'username', 'message' => 'Username must not exceed 15 characters.']);
                exit;
            }
            if (!preg_match('/^[A-Za-z][A-Za-z0-9]*_\d{3}$/', $username)) {
                echo json_encode(['status' => 'error', 'field' => 'username', 'message' => 'Username must end with an underscore followed by exactly 3 digits.']);
                exit;
            }
            $pdo_conn->exec('ALTER TABLE signup MODIFY COLUMN username VARCHAR(15) NOT NULL');
            $pdo_conn->exec('ALTER TABLE pending_registrations MODIFY COLUMN username VARCHAR(15) NOT NULL');

            // Validate role and status against allowed values
            $allowedRoles = ['user', 'admin', 'super_admin'];
            if (!in_array($role, $allowedRoles, true)) {
                echo json_encode(['status' => 'error', 'field' => 'role', 'message' => 'Please select a valid role.']);
                exit;
            }
            if (!in_array($status, ['pending', 'approved', 'rejected', 'blocked'])) $status = 'pending';

            // Admin role changes are limited to roles explicitly assigned by the Super Admin.
            if ($sessionRole === 'admin') {
                if ($role !== $targetAccount['role']) {
                    if ($user_id === (string)($_SESSION['user_id'] ?? '')) {
                        http_response_code(403);
                        echo json_encode(['status' => 'error', 'field' => 'role', 'message' => 'You cannot change your own account role.']);
                        exit;
                    }
                    $actorGrants = new Grants($pdo_conn, (string)($_SESSION['user_id'] ?? ''), $sessionRole);
                    if (!$actorGrants->canAssignRole($role)) {
                        http_response_code(403);
                        echo json_encode(['status' => 'error', 'field' => 'role', 'message' => 'You are not allowed to assign this role.']);
                        exit;
                    }
                }
                // Admin can only change status of regular users, not other admins or super admins
                if ($targetAccount['role'] === 'admin' || $targetAccount['role'] === 'super_admin') {
                    $status = $targetAccount['status'];
                }
                // Admin cannot change role — always lock it to the current role
                $role = $targetAccount['role'];
            }

            // A blocked account's role can only change as it is restored to Active.
            if ($targetAccount['status'] === 'blocked' && $status !== 'approved') {
                $role = $targetAccount['role'];
            }

            if ($hasAdminAccessInput && ($role !== 'admin' || $user_id === (string)($_SESSION['user_id'] ?? ''))) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Additional privileges can only be managed for another Admin account.']);
                exit;
            }
            if (isset($_POST['manage_admin_access'])) {
                $additionalPrivileges = $_POST['additional_privileges'] ?? [];
                $assignableRoles = $_POST['assignable_roles'] ?? [];
                if (!is_array($additionalPrivileges) || !is_array($assignableRoles)) {
                    http_response_code(400);
                    echo json_encode(['status' => 'error', 'message' => 'Admin privileges must be submitted as valid selections.']);
                    exit;
                }
            } elseif (array_key_exists('additional_privileges', $_POST) || array_key_exists('assignable_roles', $_POST)) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Admin privilege selections require an explicit access-management request.']);
                exit;
            }

            $currentRole = $targetAccount['role'];
            $currentStatus = $targetAccount['status'];
            $handoff = $sessionRole === 'super_admin' && $role === 'super_admin' && (
                $currentRole !== 'super_admin'
                || ($currentStatus === 'blocked' && $status === 'approved')
            );

            $stmt = $pdo_conn->prepare(
                "UPDATE signup SET
                    first_name = :first_name, last_name = :last_name,
                    middle_initial = :middle_initial, ex_name = :ex_name,
                    sex = :sex, birthdate = :birthdate, age = :age,
                    purok = :purok, barangay = :barangay, city = :city,
                    province = :province, country = :country, zip_code = :zip_code,
                          email_address = :email_address, username = :username,
                          role = :role, status = :status,
                          approved_by = CASE WHEN :assigned_role = 'super_admin' THEN :creator ELSE approved_by END
                 WHERE id = :id AND is_deleted = 0"
            );
            $stmt->bindValue(':first_name',     $first_name);
            $stmt->bindValue(':last_name',      $last_name);
            $stmt->bindValue(':middle_initial', $middle_initial);
            $stmt->bindValue(':ex_name',        $ex_name);
            $stmt->bindValue(':sex',            $sex);
            $stmt->bindValue(':birthdate',      $birthdate);
            $stmt->bindValue(':age',            $age, PDO::PARAM_INT);
            $stmt->bindValue(':purok',          $purok);
            $stmt->bindValue(':barangay',       $barangay);
            $stmt->bindValue(':city',           $city);
            $stmt->bindValue(':province',       $province);
            $stmt->bindValue(':country',        $country);
            $stmt->bindValue(':zip_code',       $zip_code);
            $stmt->bindValue(':email_address',  $email_address);
            $stmt->bindValue(':username',       $username);
            $stmt->bindValue(':role',           $role);
            $stmt->bindValue(':status',         $status);
            $stmt->bindValue(':assigned_role',  $role);
            $stmt->bindValue(':creator',        $_SESSION['username'] ?? '');
            $stmt->bindValue(':id',             $user_id);

            // If a new password was provided, update it separately
            $new_password = trim($_POST['password'] ?? '');
            $hashed = null;
            if (!empty($new_password)) {
                if (strlen($new_password) < 8 || strlen($new_password) > 12) {
                    echo json_encode(['status' => 'error', 'field' => 'password', 'message' => 'Password must be 8-12 characters.']);
                    exit;
                }
                if (preg_match('/[A-Z]/', $new_password) !== 1
                    || preg_match('/[a-z]/', $new_password) !== 1
                    || preg_match('/\d/', $new_password) !== 1
                    || preg_match('/[\W_]/', $new_password) !== 1
                    || preg_match('/\s/', $new_password) === 1) {
                    echo json_encode([
                        'status' => 'error',
                        'field' => 'password',
                        'message' => 'Password must include an uppercase letter, a lowercase letter, a digit, and a special character, with no spaces.'
                    ]);
                    exit;
                }
                // Prevent setting the same password that is already in use
                $curPwStmt = $pdo_conn->prepare("SELECT password FROM signup WHERE id = :id AND is_deleted = 0 LIMIT 1");
                $curPwStmt->bindValue(':id', $user_id);
                $curPwStmt->execute();
                $curHash = $curPwStmt->fetchColumn();
                if ($curHash && password_verify($new_password, $curHash)) {
                    echo json_encode(['status' => 'error', 'field' => 'password', 'message' => 'New password cannot be the same as your current password.']);
                    exit;
                }
                if (passwordIsUsed($pdo_conn, $new_password, $user_id)) {
                    echo json_encode(['status' => 'error', 'field' => 'password', 'message' => PASSWORD_IN_USE_MESSAGE]);
                    exit;
                }
                $hashed = password_hash($new_password, PASSWORD_DEFAULT);
            }

            // clearAdminAccess() is also used for non-admin targets and may create
            // these tables, so ensure the schema before opening the transaction.
            Grants::ensureAdminAccessSchema($pdo_conn);
            $pdo_conn->beginTransaction();
            $stmt->execute();
            if ($hashed !== null) {
                $pwStmt = $pdo_conn->prepare(
                    "UPDATE signup SET password = :password WHERE id = :id AND is_deleted = 0"
                );
                $pwStmt->bindValue(':password', $hashed);
                $pwStmt->bindValue(':id',       $user_id);
                $pwStmt->execute();
            }

            if (isset($_POST['manage_admin_access'])) {
                Grants::saveAdminAccess($pdo_conn, $user_id, $additionalPrivileges, $assignableRoles);
            } elseif ($role !== 'admin' || $currentRole !== 'admin') {
                Grants::clearAdminAccess($pdo_conn, $user_id);
            }

            if ($handoff) {
                replaceActiveSuperAdmin($pdo_conn, $user_id, (string)$_SESSION['user_id']);
            }

            // Log the edit action
            require_once __DIR__ . '/db_activity_log.php';
            logActivity($pdo_conn, $_SESSION['user_id'] ?? 0, $_SESSION['username'] ?? 'system',
                $_SESSION['user_role'] ?? 'super_admin', 'User Updated', 'User profile edited',
                'update', ($_SESSION['username'] ?? 'Admin') . ' updated user ID: ' . $user_id, $reason);
            $pdo_conn->commit();

            $fullName = trim(implode(' ', array_filter([
                $first_name,
                $middle_initial === '' ? '' : $middle_initial . '.',
                $last_name,
                $ex_name
            ])));
            $emailSent = AccountEmail::sendEvent(
                [$targetAccount['email_address'], $email_address],
                $fullName,
                'Account Updated - Prem Fitness Gym',
                'Your account information was updated. If you did not request this change, please contact the gym administration.',
                $reason
            );
            if ($handoff) destroyCurrentSession();
            echo json_encode([
                'status' => 'success',
                'message' => $emailSent
                    ? 'User updated and notification email sent.'
                    : 'User updated, but the notification email could not be sent. Check the server mail log.',
                'email_sent' => $emailSent,
                'force_logout' => $handoff
            ]);
            exit;
        }
 // ── Admin: submit delete request (stored in access_requests) ────────
        // Uses access_requests table with requested_feature = 'delete_user':
        //   user_id   = requesting admin's ID
        //   username  = requesting admin's username
        //   full_name = target user's full name
        //   role      = target user's ID (the user to be deleted)
        //   message   = admin's reason/comment
        if ($action === 'requestDelete') {
            requireFeaturePrivilege($pdo_conn, 'user_management', 'delete');
            // Only regular admins go through this flow; super_admin uses 'delete' directly
            if (($_SESSION['user_role'] ?? '') !== 'admin') {
                echo json_encode(['status' => 'error', 'message' => 'Insufficient permissions.']);
                exit;
            }

            if (empty($user_id)) {
                echo json_encode(['status' => 'error', 'message' => 'Missing user ID or reason.']);
                exit;
            }

            // Pending accounts have not been approved — they cannot be deleted from user management
            $pendChk = $pdo_conn->prepare("SELECT status FROM signup WHERE id = :id AND is_deleted = 0 LIMIT 1");
            $pendChk->execute([':id' => $user_id]);
            $pendStatus = $pendChk->fetchColumn();
            if ($pendStatus === 'pending') {
                echo json_encode(['status' => 'error', 'message' => 'Pending accounts cannot be deleted from user management.']);
                exit;
            }

            ensureAccessRequestsTable($pdo_conn);

            $reason = trim($_POST['reason'] ?? '');
            if (empty($user_id) || !isValidActionReason($reason)) {
                echo json_encode(['status' => 'error', 'message' => 'Special characters are not allowed']);
                exit;
            }
            requireActionActorPassword($pdo_conn, $_POST['actor_password'] ?? '');

            $pdo_conn->beginTransaction();
            // Lock the target so concurrent admins cannot submit duplicate pending requests.
            $uStmt = $pdo_conn->prepare(
                "SELECT username, email_address, first_name, middle_initial, last_name, ex_name,
                        CONCAT(first_name, ' ', last_name) AS full_name
                 FROM signup WHERE id = :id AND is_deleted = 0 LIMIT 1 FOR UPDATE"
            );
            $uStmt->bindValue(':id', $user_id);
            $uStmt->execute();
            $target = $uStmt->fetch(PDO::FETCH_ASSOC);
            if (!$target) {
                $pdo_conn->rollBack();
                echo json_encode(['status' => 'error', 'message' => 'User not found.']);
                exit;
            }

            // Prevent duplicate pending request for the same target user
            $chkStmt = $pdo_conn->prepare(
                "SELECT id FROM access_requests
                 WHERE role = :target_id AND requested_feature = 'delete_user' AND status = 'pending' LIMIT 1"
            );
            $chkStmt->bindValue(':target_id', $user_id);
            $chkStmt->execute();
            if ($chkStmt->fetch()) {
                $pdo_conn->rollBack();
                echo json_encode(['status' => 'error', 'message' => 'A delete request for this user is already pending.']);
                exit;
            }

            // Insert into access_requests — role column holds the target user ID
            $insStmt = $pdo_conn->prepare(
                "INSERT INTO access_requests (user_id, username, full_name, role, requested_feature, message, status)
                 VALUES (:uid, :uname, :fname, :target_id, 'delete_user', :reason, 'pending')"
            );
            $insStmt->bindValue(':uid',       $_SESSION['user_id']  ?? '');
            $insStmt->bindValue(':uname',     $_SESSION['username'] ?? '');
            $insStmt->bindValue(':fname',     $target['full_name']);
            $insStmt->bindValue(':target_id', $user_id);
            $insStmt->bindValue(':reason',    $reason);
            $insStmt->execute();

            require_once __DIR__ . '/db_activity_log.php';
            logActivity($pdo_conn, $_SESSION['user_id'] ?? 0, $_SESSION['username'] ?? 'system',
                $_SESSION['user_role'] ?? 'admin', 'Delete Request Submitted', 'Admin requested user deletion',
                'delete', ($_SESSION['username'] ?? 'Admin') . ' requested deletion of user ID: ' . $user_id, $reason);
            $pdo_conn->commit();

            $emailName = '@' . $target['username'];
            $emailSent = AccountEmail::sendEvent(
                [$target['email_address']],
                $emailName,
                'Account Deletion Requested - Prem Fitness Gym',
                'An administrator has requested deletion of your account. The request is awaiting review.',
                $reason
            );
            echo json_encode([
                'status' => 'success',
                'message' => $emailSent
                    ? 'Delete request submitted and notification email sent.'
                    : 'Delete request submitted, but the notification email could not be sent. Check the server mail log.',
                'email_sent' => $emailSent
            ]);
            exit;
        }

        // ── Super admin: fetch pending delete requests ────────────────────
        if ($action === 'getDeleteRequests') {
            if (($_SESSION['user_role'] ?? '') !== 'super_admin') {
                echo json_encode(['status' => 'error', 'message' => 'Insufficient permissions.']);
                exit;
            }
            ensureDeletionAttachmentsTable($pdo_conn);

            ensureAccessRequestsTable($pdo_conn);

            $filter = trim($_POST['filter'] ?? 'pending');
            $allowed = ['pending','approved','rejected','all'];
            if (!in_array($filter, $allowed)) $filter = 'pending';
            $where  = $filter === 'all'
                ? "WHERE ar.requested_feature = 'delete_user'"
                : "WHERE ar.requested_feature = 'delete_user' AND ar.status = :filter";

            $stmt = $pdo_conn->prepare(
                "SELECT ar.id, ar.user_id AS admin_id, ar.username AS admin_username,
                        ar.full_name AS target_full_name, ar.role AS target_user_id,
                        ar.message AS reason, ar.status, ar.reviewed_by, ar.reviewed_at, ar.created_at,
                        s.username AS target_username, s.role AS target_role,
                        da.id AS attachment_id, da.original_name AS attachment_name,
                        s.first_name, s.last_name
                 FROM access_requests ar
                 LEFT JOIN signup s ON s.id = ar.role
                 LEFT JOIN deletion_attachments da ON da.request_id = ar.id
                 $where
                 ORDER BY ar.created_at DESC"
            );
            if ($filter !== 'all') $stmt->bindValue(':filter', $filter);
            $stmt->execute();
            $requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(['status' => 'success', 'requests' => $requests]);
            exit;
        }

        // ── Super admin: approve delete request → permanently delete user ─
        if ($action === 'approveDeleteRequest') {
            if (($_SESSION['user_role'] ?? '') !== 'super_admin') {
                echo json_encode(['status' => 'error', 'message' => 'Insufficient permissions.']);
                exit;
            }
            $req_id = (int)($_POST['req_id'] ?? 0);
            $review_reason = trim($_POST['review_reason'] ?? '');
            if (!isValidActionReason($review_reason)) {
                echo json_encode(['status' => 'error', 'message' => 'Special characters are not allowed']);
                exit;
            }
            requireActionActorPassword($pdo_conn, $_POST['actor_password'] ?? '');
            if (!$req_id) {
                echo json_encode(['status' => 'error', 'message' => 'Missing request ID.']);
                exit;
            }

            // Get the request — role column = target user ID, message = admin's reason
            $reqStmt = $pdo_conn->prepare(
                "SELECT ar.role AS target_user_id, ar.message AS reason,
                        s.email_address, s.first_name, s.middle_initial, s.last_name, s.ex_name
                 FROM access_requests ar
                 LEFT JOIN signup s ON s.id = ar.role AND s.is_deleted = 0
                 WHERE ar.id = :id AND ar.requested_feature = 'delete_user' AND ar.status = 'pending'
                 LIMIT 1"
            );
            $reqStmt->bindValue(':id', $req_id, PDO::PARAM_INT);
            $reqStmt->execute();
            $req = $reqStmt->fetch(PDO::FETCH_ASSOC);
            if (!$req) {
                echo json_encode(['status' => 'error', 'message' => 'Request not found or already reviewed.']);
                exit;
            }

            ensureDeletionAttachmentsTable($pdo_conn);
            $attachment = validateDeletionAttachment($_FILES['deletion_attachment'] ?? []);
            $pdo_conn->beginTransaction();
            $delStmt = $pdo_conn->prepare(
                "DELETE FROM signup WHERE id = :id AND is_deleted = 0"
            );
            $delStmt->bindValue(':id', $req['target_user_id']);
            $delStmt->execute();
            if ($delStmt->rowCount() === 0) {
                $pdo_conn->rollBack();
                echo json_encode(['status' => 'error', 'message' => 'User not found or already deleted.']);
                exit;
            }

            // Mark request as approved
            $updStmt = $pdo_conn->prepare(
                "UPDATE access_requests SET status = 'approved', reviewed_by = :rb, reviewed_at = :ra WHERE id = :id"
            );
            $updStmt->bindValue(':rb', $_SESSION['username'] ?? '');
            $updStmt->bindValue(':ra', date('Y-m-d H:i:s'));
            $updStmt->bindValue(':id', $req_id, PDO::PARAM_INT);
            $updStmt->execute();
            saveDeletionAttachment($pdo_conn, $req_id, $attachment);
            $pdo_conn->commit();

            require_once __DIR__ . '/db_activity_log.php';
            logActivity($pdo_conn, $_SESSION['user_id'] ?? 0, $_SESSION['username'] ?? 'system',
                $_SESSION['user_role'] ?? 'super_admin', 'Delete Request Approved',
                'Super admin approved admin delete request',
                'delete', ($_SESSION['username'] ?? 'Super Admin') . ' approved deletion of user ID: ' . $req['target_user_id'],
                $review_reason);
            $emailName = trim(implode(' ', array_filter([
                $req['first_name'],
                empty($req['middle_initial']) ? '' : $req['middle_initial'] . '.',
                $req['last_name'],
                $req['ex_name']
            ])));
            $emailSent = AccountEmail::sendEvent(
                [$req['email_address']],
                $emailName,
                'Account Deleted - Prem Fitness Gym',
                'Your account has been permanently deleted.',
                $review_reason
            );
            echo json_encode([
                'status' => 'success',
                'message' => $emailSent
                    ? 'Approved. User deleted and notification email sent.'
                    : 'User deleted, but the notification email could not be sent. Check the server mail log.',
                'email_sent' => $emailSent
            ]);
            exit;
        }

        // ── Super admin: reject delete request ────────────────────────────
        if ($action === 'rejectDeleteRequest') {
            if (($_SESSION['user_role'] ?? '') !== 'super_admin') {
                echo json_encode(['status' => 'error', 'message' => 'Insufficient permissions.']);
                exit;
            }
            $req_id = (int)($_POST['req_id'] ?? 0);
            $review_reason = trim($_POST['review_reason'] ?? '');
            if (!isValidActionReason($review_reason)) {
                echo json_encode(['status' => 'error', 'message' => 'Special characters are not allowed']);
                exit;
            }
            requireActionActorPassword($pdo_conn, $_POST['actor_password'] ?? '');
            if (!$req_id) {
                echo json_encode(['status' => 'error', 'message' => 'Missing request ID.']);
                exit;
            }
            $reqStmt = $pdo_conn->prepare(
                "SELECT s.email_address, s.first_name, s.middle_initial, s.last_name, s.ex_name
                 FROM access_requests ar
                 LEFT JOIN signup s ON s.id = ar.role AND s.is_deleted = 0
                 WHERE ar.id = :id AND ar.requested_feature = 'delete_user' AND ar.status = 'pending'
                 LIMIT 1"
            );
            $reqStmt->execute([':id' => $req_id]);
            $req = $reqStmt->fetch(PDO::FETCH_ASSOC);
            $updStmt = $pdo_conn->prepare(
                "UPDATE access_requests SET status = 'rejected', reviewed_by = :rb, reviewed_at = :ra
                 WHERE id = :id AND requested_feature = 'delete_user' AND status = 'pending'"
            );
            $updStmt->bindValue(':rb', $_SESSION['username'] ?? '');
            $updStmt->bindValue(':ra', date('Y-m-d H:i:s'));
            $updStmt->bindValue(':id', $req_id, PDO::PARAM_INT);
            $updStmt->execute();
            if ($updStmt->rowCount() > 0) {
                require_once __DIR__ . '/db_activity_log.php';
                logActivity($pdo_conn, $_SESSION['user_id'] ?? 0, $_SESSION['username'] ?? 'system',
                    $_SESSION['user_role'] ?? 'super_admin', 'Delete Request Rejected',
                    'Super admin rejected admin delete request',
                    'update', ($_SESSION['username'] ?? 'Super Admin') . ' rejected delete request ID: ' . $req_id,
                    $review_reason);
                $emailName = trim(implode(' ', array_filter([
                    $req['first_name'] ?? '',
                    empty($req['middle_initial']) ? '' : $req['middle_initial'] . '.',
                    $req['last_name'] ?? '',
                    $req['ex_name'] ?? ''
                ])));
                $emailSent = AccountEmail::sendEvent(
                    [$req['email_address'] ?? ''],
                    $emailName,
                    'Account Deletion Request Update - Prem Fitness Gym',
                    'The request to delete your account was reviewed and declined.',
                    $review_reason
                );
                echo json_encode([
                    'status' => 'success',
                    'message' => $emailSent
                        ? 'Delete request rejected and notification email sent.'
                        : 'Delete request rejected, but the notification email could not be sent. Check the server mail log.',
                    'email_sent' => $emailSent
                ]);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Request not found or already reviewed.']);
            }
            exit;
        }

        // ── Super admin: direct permanent delete (no approval needed) ────
        if ($action === 'delete') {
            requireFeaturePrivilege($pdo_conn, 'user_management', 'delete_permanently');
            if (empty($user_id)) {
                echo json_encode(['status' => 'error', 'message' => 'Missing user ID.']);
                exit;
            }

            // Require a non-empty reason
            $reason = trim($_POST['reason'] ?? '');
            if (!isValidActionReason($reason)) {
                echo json_encode(['status' => 'error', 'message' => 'Special characters are not allowed']);
                exit;
            }
            requireActionActorPassword($pdo_conn, $_POST['actor_password'] ?? '');

            // Pending accounts have not been approved — they cannot be deleted from user management
            $pendChk2 = $pdo_conn->prepare(
                "SELECT status, role, email_address, first_name, middle_initial, last_name, ex_name
                 FROM signup WHERE id = :id AND is_deleted = 0 LIMIT 1"
            );
            $pendChk2->execute([':id' => $user_id]);
            $targetAccount = $pendChk2->fetch(PDO::FETCH_ASSOC);
            if (!$targetAccount) {
                echo json_encode(['status' => 'error', 'message' => 'User not found.']);
                exit;
            }
            if ($targetAccount['status'] === 'pending') {
                echo json_encode(['status' => 'error', 'message' => 'Pending accounts cannot be deleted from user management.']);
                exit;
            }
            if (hasPendingDeleteRequest($pdo_conn, $user_id)) {
                http_response_code(409);
                echo json_encode(['status' => 'error', 'message' => 'A deletion request for this user is already pending.']);
                exit;
            }
            if (($_SESSION['user_role'] ?? '') === 'admin'
                && ($targetAccount['role'] !== 'user' || $user_id === (string)($_SESSION['user_id'] ?? ''))) {
                http_response_code(403);
                echo json_encode(['status' => 'error', 'message' => 'Admins with permanent-delete access may delete member accounts only, not their own or other Admin accounts.']);
                exit;
            }
            ensureDeletionAttachmentsTable($pdo_conn);
            $attachment = validateDeletionAttachment($_FILES['deletion_attachment'] ?? []);
            $pdo_conn->beginTransaction();
            $reservation = $pdo_conn->prepare(
                "INSERT INTO access_requests (user_id, username, full_name, role, requested_feature, message, status)
                 SELECT :actor_id, :actor_name, CONCAT(first_name, ' ', last_name), id, 'deleted_user_id', :reason, 'deleted'
                 FROM signup WHERE id = :id AND is_deleted = 0"
            );
            $reservation->execute([
                ':actor_id' => $_SESSION['user_id'] ?? '',
                ':actor_name' => $_SESSION['username'] ?? '',
                ':reason' => $reason,
                ':id' => $user_id,
            ]);
            saveDeletionAttachment($pdo_conn, (int)$pdo_conn->lastInsertId(), $attachment);
            $stmt = $pdo_conn->prepare(
                "DELETE FROM signup WHERE id = :id AND is_deleted = 0"
            );
            $stmt->bindValue(':id', $user_id);
            $stmt->execute();
            if ($stmt->rowCount() > 0) {
                $pdo_conn->commit();
                require_once __DIR__ . '/db_activity_log.php';
                logActivity($pdo_conn, $_SESSION['user_id'] ?? 0, $_SESSION['username'] ?? 'system',
                    $_SESSION['user_role'] ?? 'super_admin', 'User Permanently Deleted', 'User and related records permanently deleted',
                    'delete', ($_SESSION['username'] ?? 'Super Admin') . ' deleted user ID: ' . $user_id, $reason);
                $emailName = trim(implode(' ', array_filter([
                    $targetAccount['first_name'],
                    empty($targetAccount['middle_initial']) ? '' : $targetAccount['middle_initial'] . '.',
                    $targetAccount['last_name'],
                    $targetAccount['ex_name']
                ])));
                $emailSent = AccountEmail::sendEvent(
                    [$targetAccount['email_address']],
                    $emailName,
                    'Account Deleted - Prem Fitness Gym',
                    'Your account has been permanently deleted.',
                    $reason
                );
                echo json_encode([
                    'status' => 'success',
                    'message' => $emailSent
                        ? 'User and related records permanently deleted; notification email sent.'
                        : 'User deleted, but the notification email could not be sent. Check the server mail log.',
                    'email_sent' => $emailSent
                ]);
            } else {
                $pdo_conn->rollBack();
                echo json_encode(['status' => 'error', 'message' => 'User not found.']);
            }
            exit;
        }

        // ── Block user ────────────────────────────────────────────────────
        if ($action === 'block') {
            requireFeaturePrivilege($pdo_conn, 'user_management', 'block_unblock');
            if (empty($user_id)) {
                echo json_encode(['status' => 'error', 'message' => 'Missing user ID.']);
                exit;
            }

            // Prevent blocking yourself
            if ($user_id === ($_SESSION['user_id'] ?? '')) {
                echo json_encode(['status' => 'error', 'message' => 'You cannot block your own account.']);
                exit;
            }

            // Require a non-empty reason
            $reason = trim($_POST['reason'] ?? '');
            if (!isValidActionReason($reason)) {
                echo json_encode(['status' => 'error', 'message' => 'Special characters are not allowed']);
                exit;
            }
            requireActionActorPassword($pdo_conn, $_POST['actor_password'] ?? '');

            // Pending accounts have not been approved yet — they cannot be blocked
            $statusChk = $pdo_conn->prepare(
                "SELECT status, role, email_address, first_name, middle_initial, last_name, ex_name
                 FROM signup WHERE id = :id AND is_deleted = 0 LIMIT 1"
            );
            $statusChk->execute([':id' => $user_id]);
            $statusRow = $statusChk->fetch(PDO::FETCH_ASSOC);
            if ($statusRow && hasPendingDeleteRequest($pdo_conn, $user_id)) {
                http_response_code(409);
                echo json_encode(['status' => 'error', 'message' => 'This account cannot be blocked or unblocked while a deletion request is pending.']);
                exit;
            }
            if ($statusRow && $statusRow['status'] === 'pending') {
                echo json_encode(['status' => 'error', 'message' => 'Pending accounts cannot be blocked.']);
                exit;
            }

            // Admins cannot block other admins or super admins
            if (($_SESSION['user_role'] ?? '') === 'admin') {
                $targetRole = $statusRow['role'] ?? '';
                if ($targetRole === 'admin' || $targetRole === 'super_admin') {
                    echo json_encode(['status' => 'error', 'message' => 'Admins cannot block other Admins or Super Admins.']);
                    exit;
                }
            }

            $stmt = $pdo_conn->prepare(
                "UPDATE signup SET status = 'blocked' WHERE id = :id AND is_deleted = 0 AND status != 'blocked'"
            );
            $stmt->bindValue(':id', $user_id);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                require_once __DIR__ . '/db_activity_log.php';
                logActivity($pdo_conn, $_SESSION['user_id'] ?? 0, $_SESSION['username'] ?? 'system',
                    $_SESSION['user_role'] ?? 'admin', 'User Blocked', 'User account suspended',
                    'update', ($_SESSION['username'] ?? 'Admin') . ' blocked user ID: ' . $user_id, $reason);
                $emailName = trim(implode(' ', array_filter([
                    $statusRow['first_name'],
                    empty($statusRow['middle_initial']) ? '' : $statusRow['middle_initial'] . '.',
                    $statusRow['last_name'],
                    $statusRow['ex_name']
                ])));
                $emailSent = AccountEmail::sendEvent(
                    [$statusRow['email_address']],
                    $emailName,
                    'Account Blocked - Prem Fitness Gym',
                    'Your account has been blocked and you can no longer sign in.',
                    $reason
                );
                echo json_encode([
                    'status' => 'success',
                    'message' => $emailSent
                        ? 'User blocked and notification email sent.'
                        : 'User blocked, but the notification email could not be sent. Check the server mail log.',
                    'email_sent' => $emailSent
                ]);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'User not found or already blocked.']);
            }
            exit;
        }

        // ── Unblock user ──────────────────────────────────────────────────
        if ($action === 'unblock') {
            requireFeaturePrivilege($pdo_conn, 'user_management', 'block_unblock');
            if (empty($user_id)) {
                echo json_encode(['status' => 'error', 'message' => 'Missing user ID.']);
                exit;
            }

            // Require a non-empty reason
            $reason = trim($_POST['reason'] ?? '');
            if (!isValidActionReason($reason)) {
                echo json_encode(['status' => 'error', 'message' => 'Special characters are not allowed']);
                exit;
            }
            requireActionActorPassword($pdo_conn, $_POST['actor_password'] ?? '');

            // Get the role of the account being unblocked
            $targetRoleStmt = $pdo_conn->prepare(
                "SELECT role, email_address, first_name, middle_initial, last_name, ex_name
                 FROM signup WHERE id = :id AND is_deleted = 0 LIMIT 1"
            );
            $targetRoleStmt->execute([':id' => $user_id]);
            $targetAccount = $targetRoleStmt->fetch(PDO::FETCH_ASSOC);
            if (!$targetAccount) {
                echo json_encode(['status' => 'error', 'message' => 'User not found or not blocked.']);
                exit;
            }
            if (hasPendingDeleteRequest($pdo_conn, $user_id)) {
                http_response_code(409);
                echo json_encode(['status' => 'error', 'message' => 'This account cannot be blocked or unblocked while a deletion request is pending.']);
                exit;
            }
            $targetRole = $targetAccount['role'];

            if ($targetRole === 'super_admin' && ($_SESSION['user_role'] ?? '') !== 'super_admin') {
                echo json_encode(['status' => 'error', 'message' => 'Only the current Super Admin can reactivate a Super Admin account.']);
                exit;
            }

            $unblockRole = $targetRole;
            if ($targetRole === 'super_admin') {
                $unblockRole = trim($_POST['unblock_role'] ?? 'super_admin');
                if (!in_array($unblockRole, ['super_admin', 'admin', 'user'], true)) {
                    echo json_encode(['status' => 'error', 'message' => 'Select a valid role for the unblocked Super Admin.']);
                    exit;
                }
            } elseif (isset($_POST['unblock_role'])) {
                echo json_encode(['status' => 'error', 'message' => 'Role changes are only allowed when unblocking a Super Admin.']);
                exit;
            }

            if ($targetRole !== $unblockRole) {
                Grants::ensureAdminAccessSchema($pdo_conn);
            }
            $pdo_conn->beginTransaction();
            $stmt = $pdo_conn->prepare(
                "UPDATE signup SET role = :role, status = 'approved'
                 WHERE id = :id AND is_deleted = 0 AND status = 'blocked' AND role = :current_role"
            );
            $stmt->bindValue(':role', $unblockRole);
            $stmt->bindValue(':id', $user_id);
            $stmt->bindValue(':current_role', $targetRole);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                $handoff = $unblockRole === 'super_admin';
                if ($handoff) {
                    replaceActiveSuperAdmin($pdo_conn, $user_id, (string)$_SESSION['user_id']);
                }
                if ($targetRole !== $unblockRole) {
                    Grants::clearAdminAccess($pdo_conn, $user_id);
                }
                require_once __DIR__ . '/db_activity_log.php';
                logActivity($pdo_conn, $_SESSION['user_id'] ?? 0, $_SESSION['username'] ?? 'system',
                    $_SESSION['user_role'] ?? 'admin', 'User Unblocked', 'User account restored',
                    'update', ($_SESSION['username'] ?? 'Admin') . ' unblocked user ID: ' . $user_id
                        . ($targetRole !== $unblockRole ? ' and changed role from ' . $targetRole . ' to ' . $unblockRole : ''), $reason);
                $pdo_conn->commit();
                $emailName = trim(implode(' ', array_filter([
                    $targetAccount['first_name'] ?? '',
                    empty($targetAccount['middle_initial']) ? '' : $targetAccount['middle_initial'] . '.',
                    $targetAccount['last_name'] ?? '',
                    $targetAccount['ex_name'] ?? ''
                ])));
                $emailSent = AccountEmail::sendEvent(
                    [$targetAccount['email_address'] ?? ''],
                    $emailName,
                    'Account Unblocked - Prem Fitness Gym',
                    'Your account has been unblocked and you can sign in again.',
                    $reason
                );
                if ($handoff) destroyCurrentSession();
                $roleLabels = ['super_admin' => 'Super Admin', 'admin' => 'Admin', 'user' => 'Member/User'];
                $message = 'User unblocked.';
                if ($targetRole !== $unblockRole) {
                    $message = 'User unblocked and role changed to ' . $roleLabels[$unblockRole] . '.';
                }
                $message .= $emailSent
                    ? ' Notification email sent.'
                    : ' Notification email could not be sent. Check the server mail log.';
                echo json_encode([
                    'status' => 'success',
                    'message' => $message,
                    'email_sent' => $emailSent,
                    'force_logout' => $handoff
                ]);
            } else {
                $pdo_conn->rollBack();
                echo json_encode(['status' => 'error', 'message' => 'User not found or not blocked.']);
            }
            exit;
        }

        echo json_encode(['status' => 'error', 'message' => 'Unknown action.']);
        exit;
    }

    echo json_encode(['status' => 'error', 'message' => 'Invalid request.']);

} catch (Throwable $e) {
    if (isset($pdo_conn) && $pdo_conn instanceof PDO && $pdo_conn->inTransaction()) {
        $pdo_conn->rollBack();
    }
    error_log('User management request failed: ' . $e->getMessage());
    if ($e instanceof InvalidArgumentException) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        exit;
    }
    if ($e instanceof PDOException && (string)$e->getCode() === '23000') {
        $databaseError = $e->errorInfo[2] ?? $e->getMessage();
        foreach (['email_address' => 'Email already exists.', 'username' => 'Username already exists.'] as $field => $message) {
            if (stripos($databaseError, $field) !== false) {
                echo json_encode(['status' => 'error', 'field' => $field === 'email_address' ? 'email' : $field, 'message' => $message]);
                exit;
            }
        }
    }
    echo json_encode(['status' => 'error', 'message' => 'The request could not be completed. Please try again.']);
} finally {
    $pdo_conn = null; // close the DB connection
}

// ── Email helper: approval notification sent when super_admin adds a user directly ──
function sendApprovalEmailFromUsers($to_email, $full_name, $username, $plain_password = '') {
    $gym_name = 'Prem Fitness Gym';
    $year     = date('Y');

    $html = '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"></head>
<body style="margin:0;padding:0;background:#f3f4f6;font-family:Arial,sans-serif;">
<table width="100%" cellpadding="0" cellspacing="0" style="background:#f3f4f6;padding:40px 0;">
  <tr><td align="center">
    <table width="560" cellpadding="0" cellspacing="0" style="background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,.08);">
      <tr><td style="background:#7f1d1d;padding:28px 32px;text-align:center;">
        <h1 style="margin:0;color:#fff;font-size:22px;font-weight:700;">' . htmlspecialchars($gym_name) . '</h1>
        <p style="margin:6px 0 0;color:#fca5a5;font-size:13px;">Account Created &amp; Approved</p>
      </td></tr>
      <tr><td style="padding:32px 32px 8px;">
        <h2 style="margin:0 0 8px;font-size:20px;color:#111827;">Your Account is Approved!</h2>
        <p style="margin:0;font-size:15px;color:#374151;">Hello <strong>' . htmlspecialchars($full_name) . '</strong>,</p>
        <p style="margin:12px 0 0;font-size:14px;color:#6b7280;line-height:1.7;">
          Your account at <strong>' . htmlspecialchars($gym_name) . '</strong> has been created and approved by the administration. Use the credentials below to log in.
        </p>
      </td></tr>
      <tr><td style="padding:8px 32px 16px;">
        <div style="background:#f9fafb;border:1px solid #e5e7eb;border-radius:8px;padding:18px 20px;">
          <p style="margin:0 0 4px;font-size:12px;font-weight:700;color:#9ca3af;text-transform:uppercase;letter-spacing:.05em;">Your Login Credentials</p>
          <table cellpadding="0" cellspacing="0" style="margin-top:10px;width:100%;">
            <tr>
              <td style="font-size:13px;color:#6b7280;padding:5px 0;width:130px;">Username</td>
              <td style="font-size:14px;font-weight:700;color:#111827;padding:5px 0;">: ' . htmlspecialchars($username) . '</td>
            </tr>
            <tr>
              <td style="font-size:13px;color:#6b7280;padding:5px 0;">Email</td>
              <td style="font-size:14px;color:#111827;padding:5px 0;">: ' . htmlspecialchars($to_email) . '</td>
            </tr>
            <tr>
              <td style="font-size:13px;color:#6b7280;padding:5px 0;">Password</td>
              <td style="font-size:14px;font-weight:700;color:#7f1d1d;padding:5px 0;letter-spacing:.04em;">: ' . htmlspecialchars($plain_password) . '</td>
            </tr>
          </table>
        </div>
      </td></tr>
      <tr><td style="padding:0 32px 24px;">
        <div style="background:#fef9c3;border:1px solid #fde047;border-radius:8px;padding:14px 16px;">
          <p style="margin:0;font-size:13px;color:#713f12;line-height:1.6;">
            <strong>Important:</strong> Upon first login you will be required to complete your profile, <strong>change this password</strong>, and set up security questions before you can access any features.
          </p>
        </div>
      </td></tr>
      <tr><td style="background:#f9fafb;border-top:1px solid #e5e7eb;padding:20px 32px;text-align:center;">
        <p style="margin:0;font-size:12px;color:#9ca3af;">&copy; ' . $year . ' ' . htmlspecialchars($gym_name) . '. All rights reserved.</p>
      </td></tr>
    </table>
  </td></tr>
</table>
</body></html>';

    return AccountEmail::sendHtml(
        $to_email,
        $full_name,
        'Account Created - ' . $gym_name,
        $html,
        'Hello ' . $full_name . ', your account at ' . $gym_name . ' has been created. Username: ' . $username . ' | Password: ' . $plain_password . '. Please change your password upon first login.'
    );
}
?>
