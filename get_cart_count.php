<?php
// Panggil session_start() hanya jika belum dimulai
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$count = isset($_SESSION['keranjang']) ? count($_SESSION['keranjang']) : 0;
echo json_encode(['count' => $count]);
?>