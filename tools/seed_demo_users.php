<?php
// Buat demo users untuk testing: Manager, Staff, Operator (selain Admin)
// Edit DB credentials, lalu jalankan: php tools/seed_demo_users.php

$dbHost = '127.0.0.1';
$dbName = 'ci_app';
$dbUser = 'root';
$dbPass = '';

$demoUsers = [
    ['username' => 'manager1', 'email' => 'manager@example.com', 'password' => 'manager123', 'role_id' => 2], // Manager
    ['username' => 'staff1', 'email' => 'staff@example.com', 'password' => 'staff123', 'role_id' => 3],     // Staff
    ['username' => 'operator1', 'email' => 'operator@example.com', 'password' => 'operator123', 'role_id' => 4], // Operator
];

try {
    $dsn = "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4";
    $pdo = new PDO($dsn, $dbUser, $dbPass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

    foreach ($demoUsers as $u) {
        $hash = password_hash($u['password'], PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT IGNORE INTO users (username,email,password,role_id) VALUES (?,?,?,?)');
        $stmt->execute([$u['username'], $u['email'], $hash, $u['role_id']]);
        echo "Created demo user: {$u['username']} ({$u['email']}) - Role ID: {$u['role_id']}\n";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
