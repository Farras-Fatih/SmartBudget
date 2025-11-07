<?php 
require '../check_session.php'; 

$notifikasi_pesan = '';
$notifikasi_tipe = ''; // 'success' atau 'error'
$user_id = $_SESSION['user_id'];

// ==========================================================
// == REVISI: LOGIKA FORM ADA DUA (BUAT TARGET & TAMBAH UANG) ==
// ==========================================================
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // === PENGECEKAN 1: Apakah ini form 'Tambah Target Baru'? ===
    if (isset($_POST['action']) && $_POST['action'] == 'tambah_target') {
        $nama_target = $_POST['nama_target'];
        $target_nominal = $_POST['target_nominal'];
        $target_tanggal = $_POST['target_tanggal'];

        if (empty($nama_target) || empty($target_nominal) || empty($target_tanggal)) {
            $notifikasi_pesan = 'Semua field untuk target baru wajib diisi!';
            $notifikasi_tipe = 'error';
        } else {
            try {
                $stmt = $db->prepare("INSERT INTO tabungan (user_id, nama_target, target_nominal, target_tanggal) VALUES (?, ?, ?, ?)");
                $stmt->execute([$user_id, $nama_target, $target_nominal, $target_tanggal]);
                $notifikasi_pesan = 'Target tabungan baru berhasil disimpan!';
                $notifikasi_tipe = 'success';
            } catch (PDOException $e) {
                $notifikasi_pesan = "Error: " . $e->getMessage();
                $notifikasi_tipe = 'error';
            }
        }
    }

    // === PENGECEKAN 2: Apakah ini form 'Tambah Uang Tabungan'? ===
    if (isset($_POST['action']) && $_POST['action'] == 'tambah_uang') {
        $tabungan_id = $_POST['tabungan_id'];
        $jumlah_tambah = $_POST['jumlah_tambah'];
        
        // ==========================================================
        // == REVISI DI SINI: Ambil tanggal dari form, bukan buat baru ==
        // ==========================================================
        $tanggal_tambah = $_POST['tanggal_tambah']; // <-- REVISI

        if (empty($tabungan_id) || empty($jumlah_tambah) || $jumlah_tambah <= 0 || empty($tanggal_tambah)) { // <-- REVISI
            $notifikasi_pesan = 'Anda harus memilih target, tanggal, dan memasukkan jumlah yang valid!';
            $notifikasi_tipe = 'error';
        } else {
            // Mulai "Transaksi Database" (agar aman)
            $db->beginTransaction();
            try {
                // 1. Ambil nama target untuk deskripsi
                $stmt_nama = $db->prepare("SELECT nama_target FROM tabungan WHERE id = ? AND user_id = ?");
                $stmt_nama->execute([$tabungan_id, $user_id]);
                $target = $stmt_nama->fetch(PDO::FETCH_ASSOC);
                $deskripsi_transaksi = "Menabung untuk: " . ($target['nama_target'] ?? 'Tabungan');

                // ==========================================================
                // == REVISI DI SINI: Gunakan tanggal dari form ==
                // ==========================================================
                $stmt_trx = $db->prepare("INSERT INTO transaksi (user_id, tipe, jumlah, deskripsi, kategori, tanggal) VALUES (?, 'pengeluaran', ?, ?, 'Tabungan', ?)");
                $stmt_trx->execute([$user_id, $jumlah_tambah, $deskripsi_transaksi, $tanggal_tambah]); // <-- REVISI

                // 3. Update jumlah 'terkumpul' di tabel tabungan
                $stmt_tabungan = $db->prepare("UPDATE tabungan SET terkumpul = terkumpul + ? WHERE id = ? AND user_id = ?");
                $stmt_tabungan->execute([$jumlah_tambah, $tabungan_id, $user_id]);

                // Jika semua berhasil
                $db->commit();
                $notifikasi_pesan = 'Berhasil menambah Rp '.number_format($jumlah_tambah, 0, ',', '.').' ke tabungan!';
                $notifikasi_tipe = 'success';

            } catch (PDOException $e) {
                // Jika ada 1 saja yang gagal, batalkan semua
                $db->rollBack();
                $notifikasi_pesan = "Error: " . $e->getMessage();
                $notifikasi_tipe = 'error';
            }
        }
    }
}

// === LOGIKA AMBIL DATA TABUNGAN (Sama seperti sebelumnya) ===
$list_tabungan = [];
try {
    $stmt_get = $db->prepare("SELECT * FROM tabungan WHERE user_id = ? ORDER BY target_tanggal ASC");
    $stmt_get->execute([$user_id]);
    $list_tabungan = $stmt_get->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $notifikasi_pesan = "Error mengambil data tabungan: " . $e->getMessage();
    $notifikasi_tipe = 'error';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Target Tabungan - SmartBudget</title>
    <link rel="stylesheet" href="../CSS/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .progress-bar-container { width: 100%; background-color: #350265; border-radius: 8px; overflow: hidden; margin-top: 8px; }
        .progress-bar { height: 20px; background-color: #A67BF2; text-align: center; line-height: 20px; color: white; font-weight: 600; font-size: 0.9rem; transition: width 0.5s ease; }
        .progress-bar.full { background-color: #28a745; }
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
                <li><a href="budget.php">Budget</a></li>
                <li><a href="tabungan.php" class="active">Tabungan</a></li>
                <li><a href="hemat.php">Mode Hemat</a></li>
                <li><a href="../logout.php" style="color: #ff8a8a; font-weight: 600;">Logout</a></li>
            </ul>
        </nav>
    </header>
    <main class="user-container">
        <section>
            <h2>Target Tabungan</h2>
            <?php if (!empty($notifikasi_pesan)): ?>
                <div style="font-weight: 500; color: <?php echo ($notifikasi_tipe == 'success') ? '#155724' : '#b22222'; ?>; background: <?php echo ($notifikasi_tipe == 'success') ? '#d4edda' : '#ffebeb'; ?>; border-color: <?php echo ($notifikasi_tipe == 'success') ? '#c3e6cb' : '#ffc4c4'; ?>; padding: 12px; border-radius: 8px; text-align: center; margin-bottom: 30px;">
                    <?php echo $notifikasi_pesan; ?>
                </div>
            <?php endif; ?>
            <div class="card card-form">
                <h3>Tambah Uang Tabungan</h3>
                <form method="POST" action="tabungan.php">
                    <input type="hidden" name="action" value="tambah_uang">
                    <label>Pilih Target Tabungan</label>
                    <select name="tabungan_id" required>
                        <option value="">-- Pilih Target --</option>
                        <?php foreach ($list_tabungan as $tabungan): ?>
                            <option value="<?php echo $tabungan['id']; ?>">
                                <?php echo htmlspecialchars($tabungan['nama_target']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <label>Jumlah yang Ditabung</label>
                    <input type="number" name="jumlah_tambah" placeholder="Rp ..." required>
                    
                    <label>Tanggal Menabung</label>
                    <input type="date" name="tanggal_tambah" required value="<?php echo date('Y-m-d'); ?>">
                    
                    <div class="form-buttons" style="display: flex; gap: 10px; margin-top: 10px; width: 100%;">
                        <button type="submit" class="btn" style="flex: 2; width: 100%;">Tabung Sekarang</button>
                        <button type="reset" class="btn" style="flex: 1; width: 100%; background: #6c757d;">Kosongkan</button>
                    </div>
                </form>
            </div>
            <div class="card card-form">
                <h3>Tambah Target Baru</h3>
                <form method="POST" action="tabungan.php">
                    <input type="hidden" name="action" value="tambah_target">
                    <label>Nama Target</label>
                    <select name="nama_target" required>
                        <option value="">-- Pilih Target --</option>
                        <optgroup label="Kebutuhan Penting">
                            <option value="Dana Darurat">Dana Darurat</option>
                            <option value="Bayar Kos/Kontrakan">Bayar Kos/Kontrakan</option>
                            <option value="Bayar UKT/Semester">Bayar UKT/Semester</option>
                            <option value="Biaya Skripsi/Wisuda">Biaya Skripsi/Wisuda</option>
                        </optgroup>
                        <optgroup label="Gadget & Elektronik">
                            <option value="Beli Laptop Baru">Beli Laptop Baru</option>
                            <option value="Beli HP Baru">Beli HP Baru</option>
                            <option value="Upgrade PC">Upgrade PC</option>
                            <option value="Beli Kamera">Beli Kamera</option>
                        </optgroup>
                        <optgroup label="Gaya Hidup & Hobi">
                            <option value="Liburan">Liburan</option>
                            <option value="Konser/Acara">Konser/Acara</option>
                            <option value="Beli Baju/Sepatu">Beli Baju/Sepatu</option>
                            <option value="Hobi (Game, Buku, dll)">Hobi (Game, Buku, dll)</option>
                            <option value="Alat Musik">Alat Musik</option>
                        </optgroup>
                        <optgroup label="Masa Depan">
                            <option value="Modal Usaha">Modal Usaha</option>
                            <option value="Investasi Awal">Investasi Awal</option>
                        </optgroup>
                    </select>
                    <label>Nominal Target</label>
                    <input type="number" name="target_nominal" placeholder="Rp ..." required>
                    
                    <label>Tanggal Selesai</label>
                    <input type="date" name="target_tanggal" required value="<?php echo date('Y-m-d', strtotime('+1 month')); ?>">
                    
                    <div class="form-buttons" style="display: flex; gap: 10px; margin-top: 10px; width: 100%;">
                        <button type="submit" class="btn" style="flex: 2; width: 100%;">Simpan Target</button>
                        <button type="reset" class="btn" style="flex: 1; width: 100%; background: #6c757d;">Kosongkan</button>
                    </div>
                </form>
            </div>
            <div class="card">
                <h3>Progress Tabungan Anda</h3>
                <div class="tabungan-list" style="text-align: left; margin-top: 20px;">
                    <?php if (empty($list_tabungan)): ?>
                        <p style="text-align: center; color: #d6c2ff;">Anda belum memiliki target tabungan.</p>
                    <?php else: ?>
                        <?php foreach ($list_tabungan as $tabungan): ?>
                            <?php
                                $terkumpul = $tabungan['terkumpul'];
                                $total_target = $tabungan['target_nominal'];
                                $persentase = ($total_target > 0) ? ($terkumpul / $total_target) * 100 : 0;
                                if ($persentase > 100) $persentase = 100;
                                $is_lunas = $terkumpul >= $total_target;
                            ?>
                            <div class="budget-item" style="background: #350265; padding: 15px; border-radius: 8px; margin-bottom: 15px;">
                                <div style="display: flex; justify-content: space-between; font-weight: 600; margin-bottom: 10px;">
                                    <span>
                                        <i class="fas fa-bullseye"></i> 
                                        <?php echo htmlspecialchars($tabungan['nama_target']); ?>
                                    </span>
                                    <span style="color: <?php echo $is_lunas ? '#28a745' : '#A67BF2'; ?>;">
                                        <?php echo $is_lunas ? 'LUNAS!' : 'Target: '.date('d M Y', strtotime($tabungan['target_tanggal'])); ?>
                                    </span>
                                </div>
                                <div class="progress-bar-container">
                                    <div class="progress-bar <?php echo $is_lunas ? 'full' : ''; ?>" style="width: <?php echo $persentase; ?>%;">
                                        <?php echo number_format($persentase, 0); ?>%
                                    </div>
                                </div>
                                <div style="text-align: right; font-size: 0.9rem; color: #d6c2ff; margin-top: 5px;">
                                    Terkumpul: Rp <?php echo number_format($terkumpul, 0, ',', '.'); ?> / Rp <?php echo number_format($total_target, 0, ',', '.'); ?>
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