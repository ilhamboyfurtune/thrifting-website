<?php
include 'koneksi.php';

echo "<h2>Fix Admin Login</h2>";

// Cek apakah tabel users ada
$check_table = mysqli_query($koneksi, "SHOW TABLES LIKE 'users'");
if(mysqli_num_rows($check_table) == 0) {
    echo "<span style='color:red'>❌ Tabel users tidak ditemukan! Jalankan thrifting_db.sql terlebih dahulu.</span><br>";
    exit();
}

// Hapus semua admin yang ada
mysqli_query($koneksi, "DELETE FROM users WHERE role = 'admin'");
echo "✓ Admin lama dihapus<br>";

// Buat admin baru dengan password yang benar
$username = 'ilhamboyfurtune';
$password_plain = 'DIHAPUS';
$password_hash = md5($password_plain); // MD5('DIHAPUS') = ce1d8c0dd3a51320b158a19a9f3bf86c
$email = 'Ilhamboyfurtune@gmail.com';
$nama = 'Ilham Boy Furtune';

$query = "INSERT INTO users (username, password, email, nama_lengkap, role) 
          VALUES ('$username', '$password_hash', '$email', '$nama', 'admin')";

if(mysqli_query($koneksi, $query)) {
    echo "<span style='color:green'>✓ Admin berhasil dibuat!</span><br><br>";
    echo "<strong>Data Login:</strong><br>";
    echo "Username: <code style='background:#f0f0f0;padding:2px 8px;border-radius:5px'>ilhamboyfurtune</code><br>";
    echo "Password: <code style='background:#f0f0f0;padding:2px 8px;border-radius:5px'>DIHAPUS</code><br>";
    echo "Role: <strong>admin</strong><br><br>";
    
    // Verifikasi
    $verify = mysqli_query($koneksi, "SELECT * FROM users WHERE username = '$username'");
    $data = mysqli_fetch_assoc($verify);
    
    if(md5($password_plain) == $data['password']) {
        echo "<span style='color:green'>✓ Verifikasi password BERHASIL!</span><br>";
    } else {
        echo "<span style='color:red'>✗ Verifikasi password GAGAL!</span><br>";
    }
    
    echo "<hr>";
    echo "<a href='login.php' style='display:inline-block;background:#4CAF50;color:white;padding:10px 20px;text-decoration:none;border-radius:5px;margin-top:20px;'>← Kembali ke Login</a>";
    echo "&nbsp;&nbsp;";
    echo "<a href='admin/dashboard.php' style='display:inline-block;background:#2196F3;color:white;padding:10px 20px;text-decoration:none;border-radius:5px;margin-top:20px;'>→ Langsung ke Dashboard Admin</a>";
} else {
    echo "<span style='color:red'>❌ Error: " . mysqli_error($koneksi) . "</span>";
}
?>