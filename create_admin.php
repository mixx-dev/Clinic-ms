<?php
require 'db.php';

// Change these as desired:
$username = 'admin';
$password_plain = 'admin123';
$full_name = 'System Administrator';
$role = 'Admin';

// Hash the password
$hash = password_hash($password_plain, PASSWORD_DEFAULT);

// Insert (uses prepared statements)
$stmt = $pdo->prepare("INSERT INTO users (username, password_hash, role, full_name) VALUES (?, ?, ?, ?)");
try {
    $stmt->execute([$username, $hash, $role, $full_name]);
    echo "Admin created. ID: " . $pdo->lastInsertId();
} catch (PDOException $e) {
    echo "Insert failed: " . $e->getMessage();
}
