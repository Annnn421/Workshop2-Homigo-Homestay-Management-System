<?php

$servername = "192.168.192.94";
$username = "root";
$password = "1111";
$dbname = "workshop2";

// Create connection
$conn_customer = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn_customer->connect_error) {
    die("Connection failed: " . $conn_customer->connect_error);
}
?>
