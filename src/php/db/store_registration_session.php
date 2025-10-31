<?php
session_start();
header('Content-Type: application/json');

try {
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        // Store first page data in session
        $_SESSION['registration_data'] = [
            'id' => htmlspecialchars(trim($_POST['id'] ?? '')),
            'first_name' => htmlspecialchars(trim($_POST['first_name'] ?? '')),
            'middle_initial' => htmlspecialchars(trim($_POST['middle_initial'] ?? '')),
            'last_name' => htmlspecialchars(trim($_POST['last_name'] ?? '')),
            'extension_name' => htmlspecialchars(trim($_POST['extension_name'] ?? '')),
            'sex' => htmlspecialchars(trim($_POST['sex'] ?? '')),
            'birthdate' => htmlspecialchars(trim($_POST['birthdate'] ?? '')),
            'age' => htmlspecialchars(trim($_POST['age'] ?? '')),
            'email' => htmlspecialchars(trim($_POST['email'] ?? '')),
            'username' => htmlspecialchars(trim($_POST['username'] ?? '')),
            'password' => trim($_POST['password'] ?? ''), // Don't htmlspecialchars password as it will be hashed
            're_password' => trim($_POST['re_password'] ?? '')
        ];

        echo json_encode(['status' => 'success', 'message' => 'Data stored successfully']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
    }
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
