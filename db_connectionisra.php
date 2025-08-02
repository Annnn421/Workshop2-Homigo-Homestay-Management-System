<?php
// Database connection parameters
$host = '192.168.192.126'; // Change if using a remote server
$user = 'isra'; // Replace with your MySQL username
$password = ''; // Replace with your MySQL password
$dbname = 'workshop2'; // Replace with your database name

// Create connection
$conn = new mysqli($host, $user, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} else {
    echo "Connected successfully";
}
?>