<?php 
require '../check_session.php'; 
$user_id = $_SESSION['user_id'];
$notifikasi_pesan = '';
$notifikasi_tipe = '';

// === BAGIAN 1: LOGIKA AKTIFKAN/NONAKTIFKAN ===
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['action'])) {
        $status_baru = 0; // Default nonaktif
        if ($_POST['action'] == 'aktifkan') {
            $status_baru = 1; // Aktifkan
        }
        
        try {
            $stmt = $db->prepare("UPDATE users SET mode_hemat = ? WHERE id = ?");
            $stmt->execute([$status_baru, $user_id]);
            
            if ($status_baru == 1) {
                $notifikasi_pesan = 'Mode Hemat berhasil diaktifkan!';
                $notifikasi_tipe = 'success';
            } else {
                $notifikasi_pesan = 'Mode Hemat telah dibatalkan (dinonaktifkan).';
                $notifikasi_tipe = 'info'; 
            }
        } catch (PDOException $e) {
            $notifikasi_pesan = "Error: " . $e->getMessage();
            $notifikasi_tipe = 'error';
        }
    }
}

// === BAGIAN 2: CEK STATUS MODE HEMAT SAAT INI ===
$mode_hemat_aktif = false;
try {
    $stmt_cek = $db->prepare("SELECT mode_hemat FROM users WHERE id = ?");
    $stmt_cek->execute([$user_id]);
    $user_data = $stmt_cek->fetch(PDO::FETCH_ASSOC);
    if ($user_data && $user_data['mode_hemat'] == 1) {
        $mode_hemat_aktif = true;
    }
} catch (PDOException $e) {
    $notifikasi_pesan = "Error: " . $e->getMessage();
    $notifikasi_tipe = 'error';
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mode Hemat - SmartBudget</title>
    <link rel="stylesheet" href="../CSS/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <header>
        <div class="logo">
            <img src="../gambar/logo.jpeg" alt="Logo SmartBudget">
            <span>SmartBudget</span>
        </div>
        <nav>
            <ul>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="transaksi.php">Transaksi</a></li>
                <li><a href="laporan.php">Laporan</a></li>
                <li><a href="budget.php">Budget</a></li>
                <li><a href="tabungan.php">Tabungan</a></li>
                <li><a href="hemat.php" class="active">Mode Hemat</a></li>
                <li><a href="../logout.php" style="color: #ff8a8a; font-weight: 600;">Logout</a></li>
            </ul>
        </nav>
    </header>
    <main class="user-container">
        <section>
            <h2>Mode Hemat</h2>
            
            <?php if (!empty($notifikasi_pesan)): ?>
                <div style="font-weight: 500; color: <?php echo ($notifikasi_tipe == 'success') ? '#155724' : (($notifikasi_tipe == 'info') ? '#004085' : '#b22222'); ?>; background: <?php echo ($notifikasi_tipe == 'success') ? '#d4edda' : (($notifikasi_tipe == 'info') ? '#cce5ff' : '#ffebeb'); ?>; border-color: <?php echo ($notifikasi_tipe == 'success') ? '#c3e6cb' : (($notifikasi_tipe == 'info') ? '#b8daff' : '#ffc4c4'); ?>; padding: 12px; border-radius: 8px; text-align: center; margin-bottom: 30px;">
                    <?php echo $notifikasi_pesan; ?>
                </div>
            <?php endif; ?>

            <div class="card card-activation">
                <?php if ($mode_hemat_aktif): ?>
                    <h3>Mode Hemat Sedang Aktif <i class="fas fa-check-circle" style="color: #28a745;"></i></h3>
                    <p>Mantap! Kami akan membantumu mengawasi pengeluaran agar tidak melebihi budget.</p>
                    <form method="POST" action="hemat.php" style="margin-top: 20px; text-align: center;">
                        <input type="hidden" name="action" value="nonaktifkan">
                        <button type="submit" class="btn" style="background: #dc3545;">Batalkan Mode Hemat</button>
                    </form>
                <?php else: ?>
                    <h3>Aktifkan Mode Hemat</h3>
                    <p>Mode hemat akan memberikan tips dan notifikasi ketika pengeluaranmu mulai melebihi batas budget yang telah kamu tetapkan.</p>
                    <form method="POST" action="hemat.php" style="margin-top: 20px; text-align: center;">
                        <input type="hidden" name="action" value="aktifkan">
                        <button type="submit" class="btn">Aktifkan Sekarang</button>
                    </form>
                <?php endif; ?>
            </div>
            <div class="card card-tips">
                <h3>Tips Penghematan</h3>
                <ol>
                    <li>Catat semua pengeluaran harian kamu.</li>
                    <li>Masak sendiri untuk menghemat biaya makan.</li>
                    <li>Gunakan transportasi umum atau jalan kaki.</li>
                    <li>Tentukan batas jajan mingguan.</li>
                    <li>Utamakan kebutuhan dibanding keinginan.</li>
                </ol>
            </div>
        </section>
    </main>
    <footer>
        © 2025 SmartBudget | Dibuat oleh Tim SmartBudget
    </footer>
</body>
</html>