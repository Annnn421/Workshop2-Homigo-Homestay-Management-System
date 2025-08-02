<?php
// db_connection.php
include('../db_connectionisra.php');
// Backup Configuration
$backupDir = 'C:\\Backup\\';
if (!is_dir($backupDir)) {
    mkdir($backupDir, 0777, true);
}

$timestamp = date('Y-m-d_H-i-s');
$backupFile = $backupDir . "workshop2_backup_$timestamp.sql";

// Command to export database
$command = "mysqldump -h $servername -u$username -p$password $dbname > \"$backupFile\"";

exec($command, $output, $result);

if ($result === 0) {
    echo "Backup successful: $backupFile\n";
} else {
    echo "Backup failed: " . implode("\n", $output) . "\n";
}

?>
