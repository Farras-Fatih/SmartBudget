<?php
// Panggil koneksi.php agar session_start() juga ikut terpanggil
require 'koneksi.php'; 

// Cek apakah 'user_id' TIDAK ADA di session
// Ini berarti user-nya BELUM LOGIN
if (!isset($_SESSION['user_id'])) {
    
    // Jika belum login, tendang dia kembali ke halaman login
    // Kita pakai '../' karena file ini akan dipanggil DARI DALAM folder 'user'
    header("Location: ../login.php");
    exit();
}

// Jika user_id ADA, biarkan skrip berlanjut. User boleh masuk.
?>