<?php
//$host = "localhost";
$host = "192.168.192.94";
$user = "root";
$pass = "1111";  // Update this if your password is different
$db = "workshop2";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Failed to connect DB: " . $conn->connect_error);
    
} 
?>