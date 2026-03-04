<?php
// Restore database from backup SQL file
// Usage: php tools/restore_db.php backups/ci_app_2026-03-04_120530.sql

if (empty($argv[1])) {
    echo "Usage: php restore_db.php <backup_file>\n";
    echo "Example: php restore_db.php backups/ci_app_2026-03-04_120530.sql\n";
    exit(1);
}

$backupFile = $argv[1];
if (!file_exists($backupFile)) {
    echo "Error: Backup file not found: $backupFile\n";
    exit(1);
}

$dbHost = '127.0.0.1';
$dbName = 'ci_app';
$dbUser = 'root';
$dbPass = '';

// Build mysql command
$cmd = sprintf(
    'mysql -h%s -u%s %s < %s',
    escapeshellarg($dbHost),
    escapeshellarg($dbUser),
    escapeshellarg($dbName),
    escapeshellarg($backupFile)
);

// Add password if provided
if (!empty($dbPass)) {
    $cmd = sprintf(
        'mysql -h%s -u%s -p%s %s < %s',
        escapeshellarg($dbHost),
        escapeshellarg($dbUser),
        escapeshellarg($dbPass),
        escapeshellarg($dbName),
        escapeshellarg($backupFile)
    );
}

// Execute
$output = [];
$exitCode = 0;
exec($cmd, $output, $exitCode);

if ($exitCode === 0) {
    echo "Restore completed: $backupFile\n";
} else {
    echo "Error: Restore failed.\n";
    echo "Command: $cmd\n";
    if (!empty($output)) {
        echo "Output: " . implode("\n", $output) . "\n";
    }
    exit(1);
}
