<?php 
require '../check_session.php'; 

$notifikasi_pesan = '';
$notifikasi_tipe = ''; // 'success' atau 'error'
$user_id = $_SESSION['user_id'];

// === BAGIAN 1: LOGIKA SIMPAN BUDGET BARU ===
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kategori = $_POST['kategori'];
    $jumlah_budget = $_POST['jumlah_budget'];
    $bulan_tahun = $_POST['bulan_tahun']; 
    
    $parts = explode('-', $bulan_tahun);
    $tahun = $parts[0];
    $bulan = $parts[1];

    if (empty($kategori) || empty($jumlah_budget) || empty($bulan_tahun)) {
        $notifikasi_pesan = 'Semua field wajib diisi!';
        $notifikasi_tipe = 'error';
    } else {
        try {
            $stmt_cek = $db->prepare("SELECT id FROM budget WHERE user_id = ? AND kategori = ? AND bulan = ? AND tahun = ?");
            $stmt_cek->execute([$user_id, $kategori, $bulan, $tahun]);
            
            if ($stmt_cek->fetch()) {
                $stmt_update = $db->prepare("UPDATE budget SET jumlah_budget = ? WHERE user_id = ? AND kategori = ? AND bulan = ? AND tahun = ?");
                $stmt_update->execute([$jumlah_budget, $user_id, $kategori, $bulan, $tahun]);
                $notifikasi_pesan = 'Budget berhasil diperbarui!';
                $notifikasi_tipe = 'success';
            } else {
                $stmt = $db->prepare("INSERT INTO budget (user_id, kategori, jumlah_budget, bulan, tahun) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$user_id, $kategori, $jumlah_budget, $bulan, $tahun]);
                $notifikasi_pesan = 'Budget berhasil disimpan!';
                $notifikasi_tipe = 'success';
            }
        } catch (PDOException $e) {
            $notifikasi_pesan = "Error: " . $e->getMessage();
            $notifikasi_tipe = 'error';
        }
    }
}

// === BAGIAN 2: LOGIKA AMBIL DATA BUDGET (INTERKONEKSI) ===
$list_budget = [];
try {
    $stmt_get = $db->prepare("
        SELECT 
            b.kategori, b.jumlah_budget, b.bulan, b.tahun,
            (SELECT SUM(t.jumlah) 
             FROM transaksi t 
             WHERE t.user_id = b.user_id 
               AND t.kategori = b.kategori 
               AND YEAR(t.tanggal) = b.tahun 
               AND MONTH(t.tanggal) = b.bulan
               AND t.tipe = 'pengeluaran'
            ) AS total_terpakai
        FROM budget b
        WHERE b.user_id = ? 
        ORDER BY b.tahun DESC, b.bulan DESC
    ");
    $stmt_get->execute([$user_id]);
    $list_budget = $stmt_get->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $notifikasi_pesan = "Error mengambil data budget: " . $e->getMessage();
    $notifikasi_tipe = 'error';
}

$nama_bulan = [1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Budget Bulanan - SmartBudget</title>
    <link rel="stylesheet" href="../CSS/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .progress-bar-container { width: 100%; background-color: #350265; border-radius: 8px; overflow: hidden; margin-top: 8px; }
        .progress-bar { height: 20px; background-color: #A67BF2; text-align: center; line-height: 20px; color: white; font-weight: 600; font-size: 0.9rem; transition: width 0.5s ease; }
        .progress-bar.over { background-color: #dc3545; }
    </style>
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
                <li><a href="budget.php" class="active">Budget</a></li>
                <li><a href="tabungan.php">Tabungan</a></li>
                <li><a href="hemat.php">Mode Hemat</a></li>
                <li><a href="../logout.php" style="color: #ff8a8a; font-weight: 600;">Logout</a></li>
            </ul>
        </nav>
    </header>
    <main class="user-container">
        <section>
            <h2>Atur Budget Bulananmu</h2>
            <div class="card card-form">
                <?php if (!empty($notifikasi_pesan)): ?>
                    <div style="font-weight: 500; color: <?php echo ($notifikasi_tipe == 'success') ? '#155724' : '#b22222'; ?>; background: <?php echo ($notifikasi_tipe == 'success') ? '#d4edda' : '#ffebeb'; ?>; border-color: <?php echo ($notifikasi_tipe == 'success') ? '#c3e6cb' : '#ffc4c4'; ?>; padding: 12px; border-radius: 8px; text-align: center; margin-bottom: 30px;">
                        <?php echo $notifikasi_pesan; ?>
                    </div>
                <?php endif; ?>
                <form method="POST" action="budget.php">
                    <label>Kategori (Hanya Pengeluaran)</label>
                    <select name="kategori" required>
                        <option value="">-- Pilih Kategori Budget --</option>
                        <optgroup label="Pengeluaran Pokok">
                            <option value="Makanan">Makanan</option>
                            <option value="Minuman">Minuman</option>
                            <option value="Transportasi">Transportasi</option>
                            <option value="Tagihan">Tagihan (Listrik, Air, Kos)</option>
                        </optgroup>
                        <optgroup label="Pengeluaran Lain">
                            <option value="Belanja">Belanja (Baju, dll)</option>
                            <option value="Hiburan">Hiburan (Nonton, Game)</option>
                            <option value="Tabungan">Tabungan (Transfer ke saving)</option>
                        </optgroup>
                        <option value="Lainnya">Lainnya (Tidak Terkategori)</option>
                    </select>
                    <label>Batas Pengeluaran</label>
                    <input type="number" name="jumlah_budget" placeholder="Rp ..." required>
                    
                    <label>Untuk Bulan & Tahun</label>
                    <input type="month" name="bulan_tahun" required value="<?php echo date('Y-m'); ?>">
                    
                    <div class="form-buttons" style="display: flex; gap: 10px; margin-top: 10px; width: 100%;">
                        <button type="submit" class="btn" style="flex: 2; width: 100%;">Simpan Budget</button>
                        <button type="reset" class="btn" style="flex: 1; width: 100%; background: #6c757d;">Kosongkan</button>
                    </div>
                </form>
            </div>
            <div class="card">
                <h3>Daftar Budget Anda</h3>
                <div class="budget-list" style="text-align: left; margin-top: 20px;">
                    <?php if (empty($list_budget)): ?>
                        <p style="text-align: center; color: #d6c2ff;">Anda belum membuat budget.</p>
                    <?php else: ?>
                        <?php foreach ($list_budget as $budget): ?>
                            <?php
                                $terpakai = $budget['total_terpakai'] ?? 0;
                                $total_budget = $budget['jumlah_budget'];
                                $sisa = $total_budget - $terpakai;
                                $persentase = ($total_budget > 0) ? ($terpakai / $total_budget) * 100 : 0;
                                if ($persentase > 100) $persentase = 100;
                                $is_over = $terpakai > $total_budget;
                            ?>
                            <div class="budget-item" style="background: #350265; padding: 15px; border-radius: 8px; margin-bottom: 15px;">
                                <div style="display: flex; justify-content: space-between; font-weight: 600; margin-bottom: 10px;">
                                    <span>
                                        <i class="fas fa-tag"></i> 
                                        <?php echo htmlspecialchars($budget['kategori']); ?>
                                        <span style="font-weight: 400; color: #d6c2ff; font-size: 0.9rem;">
                                            (<?php echo htmlspecialchars($nama_bulan[(int)$budget['bulan']] . ' ' . $budget['tahun']); ?>)
                                        </span>
                                    </span>
                                    <span style="color: <?php echo $is_over ? '#dc3545' : '#A67BF2'; ?>;">
                                        Sisa: Rp <?php echo number_format($sisa, 0, ',', '.'); ?>
                                    </span>
                                </div>
                                <div class="progress-bar-container">
                                    <div class="progress-bar <?php echo $is_over ? 'over' : ''; ?>" style="width: <?php echo $persentase; ?>%;">
                                        <?php echo number_format($persentase, 0); ?>%
                                    </div>
                                </div>
                                <div style="text-align: right; font-size: 0.9rem; color: #d6c2ff; margin-top: 5px;">
                                    Terpakai: Rp <?php echo number_format($terpakai, 0, ',', '.'); ?> / Rp <?php echo number_format($total_budget, 0, ',', '.'); ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    </main>
    <footer>
        © 2025 SmartBudget | Dibuat oleh Tim SmartBudget
    </footer>
</body>
</html>