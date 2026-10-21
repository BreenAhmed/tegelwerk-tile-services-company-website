<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'u100517965_tegelwerk_db');
define('DB_USER', 'u100517965_tegelwerk_db');
define('DB_PASS', 'Brezzo#0751');

// Create database connection
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
