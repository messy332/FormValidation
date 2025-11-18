<?php
// SECURITY CONFIGURATIONS for session cookies
ini_set('session.cookie_httponly', 1);  // Prevent JavaScript access to session cookies
ini_set('session.cookie_secure', 1);    // Only send cookies over HTTPS
ini_set('session.use_strict_mode', 1);  // Reject uninitialized session IDs
session_start();                         // Start secure session
header('Content-Type: application/json'); // Set JSON response format

try {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        require_once __DIR__ . '/../db/db_connection.php';
        // Validate required input fields
        $required_fields = ['id', 'auth1', 'auth2', 'auth3'];
        $missing = [];
        foreach ($required_fields as $field) {
            if (!isset($_POST[$field]) || trim($_POST[$field]) === '') {
                $missing[] = $field;
            }
        }
        if (!empty($missing)) {
            echo json_encode(['status' => 'error', 'message' => 'Please fill in all authentication answers.']);
            exit;
        }
        // Sanitize input data
        $userIdInput = trim($_POST['id']);
        $auth1 = trim($_POST['auth1']);
        $auth2 = trim($_POST['auth2']);
        $auth3 = trim($_POST['auth3']);

        // Retrieve user's security question answers and username from database
        $sql = "SELECT `id`, `username`, `auth1`, `auth2`, `auth3` FROM `signup` WHERE `id` = :id LIMIT 1";
        $stmt = $pdo_conn->prepare($sql);
        $stmt->bindValue(':id', $userIdInput, PDO::PARAM_STR);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            echo json_encode(['status' => 'error', 'message' => 'ID number not found.']);
            exit;
        }
        // Verify security question answers (compare with hashed answers)
        $m1 = password_verify($auth1, $row['auth1']);  // Check answer 1
        $m2 = password_verify($auth2, $row['auth2']);  // Check answer 2
        $m3 = password_verify($auth3, $row['auth3']);  // Check answer 3
        $matchCount = ($m1 ? 1 : 0) + ($m2 ? 1 : 0) + ($m3 ? 1 : 0);

        // if results (require 2/3 correct answers) to change the password
        if ($matchCount >= 2) {
            // SUCCESS: Grant access to password change functionality
            session_regenerate_id(true);  // Regenerate session ID for security
            $_SESSION['reset_user_id'] = $row['id'];  // Store user ID for password change process (different from login user_id)
            $_SESSION['reset_username'] = $row['username'];  // Store username temporarily for display
            echo json_encode([
                'status' => 'success',
                'message' => 'Authentication matched. You may change your password.',
                'user_id' => $row['id']
            ]);
            exit;
        }
        // FAILURE: Provide detailed feedback for incorrect answers
        $errors = [];
        if (!$m1) {
            $errors['auth1'] = 'Incorrect answer.';
        }
        if (!$m2) {
            $errors['auth2'] = 'Incorrect answer.';
        }
        if (!$m3) {
            $errors['auth3'] = 'Incorrect answer.';
        }
        echo json_encode(['status' => 'error', 'message' => $errors]);
        exit;
    }
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
} finally {
    $pdo_conn = null;
}
?>
