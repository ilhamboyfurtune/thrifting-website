<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include 'koneksi.php';
include 'payment_methods.php';

$aksi = isset($_GET['aksi']) ? clean_input($_GET['aksi']) : '';

switch($aksi) {
    case 'tambah_keranjang':
        $id = intval($_GET['id']);
        $query = "SELECT * FROM produk WHERE id = $id";
        $result = mysqli_query($koneksi, $query);
        
        if(mysqli_num_rows($result) > 0) {
            $produk = mysqli_fetch_assoc($result);
            
            if($produk['stok'] <= 0) {
                $_SESSION['error'] = "Stok produk habis!";
                header("Location: detail_produk.php?id=$id");
                exit();
            }
            
            if(!isset($_SESSION['keranjang'])) {
                $_SESSION['keranjang'] = [];
            }
            
            if(isset($_SESSION['keranjang'][$id])) {
                if($_SESSION['keranjang'][$id]['jumlah'] >= $produk['stok']) {
                    $_SESSION['error'] = "Stok tidak mencukupi!";
                    header("Location: detail_produk.php?id=$id");
                    exit();
                }
                $_SESSION['keranjang'][$id]['jumlah']++;
            } else {
                $_SESSION['keranjang'][$id] = [
                    'id' => $produk['id'],
                    'nama' => $produk['nama'],
                    'harga' => $produk['harga'],
                    'jumlah' => 1,
                    'gambar' => $produk['gambar'],
                    'ukuran' => $produk['ukuran'],
                    'kategori' => $produk['kategori']
                ];
            }
            
            $_SESSION['success'] = "Produk berhasil ditambahkan ke keranjang!";
            header("Location: " . (isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'keranjang.php'));
        } else {
            $_SESSION['error'] = "Produk tidak ditemukan!";
            header("Location: produk.php");
        }
        break;
    
    // ========== AJAX TAMBAH KERANJANG (TIDAK REFRESH) ==========
    case 'tambah_keranjang_ajax':
        // Untuk AJAX request - tidak redirect
        header('Content-Type: application/json');
        
        if(!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Silakan login terlebih dahulu']);
            exit();
        }
        
        $id = intval($_GET['id']);
        $qty = isset($_GET['qty']) ? intval($_GET['qty']) : 1;
        
        // Gunakan prepared statement untuk keamanan
        $stmt = mysqli_prepare($koneksi, "SELECT * FROM produk WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        if(mysqli_num_rows($result) > 0) {
            $produk = mysqli_fetch_assoc($result);
            
            if($produk['stok'] <= 0) {
                echo json_encode(['success' => false, 'message' => 'Stok produk habis!']);
                exit();
            }
            
            if($qty > $produk['stok']) {
                echo json_encode(['success' => false, 'message' => 'Jumlah melebihi stok yang tersedia!']);
                exit();
            }
            
            if(!isset($_SESSION['keranjang'])) {
                $_SESSION['keranjang'] = [];
            }
            
            if(isset($_SESSION['keranjang'][$id])) {
                $newQty = $_SESSION['keranjang'][$id]['jumlah'] + $qty;
                if($newQty > $produk['stok']) {
                    echo json_encode(['success' => false, 'message' => 'Total di keranjang melebihi stok!']);
                    exit();
                }
                $_SESSION['keranjang'][$id]['jumlah'] = $newQty;
            } else {
                $_SESSION['keranjang'][$id] = [
                    'id' => $produk['id'],
                    'nama' => $produk['nama'],
                    'harga' => $produk['harga'],
                    'jumlah' => $qty,
                    'gambar' => $produk['gambar'],
                    'ukuran' => $produk['ukuran'],
                    'kategori' => $produk['kategori']
                ];
            }
            
            echo json_encode(['success' => true, 'message' => 'Produk berhasil ditambahkan ke keranjang!']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Produk tidak ditemukan!']);
        }
        exit();
        break;
    
    case 'hapus_keranjang':
        $id = intval($_GET['id']);
        if(isset($_SESSION['keranjang'][$id])) {
            unset($_SESSION['keranjang'][$id]);
            $_SESSION['success'] = "Produk berhasil dihapus!";
        }
        header("Location: keranjang.php");
        break;
        
    case 'kosongkan_keranjang':
        unset($_SESSION['keranjang']);
        $_SESSION['success'] = "Keranjang dikosongkan!";
        header("Location: keranjang.php");
        break;
        
    case 'tambah_jumlah':
        $id = intval($_GET['id']);
        if(isset($_SESSION['keranjang'][$id])) {
            $query = "SELECT stok FROM produk WHERE id = $id";
            $result = mysqli_query($koneksi, $query);
            $produk = mysqli_fetch_assoc($result);
            if($_SESSION['keranjang'][$id]['jumlah'] < $produk['stok']) {
                $_SESSION['keranjang'][$id]['jumlah']++;
            } else {
                $_SESSION['error'] = "Stok tidak mencukupi!";
            }
        }
        header("Location: keranjang.php");
        break;
        
    case 'kurang_jumlah':
        $id = intval($_GET['id']);
        if(isset($_SESSION['keranjang'][$id])) {
            if($_SESSION['keranjang'][$id]['jumlah'] > 1) {
                $_SESSION['keranjang'][$id]['jumlah']--;
            } else {
                unset($_SESSION['keranjang'][$id]);
            }
        }
        header("Location: keranjang.php");
        break;
        
    case 'login':
        $username = clean_input($_POST['username']);
        $password = clean_input($_POST['password']);
        
        if(empty($username) || empty($password)) {
            $_SESSION['error'] = "Username dan password harus diisi!";
            header("Location: login.php");
            exit();
        }
        
        // Gunakan prepared statement untuk keamanan
        $hashed_password = md5($password);
        $stmt = mysqli_prepare($koneksi, "SELECT * FROM users WHERE (username = ? OR email = ?) AND password = ?");
        mysqli_stmt_bind_param($stmt, "sss", $username, $username, $hashed_password);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        if(mysqli_num_rows($result) == 1) {
            $user = mysqli_fetch_assoc($result);
            
            // Regenerate session ID untuk keamanan (cegah session fixation)
            session_regenerate_id(true);
            
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['email'] = $user['email'];
            
            if($user['role'] == 'admin') {
                header("Location: admin/dashboard.php");
            } else {
                $redirect_url = isset($_SESSION['redirect_url']) ? $_SESSION['redirect_url'] : 'index.php';
                unset($_SESSION['redirect_url']);
                header("Location: $redirect_url");
            }
            exit();
        } else {
            $_SESSION['error'] = "Username/email atau password salah!";
            header("Location: login.php");
            exit();
        }
        break;
        
    case 'register':
        $username = clean_input($_POST['username']);
        $password = clean_input($_POST['password']);
        $confirm_password = clean_input($_POST['confirm_password']);
        $email = clean_input($_POST['email']);
        $nama_lengkap = clean_input($_POST['nama_lengkap']);
        $telepon = clean_input($_POST['telepon']);
        $alamat = clean_input($_POST['alamat']);
        
        if(empty($username) || empty($password) || empty($email) || empty($nama_lengkap)) {
            $_SESSION['error'] = "Semua field wajib diisi!";
            header("Location: register.php");
            exit();
        }
        
        if($password != $confirm_password) {
            $_SESSION['error'] = "Password tidak cocok!";
            header("Location: register.php");
            exit();
        }
        
        if(strlen($password) < 6) {
            $_SESSION['error'] = "Password minimal 6 karakter!";
            header("Location: register.php");
            exit();
        }
        
        if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['error'] = "Format email tidak valid!";
            header("Location: register.php");
            exit();
        }
        
        // Cek username atau email sudah ada
        $stmt = mysqli_prepare($koneksi, "SELECT * FROM users WHERE username = ? OR email = ?");
        mysqli_stmt_bind_param($stmt, "ss", $username, $email);
        mysqli_stmt_execute($stmt);
        $check_result = mysqli_stmt_get_result($stmt);
        
        if(mysqli_num_rows($check_result) > 0) {
            $_SESSION['error'] = "Username atau email sudah terdaftar!";
            header("Location: register.php");
            exit();
        }
        
        // Gunakan password_hash untuk keamanan yang lebih baik
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt = mysqli_prepare($koneksi, "INSERT INTO users (username, password, email, nama_lengkap, telepon, alamat, role) VALUES (?, ?, ?, ?, ?, ?, 'customer')");
        mysqli_stmt_bind_param($stmt, "ssssss", $username, $hashed_password, $email, $nama_lengkap, $telepon, $alamat);
        
        if(mysqli_stmt_execute($stmt)) {
            $user_id = mysqli_insert_id($koneksi);
            
            $_SESSION['user_id'] = $user_id;
            $_SESSION['username'] = $username;
            $_SESSION['nama_lengkap'] = $nama_lengkap;
            $_SESSION['role'] = 'customer';
            $_SESSION['email'] = $email;
            
            $_SESSION['success'] = "Registrasi berhasil! Selamat datang, $nama_lengkap!";
            header("Location: index.php?registered=true");
            exit();
        } else {
            $_SESSION['error'] = "Registrasi gagal: " . mysqli_error($koneksi);
            header("Location: register.php");
            exit();
        }
        break;
        
    case 'update_profile':
        if(!isset($_SESSION['user_id'])) {
            header("Location: login.php");
            exit();
        }
        
        $user_id = $_SESSION['user_id'];
        $nama_lengkap = clean_input($_POST['nama_lengkap']);
        $email = clean_input($_POST['email']);
        $telepon = clean_input($_POST['telepon']);
        $alamat = clean_input($_POST['alamat']);
        
        // Cek email sudah dipakai user lain
        $stmt = mysqli_prepare($koneksi, "SELECT id FROM users WHERE email = ? AND id != ?");
        mysqli_stmt_bind_param($stmt, "si", $email, $user_id);
        mysqli_stmt_execute($stmt);
        $check_result = mysqli_stmt_get_result($stmt);
        
        if(mysqli_num_rows($check_result) > 0) {
            $_SESSION['error'] = "Email sudah digunakan oleh user lain!";
            header("Location: profile.php");
            exit();
        }
        
        $stmt = mysqli_prepare($koneksi, "UPDATE users SET nama_lengkap = ?, email = ?, telepon = ?, alamat = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "ssssi", $nama_lengkap, $email, $telepon, $alamat, $user_id);
        
        if(mysqli_stmt_execute($stmt)) {
            $_SESSION['nama_lengkap'] = $nama_lengkap;
            $_SESSION['email'] = $email;
            $_SESSION['success'] = "Profile berhasil diperbarui!";
        } else {
            $_SESSION['error'] = "Gagal memperbarui profile!";
        }
        header("Location: profile.php");
        break;
        
    case 'update_password':
        if(!isset($_SESSION['user_id'])) {
            header("Location: login.php");
            exit();
        }
        
        $user_id = $_SESSION['user_id'];
        $current_password = clean_input($_POST['current_password']);
        $new_password = clean_input($_POST['new_password']);
        $confirm_password = clean_input($_POST['confirm_password']);
        
        // Ambil password dari database
        $stmt = mysqli_prepare($koneksi, "SELECT password FROM users WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $user_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);
        
        // Cek password saat ini (support old MD5 dan new password_hash)
        $password_valid = false;
        if(password_verify($current_password, $user['password'])) {
            $password_valid = true;
        } elseif(md5($current_password) == $user['password']) {
            $password_valid = true;
            // Upgrade ke password_hash jika masih MD5
            $new_hash = password_hash($current_password, PASSWORD_DEFAULT);
            $upgrade_stmt = mysqli_prepare($koneksi, "UPDATE users SET password = ? WHERE id = ?");
            mysqli_stmt_bind_param($upgrade_stmt, "si", $new_hash, $user_id);
            mysqli_stmt_execute($upgrade_stmt);
        }
        
        if(!$password_valid) {
            $_SESSION['error'] = "Password saat ini salah!";
        } elseif($new_password != $confirm_password) {
            $_SESSION['error'] = "Password baru tidak cocok!";
        } elseif(strlen($new_password) < 6) {
            $_SESSION['error'] = "Password baru minimal 6 karakter!";
        } else {
            $new_password_hash = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($koneksi, "UPDATE users SET password = ? WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "si", $new_password_hash, $user_id);
            
            if(mysqli_stmt_execute($stmt)) {
                $_SESSION['success'] = "Password berhasil diubah!";
            } else {
                $_SESSION['error'] = "Gagal mengubah password!";
            }
        }
        header("Location: profile.php");
        break;
        
    case 'checkout':
        if(!isset($_SESSION['user_id']) || !isset($_SESSION['keranjang']) || empty($_SESSION['keranjang'])) {
            header("Location: login.php");
            exit();
        }
        
        $user_id = $_SESSION['user_id'];
        $nama_penerima = clean_input($_POST['nama_penerima']);
        $telepon = clean_input($_POST['telepon']);
        $alamat = clean_input($_POST['alamat']);
        $catatan = clean_input($_POST['catatan']);
        $metode_pembayaran = clean_input($_POST['metode_pembayaran']);
        
        if(empty($nama_penerima) || empty($telepon) || empty($alamat) || empty($metode_pembayaran)) {
            $_SESSION['error'] = "Semua field wajib diisi!";
            header("Location: checkout.php");
            exit();
        }
        
        $method_info = PaymentMethods::getMethod($metode_pembayaran);
        if(!$method_info) {
            $_SESSION['error'] = "Metode pembayaran tidak valid!";
            header("Location: checkout.php");
            exit();
        }
        
        $total = 0;
        foreach($_SESSION['keranjang'] as $item) {
            $total += $item['harga'] * $item['jumlah'];
        }
        
        if($total > 200000) {
            $total -= 20000;
        }
        
        $validation = PaymentMethods::validateAmount($metode_pembayaran, $total);
        if(!$validation['valid']) {
            $_SESSION['error'] = $validation['message'];
            header("Location: checkout.php");
            exit();
        }
        
        mysqli_begin_transaction($koneksi);
        
        try {
            $payment_code = PaymentMethods::generatePaymentCode(0, $metode_pembayaran);
            
            // Gunakan prepared statement untuk INSERT pesanan
            $stmt = mysqli_prepare($koneksi, "INSERT INTO pesanan (user_id, nama_penerima, telepon, alamat, total, catatan, status, payment_method, payment_code) VALUES (?, ?, ?, ?, ?, ?, 'pending', ?, ?)");
            mysqli_stmt_bind_param($stmt, "isssdsss", $user_id, $nama_penerima, $telepon, $alamat, $total, $catatan, $metode_pembayaran, $payment_code);
            mysqli_stmt_execute($stmt);
            $pesanan_id = mysqli_insert_id($koneksi);
            
            $payment_code = PaymentMethods::generatePaymentCode($pesanan_id, $metode_pembayaran);
            $update_stmt = mysqli_prepare($koneksi, "UPDATE pesanan SET payment_code = ? WHERE id = ?");
            mysqli_stmt_bind_param($update_stmt, "si", $payment_code, $pesanan_id);
            mysqli_stmt_execute($update_stmt);
            
            foreach($_SESSION['keranjang'] as $id => $item) {
                $produk_id = $id;
                $jumlah = $item['jumlah'];
                $harga_satuan = $item['harga'];
                $subtotal = $harga_satuan * $jumlah;
                
                $detail_stmt = mysqli_prepare($koneksi, "INSERT INTO detail_pesanan (pesanan_id, produk_id, jumlah, harga_satuan, subtotal) VALUES (?, ?, ?, ?, ?)");
                mysqli_stmt_bind_param($detail_stmt, "iiiid", $pesanan_id, $produk_id, $jumlah, $harga_satuan, $subtotal);
                mysqli_stmt_execute($detail_stmt);
                
                $stok_stmt = mysqli_prepare($koneksi, "UPDATE produk SET stok = stok - ? WHERE id = ?");
                mysqli_stmt_bind_param($stok_stmt, "ii", $jumlah, $produk_id);
                mysqli_stmt_execute($stok_stmt);
            }
            
            mysqli_commit($koneksi);
            unset($_SESSION['keranjang']);
            $_SESSION['pesanan_id'] = $pesanan_id;
            $_SESSION['payment_method'] = $metode_pembayaran;
            
            header("Location: payment.php?order_id=$pesanan_id&method=$metode_pembayaran");
            exit();
            
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            $_SESSION['error'] = $e->getMessage();
            header("Location: checkout.php");
            exit();
        }
        break;
        
    case 'logout':
        session_destroy();
        header("Location: index.php");
        exit();
        break;
        
    default:
        header("Location: index.php");
        exit();
}
?>