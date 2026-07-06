<?php
session_start();

// Cek login dan role admin
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// Untuk versi sederhana, redirect ke laporan yang bisa di-print
header("Location: laporan.php?print=1&start_date=" . ($_GET['start_date'] ?? '') . "&end_date=" . ($_GET['end_date'] ?? ''));
exit();
?>