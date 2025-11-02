<?php
/**
 * FORGOT PASSWORD AUTHENTICATION SYSTEM
 * 
 * Purpose: Handles password recovery through security question verification
 * 
 * PROCESS:
 * 1. User provides their ID number
 * 2. User answers 3 security questions
 * 3. System verifies at least 2 out of 3 answers are correct
 * 4. If successful, creates session for password change access
 * 
 * SECURITY FEATURES:
 * - Requires ID number for user identification
 * - Uses hashed security question answers
 * - Minimum 2/3 correct answers required
 * - Session regeneration for security
 * - Detailed error feedback per question
 */

// SECURITY CONFIGURATIONS for session cookies
ini_set('session.cookie_httponly', 1);  // Prevent JavaScript access to session cookies
ini_set('session.cookie_secure', 1);    // Only send cookies over HTTPS
ini_set('session.use_strict_mode', 1);  // Reject uninitialized session IDs

session_start();                         // Start secure session
header('Content-Type: application/json'); // Set JSON response format

try {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        require_once __DIR__ . '/../db/db_connection.php';

        // STEP 1: Validate required input fields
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

        // STEP 2: Sanitize input data
        $userIdInput = trim($_POST['id']);
        $auth1 = trim($_POST['auth1']);
        $auth2 = trim($_POST['auth2']);
        $auth3 = trim($_POST['auth3']);

        // STEP 3: Retrieve user's security question answers from database
        $sql = "SELECT `id`, `auth1`, `auth2`, `auth3` FROM `signup` WHERE `id` = :id LIMIT 1";
        $stmt = $pdo_conn->prepare($sql);
        $stmt->bindValue(':id', $userIdInput, PDO::PARAM_STR);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            echo json_encode(['status' => 'error', 'message' => 'ID number not found.']);
            exit;
        }

        // STEP 4: Verify security question answers (compare with hashed answers)
        $m1 = password_verify($auth1, $row['auth1']);  // Check answer 1
        $m2 = password_verify($auth2, $row['auth2']);  // Check answer 2
        $m3 = password_verify($auth3, $row['auth3']);  // Check answer 3
        $matchCount = ($m1 ? 1 : 0) + ($m2 ? 1 : 0) + ($m3 ? 1 : 0);

        // STEP 5: Process authentication results (require 2/3 correct answers)
        if ($matchCount >= 2) {
            // SUCCESS: Grant access to password change functionality
            session_regenerate_id(true);  // Regenerate session ID for security
            $_SESSION['user_id'] = $row['id'];  // Store user ID for password change process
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
            $errors['auth1'] = 'Incorrect answer for Question 1.';
        }
        if (!$m2) {
            $errors['auth2'] = 'Incorrect answer for Question 2.';
        }
        if (!$m3) {
            $errors['auth3'] = 'Incorrect answer for Question 3.';
        }
        echo json_encode(['status' => 'error', 'message' => $errors]);
        exit;
    }
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
} finally {
    $pdo_conn = null;
}
