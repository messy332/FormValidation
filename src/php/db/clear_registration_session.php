<?php
session_start();
header('Content-Type: application/json');

try {
    // Clear registration session data
    if (isset($_SESSION['registration_data'])) {
        unset($_SESSION['registration_data']);
    }

    echo json_encode(['status' => 'success', 'message' => 'Session cleared']);
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
