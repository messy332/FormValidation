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
        $required_fields = ['auth1', 'auth2', 'auth3'];
        foreach ($required_fields as $field) {
            if (!isset($_POST[$field]) || trim($_POST[$field]) === '') {
                echo json_encode(['status' => 'error', 'message' => 'Missing required fields.']);
                exit;
            }
        }

        $auth1 = trim($_POST['auth1']);
        $auth2 = trim($_POST['auth2']);
        $auth3 = trim($_POST['auth3']);

        $sql = "SELECT `id`, `auth1`, `auth2`, `auth3` FROM `signup`";
        $stmt = $pdo_conn->prepare($sql);
        $stmt->execute();
        $response = ['status' => 'error', 'message' => 'Invalid authentication credentials.'];
  
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            if (
                password_verify($auth1, $row['auth1']) &&
                password_verify($auth2, $row['auth2']) &&
                password_verify($auth3, $row['auth3'])
            ) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = $row['id'];
               echo json_encode([
                    'status' => 'success',
                    'message' => 'Authentication Match',
                    'user_id' => $row['id']
                ]);
                exit;
                if(!password_verify($auth1, $row['auth1'])){
                    session_regenerate_id(false);
                    $_SESSION['user_id'] = $row['id'];
                   echo json_encode([
                        'status' => 'error',
                        'message' => 'Authentication Question1 did not match.',
                        'user_id' => $row['id']
                    ]);
                    exit;
                }
            }
        }
    }
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
} finally {
    $pdo_conn = null;
}
?>
