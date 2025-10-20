<?php
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 1);
ini_set('session.use_strict_mode', 1);
session_start();
header('Content-Type: application/json');

try {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        require_once __DIR__ . '/../db/db_connection.php';

        // --- Initialize counters if not set ---
        if (!isset($_SESSION['login_attempts'])) $_SESSION['login_attempts'] = 0;
        if (!isset($_SESSION['lock_until'])) $_SESSION['lock_until'] = 0;

        // --- Check if locked ---
        if (time() < $_SESSION['lock_until']) {
            $remaining = $_SESSION['lock_until'] - time();
            $attempts = $_SESSION['login_attempts'];
            $show_reset = ($attempts >= 2);
            echo json_encode([
                'status' => 'locked',
                'message' => "Too many attempts. Try again in {$remaining} seconds.",
                'remaining' => $remaining,
                'show_reset' => $show_reset
            ]);
            exit;
        }

        // --- Validate input ---
        $required_fields = ['username', 'password'];
        $missing = [];
        foreach ($required_fields as $field) {
            if (!isset($_POST[$field]) || trim($_POST[$field]) === '') {
                $missing[] = $field;
            }
        }
        if (!empty($missing)) {
            // Count as failed attempt even when fields are empty
            $_SESSION['login_attempts']++;
            $attempts = (int)$_SESSION['login_attempts'];
            if ($attempts >= 3) {
                echo json_encode(failedLoginResponse());
                exit;
            }
            echo json_encode([
                'status' => 'error',
                'message' => 'Please fill in both username and password.',
                'show_reset' => ($attempts >= 2)
            ]);
            exit;
        }

        $username = trim($_POST['username']);
        $password = trim($_POST['password']);

        $sql = "SELECT `id`, `username`, `password` FROM `signup` WHERE username = :username LIMIT 1";
        $stmt = $pdo_conn->prepare($sql);
        $stmt->bindValue(':username', $username, PDO::PARAM_STR);
        $stmt->execute();
        
        $response = [];
        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if (password_verify($password, $row['password'])) {
                // Login success
                session_regenerate_id(true);
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['username'] = $row['username'];
                $_SESSION['login_attempts'] = 0;
                $_SESSION['lock_until'] = 0;
                $response = ['status' => 'success', 'message' => 'Login successful', 'user_id' => $row['id']];
            } else {
                // Wrong password
                $_SESSION['login_attempts']++;
                $attempts = (int)$_SESSION['login_attempts'];
                if ($attempts < 3) {
                    $response = [
                        'status' => 'error',
                        'message' => 'Invalid username or password',
                        'show_reset' => ($attempts >= 2)
                    ];
                } else {
                    $response = failedLoginResponse();
                }
            }
        } else {
            // Wrong username
            $_SESSION['login_attempts']++;
            $attempts = (int)$_SESSION['login_attempts'];
            if ($attempts < 3) {
                $response = [
                    'status' => 'error',
                    'message' => 'Invalid username or password',
                    'show_reset' => ($attempts >= 2)
                ];
            } else {
                $response = failedLoginResponse();
            }
        }
        echo json_encode($response);
    }
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
} finally {
    $pdo_conn = null;
}

function failedLoginResponse()
{
    $attempts = $_SESSION['login_attempts'];

    // Show "Forgot Password" after 2 wrong attempts
    $show_reset = ($attempts >= 2);

    // Progressive lockouts
    if ($attempts >= 9) {
        $_SESSION['lock_until'] = time() + 60;
        return [
            'status' => 'locked',
            'message' => 'Locked for 60 seconds',
            'remaining' => 60,
            'show_reset' => $show_reset
        ];
    } elseif ($attempts >= 6) {
        $_SESSION['lock_until'] = time() + 30;
        return [
            'status' => 'locked',
            'message' => 'Locked for 30 seconds',
            'remaining' => 30,
            'show_reset' => $show_reset
        ];
    } elseif ($attempts >= 3) {
        $_SESSION['lock_until'] = time() + 15;
        return [
            'status' => 'locked',
            'message' => 'Locked for 15 seconds',
            'remaining' => 15,
            'show_reset' => $show_reset
        ];
    }

    return [
        'status' => 'error',
        'message' => 'Invalid username or password',
        'show_reset' => $show_reset
    ];
}
