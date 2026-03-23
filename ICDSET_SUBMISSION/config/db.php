<?php

declare(strict_types=1);

$dbHost = 'sql202.infinityfree.com';
$dbName = 'if0_41098993_icdset_submission';
$dbUser = 'if0_41098993';
$dbPass = '72XoGbwyCPJx';

// Try connection with explicit port
$dsn = "mysql:host={$dbHost};port=3306;dbname={$dbName};charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $dbUser, $dbPass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_TIMEOUT => 10,
    ]);
} catch (PDOException $e) {
    // Log the error for debugging
    error_log("Database connection failed: " . $e->getMessage());
    throw $e;
}
