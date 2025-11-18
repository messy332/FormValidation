<?php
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
        // Validate required input fields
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
        // Verify user authorization (must come from forgot password process)
        if (!isset($_SESSION['reset_user_id']) || !isset($_SESSION['reset_username'])) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Unauthorized or session expired. Please re-verify via Forgot Password.'
            ]);
            exit;
        }
        $user_id = (int) $_SESSION['reset_user_id'];
        // Sanitize input data
        $password = trim($_POST['password']);
        $re_password = trim($_POST['re-password']);
        // Prevent password reuse (security measure)
        $stmt = $pdo_conn->prepare("SELECT password FROM signup WHERE id = :id");
        $stmt->bindValue(':id', $user_id, PDO::PARAM_INT);
        $stmt->execute();
        $currentHash = $stmt->fetch(PDO::FETCH_COLUMN);
        if ($currentHash && password_verify($password, $currentHash)) {
            echo json_encode(['status' => 'error', 'message' => 'Must be different from your current password.']);
            exit;
        }
        // Update password in database
        $hpass = password_hash($password, PASSWORD_DEFAULT);
        $sql = "UPDATE `signup` SET `password` = :password WHERE `id` = :id";
        $stmt = $pdo_conn->prepare($sql);
        $stmt->bindValue(':password', $hpass, PDO::PARAM_STR);
        $stmt->bindValue(':id', $user_id, PDO::PARAM_INT);
        if ($stmt->execute() && $stmt->rowCount() > 0) {
            // Clear temporary session data after successful password change
            unset($_SESSION['reset_user_id']);
            unset($_SESSION['reset_username']);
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
