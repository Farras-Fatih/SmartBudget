<?php require 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartBudget - Atur Keuanganmu Lebih Mudah</title>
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
                    <li><a href="index.php" class="active">Beranda</a></li>
                    <li><a href="fitur.php">Fitur</a></li>
                    <li><a href="about.php">Tentang</a></li>
                    <li><a href="kontak.php">Kontak</a></li>
                    <li><a href="user/dashboard.php" class="btn">Dashboard</a></li>
                    <li><a href="logout.php" style="color: #ff8a8a;">Logout</a></li>
                <?php else: ?>
                    <li><a href="index.php" class="active">Beranda</a></li>
                    <li><a href="fitur.php">Fitur</a></li>
                    <li><a href="about.php">Tentang</a></li>
                    <li><a href="kontak.php">Kontak</a></li>
                    <li><a href="login.php" class="btn">Login</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <main>
        <section class="hero">
            <div class="hero-text">
                <h1>Atur Keuanganmu, Hidup Jadi Lebih Terarah 💸</h1>
                <p>
                    SmartBudget adalah solusi keuangan cerdas bagi mahasiswa dan anak kos yang ingin mengatur pengeluaran dengan mudah dan efisien.
                </p>

                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="user/dashboard.php" class="btn">Masuk ke Dashboard</a>
                <?php else: ?>
                    <a href="login.php" class="btn">Mulai Sekarang</a>
                <?php endif; ?>
            </div>
        </section>

        <section class="features">
            <h2>Fitur Unggulan SmartBudget</h2>
            <div class="grid">
                <div class="card">
                    <i class="fas fa-exchange-alt icon"></i>
                    <h3>Tambah Transaksi</h3>
                    <p>Catat pengeluaran & pemasukanmu secara cepat.</p>
                </div>
                <div class="card">
                    <i class="fas fa-piggy-bank icon"></i>
                    <h3>Target Tabungan</h3>
                    <p>Tentukan tujuan finansial dan pantau progresmu.</p>
                </div>
                <div class="card">
                    <i class="fas fa-money-check-alt icon"></i>
                    <h3>Budget Bulanan</h3>
                    <p>Atur batas pengeluaran agar keuangan terkendali.</p>
                </div>
                <div class="card">
                    <i class="fas fa-lightbulb icon"></i>
                    <h3>Mode Hemat</h3>
                    <p>Dapatkan tips saat pengeluaran berlebihan.</p>
                </div>
                <div class="card">
                    <i class="fas fa-chart-line icon"></i>
                    <h3>Laporan Keuangan</h3>
                    <p>Lihat grafik interaktif untuk memahami keuanganmu.</p>
                </div>
            </div>
        </section>

        <section class="preview">
            <h2>Tampilan SmartBudget</h2>
            <p>Intip sekilas tampilan modern dan sederhana dari SmartBudget.</p>
            <img src="./gambar/dashboard.png" alt="Tampilan Dashboard SmartBudget">
        </section>

        <section class="reviews">
            <h2>Apa Kata Pengguna Kami?</h2>
            <div class="grid">
                <div class="card"><img src="./gambar/rina.png" alt="Avatar Pengguna">
                    <h3>Rina A.</h3>
                    <p>"Sangat membantu mengontrol pengeluaran harian!"</p>
                </div>
                <div class="card"><img src="./gambar/bagas.png" alt="Avatar Pengguna">
                    <h3>Bagas W.</h3>
                    <p>"Fitur Target Tabungan bikin semangat nabung!"</p>
                </div>
                <div class="card"><img src="./gambar/nadia.png" alt="Avatar Pengguna">
                    <h3>Nadia P.</h3>
                    <p>"Simpel dan cocok banget buat anak kost."</p>
                </div>
            </div>
        </section>

        <section class="about">
            <h2>Tim Kami</h2>
            <div class="grid">
                <div class="card"><img src="./gambar/farras.png" alt="Foto Tim">
                    <h3>Muhammad Farras Fatih</h3>
                    <p>UI/UX & Frontend</p>
                </div>
                <div class="card"><img src="./gambar/daffa.png" alt="Foto Tim">
                    <h3>Muhammad Daffa Adnaputra</h3>
                    <p>Backend & Database</p>
                </div>
                <div class="card"><img src="./gambar/stevanny.png" alt="Foto Tim">
                    <h3>Stevanny Valencia</h3>
                    <p>Project Manager</p>
                </div>
            </div>
        </section>
    </main>

    <footer>
        © 2025 SmartBudget | Dibuat oleh Tim SmartBudget
    </footer>

</body>

</html>