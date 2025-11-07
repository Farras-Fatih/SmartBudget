<?php 
require '../check_session.php'; 

$user_id = $_SESSION['user_id'];
$list_transaksi = [];
$notifikasi_pesan = '';
$notifikasi_tipe = 'error';

// === LOGIKA AMBIL DATA TRANSAKSI ===
try {
    // Ambil semua transaksi user ini, diurutkan dari yang paling baru
    $stmt = $db->prepare("
        SELECT * FROM transaksi 
        WHERE user_id = ? 
        ORDER BY tanggal DESC, created_at DESC
    ");
    $stmt->execute([$user_id]);
    $list_transaksi = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $notifikasi_pesan = "Error mengambil data transaksi: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Keuangan - SmartBudget</title>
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
                <li><a href="laporan.php" class="active">Laporan</a></li>
                <li><a href="budget.php">Budget</a></li>
                <li><a href="tabungan.php">Tabungan</a></li>
                <li><a href="hemat.php">Mode Hemat</a></li>
                <li><a href="../logout.php" style="color: #ff8a8a; font-weight: 600;">Logout</a></li>
            </ul>
        </nav>
    </header>
    <main class="user-container">
        <section>
            <h2>Laporan Keuangan Bulanan</h2>
            <?php if (!empty($notifikasi_pesan)): ?>
                <div style="font-weight: 500; color: #b22222; background: #ffebeb; border-color: #ffc4c4; padding: 12px; border-radius: 8px; text-align: center; margin-bottom: 30px;">
                    <?php echo $notifikasi_pesan; ?>
                </div>
            <?php endif; ?>
            <div class="card">
                <div class="card-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <h3 style="margin: 0;">Detail Transaksi</h3>
                    <button onclick="window.print()" class="btn" style="padding: 10px 20px;">
                        <i class="fas fa-print"></i> Cetak Laporan
                    </button>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Deskripsi</th>
                            <th>Kategori</th>
                            <th>Tipe</th>
                            <th>Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($list_transaksi)): ?>
                            <tr>
                                <td colspan="5" style="text-align: center;">Belum ada data transaksi.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($list_transaksi as $trx): ?>
                                <tr>
                                    <td><?php echo date('d M Y', strtotime($trx['tanggal'])); ?></td>
                                    <td><?php echo htmlspecialchars($trx['deskripsi']); ?></td>
                                    <td><?php echo htmlspecialchars($trx['kategori']); ?></td>
                                    <td>
                                        <?php if ($trx['tipe'] == 'pemasukan'): ?>
                                            <span style="color: #28a745; font-weight: 500;">Pemasukan</span>
                                        <?php else: ?>
                                            <span style="color: #dc3545; font-weight: 500;">Pengeluaran</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>Rp <?php echo number_format($trx['jumlah'], 0, ',', '.'); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                </table>
            </div>
        </section>
    </main>
    <footer>
        © 2025 SmartBudget | Dibuat oleh Tim SmartBudget
    </footer>
</body>
</html>