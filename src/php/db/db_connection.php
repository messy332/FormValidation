<?php
// PDO connection to the mysql
// Database connection details
$servername = 'mysql:host=localhost;dbname=prem_fitness_gym';  // Where our database is located
$username = 'prem';                                            // Username to access database
$password = 'Reeparm#1010';                                   // Password to access database
$charset = 'charset=utf8mb4';                                 // Text encoding (supports emojis and special characters)
try {
    // Database connection using PDO (PHP Data Objects)
    $pdo_conn = new PDO("$servername;$charset", $username, $password);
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
