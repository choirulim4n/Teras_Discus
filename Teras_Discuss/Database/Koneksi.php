<?php
// Konfigurasi Database sesuai dengan SQL Dump Anda
$host = 'localhost';
$db   = 'teras_discus'; // Nama database Anda
$user = 'root';
$pass = '';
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
     die("Koneksi database gagal! Pastikan Apache dan MySQL XAMPP Anda aktif. Pesan Error: " . $e->getMessage());
}

// Mulai session aman untuk dashboard admin
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>