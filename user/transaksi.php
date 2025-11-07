<?php 
require '../check_session.php'; 

$notifikasi_pesan = '';
$notifikasi_tipe = ''; // 'success' atau 'error'

// Cek apakah form sudah di-submit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Ambil data dari form
    $user_id = $_SESSION['user_id'];
    $tipe = $_POST['tipe'];
    $jumlah = $_POST['jumlah'];
    $deskripsi = $_POST['deskripsi'];
    $tanggal = $_POST['tanggal'];
    $kategori = $_POST['kategori']; 

    // 2. Validasi Awal (Tidak berubah)
    if (empty($user_id) || empty($tipe) || empty($jumlah) || empty($deskripsi) || empty($tanggal) || empty($kategori)) {
        $notifikasi_pesan = 'Semua field wajib diisi!';
        $notifikasi_tipe = 'error';
    } else {
        
        $allow_insert = true; // Kita anggap transaksi diizinkan
        
        // Cek hanya jika ini PENGELUARAN dan BUKAN untuk 'Tabungan'
        if ($tipe == 'pengeluaran' && $kategori != 'Tabungan') {
            
            // 1. Cek dulu apakah Mode Hemat user ini sedang Aktif (1)
            $stmt_cek_hemat = $db->prepare("SELECT mode_hemat FROM users WHERE id = ?");
            $stmt_cek_hemat->execute([$user_id]);
            $user_data = $stmt_cek_hemat->fetch(PDO::FETCH_ASSOC);

            // 2. Jika Mode Hemat Aktif (mode_hemat == 1)
            if ($user_data && $user_data['mode_hemat'] == 1) {
                
                $bulan = date('n', strtotime($tanggal)); // 'n' = 1 s/d 12
                $tahun = date('Y', strtotime($tanggal)); // 'Y' = 2025

                // 3. Cari Budget untuk kategori & bulan ini
                $stmt_cek_budget = $db->prepare("SELECT jumlah_budget FROM budget WHERE user_id = ? AND kategori = ? AND bulan = ? AND tahun = ?");
                $stmt_cek_budget->execute([$user_id, $kategori, $bulan, $tahun]);
                $budget = $stmt_cek_budget->fetch(PDO::FETCH_ASSOC);
                
                // 4. INTI LOGIKA BARU
                if (!$budget) {
                    // JIKA TIDAK ADA BUDGET, LANGSUNG TOLAK
                    $allow_insert = false;
                    $notifikasi_pesan = 'Mode Hemat Aktif! Transaksi ditolak. Anda belum mengatur budget untuk kategori "'.$kategori.'" bulan ini.';
                    $notifikasi_tipe = 'error';
                } else {
                    // JIKA ADA BUDGET, baru kita cek sisanya
                    $jumlah_budget = $budget['jumlah_budget'];
                    
                    // 5. Hitung total yang sudah terpakai
                    $stmt_cek_terpakai = $db->prepare("SELECT SUM(jumlah) AS total_terpakai FROM transaksi WHERE user_id = ? AND kategori = ? AND MONTH(tanggal) = ? AND YEAR(tanggal) = ? AND tipe = 'pengeluaran'");
                    $stmt_cek_terpakai->execute([$user_id, $kategori, $bulan, $tahun]);
                    $terpakai = $stmt_cek_terpakai->fetch(PDO::FETCH_ASSOC);
                    $total_terpakai = $terpakai['total_terpakai'] ?? 0;
                    
                    // 6. Hitung total baru (terpakai + yang mau diinput)
                    $total_baru = $total_terpakai + $jumlah;

                    // 7. INTI LOGIKA: Bandingkan!
                    if ($total_baru > $jumlah_budget) {
                        // JIKA MELEBIHI BUDGET, TOLAK
                        $allow_insert = false; 
                        $notifikasi_pesan = 'Mode Hemat Aktif! Transaksi ditolak karena akan melebihi budget Anda (Rp '.number_format($jumlah_budget, 0, ',', '.').') untuk kategori "'.$kategori.'".';
                        $notifikasi_tipe = 'error';
                    }
                }
                
            } 
            
        } 
        
        if ($allow_insert) {
            try {
                // Masukkan data ke database
                $stmt = $db->prepare("INSERT INTO transaksi (user_id, tipe, jumlah, deskripsi, kategori, tanggal) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$user_id, $tipe, $jumlah, $deskripsi, $kategori, $tanggal]);
                
                $notifikasi_pesan = 'Transaksi berhasil disimpan!';
                $notifikasi_tipe = 'success';

            } catch (PDOException $e) {
                $notifikasi_pesan = "Error: " . $e->getMessage();
                $notifikasi_tipe = 'error';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Transaksi - SmartBudget</title>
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
                <li><a href="transaksi.php" class="active">Transaksi</a></li>
                <li><a href="laporan.php">Laporan</a></li>
                <li><a href="budget.php">Budget</a></li>
                <li><a href="tabungan.php">Tabungan</a></li>
                <li><a href="hemat.php">Mode Hemat</a></li>
                <li><a href="../logout.php" style="color: #ff8a8a; font-weight: 600;">Logout</a></li>
            </ul>
        </nav>
    </header>
    <main class="user-container">
        <section>
            <h2>Tambah Transaksi Baru</h2>
            <div class="card card-form">
                <?php if (!empty($notifikasi_pesan)): ?>
                    <div style="font-weight: 500; color: <?php echo ($notifikasi_tipe == 'success') ? '#155724' : '#b22222'; ?>; background: <?php echo ($notifikasi_tipe == 'success') ? '#d4edda' : '#ffebeb'; ?>; border-color: <?php echo ($notifikasi_tipe == 'success') ? '#c3e6cb' : '#ffc4c4'; ?>; padding: 12px; border-radius: 8px; text-align: center; margin-bottom: 30px;">
                        <?php echo $notifikasi_pesan; ?>
                    </div>
                <?php endif; ?>
                <form method="POST" action="transaksi.php">
                    <label>Tipe Transaksi</label>
                    <select name="tipe" required>
                        <option value="pengeluaran">Pengeluaran</option>
                        <option value="pemasukan">Pemasukan</option>
                    </select>
                    
                    <label>Kategori</label>
                    <select name="kategori" required>
                        <option value="">-- Pilih Kategori --</option>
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
                        <optgroup label="Pemasukan">
                            <option value="Gaji">Gaji</option>
                            <option value="Uang Saku">Uang Saku</option>
                            <option value="Bonus/Lainnya">Bonus/Pemasukan Lain</option>
                        </optgroup>
                        <option value="Lainnya">Lainnya (Tidak Terkategori)</option>
                    </select>
                    <label>Deskripsi</label>
                    <input type="text" name="deskripsi" placeholder="Contoh: Nasi padang sama es teh" required>
                    <label>Jumlah</label>
                    <input type="number" name="jumlah" placeholder="Rp ..." required>
                    
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" required value="<?php echo date('Y-m-d'); ?>"> 
                    
                    <div class="form-buttons" style="display: flex; gap: 10px; margin-top: 10px; width: 100%;">
                        <button type="submit" class="btn" style="flex: 2; width: 100%;">Simpan Transaksi</button>
                        <button type="reset" class="btn" style="flex: 1; width: 100%; background: #6c757d;">Kosongkan</button>
                    </div>
                </form>
            </div>
        </section>
    </main>
    <footer>
        © 2025 SmartBudget | Dibuat oleh Tim SmartBudget
    </footer>
</body>
</html>