<?php
// db_connectionisra.php
$servername = "192.168.192.126";

$username = "isra";
$password = "";
$dbname = "workshop2";

// Create connection
$conn_booking = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn_booking->connect_error) {
    die("Connection failed: " . $conn_booking->connect_error);
}
?>
