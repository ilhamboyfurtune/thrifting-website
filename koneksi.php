<?php
// FILE: koneksi.php - FIXED VERSION

// Mulai session hanya jika belum dimulai
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$host = "localhost";
$username = "root";
$password = "";
$database = "thrifting_db";

// Membuat koneksi
$koneksi = mysqli_connect($host, $username, $password, $database);

// Cek koneksi
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Set charset
mysqli_set_charset($koneksi, "utf8");

// Fungsi untuk membersihkan input
function clean_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Fungsi untuk upload gambar
function upload_gambar($file, $target_dir = "uploads/produk/") {
    // Cek apakah folder uploads ada
    if (!file_exists('uploads')) {
        mkdir('uploads', 0777, true);
    }
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $target_file = $target_dir . basename($file["name"]);
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    $new_filename = uniqid() . '.' . $imageFileType;
    $target_file = $target_dir . $new_filename;
    
    // Cek apakah file adalah gambar
    $check = getimagesize($file["tmp_name"]);
    if($check === false) {
        return ["error" => "File bukan gambar."];
    }
    
    // Cek ukuran file (maks 2MB)
    if ($file["size"] > 2000000) {
        return ["error" => "Ukuran file terlalu besar. Maksimal 2MB."];
    }
    
    // Izinkan hanya format tertentu
    if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
        return ["error" => "Hanya file JPG, JPEG, PNG & GIF yang diperbolehkan."];
    }
    
    // Coba upload file
    if (move_uploaded_file($file["tmp_name"], $target_file)) {
        return ["success" => true, "filename" => $new_filename];
    } else {
        return ["error" => "Terjadi kesalahan saat mengupload gambar."];
    }
}

// Fungsi untuk mencegah multiple session_start
function safe_session_start() {
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
}

// Fungsi untuk cek login
function cek_login() {
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    if(!isset($_SESSION['user_id'])) {
        return false;
    }
    return true;
}

// Fungsi untuk cek admin
function cek_admin() {
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
        return false;
    }
    return true;
}

// Fungsi untuk logout
function logout() {
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    session_destroy();
    header("Location: login.php");
    exit();
}

// Auto include untuk semua halaman yang membutuhkan session
// (Opsional, bisa dihapus jika tidak perlu)
function auto_session() {
    // Cek jika request bukan untuk file tertentu yang tidak butuh session
    $excluded_files = ['get_cart_count.php', 'load_products.php', 'style.css', 'script.js'];
    $current_file = basename($_SERVER['PHP_SELF']);
    
    if (!in_array($current_file, $excluded_files)) {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }
}

// Panggil auto_session (opsional)
// auto_session();
?>