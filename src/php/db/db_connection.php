<?php
// PDO connection to the mysql
// Database connection details
$servername = 'mysql:host=' . (getenv('PREM_DB_HOST') ?: '127.0.0.1') . ';dbname=' . (getenv('PREM_DB_NAME') ?: 'prem_fitness_gym');
$db_user = getenv('PREM_DB_USER') ?: 'root';
$db_pass = getenv('PREM_DB_PASS') ?: '';
$charset = 'charset=utf8mb4';                                 // Text encoding (supports emojis and special characters)
try {
    // Database connection using PDO (PHP Data Objects)
    $pdo_conn = new PDO("$servername;$charset", $db_user, $db_pass);
    //  Errors visible instead of hiding them
    $pdo_conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Return data as associative arrays (key-value pairs)
    $pdo_conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    // Use real prepared statements for maximum security
    // This prevents hackers from injecting malicious SQL code
    $pdo_conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
} catch (PDOException $e) {
    // Catch the Error
    throw $e;
}
