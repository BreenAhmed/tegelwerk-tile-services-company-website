<?php
// Database configuration
// Credentials live in config/secrets.php, which is git-ignored. Copy config/secrets.example.php to create it.
$secrets = is_file(__DIR__ . '/secrets.php') ? require __DIR__ . '/secrets.php' : [];
define('DB_HOST', $secrets['DB_HOST'] ?? getenv('DB_HOST') ?: 'localhost');
define('DB_NAME', $secrets['DB_NAME'] ?? getenv('DB_NAME') ?: '');
define('DB_USER', $secrets['DB_USER'] ?? getenv('DB_USER') ?: '');
define('DB_PASS', $secrets['DB_PASS'] ?? getenv('DB_PASS') ?: '');

// Create database connection
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
