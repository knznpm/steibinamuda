<?php
// Database configuration
$host = 'localhost';
$dbname = 'stei_binamuda';
$username = 'root';
$password = '';

// Set error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    // Create PDO instance with additional options
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
        ]
    );
} catch(PDOException $e) {
    // Log error to file
    error_log("Database Connection Error: " . $e->getMessage());
    
    // Show user-friendly error message
    die("Maaf, terjadi kesalahan koneksi ke database. Silakan coba beberapa saat lagi atau hubungi administrator.");
}
?> 