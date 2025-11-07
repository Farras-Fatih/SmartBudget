<?php
// Selalu mulai session di file koneksi
if (!session_id()) {
    session_start();
}

// ---- Pengaturan Database ----
$host = 'localhost';        // Host database Anda (biasanya localhost)
$db_name = 'smartbudget_db';// Nama database Anda
$username = 'root';         // Username database (default XAMPP adalah 'root')
$password = '';             // Password database (default XAMPP kosong)
// -----------------------------

try {
    // Buat koneksi PDO
    $db = new PDO("mysql:host=$host;dbname=$db_name", $username, $password);
    
    // Set error mode ke Exception agar kita bisa tangkap error-nya
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch(PDOException $e) {
    // Jika koneksi gagal, tampilkan pesan error
    // Hentikan skrip agar tidak lanjut ke kode yang error
    die("Koneksi database gagal: " . $e->getMessage());
}
?>