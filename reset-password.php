<?php
require 'koneksi.php'; // Ini akan otomatis session_start()

// 1. Cek apakah user sudah lolos verifikasi dari halaman 'lupa-sandi.php'
if (!isset($_SESSION['email_untuk_reset'])) {
    // Jika belum, tendang balik
    header("Location: lupa-sandi.php");
    exit();
}

// Ambil email yang mau di-reset dari session
$email_to_reset = $_SESSION['email_untuk_reset'];

$message = '';
$message_type = '';
$show_form = true; // Tampilkan form by default

// 2. Cek jika form password baru sudah di-submit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];

    if ($password !== $password_confirm) {
        $message = 'Konfirmasi password tidak cocok!';
        $message_type = 'error';
    } elseif (strlen($password) < 8) { // Validasi simpel
        $message = 'Password minimal harus 8 karakter.';
        $message_type = 'error';
    } else {
        try {
            // 3. Update password di tabel 'users'
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $db->prepare("UPDATE users SET password_hash = ? WHERE email = ?");
            $stmt->execute([$hashed_password, $email_to_reset]);

            // 4. Hapus session agar tidak bisa dipakai lagi
            unset($_SESSION['email_untuk_reset']);

            // 5. Ini NOTIFIKASI SUKSES yang Abang minta
            $message = 'Kata sandi berhasil diubah!';
            $message_type = 'success';
            $show_form = false; // Sembunyikan form ganti password

        } catch (PDOException $e) {
            $message = "Error: " . $e->getMessage();
            $message_type = 'error';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Sandi - SmartBudget</title>
    <link rel="stylesheet" href="css/style.css">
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
                    <h2>Buat Password Baru</h2>
                    <h3>Akun: <?php echo htmlspecialchars($email_to_reset); ?></h3>

                    <?php if (!empty($message)): ?>
                        <div style="color: <?php echo ($message_type == 'error') ? 'red' : 'green'; ?>; background: <?php echo ($message_type == 'error') ? '#ffebeb' : '#ebffee'; ?>; padding: 10px; border-radius: 8px; text-align: center; margin-bottom: 20px; font-weight: 600;">
                            <?php echo $message; ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($show_form): // Tampilkan form HANYA jika belum sukses ?>
                    <form method="POST" action="reset-password.php">
                        <label for="password">Password Baru (min. 8 karakter)</label>
                        <input type="password" id="password" name="password" required>
                        
                        <label for="password_confirm">Konfirmasi Password Baru</label>
                        <input type="password" id="password_confirm" name="password_confirm" required>
                        
                        <button type="submit" class="btn btn-auth">Simpan Password</button>
                    </form>
                    <?php endif; ?>

                    <?php if ($message_type == 'success'): // Jika sukses, tampilkan link login ?>
                    <p class-="auth-switch" style="margin-top: 40px; text-align: center;">
                        Silakan kembali ke halaman login.
                        <br><br>
                        <a href="login.php" class="btn btn-auth">Login Sekarang</a>
                    </p>
                    <?php endif; ?>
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