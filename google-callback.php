<?php
// File: google-callback.php
// File ini menangani respon dari Google

require 'koneksi.php'; // untuk session_start() dan $db
require_once 'vendor/autoload.php';

// --- KONFIGURASI WAJIB (SAMA DENGAN DI ATAS) ---
$google_client_id = 'MASUKKAN_CLIENT_ID_ANDA_DARI_GOOGLE_CONSOLE.apps.googleusercontent.com';
$google_client_secret = 'MASUKKAN_CLIENT_SECRET_ANDA_DI_SINI';
$google_redirect_uri = 'http://yourdomain.com/google-callback.php';

try {
    $client = new Google_Client();
    $client->setClientId($google_client_id);
    $client->setClientSecret($google_client_secret);
    $client->setRedirectUri($google_redirect_uri);

    // 1. Dapatkan token dari Google
    if (!isset($_GET['code'])) {
        throw new Exception('Gagal mendapatkan kode otorisasi dari Google.');
    }
    $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);
    if (isset($token['error'])) {
        throw new Exception('Gagal mengambil access token: ' . $token['error']);
    }
    $client->setAccessToken($token['access_token']);

    // 2. Dapatkan info profil pengguna
    $google_oauth = new Google_Service_Oauth2($client);
    $google_account_info = $google_oauth->userinfo->get();
    
    $email = $google_account_info->email;
    $nama_lengkap = $google_account_info->name;
    // $google_id = $google_account_info->id; // Bisa disimpan jika perlu

    // 3. LOGIKA KONEKSI AKUN (JAWABAN PERTANYAAN ANDA)
    
    // Cek apakah email sudah ada
    $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        // 4a. JIKA SUDAH ADA: Langsung loginkan
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username']; // Atau $user['email']
        $_SESSION['email'] = $user['email'];
        
        header("Location: user/dashboard.php");
        exit();

    } else {
        // 4b. JIKA BELUM ADA: Buat akun baru
        
        // Buat username unik (misal: dari bagian email sebelum @)
        $username = explode('@', $email)[0] . '_' . rand(100, 999);
        
        // Buat password acak (karena user ini tidak akan login pakai password)
        // atau set password_hash ke 'social_login'
        $random_password = password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT);

        $stmt = $db->prepare("INSERT INTO users (username, email, password_hash, nama_lengkap) VALUES (?, ?, ?, ?)");
        // ASUMSI: Tabel 'users' Anda punya kolom 'nama_lengkap'. Sesuaikan jika beda.
        $stmt->execute([$username, $email, $random_password, $nama_lengkap]);
        $new_user_id = $db->lastInsertId();

        // Loginkan user baru
        $_SESSION['user_id'] = $new_user_id;
        $_SESSION['username'] = $username;
        $_SESSION['email'] = $email;

        header("Location: user/dashboard.php");
        exit();
    }

} catch (Exception $e) {
    echo 'Terjadi kesalahan: ' . $e->getMessage();
    echo '<br><a href="login.php">Kembali ke Login</a>';
}
?>