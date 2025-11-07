<?php
require 'koneksi.php'; // Ini akan otomatis session_start()

$message = '';
$message_type = 'error'; // Default-nya error

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $email = $_POST['email'];

    if (empty($username) || empty($email)) {
        $message = 'Silakan masukkan Username dan Email Anda.';
    } else {
        try {
            // 1. Cek apakah username DAN email cocok
            $stmt = $db->prepare("SELECT * FROM users WHERE username = ? AND email = ?");
            $stmt->execute([$username, $email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                // 2. JIKA COCOK: Simpan datanya ke session
                $_SESSION['email_untuk_reset'] = $user['email'];
                
                // 3. Langsung pindah ke halaman ganti password (file Abang)
                header("Location: reset-password.php");
                exit();

            } else {
                // 4. JIKA TIDAK COCOK:
                $message = 'Username dan Email tidak cocok atau tidak ditemukan.';
            }
        } catch (PDOException $e) {
            $message = "Error: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Sandi - SmartBudget</title>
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
                    <h2>Lupa Sandi</h2>
                    <h3>Verifikasi Akun Anda</h3>

                    <?php if (!empty($message)): ?>
                        <div style="color: <?php echo ($message_type == 'error') ? 'red' : 'green'; ?>; background: <?php echo ($message_type == 'error') ? '#ffebeb' : '#ebffee'; ?>; padding: 10px; border-radius: 8px; text-align: center; margin-bottom: 20px;">
                            <?php echo $message; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="lupa-sandi.php">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" required>
                        
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required>
                        
                        <button type="submit" class="btn btn-auth">Verifikasi Akun</button>
                    </form>

                    <p class="auth-switch" style="margin-top: 40px;">
                        Ingat password Anda? <a href="login.php">Login di sini</a>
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