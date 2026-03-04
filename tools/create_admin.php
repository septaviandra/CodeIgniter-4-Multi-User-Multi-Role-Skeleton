<?php
// Simple script to create an admin user in the database with a hashed password.
// Edit DB credentials below before running: php tools/create_admin.php

$dbHost = '127.0.0.1';
$dbName = 'ci_app';
$dbUser = 'root';
$dbPass = '';

$username = 'admin';
$email = 'admin@example.com';
$rawPassword = 'admin123';
$roleId = 1; // Admin role id

try {
    $dsn = "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4";
    $pdo = new PDO($dsn, $dbUser, $dbPass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

    // check roles table
    $stmt = $pdo->prepare('SELECT id FROM roles WHERE id = ?');
    $stmt->execute([$roleId]);
    if (!$stmt->fetch()) {
        echo "Role id {$roleId} not found. Create roles first (see sql/schema.sql).\n";
        exit(1);
    }

    $hash = password_hash($rawPassword, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('INSERT INTO users (username,email,password,role_id) VALUES (?,?,?,?)');
    $stmt->execute([$username, $email, $hash, $roleId]);
    echo "Admin user created: {$username} ({$email})\n";
    // Ensure role_permissions seed: grant existing permissions to this role if none exist
    $stmt = $pdo->prepare('SELECT COUNT(*) as cnt FROM role_permissions WHERE role_id = ?');
    $stmt->execute([$roleId]);
    $cnt = $stmt->fetch(PDO::FETCH_ASSOC)['cnt'] ?? 0;
    if ($cnt == 0) {
        $pdo->exec('INSERT IGNORE INTO role_permissions (role_id, permission_id) SELECT ' . (int)$roleId . ', id FROM permissions');
        echo "Granted existing permissions to role_id {$roleId}\n";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
