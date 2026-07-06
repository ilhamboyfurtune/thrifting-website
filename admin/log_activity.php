<?php
// FILE: admin/log_activity.php
// Log aktivitas admin untuk keamanan

function logAdminActivity($action, $details = null) {
    global $koneksi;
    
    if (!isset($koneksi) || !$koneksi) {
        return false;
    }
    
    $admin_id = $_SESSION['user_id'] ?? 0;
    $ip_address = $_SERVER['REMOTE_ADDR'] ?? '';
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
    $details_json = $details ? json_encode($details) : null;
    
    $query = "INSERT INTO admin_logs (admin_id, action, details, ip_address, user_agent, created_at) 
              VALUES (?, ?, ?, ?, ?, NOW())";
    $stmt = mysqli_prepare($koneksi, $query);
    if (!$stmt) return false;
    
    mysqli_stmt_bind_param($stmt, "issss", $admin_id, $action, $details_json, $ip_address, $user_agent);
    $result = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    
    return $result;
}

// Fungsi untuk mengambil log aktivitas
function getAdminLogs($limit = 50, $offset = 0) {
    global $koneksi;
    
    $query = "SELECT l.*, u.username, u.nama_lengkap 
              FROM admin_logs l
              JOIN users u ON l.admin_id = u.id
              ORDER BY l.created_at DESC
              LIMIT ? OFFSET ?";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "ii", $limit, $offset);
    mysqli_stmt_execute($stmt);
    return mysqli_stmt_get_result($stmt);
}

// Fungsi untuk membersihkan log lama
function cleanOldLogs($days = 30) {
    global $koneksi;
    
    $query = "DELETE FROM admin_logs WHERE created_at < DATE_SUB(NOW(), INTERVAL ? DAY)";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "i", $days);
    return mysqli_stmt_execute($stmt);
}
?>