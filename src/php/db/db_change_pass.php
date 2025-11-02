<?php
/**
 * PASSWORD CHANGE SYSTEM
 * 
 * Purpose: Handles secure password updates after forgot password authentication
 * 
 * SECURITY REQUIREMENTS:
 * - User must have valid session from forgot password process
 * - New password must meet complexity requirements
 * - New password must be different from current password
 * - Password confirmation must match
 * 
 * VALIDATION RULES:
 * - Minimum 8 characters
 * - Must contain: uppercase, lowercase, numbers, special characters
 * - No whitespace allowed
 * - Cannot reuse current password
 */

header('Content-Type: application/json'); // Set JSON response format

try {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        require_once __DIR__ . '/../db/db_connection.php';
        
        // SECURITY CONFIGURATIONS (must match forgot password flow)
        ini_set('session.cookie_httponly', 1);
        ini_set('session.use_strict_mode', 1);  
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        // STEP 1: Validate required input fields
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

        // STEP 2: Verify user authorization (must come from forgot password process)
        if (!isset($_SESSION['user_id'])) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Unauthorized or session expired. Please re-verify via Forgot Password.'
            ]);
            exit;
        }
        $user_id = (int) $_SESSION['user_id'];

        // STEP 3: Sanitize input data
        $password = trim($_POST['password']);
        $re_password = trim($_POST['re-password']);

        // STEP 4: Define password complexity requirements
        $PassWord = '/^(?!.*\s)(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*(),.?":{}|<>]).{8,}$/';

        // STEP 5: Comprehensive password validation
        $errors = [];
        
        // Validate password complexity
        if (!preg_match($PassWord, $password)) {
            $errors[] = 'Password must contain letters, numbers, special characters, and be at least 8 characters long.';
        }
        
        // Validate password confirmation
        if ($password !== $re_password) {
            $errors[] = 'Passwords do not match.';
        }
        
        // Prevent password reuse (security measure)
        $stmt = $pdo_conn->prepare("SELECT password FROM signup WHERE id = :id");
        $stmt->bindValue(':id', $user_id, PDO::PARAM_INT);
        $stmt->execute();
        $currentHash = $stmt->fetch(PDO::FETCH_COLUMN);
        if ($currentHash && password_verify($password, $currentHash)) {
            $errors[] = 'New password must be different from your current password.';
        }
        // STEP 6: Handle validation errors
        if (!empty($errors)) {
            echo json_encode(['status' => 'error', 'message' => $errors]);
            exit;
        }
        
        // STEP 7: Update password in database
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
