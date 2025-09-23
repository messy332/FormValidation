<?php
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 1);
ini_set('session.use_strict_mode', 1);
session_start();
header('Content-Type: application/json');

try {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        require_once __DIR__ . '/../db/db_connection.php';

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

        $response = [];
        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if (password_verify($password, $row['password'])) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['username'] = $row['username'];
                $_SESSION['login_attempts'] = 0; // reset attempts on success

                $response = ['status' => 'success','message' => 'Login successful','user_id' => $row['id']];
            } else {
                $_SESSION['login_attempts'] = ($_SESSION['login_attempts'] ?? 0) + 1;
                $response = ['status' => 'error','message' => 'Invalid Password.','show_reset' => $_SESSION['login_attempts'] >= 2];
            }
        } else {
            $_SESSION['login_attempts'] = ($_SESSION['login_attempts'] ?? 0) + 1;
            $response = ['status' => 'error','message' => 'Invalid Username.','show_reset' => $_SESSION['login_attempts'] >= 2];
        }
        echo json_encode($response);
    }
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
} finally {
    $pdo_conn = null;
}
?>