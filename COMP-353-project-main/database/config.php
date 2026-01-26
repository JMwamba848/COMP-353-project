<?php
session_start();
$server = $_SERVER['SERVER_NAME'];

if ($server === 'localhost' || $server === '127.0.0.1') {
    // LOCAL (XAMPP)
    define('DB_HOST', 'localhost');
    define('DB_USER', 'root');
    define('DB_PASS', '');
    define('DB_NAME', 'evc353_2');
} else {
    // ENCS SERVER
    define('DB_HOST', 'evc353.encs.concordia.ca');
    define('DB_USER', 'evc353_2');
    define('DB_PASS', 'megafarm36');
    define('DB_NAME', 'evc353_2');
}

$dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
];

try {
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
