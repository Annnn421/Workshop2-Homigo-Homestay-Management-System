<?php
// backup.php
$backupDir = 'C:\\Backup\\'; // Directory path (no quotes around directory path)
$databaseName = 'workshop2';
$timestamp = date('Y-m-d_H-i-s');
$backupFile = $backupDir . 'workshop2_backup_' . $timestamp . '.sql';

// MySQL username, password, and database name
$mysqlUser = 'root'; // Your MySQL username
$mysqlPassword = '1111'; // Your MySQL password
$host = '192.168.192.94'; // MySQL host

// Command to create the backup using mysqldump
// This command will backup all tables in the database and their data
// '--no-tablespaces' option excludes tablespace information
// '--complete-insert' ensures INSERT INTO includes column names
// '--add-drop-table' adds DROP TABLE IF EXISTS to the dump to avoid table conflicts during restoration
$command = "mysqldump -u$mysqlUser -p$mysqlPassword -h$host --databases $databaseName --no-tablespaces --complete-insert --add-drop-table > $backupFile";

// Execute the command
exec($command, $output, $result);

// Log the results
$logFile = 'C:\\Backup\\backup_log.txt';
$logMessage = "[" . date('Y-m-d H:i:s') . "] ";
if ($result === 0) {
    $logMessage .= "Backup successful: $backupFile\n";
} else {
    $logMessage .= "Backup failed!\n";
}
file_put_contents($logFile, $logMessage, FILE_APPEND);

// Output log message
echo $logMessage;
?>