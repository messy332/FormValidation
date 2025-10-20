<?php
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 1);
ini_set('session.use_strict_mode', 1);
session_start();
header('Content-Type: application/json');

try {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        require_once __DIR__ . '/../db/db_connection.php';

        // --- Validate input ---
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

        $userIdInput = trim($_POST['id']);
        $auth1 = trim($_POST['auth1']);
        $auth2 = trim($_POST['auth2']);
        $auth3 = trim($_POST['auth3']);

        // Fetch only the user specified by ID No. (assumes column `id` stores the identifier)
        $sql = "SELECT `id`, `auth1`, `auth2`, `auth3` FROM `signup` WHERE `id` = :id LIMIT 1";
        $stmt = $pdo_conn->prepare($sql);
        $stmt->bindValue(':id', $userIdInput, PDO::PARAM_STR);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            echo json_encode(['status' => 'error', 'message' => 'ID number not found.']);
            exit;
        }

        $m1 = password_verify($auth1, $row['auth1']);
        $m2 = password_verify($auth2, $row['auth2']);
        $m3 = password_verify($auth3, $row['auth3']);
        $matchCount = ($m1 ? 1 : 0) + ($m2 ? 1 : 0) + ($m3 ? 1 : 0);

        if ($matchCount >= 2) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $row['id'];
            echo json_encode([
                'status' => 'success',
                'message' => 'Authentication matched. You may change your password.',
                'user_id' => $row['id']
            ]);
            exit;
        }
        // Build per-field errors only for incorrect answers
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
