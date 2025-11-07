<?php
// Ambil session yang sedang berjalan
session_start();

// Hapus semua data session
session_unset();

// Hancurkan session
session_destroy();

// ================== REVISI ==================
// Kembalikan user ke halaman login DENGAN NOTIFIKASI
header("Location: login.php?status=logout_sukses");
exit();
// ================ AKHIR REVISI ================
?>