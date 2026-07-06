<?php
// FILE: confirm_payment.php
session_start();
include 'koneksi.php';
include 'payment_methods.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['user_id'])) {
    $order_id = intval($_POST['order_id']);
    $payment_method = clean_input($_POST['payment_method']);
    $user_id = $_SESSION['user_id'];
    
    // Cek apakah order milik user
    $check_query = "SELECT p.* FROM pesanan p WHERE p.id = $order_id AND p.user_id = $user_id";
    $check_result = mysqli_query($koneksi, $check_query);
    
    if (mysqli_num_rows($check_result) == 0) {
        echo json_encode([
            'success' => false,
            'message' => 'Pesanan tidak ditemukan atau tidak ada akses'
        ]);
        exit();
    }
    
    $order = mysqli_fetch_assoc($check_result);
    
    // Cek jika sudah dikonfirmasi
    if ($order['payment_status'] === 'pending_verification' || $order['payment_status'] === 'verified') {
        echo json_encode([
            'success' => false,
            'message' => 'Pembayaran sudah dikonfirmasi sebelumnya'
        ]);
        exit();
    }
    
    // Mulai transaksi
    mysqli_begin_transaction($koneksi);
    
    try {
        // Generate payment confirmation data
        $payment_code = PaymentMethods::generatePaymentCode($order_id, $payment_method);
        $payment_date = date('Y-m-d H:i:s');
        
        // Update status pesanan
        $update_query = "UPDATE pesanan SET 
                        status = 'diproses',
                        payment_method = '$payment_method',
                        payment_status = 'pending_verification',
                        payment_date = '$payment_date',
                        payment_code = '$payment_code',
                        updated_at = NOW()
                        WHERE id = $order_id";
        
        if (!mysqli_query($koneksi, $update_query)) {
            throw new Exception("Gagal mengupdate status pesanan: " . mysqli_error($koneksi));
        }
        
        // Simpan konfirmasi pembayaran
        $method_info = PaymentMethods::getMethod($payment_method);
        $payment_note = "Konfirmasi via website - " . $method_info['name'];
        
        $confirmation_query = "INSERT INTO payment_confirmation 
                              (order_id, payment_method, payment_code, payment_note, status, created_at) 
                              VALUES ($order_id, '$payment_method', '$payment_code', '$payment_note', 'pending', NOW())";
        
        if (!mysqli_query($koneksi, $confirmation_query)) {
            throw new Exception("Gagal menyimpan konfirmasi pembayaran: " . mysqli_error($koneksi));
        }
        
        $confirmation_id = mysqli_insert_id($koneksi);
        
        // Log aktivitas
        $log_query = "INSERT INTO payment_logs 
                     (order_id, user_id, action, details, created_at) 
                     VALUES ($order_id, $user_id, 'payment_confirmed', 
                     'Metode: $payment_method, Code: $payment_code', NOW())";
        mysqli_query($koneksi, $log_query);
        
        // Commit transaksi
        mysqli_commit($koneksi);
        
        // Kirim notifikasi ke admin (simulasi)
        $admin_message = "Pembayaran baru #$order_id\n";
        $admin_message .= "Metode: $payment_method\n";
        $admin_message .= "Jumlah: Rp " . number_format($order['total'], 0, ',', '.') . "\n";
        $admin_message .= "Kode: $payment_code";
        
        // Simpan notifikasi ke database
        $notification_query = "INSERT INTO admin_notifications 
                              (title, message, type, related_id, is_read, created_at) 
                              VALUES ('Konfirmasi Pembayaran Baru', 
                              '$admin_message', 'payment', $order_id, 0, NOW())";
        mysqli_query($koneksi, $notification_query);
        
        // Response sukses
        echo json_encode([
            'success' => true,
            'message' => 'Pembayaran berhasil dikonfirmasi. Tim kami akan memverifikasi dalam 1x24 jam.',
            'order_id' => $order_id,
            'payment_code' => $payment_code,
            'confirmation_id' => $confirmation_id
        ]);
        
    } catch (Exception $e) {
        // Rollback transaksi jika error
        mysqli_rollback($koneksi);
        
        echo json_encode([
            'success' => false,
            'message' => 'Terjadi kesalahan: ' . $e->getMessage()
        ]);
    }
    
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method or not authenticated'
    ]);
}
?>