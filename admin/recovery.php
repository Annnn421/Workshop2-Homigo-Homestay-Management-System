<?php
// recovery.php
$databaseName = 'workshop2';
$backupDir = 'C:\\Backup\\'; // Full path to the backup directory

// MySQL username, password, and database name
$mysqlUser = 'root'; // Your MySQL username
$mysqlPassword = '1111'; // Your MySQL password
$host = '192.168.192.94'; // MySQL host

// Find the most recent backup file in the backup directory
$backupFiles = glob($backupDir . '*.sql'); // Get all .sql files in the backup directory
if ($backupFiles) {
    // Sort files by modification time (latest first)
    usort($backupFiles, function($a, $b) {
        return filemtime($b) - filemtime($a);
    });
    
    // Pick the latest backup file
    $backupFile = $backupFiles[0]; 
    
    // Command to restore the database from the backup file
    $command = "mysql -u$mysqlUser -p$mysqlPassword -h$host $databaseName < $backupFile";

    // Execute the command
    exec($command, $output, $result);

    // Check if the recovery was successful
    if ($result === 0) {
        echo "Database successfully recovered from $backupFile";
    } else {
        echo "Recovery failed!";
    }
} else {
    echo "No backup files found in the directory $backupDir";
}
?>