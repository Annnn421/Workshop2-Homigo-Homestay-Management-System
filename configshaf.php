<?php
// Database connection settings
$db_host = '192.168.192.88'; // Change this to your database host
$db_port = '5432';       // Change this to your database port
$db_name = 'workshop2';   // Change this to your database name
$db_user = 'postgres';   // Change this to your database user
$db_password = '1234';  // Change this to your database password


try {
    // Create a PDO instance for PostgreSQL connection
    $pdo = new PDO("pgsql:host=$db_host;port=$db_port;dbname=$db_name", $db_user, $db_password);
    // Set error mode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Connection successful (silently handled)
} catch (PDOException $e) {
    error_log("Database connection error: " . $e->getMessage());
    die("Database connection error. Please try again later.");
}

?>