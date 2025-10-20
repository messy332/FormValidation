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
        foreach ($required_fields as $field) {
            if (!isset($_POST[$field]) || trim($_POST[$field]) === '') {
                echo json_encode(['status' => 'error', 'message' => 'Missing required fields.']);
                exit;
            }
        }

        $username = trim($_POST['username']);
        $password = trim($_POST['password']);

        $sql = "SELECT `id`, `username`, `password` FROM `signup` WHERE username = :username LIMIT 1";
        $stmt = $pdo_conn->prepare($sql);
        $stmt->bindValue(':username', $username, PDO::PARAM_STR);
        $stmt->execute();

        // $PassWord = '/^(?!.*\s)(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*(),.?":{}|<>]).{8,64}$/';
        // $NameFormat = '/^(?!.*\s{2})(?!.*([A-Za-z])\1{2})[A-Z][a-z]*$/'; // Starts with capital, followed by lowercase letters
        // $errors = [];
        // if (!preg_match($NameFormat, $username)) {
        //     $errors[] = 'Username "' . $username . '" Username must start with a capital letter followed by lowercase letters. Does Not Contain Numbers, Special Character and double space.';
        // } elseif (strlen($username) < 2 || strlen($username) > 12) {
        //     $errors[] = 'Username "' . $username . '" Username must be between 2 and 12 characters.';
        // }
        // if (strlen($password) < 8 || strlen($password) > 64) {
        //     $errors[] = 'Password must be between 8 and 12 characters with no spaces.';
        // } elseif (!preg_match($PassWord, $password)) {
        //     $errors[] = 'Password "must contain letters, number and special character and between 8 and 12 character.';
        // }
        // if (!empty($errors)) {
        //     echo json_encode(['status' => 'error', 'messages' => $errors]);
        //     exit;
        // }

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
                $response = failedLoginResponse();
            }
        } else {
            // Wrong username
            $_SESSION['login_attempts']++;
            $response = failedLoginResponse();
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
?>