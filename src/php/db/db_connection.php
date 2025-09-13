<?php

$servername = 'mysql:host=localhost;dbname=prem_fitness_gym';
$username = 'prem';
$password = 'Reeparm#1010';
$charset = 'charset:utf8mb4';

try {
    // Php data object connection 
    $pdo_conn = new PDO("$servername;$charset", $username, $password);
    $pdo_conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Handle to thrown an error
    $pdo_conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC); // Handle when fetching the data no dublicate
    $pdo_conn->setAttribute(PDO::ATTR_EMULATE_PREPARES,false); // Use the real prepared statement secure
} catch (PDOException $e) {
    die("connection failed!" . $e->getMessage());
    exit();
}

?>

<!-- $connection = PDO::connect(
    'sqlite:foo.db',
    $username,
    $password,
); // object(Pdo\Sqlite)

$connection->createFunction(
    'prepend_php',
    static fn($string) => "PHP {$string}",
); // Does not exist on a mismatching driver.

$connection->query('SELECT prepend_php(version) FROM php'); -->
