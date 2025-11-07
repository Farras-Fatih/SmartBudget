<?php
// Panggil file koneksi. Session sudah otomatis dimulai dari sana.
require 'koneksi.php';

$error_message = ''; // Variabel error

// ================== LOGIKA NOTIFIKASI (BARU) ==================
$notifikasi_pesan = '';
$notifikasi_tipe = ''; // 'success' atau 'info'

// Cek notif dari registrasi
if (isset($_GET['status']) && $_GET['status'] == 'sukses_registrasi') {
    $notifikasi_pesan = 'Registrasi berhasil! Silakan login.';
    $notifikasi_tipe = 'success';
}

// Cek notif dari logout
if (isset($_GET['status']) && $_GET['status'] == 'logout_sukses') {
    $notifikasi_pesan = 'Anda telah berhasil logout.';
    $notifikasi_tipe = 'info'; // Pakai tipe 'info' (biru)
}
// ================ AKHIR LOGIKA NOTIFIKASI ================


// Cek apakah form sudah di-submit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Ambil data (Nama Pengguna dan Password)
    $username = $_POST['nama']; // name="nama" dari form
    $password = $_POST['password']; // name="password" dari form

    if (empty($username) || empty($password)) {
        $error_message = 'Nama Pengguna dan Password wajib diisi!';
    } else {
        try {
            // ... (Kode pencarian user tetap sama) ...
            $stmt = $db->prepare("SELECT * FROM users WHERE username = ?");
            $stmt->execute([$username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            // Jika user ditemukan DAN password-nya cocok
            if ($user && password_verify($password, $user['password_hash'])) {
                
                // ================== REVISI (NOTIFIKASI LOGIN SUKSES) ==================
                // Login sukses! Simpan data user ke session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['email'] = $user['email'];
                
                // 1. Buat notifikasi "pop up" untuk di dashboard
                $_SESSION['notifikasi'] = "Login berhasil! Selamat datang, " . htmlspecialchars($user['username']) . "!";
                $_SESSION['notifikasi_tipe'] = "success";
                
                // 2. Arahkan (redirect) ke dashboard
                header("Location: user/dashboard.php");
                exit();
                // ======================== AKHIR REVISI ========================

            } else {
                $error_message = 'Nama Pengguna atau Password salah!';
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
    <title>Login - SmartBudget</title>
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
                    <li><a href="login.php" class="btn active">Login</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <main>
        <section class="auth-page">
            <div class="auth-container">

                <div class="auth-form">
                    <h2>Login</h2>
                    <h3>Selamat Datang Kembali</h3>

                    <?php if (!empty($notifikasi_pesan)): ?>
                        <div style="font-weight: 500; color: <?php echo ($notifikasi_tipe == 'success') ? '#155724' : '#004085'; ?>; background: <?php echo ($notifikasi_tipe == 'success') ? '#d4edda' : '#cce5ff'; ?>; border-color: <?php echo ($notifikasi_tipe == 'success') ? '#c3e6cb' : '#b8daff'; ?>; padding: 12px; border-radius: 8px; text-align: center; margin-bottom: 20px;">
                            <?php echo $notifikasi_pesan; ?>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($error_message)): ?>
                        <div style="color: red; background: #ffebeb; padding: 10px; border-radius: 8px; text-align: center; margin-bottom: 20px;">
                            <?php echo $error_message; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="login.php">
                        <label for="nama">Nama Pengguna</label>
                        <input type="text" id="nama" name="nama" required>

                        <label for="password">Password</label>
                        <div class="password-wrapper">
                            <input type="password" id="password" name="password" required>
                            </div>
                        
                        <a href="lupa-sandi.php" class="forgot-password">Lupa Sandi?</a>
                        
                        <button type="submit" class="btn btn-auth">Login</button>
                    </form>

                    <p class="auth-switch">
                        Belum punya akun? <a href="registrasi.php">Registrasi</a>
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