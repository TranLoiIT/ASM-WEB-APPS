<?php
/**
 * Database connection using PDO
 * Works with XAMPP / MySQL
 */

$host = 'localhost';
$db   = 'blog';   // tên database trong phpMyAdmin
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // hiển thị lỗi SQL
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // fetch dạng mảng
    PDO::ATTR_EMULATE_PREPARES   => false,                  // bảo mật hơn
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Start session for login system
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
