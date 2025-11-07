<?php 
require '../check_session.php'; 

// ==========================================================
// == BAGIAN 1: KODE PHP UNTUK MENANGKAP NOTIFIKASI "POP UP" ==
// ==========================================================
$notifikasi_pesan = '';
$notifikasi_tipe = '';
if (isset($_SESSION['notifikasi'])) {
    $notifikasi_pesan = $_SESSION['notifikasi'];
    $notifikasi_tipe = $_SESSION['notifikasi_tipe'] ?? 'success';
    unset($_SESSION['notifikasi']);
    unset($_SESSION['notifikasi_tipe']);
}

// ==========================================================
// == BAGIAN 2: KODE PHP UNTUK DATA DASHBOARD (TOTAL & SALDO) ==
// ==========================================================
$user_id = $_SESSION['user_id'];
$total_pemasukan = 0;
$total_pengeluaran = 0;
$saldo_saat_ini = 0;
$total_tabungan = 0;
$mode_hemat_aktif = false; // <-- REVISI: Tambahan variabel baru

try {
    // Ambil data user (termasuk status mode hemat)
    $stmt_user = $db->prepare("SELECT mode_hemat FROM users WHERE id = ?");
    $stmt_user->execute([$user_id]);
    $user_data = $stmt_user->fetch(PDO::FETCH_ASSOC);
    if ($user_data && $user_data['mode_hemat'] == 1) {
        $mode_hemat_aktif = true;
    }

    // Ambil Total Pemasukan
    $stmt_pemasukan = $db->prepare("SELECT SUM(jumlah) AS total FROM transaksi WHERE user_id = ? AND tipe = 'pemasukan'");
    $stmt_pemasukan->execute([$user_id]);
    $total_pemasukan = $stmt_pemasukan->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

    // Ambil Total Pengeluaran
    $stmt_pengeluaran = $db->prepare("SELECT SUM(jumlah) AS total FROM transaksi WHERE user_id = ? AND tipe = 'pengeluaran'");
    $stmt_pengeluaran->execute([$user_id]);
    $total_pengeluaran = $stmt_pengeluaran->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
    
    // Hitung Saldo
    $saldo_saat_ini = $total_pemasukan - $total_pengeluaran;

    // Ambil Total Uang yang Terkumpul di Tabungan
    $stmt_tabungan = $db->prepare("SELECT SUM(terkumpul) AS total FROM tabungan WHERE user_id = ?");
    $stmt_tabungan->execute([$user_id]);
    $total_tabungan = $stmt_tabungan->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

} catch (PDOException $e) {
    $notifikasi_pesan = "Error mengambil data: " . $e->getMessage();
    $notifikasi_tipe = "error";
}

// (BAGIAN 3: KODE GRAFIK - Tidak berubah)
$labels_grafik = [];
$data_grafik = [];
try {
    $stmt_grafik = $db->prepare("SELECT kategori, SUM(jumlah) AS total_per_kategori FROM transaksi WHERE user_id = ? AND tipe = 'pengeluaran' GROUP BY kategori ORDER BY total_per_kategori DESC");
    $stmt_grafik->execute([$user_id]);
    $hasil_grafik = $stmt_grafik->fetchAll(PDO::FETCH_ASSOC);
    foreach ($hasil_grafik as $row) {
        $labels_grafik[] = $row['kategori'];
        $data_grafik[] = $row['total_per_kategori'];
    }
} catch (PDOException $e) { $notifikasi_pesan = "Error mengambil data grafik: " . $e->getMessage(); $notifikasi_tipe = "error"; }
$labels_json = json_encode($labels_grafik);
$data_json = json_encode($data_grafik);

// ==========================================================
// == BAGIAN 4: LOGIKA BARU UNTUK MODE HEMAT (INTERKONEKSI) ==
// ==========================================================
$notifikasi_hemat_pesan = ''; // Variabel notif khusus mode hemat
if ($mode_hemat_aktif) {
    try {
        // Ambil SEMUA budget DAN pengeluaran bulan INI
        $bulan_ini = date('n'); // 'n' = 1-12
        $tahun_ini = date('Y'); // 'Y' = 2025

        $stmt_budget = $db->prepare("
            SELECT 
                b.kategori, b.jumlah_budget,
                (SELECT SUM(t.jumlah) 
                 FROM transaksi t 
                 WHERE t.user_id = b.user_id 
                   AND t.kategori = b.kategori 
                   AND YEAR(t.tanggal) = b.tahun 
                   AND MONTH(t.tanggal) = b.bulan
                   AND t.tipe = 'pengeluaran'
                ) AS total_terpakai
            FROM budget b
            WHERE b.user_id = ? AND b.bulan = ? AND b.tahun = ?
        ");
        $stmt_budget->execute([$user_id, $bulan_ini, $tahun_ini]);
        $budgets_bulan_ini = $stmt_budget->fetchAll(PDO::FETCH_ASSOC);
        
        $peringatan_hemat = []; // Simpan kategori yang boros
        foreach ($budgets_bulan_ini as $budget) {
            $terpakai = $budget['total_terpakai'] ?? 0;
            if ($terpakai > $budget['jumlah_budget']) {
                $peringatan_hemat[] = $budget['kategori']; // Tambahkan nama kategori yg boros
            }
        }
        
        // Buat pesan peringatan
        if (!empty($peringatan_hemat)) {
            $notifikasi_hemat_pesan = "PERINGATAN MODE HEMAT: Anda over budget di kategori: " . implode(', ', $peringatan_hemat) . "!";
        }

    } catch (PDOException $e) {
        $notifikasi_hemat_pesan = "Error cek mode hemat: " . $e->getMessage();
    }
}
// =================== AKHIR BAGIAN 4 ===================
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SmartBudget</title>
    <link rel="stylesheet" href="../CSS/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <header>
        <div class="logo">
            <img src="../gambar/logo.jpeg" alt="Logo SmartBudget">
            <span>SmartBudget</span>
        </div>
        <nav>
            <ul>
                <li><a href="dashboard.php" class="active">Dashboard</a></li>
                <li><a href="transaksi.php">Transaksi</a></li>
                <li><a href="laporan.php">Laporan</a></li>
                <li><a href="budget.php">Budget</a></li>
                <li><a href="tabungan.php">Tabungan</a></li>
                <li><a href="hemat.php">Mode Hemat</a></li>
                <li><a href="../logout.php" style="color: #ff8a8a; font-weight: 600;">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main class="user-container">

        <?php if (!empty($notifikasi_pesan)): ?>
            <div style="font-weight: 500; color: <?php echo ($notifikasi_tipe == 'success') ? '#155724' : '#b22222'; ?>; background: <?php echo ($notifikasi_tipe == 'success') ? '#d4edda' : '#ffebeb'; ?>; border-color: <?php echo ($notifikasi_tipe == 'success') ? '#c3e6cb' : '#ffc4c4'; ?>; padding: 12px; border-radius: 8px; text-align: center; margin-bottom: 30px;">
                <?php echo $notifikasi_pesan; ?>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($notifikasi_hemat_pesan)): ?>
            <div style="font-weight: 600; color: #b22222; background: #ffebeb; border: 2px solid #dc3545; padding: 15px; border-radius: 8px; text-align: center; margin-bottom: 30px; font-size: 1.1rem;">
                <i class="fas fa-exclamation-triangle"></i> <?php echo $notifikasi_hemat_pesan; ?>
            </div>
        <?php endif; ?>
        <section>
            <h2>Selamat Datang di Dashboard</h2>
            <p style="text-align: center; color: #E8DFFF; margin-top: -20px; margin-bottom: 30px; font-size: 1.1rem;">
                Halo, <?php echo htmlspecialchars($_SESSION['username']); ?>!
            </p>

            <style>
                @media (min-width: 992px) {
                    .stats-grid-4-col { grid-template-columns: repeat(4, 1fr) !important; }
                }
            </style>
            
            <div class="stats-grid stats-grid-4-col">
                <div class="card">
                    <h3>Saldo Saat Ini</h3>
                    <p>Rp <?php echo number_format($saldo_saat_ini, 0, ',', '.'); ?></p>
                </div>
                <div class="card">
                    <h3>Total Pengeluaran</h3>
                    <p>Rp <?php echo number_format($total_pengeluaran, 0, ',', '.'); ?></p>
                </div>
                <div class="card">
                    <h3>Total Pemasukan</h3>
                    <p>Rp <?php echo number_format($total_pemasukan, 0, ',', '.'); ?></p>
                </div>
                <div class="card" style="background: #A67BF2; color: #1E0138;">
                    <h3 style="color: #fff;">Total Tabungan</h3>
                    <p style="color: #1E0138; font-weight: 600;">Rp <?php echo number_format($total_tabungan, 0, ',', '.'); ?></p>
                </div>
            </div>
            
            <div class="card">
                <h3>Grafik Pengeluaran</h3>
                <?php if (empty($labels_grafik)): ?>
                    <div class="chart-placeholder">
                        Belum ada data pengeluaran untuk ditampilkan di grafik.
                    </div>
                <?php else: ?>
                    <div class="chart-container" style="position: relative; height:350px; width:100%;">
                        <canvas id="grafikPengeluaran"></canvas>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </main>

    <footer>
        © 2025 SmartBudget | Dibuat oleh Tim SmartBudget
    </footer>

    <?php if (!empty($labels_grafik)): ?>
    <script>
        const labels = <?php echo $labels_json; ?>;
        const data = <?php echo $data_json; ?>;
        const ctx = document.getElementById('grafikPengeluaran').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut', 
            data: {
                labels: labels, 
                datasets: [{
                    label: 'Pengeluaran per Kategori', data: data, 
                    backgroundColor: ['#A67BF2', '#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF'],
                    borderColor: '#1E0138', borderWidth: 2
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false, 
                plugins: { legend: { position: 'bottom', labels: { color: '#E8DFFF' } } }
            }
        });
    </script>
    <?php endif; ?>
    </body>
</html>