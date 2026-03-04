<?php
// Backup database to SQL file
// Usage: php tools/backup_db.php

$dbHost = '127.0.0.1';
$dbName = 'ci_app';
$dbUser = 'root';
$dbPass = '';
$backupDir = __DIR__ . '/../backups';

// Create backup directory if not exists
if (!is_dir($backupDir)) {
    mkdir($backupDir, 0755, true);
}

$timestamp = date('Y-m-d_His');
$backupFile = "{$backupDir}/{$dbName}_{$timestamp}.sql";

// Build mysqldump command
$cmd = sprintf(
    'mysqldump -h%s -u%s %s --result-file=%s',
    escapeshellarg($dbHost),
    escapeshellarg($dbUser),
    escapeshellarg($dbName),
    escapeshellarg($backupFile)
);

// Add password if provided
if (!empty($dbPass)) {
    $cmd = sprintf(
        'mysqldump -h%s -u%s -p%s %s --result-file=%s',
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

if ($exitCode === 0 && file_exists($backupFile)) {
    $size = filesize($backupFile);
    echo "Backup created: $backupFile (" . round($size / 1024, 2) . " KB)\n";
} else {
    echo "Error: Backup failed.\n";
    echo "Command: $cmd\n";
    if (!empty($output)) {
        echo "Output: " . implode("\n", $output) . "\n";
    }
    exit(1);
}
