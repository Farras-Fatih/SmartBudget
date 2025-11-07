<?php
// Panggil file koneksi
require 'koneksi.php';

$error_message = ''; // Variabel untuk menyimpan pesan error

// Cek apakah form sudah di-submit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Ambil data dari form
    $username = $_POST['nama'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $konfirmasi_password = $_POST['konfirmasi_password'];

    // Validasi sederhana
    if (empty($username) || empty($email) || empty($password) || empty($konfirmasi_password)) {
        $error_message = 'Semua field wajib diisi!';
    } elseif ($password != $konfirmasi_password) {
        $error_message = 'Password dan Konfirmasi Password tidak cocok!';
    } else {
        
        try {
            // 1. Cek apakah username sudah ada
            $stmt = $db->prepare("SELECT * FROM users WHERE username = ?");
            $stmt->execute([$username]);
            if ($stmt->fetch()) {
                $error_message = 'Nama Pengguna sudah terdaftar!';
            } else {
                // 2. Cek apakah email sudah ada
                $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
                $stmt->execute([$email]);
                if ($stmt->fetch()) {
                    $error_message = 'Email sudah terdaftar!';
                } else {
                    // Jika semua aman, lanjut registrasi
                    // Hash password untuk keamanan
                    $password_hash = password_hash($password, PASSWORD_DEFAULT);
                    
                    $stmt = $db->prepare("INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)");
                    
                    if ($stmt->execute([$username, $email, $password_hash])) {
                        // Registrasi berhasil, arahkan ke login
                        // Ini akan mengirim sinyal untuk "pop up" di halaman login
                        header("Location: login.php?status=sukses_registrasi");
                        exit();
                    } else {
                        $error_message = 'Registrasi gagal, silakan coba lagi.';
                    }
                }
            }
        } catch (PDOException $e) {
            $error_message = "Error: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - SmartBudget</title>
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
                    <li><a href="about.php">Tentang</a></li>
                    <li><a href="kontak.php">Kontak</a></li>
                    <li><a href="user/dashboard.php" class="btn">Dashboard</a></li>
                    <li><a href="logout.php" style="color: #ff8a8a;">Logout</a></li>
                <?php else: ?>
                    <li><a href="index.php">Beranda</a></li>
                    <li><a href="fitur.php">Fitur</a></li>
                    <li><a href="about.php">Tentang</a></li>
                    <li><a href="kontak.php">Kontak</a></li>
                    <li><a href="login.php" class="btn">Login</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>
    <main>
        <section class="auth-page">
            <div class="auth-container">

                <div class="auth-form">
                    <h2>Registrasi</h2>
                    <h3>Halo, Selamat Datang</h3>

                    <?php if (!empty($error_message)): ?>
                        <div style="color: red; background: #ffebeb; padding: 10px; border-radius: 8px; text-align: center; margin-bottom: 20px;">
                            <?php echo $error_message; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="registrasi.php">
                        <label for="nama">Nama Pengguna</label>
                        <input type="text" id="nama" name="nama" required>

                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required>

                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required>

                        <label for="konfirmasi_password">Konfirmasi Password</label>
                        <input type="password" id="konfirmasi_password" name="konfirmasi_password" required>

                        <button type="submit" class="btn btn-auth">Registrasi</button>
                    </form>
                    <p class="auth-switch">
                        Sudah punya akun? <a href="login.php">Login</a>
                    </p>
                </div>

                <div class="auth-graphic">
                    <img src="./gambar/login.jpg" alt="SmartBudget Infographic" class="auth-graphic-image">
                </div>
            </div>
        </section>
    </main>

    <footer>
        © 2025 SmartBudget | Dibuat oleh Tim SmartBudget
    </footer>

</body>

</html>