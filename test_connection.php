<?php
require 'db.php';

try {
    $stmt = $pdo->query("SELECT NOW() AS server_time");
    $row = $stmt->fetch();
    echo "Connected to DB — server time: " . htmlspecialchars($row['server_time']);
} catch (Exception $e) {
    echo "Test query failed: " . htmlspecialchars($e->getMessage());
}
