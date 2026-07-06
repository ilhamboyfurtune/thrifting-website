<?php
// KONFIGURASI ADMIN

// Start session jika belum dimulai
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Fungsi untuk cek login admin
function cekLoginAdmin() {
    if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
        header("Location: login.php");
        exit();
    }
}

// Fungsi format rupiah
function formatRupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

// Fungsi untuk status badge
function statusBadge($status) {
    switch($status) {
        case 'pending': return '<span class="badge bg-warning">Pending</span>';
        case 'diproses': return '<span class="badge bg-info">Diproses</span>';
        case 'dikirim': return '<span class="badge bg-primary">Dikirim</span>';
        case 'selesai': return '<span class="badge bg-success">Selesai</span>';
        case 'dibatalkan': return '<span class="badge bg-danger">Dibatalkan</span>';
        default: return '<span class="badge bg-secondary">Unknown</span>';
    }
}

// Fungsi untuk log activity
function logActivity($action) {
    // Simpan log ke database jika diperlukan
    // $query = "INSERT INTO admin_logs (admin_id, action, timestamp) VALUES (...)"
}
?>