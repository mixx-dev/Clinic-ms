<?php
// db.php — PDO connection. Change credentials if needed.
$host = '127.0.0.1';        // use 127.0.0.1 to avoid socket issues
$db   = 'clinic_db';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // throw exceptions
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,                  // use native prepares
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
    // Connection is ready for use by other scripts that require this file
} catch (PDOException $e) {
    // Friendly error for local dev — in production log this instead
    die("Database connection failed: " . $e->getMessage());
}

