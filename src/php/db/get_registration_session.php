<?php
session_start();
header('Content-Type: application/json');

try {
    if (isset($_SESSION['registration_data'])) {
        echo json_encode([
            'status' => 'success',
            'data' => $_SESSION['registration_data']
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'No session data found'
        ]);
    }
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
