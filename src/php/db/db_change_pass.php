<?php
header('Content-Type: application/json');

try {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        require_once __DIR__ . '/../db/db_connection.php';
        // Start secure session (must match forgot-pass flow)
        ini_set('session.cookie_httponly', 1);
        ini_set('session.use_strict_mode', 1);
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        // Required Fields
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

        // Ensure user came from forgot-pass flow (session user_id must be set)
        if (!isset($_SESSION['user_id'])) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Unauthorized or session expired. Please re-verify via Forgot Password.'
            ]);
            exit;
        }
        $user_id = (int) $_SESSION['user_id'];

        // Sanitize input
        $password = trim($_POST['password']);
        $re_password = trim($_POST['re-password']);

        // Password pattern
        $PassWord = '/^(?!.*\s)(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*(),.?":{}|<>]).{8,}$/';
       
        $errors = [];
        // Validate password format
        if (!preg_match($PassWord, $password)) {
            $errors[] = 'Password must contain letters, numbers, special characters, and be at least 8 characters long.';
        }
        // Confirm match
        if ($password !== $re_password) {
            $errors[] = 'Passwords do not match.';
        }
        // Check against the current user's existing password (prevent reusing the same password)
        $stmt = $pdo_conn->prepare("SELECT password FROM signup WHERE id = :id");
        $stmt->bindValue(':id', $user_id, PDO::PARAM_INT);
        $stmt->execute();
        $currentHash = $stmt->fetch(PDO::FETCH_COLUMN);
        if ($currentHash && password_verify($password, $currentHash)) {
            $errors[] = 'New password must be different from your current password.';
        }
        if (!empty($errors)) {
            echo json_encode(['status' => 'error', 'message' => $errors]);
            exit;
        }
        // Hash and update existing user
        $hpass = password_hash($password, PASSWORD_DEFAULT);
        $sql = "UPDATE `signup` SET `password` = :password WHERE `id` = :id";
        $stmt = $pdo_conn->prepare($sql);
        $stmt->bindValue(':password', $hpass, PDO::PARAM_STR);
        $stmt->bindValue(':id', $user_id, PDO::PARAM_INT);

        if ($stmt->execute() && $stmt->rowCount() > 0) {
            echo json_encode(['status' => 'success', 'message' => 'Password changed successfully.']);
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
?>
