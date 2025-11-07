<?php require 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fitur Unggulan - SmartBudget</title>
    <link rel="stylesheet" href="css/style.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body>

    <header>
        <div class="logo">
            <img src="./gambar/logo.jpeg" alt="Logo SmartBudget">
            <span>SmartBudget</span>
        </div>
        
        <nav>
            <ul>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li><a href="index.php">Beranda</a></li>
                    <li><a href="fitur.php" class="active">Fitur</a></li>
                    <li><a href="about.php">Tentang</a></li>
                    <li><a href="kontak.php">Kontak</a></li>
                    <li><a href="user/dashboard.php" class="btn">Dashboard</a></li>
                    <li><a href="logout.php" style="color: #ff8a8a;">Logout</a></li>
                <?php else: ?>
                    <li><a href="index.php">Beranda</a></li>
                    <li><a href="fitur.php" class="active">Fitur</a></li>
                    <li><a href="about.php">Tentang</a></li>
                    <li><a href="kontak.php">Kontak</a></li>
                    <li><a href="login.php" class="btn">Login</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <main>
        <section class="features-page">
            <h2>Fitur Unggulan SmartBudget</h2>
            <p class="tagline">Semua yang kamu butuhkan untuk mengelola keuangan dengan cerdas, ada di genggamanmu.</p>
            <div class="feature-grid">
                <div class="card">
                    <div class="icon">📈</div>
                    <h3>Pencatatan Transaksi</h3>
                    <p>Catat setiap pemasukan dan pengeluaran dalam hitungan detik.</p>
                </div>
                <div class="card">
                    <div class="icon">🎯</div>
                    <h3>Target Tabungan</h3>
                    <p>Tentukan target impianmu, dan pantau progresnya secara visual.</p>
                </div>
                <div class="card">
                    <div class="icon">💰</div>
                    <h3>Anggaran Bulanan</h3>
                    <p>Atur batas pengeluaran per kategori agar keuangan tetap aman.</p>
                </div>
                <div class="card">
                    <div class="icon">🛡️</div>
                    <h3>Mode Hemat</h3>
                    <p>Dapatkan rekomendasi pengeluaran harian dan ikuti tantangan menabung.</p>
                </div>
                <div class="card">
                    <div class="icon">📊</div>
                    <h3>Laporan Interaktif</h3>
                    <p>Pahami ke mana uangmu pergi dengan grafik yang mudah dibaca.</p>
                </div>
                <div class="card">
                    <div class="icon">💡</div>
                    <h3>Smart Insight</h3>
                    <p>Dapatkan rangkuman pencapaian keuanganmu setiap bulan.</p>
                </div>
            </div>
        </section>
    </main>

    <footer>
        © 2025 SmartBudget | Dibuat oleh Tim SmartBudget
    </footer>

</body>

</html>