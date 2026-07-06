<?php
// ADMIN CONFIGURATION - INTEGRATED VERSION

// Start session dengan pengecekan
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Warna tema
define('WARNA_PRIMARY', '#4e73df');
define('WARNA_SUCCESS', '#1cc88a');
define('WARNA_WARNING', '#f6c23e');
define('WARNA_DANGER', '#e74a3b');
define('WARNA_INFO', '#36b9cc');

// Fungsi cek login admin
function cekLoginAdmin() {
    if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
        $_SESSION['pesan_error'] = "Silakan login sebagai admin terlebih dahulu!";
        header("Location: login.php");
        exit();
    }
}

// Format Rupiah
function formatRupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

// Status badge
function badgeStatus($status) {
    $warna = [
        'pending' => 'warning',
        'diproses' => 'info',
        'dikirim' => 'primary', 
        'selesai' => 'success',
        'dibatalkan' => 'danger'
    ];
    
    $warna_status = $warna[$status] ?? 'secondary';
    $teks_status = ucfirst($status);
    
    return "<span class='badge bg-{$warna_status}'>{$teks_status}</span>";
}

// Tampilkan pesan flash
function tampilkanPesan() {
    if(isset($_SESSION['pesan_sukses'])) {
        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>' . $_SESSION['pesan_sukses'] . '
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
              </div>';
        unset($_SESSION['pesan_sukses']);
    }
    
    if(isset($_SESSION['pesan_error'])) {
        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>' . $_SESSION['pesan_error'] . '
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
              </div>';
        unset($_SESSION['pesan_error']);
    }
}

// Redirect dengan pesan
function redirectPesan($url, $tipe, $pesan) {
    if($tipe == 'sukses') {
        $_SESSION['pesan_sukses'] = $pesan;
    } else {
        $_SESSION['pesan_error'] = $pesan;
    }
    header("Location: $url");
    exit();
}
?>