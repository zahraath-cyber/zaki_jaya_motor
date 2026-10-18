<?php
// Pengaturan Database
$host = 'localhost';
$dbname = 'zaki_jaya_motor';
$username = 'root';
$password = '';  // Kalau pakai XAMPP, biarkan kosong

try {
    // Buat koneksi ke database
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // echo "Koneksi berhasil!"; // Bisa dinyalakan kalau mau cek
} catch(PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}
?>