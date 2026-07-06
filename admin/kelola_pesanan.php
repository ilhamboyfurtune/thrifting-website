<?php
session_start();

include dirname(__DIR__) . '/koneksi.php';

// Cek login dan role admin
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// Update status pesanan
if(isset($_POST['update_status'])) {
    $pesanan_id = intval($_POST['pesanan_id']);
    $status = clean_input($_POST['status']);
    
    mysqli_query($koneksi, "UPDATE pesanan SET status = '$status', updated_at = NOW() WHERE id = $pesanan_id");
    $_SESSION['success'] = "Order status updated successfully!";
    header("Location: kelola_pesanan.php");
    exit();
}

// Hapus pesanan
if(isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    mysqli_begin_transaction($koneksi);
    
    try {
        $detail_query = "SELECT produk_id, jumlah FROM detail_pesanan WHERE pesanan_id = $id";
        $detail_result = mysqli_query($koneksi, $detail_query);
        
        while($detail = mysqli_fetch_assoc($detail_result)) {
            $update_stok = "UPDATE produk SET stok = stok + {$detail['jumlah']} WHERE id = {$detail['produk_id']}";
            mysqli_query($koneksi, $update_stok);
        }
        
        mysqli_query($koneksi, "DELETE FROM detail_pesanan WHERE pesanan_id = $id");
        mysqli_query($koneksi, "DELETE FROM pesanan WHERE id = $id");
        
        mysqli_commit($koneksi);
        $_SESSION['success'] = "Order deleted successfully!";
    } catch (Exception $e) {
        mysqli_rollback($koneksi);
        $_SESSION['error'] = "Failed to delete order!";
    }
    
    header("Location: kelola_pesanan.php");
    exit();
}

// Ambil filter
$search = isset($_GET['search']) ? clean_input($_GET['search']) : '';
$status_filter = isset($_GET['status']) ? clean_input($_GET['status']) : 'all';
$start_date = isset($_GET['start_date']) ? clean_input($_GET['start_date']) : '';
$end_date = isset($_GET['end_date']) ? clean_input($_GET['end_date']) : '';

// Build query
$query = "SELECT p.*, u.nama_lengkap, u.email, u.telepon 
          FROM pesanan p 
          JOIN users u ON p.user_id = u.id 
          WHERE 1=1";

if(!empty($search)) {
    $query .= " AND (p.id LIKE '%$search%' OR u.nama_lengkap LIKE '%$search%' OR u.email LIKE '%$search%')";
}
if($status_filter != 'all') {
    $query .= " AND p.status = '$status_filter'";
}
if(!empty($start_date)) {
    $query .= " AND DATE(p.created_at) >= '$start_date'";
}
if(!empty($end_date)) {
    $query .= " AND DATE(p.created_at) <= '$end_date'";
}

$query .= " ORDER BY p.created_at DESC";
$result = mysqli_query($koneksi, $query);

// Hitung statistik
$stats = [
    'total' => mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pesanan"))['total'],
    'pending' => mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pesanan WHERE status = 'pending'"))['total'],
    'diproses' => mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pesanan WHERE status = 'diproses'"))['total'],
    'dikirim' => mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pesanan WHERE status = 'dikirim'"))['total'],
    'selesai' => mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pesanan WHERE status = 'selesai'"))['total'],
    'dibatalkan' => mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pesanan WHERE status = 'dibatalkan'"))['total'],
    'pendapatan' => mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COALESCE(SUM(total), 0) as total FROM pesanan WHERE status = 'selesai'"))['total']
];

function formatRupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Management | Ilham Boy Furtune Admin</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            position: relative;
        }
        
        /* Floating Background */
        .floating-bg {
            position: fixed;
            border-radius: 50%;
            background: linear-gradient(135deg, rgba(255,255,255,0.1), rgba(255,255,255,0.05));
            pointer-events: none;
            z-index: 0;
            animation: floatBg 20s ease-in-out infinite;
        }
        
        @keyframes floatBg {
            0%, 100% { transform: translate(0, 0) scale(1); }
            25% { transform: translate(20px, -20px) scale(1.05); }
            50% { transform: translate(-10px, 30px) scale(0.95); }
            75% { transform: translate(30px, 10px) scale(1.02); }
        }
        
        .bg-1 { width: 400px; height: 400px; top: -150px; right: -150px; animation-delay: 0s; }
        .bg-2 { width: 300px; height: 300px; bottom: -100px; left: -100px; animation-delay: 5s; }
        .bg-3 { width: 200px; height: 200px; bottom: 30%; right: 10%; animation-delay: 10s; }
        
        /* Sidebar */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 280px;
            height: 100vh;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(20px);
            border-right: 1px solid rgba(0, 0, 0, 0.05);
            padding: 30px 20px;
            z-index: 100;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 5px 0 30px rgba(0, 0, 0, 0.05);
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .logo-icon {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
            animation: float 3s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }
        
        .logo-text {
            font-weight: 800;
            font-size: 1.2rem;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .logo-sub {
            font-size: 0.65rem;
            color: #888;
            margin-top: -2px;
        }
        
        .nav-menu {
            list-style: none;
            margin-top: 20px;
        }
        
        .nav-item {
            margin-bottom: 8px;
        }
        
        .nav-link {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 16px;
            border-radius: 14px;
            color: #5a6a85;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .nav-link:hover {
            background: rgba(102, 126, 234, 0.05);
            color: #667eea;
            transform: translateX(5px);
        }
        
        .nav-link.active {
            background: rgba(102, 126, 234, 0.1);
            color: #667eea;
        }
        
        .nav-link i {
            width: 24px;
        }
        
        .sidebar-footer {
            position: absolute;
            bottom: 30px;
            left: 20px;
            right: 20px;
            padding-top: 20px;
            border-top: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 15px;
            padding: 8px;
            border-radius: 16px;
        }
        
        .user-avatar {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.2rem;
            color: white;
        }
        
        .user-name {
            font-weight: 700;
            color: #2d3a5e;
        }
        
        .user-role {
            font-size: 0.7rem;
            color: #888;
        }
        
        .logout-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px;
            border-radius: 12px;
            color: #ff6b6b;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            background: rgba(255, 107, 107, 0.1);
        }
        
        .logout-btn:hover {
            background: #ff6b6b;
            color: white;
        }
        
        /* Main Content */
        .main-content {
            margin-left: 280px;
            padding: 30px;
            min-height: 100vh;
        }
        
        /* Top Bar */
        .top-bar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 28px;
            padding: 20px 30px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            animation: slideDown 0.5s ease-out;
        }
        
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .page-title h1 {
            font-size: 1.6rem;
            font-weight: 800;
            background: linear-gradient(135deg, #2d3a5e, #667eea);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .page-title p {
            font-size: 0.85rem;
            color: #888;
            margin-top: 4px;
        }
        
        .right-header {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .btn-visit-website {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 10px 20px;
            background: linear-gradient(135deg, #00ff9d, #00c6ff);
            border: none;
            border-radius: 40px;
            color: #000;
            font-weight: 700;
            font-size: 0.85rem;
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
        }
        
        .btn-visit-website:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(0, 255, 157, 0.4);
            color: #000;
        }
        
        .datetime {
            text-align: right;
        }
        
        .date {
            font-weight: 700;
            color: #2d3a5e;
        }
        
        .time {
            font-size: 0.8rem;
            color: #888;
        }
        
        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 20px;
            text-align: center;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.03);
            border: 1px solid rgba(0, 0, 0, 0.03);
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }
        
        .stat-number {
            font-size: 1.8rem;
            font-weight: 800;
            color: #667eea;
            line-height: 1;
        }
        
        .stat-label {
            font-size: 0.7rem;
            color: #888;
            margin-top: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        /* Filter Card */
        .filter-card {
            background: white;
            border-radius: 24px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.03);
            border: 1px solid rgba(0, 0, 0, 0.03);
        }
        
        .form-control, .form-select {
            background: #f8f9ff;
            border: 1px solid rgba(0, 0, 0, 0.05);
            border-radius: 12px;
            padding: 10px 15px;
            color: #2d3a5e;
            transition: all 0.3s ease;
        }
        
        .form-control:focus, .form-select:focus {
            background: white;
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
            outline: none;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        .btn-outline {
            background: transparent;
            border: 1px solid rgba(0, 0, 0, 0.1);
            color: #888;
            padding: 10px;
            border-radius: 12px;
            transition: all 0.3s ease;
        }
        
        .btn-outline:hover {
            background: rgba(0, 0, 0, 0.05);
            border-color: #667eea;
            color: #667eea;
        }
        
        /* Orders Table */
        .orders-container {
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.03);
            border: 1px solid rgba(0, 0, 0, 0.03);
        }
        
        .table-header {
            padding: 20px 25px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .table-header h3 {
            font-size: 1rem;
            font-weight: 800;
            margin: 0;
            color: #2d3a5e;
        }
        
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .data-table th {
            padding: 15px 20px;
            text-align: left;
            font-weight: 700;
            color: #888;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            background: #fafafa;
        }
        
        .data-table td {
            padding: 15px 20px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            vertical-align: middle;
            font-size: 0.85rem;
        }
        
        .data-table tr:hover td {
            background: #f8f9ff;
        }
        
        .order-id {
            font-weight: 800;
            color: #667eea;
            font-family: monospace;
        }
        
        .amount-text {
            font-weight: 800;
            color: #667eea;
        }
        
        /* Status Badge */
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 700;
        }
        
        .status-pending { background: #fff3e0; color: #ff9800; }
        .status-diproses { background: #e3f2fd; color: #2196f3; }
        .status-dikirim { background: #e8eaf6; color: #3f51b5; }
        .status-selesai { background: #e8f5e9; color: #4caf50; }
        .status-dibatalkan { background: #ffebee; color: #f44336; }
        
        /* Status Select */
        .status-select {
            min-width: 140px;
            background: #f8f9ff;
            border: 1px solid rgba(0, 0, 0, 0.05);
            border-radius: 10px;
            padding: 6px 12px;
            font-size: 0.8rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .status-select:focus {
            outline: none;
            border-color: #667eea;
        }
        
        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 8px;
        }
        
        .btn-icon {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            text-decoration: none;
        }
        
        .btn-view {
            background: rgba(102, 126, 234, 0.1);
            color: #667eea;
        }
        
        .btn-view:hover {
            background: #667eea;
            color: white;
            transform: translateY(-2px);
        }
        
        .btn-delete {
            background: rgba(255, 107, 107, 0.1);
            color: #ff6b6b;
        }
        
        .btn-delete:hover {
            background: #ff6b6b;
            color: white;
            transform: translateY(-2px);
        }
        
        .table-footer {
            padding: 20px 25px;
            border-top: 1px solid rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .total-revenue {
            font-weight: 800;
            color: #667eea;
        }
        
        /* Alert */
        .alert-custom {
            border-radius: 16px;
            padding: 15px 20px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            animation: fadeInUp 0.3s ease-out;
        }
        
        .alert-success {
            background: #e8f5e9;
            color: #4caf50;
            border-left: 4px solid #4caf50;
        }
        
        .alert-danger {
            background: #ffebee;
            color: #f44336;
            border-left: 4px solid #f44336;
        }
        
        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }
        
        .empty-state i {
            font-size: 3rem;
            color: #ccc;
            margin-bottom: 15px;
        }
        
        /* Responsive */
        @media (max-width: 1200px) {
            .sidebar { width: 80px; padding: 20px 10px; }
            .sidebar .logo-text, .sidebar .logo-sub, .sidebar .nav-text, .sidebar .user-info { display: none; }
            .main-content { margin-left: 80px; }
            .stats-grid { grid-template-columns: repeat(3, 1fr); }
        }
        
        @media (max-width: 992px) {
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
        }
        
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.active { transform: translateX(0); width: 280px; }
            .main-content { margin-left: 0; }
            .top-bar { flex-direction: column; gap: 15px; text-align: center; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .table-header { flex-direction: column; gap: 15px; align-items: flex-start; }
            .table-footer { flex-direction: column; gap: 15px; align-items: flex-start; }
        }
        
        @media (max-width: 576px) {
            .stats-grid { grid-template-columns: 1fr; }
            .main-content { padding: 15px; }
        }
        
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .fade-in {
            animation: fadeInUp 0.5s ease-out;
        }
        
        .customer-name {
            font-weight: 700;
            color: #2d3a5e;
            margin-bottom: 2px;
        }
        
        .customer-email {
            font-size: 0.7rem;
            color: #888;
        }
    </style>
</head>
<body>

<!-- Floating Background -->
<div class="floating-bg bg-1"></div>
<div class="floating-bg bg-2"></div>
<div class="floating-bg bg-3"></div>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="logo">
        <div class="logo-icon"><i class="fas fa-archive"></i></div>
        <div>
            <div class="logo-text">Ilham Boy Furtune</div>
            <div class="logo-sub">Premium Dashboard</div>
        </div>
    </div>
    
    <ul class="nav-menu">
        <li class="nav-item"><a href="dashboard.php" class="nav-link"><i class="fas fa-chart-pie"></i><span>Dashboard</span></a></li>
        <li class="nav-item"><a href="kelola_produk.php" class="nav-link"><i class="fas fa-tshirt"></i><span>Products</span></a></li>
        <li class="nav-item"><a href="kelola_pesanan.php" class="nav-link active"><i class="fas fa-shopping-bag"></i><span>Orders</span></a></li>
        <li class="nav-item"><a href="kelola_user.php" class="nav-link"><i class="fas fa-users"></i><span>Customers</span></a></li>
        <li class="nav-item"><a href="laporan.php" class="nav-link"><i class="fas fa-chart-line"></i><span>Analytics</span></a></li>
        <li class="nav-item"><a href="pengaturan.php" class="nav-link"><i class="fas fa-cog"></i><span>Settings</span></a></li>
    </ul>
    
    <div class="sidebar-footer">
        <div class="user-info">
            <div class="user-avatar"><?php echo strtoupper(substr($_SESSION['nama_lengkap'], 0, 1)); ?></div>
            <div>
                <div class="user-name"><?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?></div>
                <div class="user-role">Administrator</div>
            </div>
        </div>
        <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a>
    </div>
</div>

<!-- Main Content -->
<div class="main-content">
    <!-- Top Bar -->
    <div class="top-bar">
        <div class="page-title">
            <h1>Order Management</h1>
            <p>Manage and track all customer orders</p>
        </div>
        <div class="right-header">
            <a href="../index.php" target="_blank" class="btn-visit-website">
                <i class="fas fa-store"></i>
                <span>Visit Store</span>
                <i class="fas fa-external-link-alt"></i>
            </a>
            <div class="datetime">
                <div class="date"><?php echo date('l, d F Y'); ?></div>
                <div class="time"><?php echo date('H:i'); ?> WIB</div>
            </div>
        </div>
    </div>
    
    <!-- Notifications -->
    <?php if(isset($_SESSION['success'])): ?>
    <div class="alert-custom alert-success">
        <i class="fas fa-check-circle fa-lg"></i>
        <div><?php echo $_SESSION['success']; ?></div>
    </div>
    <?php unset($_SESSION['success']); endif; ?>
    
    <?php if(isset($_SESSION['error'])): ?>
    <div class="alert-custom alert-danger">
        <i class="fas fa-exclamation-circle fa-lg"></i>
        <div><?php echo $_SESSION['error']; ?></div>
    </div>
    <?php unset($_SESSION['error']); endif; ?>
    
    <!-- Stats Grid -->
    <div class="stats-grid fade-in">
        <div class="stat-card">
            <div class="stat-number"><?php echo $stats['total']; ?></div>
            <div class="stat-label">Total Orders</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?php echo $stats['pending']; ?></div>
            <div class="stat-label">Pending</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?php echo $stats['diproses']; ?></div>
            <div class="stat-label">Processing</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?php echo $stats['dikirim']; ?></div>
            <div class="stat-label">Shipped</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?php echo $stats['selesai']; ?></div>
            <div class="stat-label">Completed</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?php echo $stats['dibatalkan']; ?></div>
            <div class="stat-label">Cancelled</div>
        </div>
    </div>
    
    <!-- Filter Card -->
    <div class="filter-card fade-in">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <input type="text" name="search" class="form-control" placeholder="Search ID/Name/Email..." value="<?php echo htmlspecialchars($search); ?>">
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="all" <?php echo $status_filter == 'all' ? 'selected' : ''; ?>>All Status</option>
                    <option value="pending" <?php echo $status_filter == 'pending' ? 'selected' : ''; ?>>Pending</option>
                    <option value="diproses" <?php echo $status_filter == 'diproses' ? 'selected' : ''; ?>>Processing</option>
                    <option value="dikirim" <?php echo $status_filter == 'dikirim' ? 'selected' : ''; ?>>Shipped</option>
                    <option value="selesai" <?php echo $status_filter == 'selesai' ? 'selected' : ''; ?>>Completed</option>
                    <option value="dibatalkan" <?php echo $status_filter == 'dibatalkan' ? 'selected' : ''; ?>>Cancelled</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" name="start_date" class="form-control" value="<?php echo htmlspecialchars($start_date); ?>">
            </div>
            <div class="col-md-2">
                <input type="date" name="end_date" class="form-control" value="<?php echo htmlspecialchars($end_date); ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100"><i class="fas fa-filter me-2"></i>Filter</button>
            </div>
            <div class="col-md-1">
                <a href="kelola_pesanan.php" class="btn btn-outline w-100"><i class="fas fa-redo-alt"></i></a>
            </div>
        </form>
    </div>
    
    <!-- Orders Table -->
    <div class="orders-container fade-in">
        <div class="table-header">
            <h3><i class="fas fa-list me-2" style="color: #667eea;"></i>Order List</h3>
            <div><small class="text-muted">Showing <?php echo mysqli_num_rows($result); ?> orders</small></div>
        </div>
        
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr><th>Order ID</th><th>Customer</th><th>Date</th><th>Total</th><th>Status</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($result) > 0): ?>
                        <?php while($pesanan = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><span class="order-id">#<?php echo str_pad($pesanan['id'], 6, '0', STR_PAD_LEFT); ?></span></td>
                            <td>
                                <div class="customer-name"><?php echo htmlspecialchars($pesanan['nama_lengkap']); ?></div>
                                <div class="customer-email"><?php echo htmlspecialchars($pesanan['email']); ?></div>
                             </div>
                            <td><?php echo date('d/m/Y H:i', strtotime($pesanan['created_at'])); ?> </div>
                            <td class="amount-text"><?php echo formatRupiah($pesanan['total']); ?> </div>
                            <td>
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="pesanan_id" value="<?php echo $pesanan['id']; ?>">
                                    <select name="status" class="status-select" onchange="this.form.submit()">
                                        <option value="pending" <?php echo $pesanan['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                        <option value="diproses" <?php echo $pesanan['status'] == 'diproses' ? 'selected' : ''; ?>>Processing</option>
                                        <option value="dikirim" <?php echo $pesanan['status'] == 'dikirim' ? 'selected' : ''; ?>>Shipped</option>
                                        <option value="selesai" <?php echo $pesanan['status'] == 'selesai' ? 'selected' : ''; ?>>Completed</option>
                                        <option value="dibatalkan" <?php echo $pesanan['status'] == 'dibatalkan' ? 'selected' : ''; ?>>Cancelled</option>
                                    </select>
                                    <input type="hidden" name="update_status" value="1">
                                </form>
                             </div>
                            <td>
                                <div class="action-buttons">
                                    <a href="detail_pesanan.php?id=<?php echo $pesanan['id']; ?>" class="btn-icon btn-view" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="?action=delete&id=<?php echo $pesanan['id']; ?>" class="btn-icon btn-delete" onclick="return confirmDelete('<?php echo $pesanan['id']; ?>')" title="Delete Order">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                </div>
                             </div>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <i class="fas fa-shopping-bag"></i>
                                    <h5>No orders found</h5>
                                    <p class="text-muted">Try adjusting your filters</p>
                                </div>
                             </div>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <div class="table-footer">
            <div><small class="text-muted">Displaying <?php echo mysqli_num_rows($result); ?> orders</small></div>
            <div><small class="text-muted me-2">Total Revenue:</small><span class="total-revenue"><?php echo formatRupiah($stats['pendapatan']); ?></span></div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ duration: 800, once: true });
    
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('active');
    }
    
    function confirmDelete(orderId) {
        return confirm(`Are you sure you want to delete order #${String(orderId).padStart(6, '0')}?\n\nThis action cannot be undone.`);
    }
    
    // Update status select styling
    document.querySelectorAll('.status-select').forEach(select => {
        const colors = {
            'pending': '#ff9800',
            'diproses': '#2196f3',
            'dikirim': '#3f51b5',
            'selesai': '#4caf50',
            'dibatalkan': '#f44336'
        };
        function updateStyle() {
            select.style.borderColor = colors[select.value] || '#ccc';
            select.style.color = colors[select.value] || '#2d3a5e';
            select.style.fontWeight = '600';
        }
        updateStyle();
        select.addEventListener('change', updateStyle);
    });
    
    // Live clock update
    function updateDateTime() {
        const now = new Date();
        const days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        const months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
        document.querySelector('.date').textContent = `${days[now.getDay()]}, ${now.getDate()} ${months[now.getMonth()]} ${now.getFullYear()}`;
        document.querySelector('.time').textContent = `${String(now.getHours()).padStart(2, '0')}:${String(now.getMinutes()).padStart(2, '0')} WIB`;
    }
    setInterval(updateDateTime, 1000);
</script>

</body>
</html>