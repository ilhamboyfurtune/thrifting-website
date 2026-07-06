<?php
// FILE: admin/cek_session.php
// Proteksi session terpusat untuk semua halaman admin

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Cek login dan role admin
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// Regenerasi session ID untuk keamanan (setiap 30 menit)
if (!isset($_SESSION['last_regeneration'])) {
    session_regenerate_id(true);
    $_SESSION['last_regeneration'] = time();
} elseif (time() - $_SESSION['last_regeneration'] > 1800) {
    session_regenerate_id(true);
    $_SESSION['last_regeneration'] = time();
}

// Set timeout session (1 jam tidak aktif)
$timeout = 3600; // 1 jam
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $timeout)) {
    session_unset();
    session_destroy();
    header("Location: ../login.php?timeout=1");
    exit();
}
$_SESSION['last_activity'] = time();
?>