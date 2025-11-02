<?php
/**
 * DATABASE CONNECTION FILE
 * 
 * Purpose: Establishes a secure PDO connection to the MySQL database
 * Used by: All database operation files (db_login.php, db_register.php, etc.)
 * 
 * Security Features:
 * - Uses PDO (PHP Data Objects) for prepared statements
 * - Prevents SQL injection attacks
 * - Proper error handling and exception management
 */

// Step 1: Define database connection details
$servername = 'mysql:host=localhost;dbname=prem_fitness_gym';  // Where our database is located
$username = 'prem';                                            // Username to access database
$password = 'Reeparm#1010';                                   // Password to access database
$charset = 'charset=utf8mb4';                                 // Text encoding (supports emojis and special characters)

try {
    // Step 2: Create the actual database connection using PDO (PHP Data Objects)
    // PDO is safer than regular MySQL connections because it prevents SQL injection
    $pdo_conn = new PDO("$servername;$charset", $username, $password);
    
    // Step 3: Configure security settings for our database connection
    
    // Setting 1: Make errors visible instead of hiding them
    // This helps us debug problems during development
    $pdo_conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Setting 2: Return data as associative arrays (key-value pairs)
    // Example: ['username' => 'john'] instead of [0 => 'john', 'username' => 'john']
    $pdo_conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    // Setting 3: Use real prepared statements for maximum security
    // This prevents hackers from injecting malicious SQL code
    $pdo_conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
    
} catch (PDOException $e) {
    // Step 4: If connection fails, pass the error to the file that included this one
    // This allows each file to handle database connection errors appropriately
    throw $e;
}
