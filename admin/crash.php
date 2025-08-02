<?php
// crash.php
$databaseName = 'workshop2';

// MySQL username, password, and host
$mysqlUser = 'root'; // Your MySQL username
$mysqlPassword = '1111'; // Your MySQL password
$host = '192.168.192.94'; // MySQL host

// Command to drop the database (simulate crash)
$command = "mysql -u$mysqlUser -p$mysqlPassword -h$host -e 'DROP DATABASE IF EXISTS $workshop2;'";

// Execute the command
exec($command, $output, $result);

// Capture the error messages
if ($result === 0) {
    echo "Database $workshop2 has been dropped (crashed).";
} else {
    echo "Failed to crash the database! Error: " . implode("\n", $output);
}
?>
