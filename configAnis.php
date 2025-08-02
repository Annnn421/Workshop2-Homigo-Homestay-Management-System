<?php
$host = "192.168.192.94";
$user = "root";
$pass = "1111";  // Update this if your password is different
$db = "workshop2";

$connAnis = new mysqli($host, $user, $pass, $db);

if ($connAnis->connect_error) {
    die("Failed to connect DB: " . $connAnis->connect_error);
} 
?>




