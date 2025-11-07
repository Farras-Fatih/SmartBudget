<?php require 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - SmartBudget</title>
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
                    <li><a href="fitur.php">Fitur</a></li>
                    <li><a href="about.php" class="active">Tentang</a></li>
                    <li><a href="kontak.php">Kontak</a></li>
                    <li><a href="user/dashboard.php" class="btn">Dashboard</a></li>
                    <li><a href="logout.php" style="color: #ff8a8a;">Logout</a></li>
                <?php else: ?>
                    <li><a href="index.php">Beranda</a></li>
                    <li><a href="fitur.php">Fitur</a></li>
                    <li><a href="about.php" class="active">Tentang</a></li>
                    <li><a href="kontak.php">Kontak</a></li>
                    <li><a href="login.php" class="btn">Login</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <main>
        <section class="about-us-page">
            <h2>Tentang Kami</h2>
            <div class="about-text-box">
                <p>
                    Kami percaya, mengelola keuangan bukan berarti membatasi hidup, melainkan memberdayakan masa depan. SmartBudget hadir untuk mengubah cara mahasiswa dan anak kos memandang uang bukan sebagai beban, tapi sebagai alat untuk meraih setiap impian.
                </p>
                <p>
                    Melalui antarmuka yang sederhana, kami mengajak Anda untuk memulai perjalanan finansial yang penuh kesadaran. Setiap rupiah yang tercatat adalah langkah nyata untuk mengubah keinginan menjadi rencana, dan mengubah keraguan menjadi keyakinan. Bersama SmartBudget,
                    ambil alih kendali dan jadilah sutradara bagi masa depan finansial Anda sendiri.
                </p>
            </div>

            <h2>Tim Kami</h2>
            <div class="grid team-grid">
                <div class="card team-member">
                    <img src="./gambar/farras.png" alt="Foto Tim Farras">
                    <h3>Muhammad Farras Fatih</h3>
                    <p class="role">UI/UX & Frontend</p>
                    <p class="description">Farras bertanggung jawab atas tampilan visual dan pengalaman pengguna yang intuitif di SmartBudget, mengubah desain menjadi antarmuka yang fungsional dan menarik.</p>
                </div>
                <div class="card team-member">
                    <img src="./gambar/daffa.png" alt="Foto Tim Daffa">
                    <h3>Muhammad Daffa Adnaputra</h3>
                    <p class="role">Backend & Database</p>
                    <p class="description">Daffa adalah arsitek di balik layar. Ia membangun dan memelihara server, serta mengelola database agar semua fitur SmartBudget berjalan lancar dan aman.</p>
                </div>
                <div class="card team-member">
                    <img src="./gambar/stevanny.png" alt="Foto Tim Stevanny">
                    <h3>Stevanny Valencia</h3>
                    <p class="role">Project Manager</p>
                    <p class="description">Stevanny memastikan proyek berjalan sesuai rencana. Ia mengoordinasikan tim dan strategi untuk memastikan SmartBudget mencapai tujuannya tepat waktu.</p>
                </div>
            </div>
        </section>
    </main>

    <footer>
        © 2025 SmartBudget | Dibuat oleh Tim SmartBudget
    </footer>

</body>

</html>