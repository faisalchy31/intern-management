<?php
// config/db_connect.php
$host = 'localhost';
$db   = 'intern_portal_db';
$user = 'root'; // default XAMPP
$pass = '';     // default XAMPP
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // In production, don't reveal details.
    exit('Database connection failed: ' . $e->getMessage());
}
