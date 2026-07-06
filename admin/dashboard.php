<?php
session_start();

include dirname(__DIR__) . '/koneksi.php';

// Cek login admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Ambil statistik
$total_users = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM users WHERE role = 'customer'"))['total'];
$total_produk = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM produk"))['total'];
$total_pesanan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pesanan"))['total'];
$total_pendapatan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COALESCE(SUM(total), 0) as total FROM pesanan WHERE status = 'selesai'"))['total'];

$pesanan_hari_ini = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pesanan WHERE DATE(created_at) = CURDATE()"))['total'];
$user_baru_hari_ini = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM users WHERE DATE(created_at) = CURDATE()"))['total'];
$stok_menipis = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM produk WHERE stok < 3 AND stok > 0"))['total'];
$pesanan_pending = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pesanan WHERE status = 'pending'"))['total'];

// Data chart 7 hari
$pendapatan_harian = [];
$labels = [];
for ($i = 6; $i >= 0; $i--) {
    $tanggal = date('Y-m-d', strtotime("-$i days"));
    $labels[] = date('d M', strtotime($tanggal));
    $query = "SELECT COALESCE(SUM(total), 0) as total FROM pesanan WHERE DATE(created_at) = '$tanggal' AND status = 'selesai'";
    $result = mysqli_query($koneksi, $query);
    $data = mysqli_fetch_assoc($result);
    $pendapatan_harian[] = floatval($data['total']);
}

// Status pesanan
$status_counts = [];
$status_types = ['pending', 'diproses', 'dikirim', 'selesai', 'dibatalkan'];
foreach ($status_types as $status) {
    $result = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pesanan WHERE status = '$status'");
    $data = mysqli_fetch_assoc($result);
    $status_counts[] = intval($data['total']);
}

// Pesanan terbaru
$pesanan_terbaru = mysqli_query($koneksi, "
    SELECT p.*, u.nama_lengkap 
    FROM pesanan p 
    JOIN users u ON p.user_id = u.id 
    ORDER BY p.created_at DESC 
    LIMIT 5
");

// Produk terlaris
$produk_terlaris = mysqli_query($koneksi, "
    SELECT p.*, COALESCE(SUM(dp.jumlah), 0) as total_terjual 
    FROM produk p 
    LEFT JOIN detail_pesanan dp ON p.id = dp.produk_id 
    GROUP BY p.id 
    ORDER BY total_terjual DESC 
    LIMIT 5
");

function formatRupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ilham Boy Furtune | Admin Dashboard</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- AOS Animation -->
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
            overflow-x: hidden;
        }
        
        /* ========== SIDEBAR PREMIUM ========== */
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
        
        .sidebar:hover {
            box-shadow: 10px 0 40px rgba(0, 0, 0, 0.1);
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
        
        /* Nav Menu */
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
            position: relative;
            overflow: hidden;
        }
        
        .nav-link::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            width: 0;
            height: 100%;
            background: linear-gradient(135deg, #667eea, #764ba2);
            opacity: 0;
            transition: width 0.3s ease;
            z-index: -1;
        }
        
        .nav-link:hover::before,
        .nav-link.active::before {
            width: 100%;
            opacity: 0.1;
        }
        
        .nav-link i, .nav-link .bi {
            font-size: 1.2rem;
            width: 24px;
            transition: transform 0.3s ease;
        }
        
        .nav-link:hover i,
        .nav-link.active i {
            transform: scale(1.15);
            color: #667eea;
        }
        
        .nav-link:hover,
        .nav-link.active {
            color: #667eea;
            background: rgba(102, 126, 234, 0.05);
            transform: translateX(5px);
        }
        
        .nav-badge {
            margin-left: auto;
            background: linear-gradient(135deg, #f093fb, #f5576c);
            color: white;
            font-size: 0.7rem;
            padding: 2px 8px;
            border-radius: 20px;
        }
        
        /* Sidebar Footer */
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
            transition: all 0.3s ease;
        }
        
        .user-info:hover {
            background: rgba(102, 126, 234, 0.05);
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
            animation: pulse 2s infinite;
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
            transform: translateY(-2px);
        }
        
        /* ========== MAIN CONTENT ========== */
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
            border: 1px solid rgba(255, 255, 255, 0.3);
            animation: slideDown 0.5s ease-out;
        }
        
        .greeting h1 {
            font-size: 1.6rem;
            font-weight: 800;
            background: linear-gradient(135deg, #2d3a5e, #667eea);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .greeting p {
            font-size: 0.85rem;
            color: #888;
            margin-top: 4px;
        }
        
        .right-header {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        /* Tombol Visit Website Premium */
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
        
        .btn-visit-website i {
            font-size: 1rem;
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
        
        /* Stats Cards Premium */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 25px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            border-radius: 28px;
            padding: 25px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.03);
            border: 1px solid rgba(0, 0, 0, 0.03);
            position: relative;
            overflow: hidden;
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2, #f093fb, #f5576c);
            transform: scaleX(0);
            transition: transform 0.4s ease;
        }
        
        .stat-card:hover::before {
            transform: scaleX(1);
        }
        
        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }
        
        .stat-icon {
            width: 55px;
            height: 55px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            margin-bottom: 20px;
            animation: float 3s ease-in-out infinite;
        }
        
        .stat-card:nth-child(1) .stat-icon {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
        }
        .stat-card:nth-child(2) .stat-icon {
            background: linear-gradient(135deg, #f093fb, #f5576c);
            color: white;
            box-shadow: 0 8px 20px rgba(240, 147, 251, 0.3);
        }
        .stat-card:nth-child(3) .stat-icon {
            background: linear-gradient(135deg, #4facfe, #00f2fe);
            color: white;
            box-shadow: 0 8px 20px rgba(79, 172, 254, 0.3);
        }
        .stat-card:nth-child(4) .stat-icon {
            background: linear-gradient(135deg, #43e97b, #38f9d7);
            color: white;
            box-shadow: 0 8px 20px rgba(67, 233, 123, 0.3);
        }
        
        .stat-value {
            font-size: 2rem;
            font-weight: 800;
            color: #2d3a5e;
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 0.85rem;
            color: #888;
            font-weight: 500;
        }
        
        /* Quick Stats */
        .quick-stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .quick-stat {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 18px;
            text-align: center;
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.5);
            cursor: pointer;
        }
        
        .quick-stat:hover {
            transform: translateY(-5px) scale(1.02);
            background: white;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }
        
        .quick-stat-value {
            font-size: 1.6rem;
            font-weight: 800;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .quick-stat-label {
            font-size: 0.75rem;
            color: #888;
            margin-top: 5px;
        }
        
        /* Charts Section */
        .charts-section {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 25px;
            margin-bottom: 30px;
        }
        
        .chart-card {
            background: white;
            border-radius: 28px;
            padding: 25px;
            transition: all 0.3s ease;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.03);
            border: 1px solid rgba(0, 0, 0, 0.03);
        }
        
        .chart-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
        }
        
        .chart-title {
            font-weight: 800;
            color: #2d3a5e;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1rem;
        }
        
        .chart-title i {
            color: #667eea;
        }
        
        canvas {
            max-height: 280px;
        }
        
        /* Recent Orders & Top Products */
        .recent-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
        }
        
        .data-card {
            background: white;
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.03);
            border: 1px solid rgba(0, 0, 0, 0.03);
            transition: all 0.3s ease;
        }
        
        .data-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
        }
        
        .card-header-custom {
            padding: 20px 25px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .card-header-custom h4 {
            font-weight: 800;
            color: #2d3a5e;
            font-size: 1rem;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .view-link {
            color: #667eea;
            text-decoration: none;
            font-size: 0.8rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .view-link:hover {
            transform: translateX(3px);
            color: #764ba2;
        }
        
        /* Custom Table */
        .custom-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .custom-table th {
            padding: 15px 20px;
            text-align: left;
            font-size: 0.7rem;
            font-weight: 700;
            color: #888;
            text-transform: uppercase;
            background: #fafafa;
        }
        
        .custom-table td {
            padding: 15px 20px;
            border-bottom: 1px solid #f0f0f0;
            font-size: 0.85rem;
        }
        
        .custom-table tr:hover td {
            background: #f8f9ff;
        }
        
        /* Status Badges */
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 600;
        }
        
        .status-pending { background: #fff3e0; color: #ff9800; }
        .status-diproses { background: #e3f2fd; color: #2196f3; }
        .status-dikirim { background: #e8eaf6; color: #3f51b5; }
        .status-selesai { background: #e8f5e9; color: #4caf50; }
        .status-dibatalkan { background: #ffebee; color: #f44336; }
        
        /* Product List */
        .product-list {
            list-style: none;
        }
        
        .product-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 12px 20px;
            border-bottom: 1px solid #f0f0f0;
            transition: all 0.3s ease;
        }
        
        .product-item:hover {
            background: #f8f9ff;
            transform: translateX(5px);
        }
        
        .product-img {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            object-fit: cover;
        }
        
        .product-info {
            flex: 1;
        }
        
        .product-name {
            font-weight: 700;
            font-size: 0.85rem;
            color: #2d3a5e;
        }
        
        .product-sold {
            font-size: 0.7rem;
            color: #888;
        }
        
        .product-price {
            font-weight: 800;
            color: #667eea;
        }
        
        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        
        .stat-card, .quick-stat, .chart-card, .data-card {
            animation: fadeInUp 0.5s ease-out forwards;
            opacity: 0;
        }
        
        .stat-card:nth-child(1) { animation-delay: 0.05s; }
        .stat-card:nth-child(2) { animation-delay: 0.1s; }
        .stat-card:nth-child(3) { animation-delay: 0.15s; }
        .stat-card:nth-child(4) { animation-delay: 0.2s; }
        
        /* Responsive */
        @media (max-width: 1200px) {
            .sidebar { width: 80px; padding: 20px 10px; }
            .sidebar .logo-text, .sidebar .logo-sub, .sidebar .nav-text, .sidebar .user-info, .sidebar-footer .logout-btn span { display: none; }
            .main-content { margin-left: 80px; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .quick-stats { grid-template-columns: repeat(2, 1fr); }
            .charts-section { grid-template-columns: 1fr; }
            .recent-section { grid-template-columns: 1fr; }
            .right-header { flex-direction: column; gap: 10px; }
        }
        
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.active { transform: translateX(0); width: 280px; }
            .main-content { margin-left: 0; }
            .stats-grid { grid-template-columns: 1fr; }
            .quick-stats { grid-template-columns: 1fr; }
            .top-bar { flex-direction: column; gap: 15px; text-align: center; }
            .right-header { justify-content: center; }
            .datetime { text-align: center; }
        }
        
        /* Floating Background Elements */
        .floating-bg {
            position: fixed;
            border-radius: 50%;
            background: linear-gradient(135deg, rgba(255,255,255,0.1), rgba(255,255,255,0.05));
            pointer-events: none;
            z-index: -1;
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
        .bg-4 { width: 150px; height: 150px; top: 40%; left: 20%; animation-delay: 15s; }
    </style>
</head>
<body>

<!-- Floating Background Elements -->
<div class="floating-bg bg-1"></div>
<div class="floating-bg bg-2"></div>
<div class="floating-bg bg-3"></div>
<div class="floating-bg bg-4"></div>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="logo">
        <div class="logo-icon">
            <i class="fas fa-archive"></i>
        </div>
        <div>
            <div class="logo-text">Ilham Boy Furtune</div>
            <div class="logo-sub">Premium Dashboard</div>
        </div>
    </div>
    
    <ul class="nav-menu">
        <li class="nav-item">
            <a href="dashboard.php" class="nav-link active">
                <i class="fas fa-chart-pie"></i>
                <span class="nav-text">Dashboard</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="kelola_produk.php" class="nav-link">
                <i class="fas fa-tshirt"></i>
                <span class="nav-text">Products</span>
                <?php if($stok_menipis > 0): ?>
                <span class="nav-badge"><?php echo $stok_menipis; ?></span>
                <?php endif; ?>
            </a>
        </li>
        <li class="nav-item">
            <a href="kelola_pesanan.php" class="nav-link">
                <i class="fas fa-shopping-bag"></i>
                <span class="nav-text">Orders</span>
                <?php if($pesanan_pending > 0): ?>
                <span class="nav-badge"><?php echo $pesanan_pending; ?></span>
                <?php endif; ?>
            </a>
        </li>
        <li class="nav-item">
            <a href="kelola_user.php" class="nav-link">
                <i class="fas fa-users"></i>
                <span class="nav-text">Customers</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="laporan.php" class="nav-link">
                <i class="fas fa-chart-line"></i>
                <span class="nav-text">Analytics</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="pengaturan.php" class="nav-link">
                <i class="fas fa-cog"></i>
                <span class="nav-text">Settings</span>
            </a>
        </li>
    </ul>
    
    <div class="sidebar-footer">
        <div class="user-info">
            <div class="user-avatar">
                <?php echo strtoupper(substr($_SESSION['nama_lengkap'], 0, 1)); ?>
            </div>
            <div>
                <div class="user-name"><?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?></div>
                <div class="user-role">Administrator</div>
            </div>
        </div>
        <a href="logout.php" class="logout-btn">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
        </a>
    </div>
</div>

<!-- Main Content -->
<div class="main-content">
    <!-- Top Bar -->
    <div class="top-bar">
        <div class="greeting">
            <h1>Welcome back, <?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?>! ✨</h1>
            <p>Here's what's happening with your store today</p>
        </div>
        <div class="right-header">
            <!-- TOMBOL VISIT WEBSITE - TAMBAHKAN INI -->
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
    
    <!-- Stats Cards -->
    <div class="stats-grid">
        <div class="stat-card" data-aos="fade-up" data-aos-duration="600">
            <div class="stat-icon"><i class="fas fa-money-bill-wave"></i></div>
            <div class="stat-value"><?php echo formatRupiah($total_pendapatan); ?></div>
            <div class="stat-label">Total Revenue</div>
        </div>
        <div class="stat-card" data-aos="fade-up" data-aos-duration="600" data-aos-delay="100">
            <div class="stat-icon"><i class="fas fa-shopping-bag"></i></div>
            <div class="stat-value"><?php echo $total_pesanan; ?></div>
            <div class="stat-label">Total Orders</div>
        </div>
        <div class="stat-card" data-aos="fade-up" data-aos-duration="600" data-aos-delay="200">
            <div class="stat-icon"><i class="fas fa-tshirt"></i></div>
            <div class="stat-value"><?php echo $total_produk; ?></div>
            <div class="stat-label">Total Products</div>
        </div>
        <div class="stat-card" data-aos="fade-up" data-aos-duration="600" data-aos-delay="300">
            <div class="stat-icon"><i class="fas fa-users"></i></div>
            <div class="stat-value"><?php echo $total_users; ?></div>
            <div class="stat-label">Active Customers</div>
        </div>
    </div>
    
    <!-- Quick Stats -->
    <div class="quick-stats">
        <div class="quick-stat" data-aos="zoom-in" data-aos-duration="500">
            <div class="quick-stat-value"><?php echo $pesanan_hari_ini; ?></div>
            <div class="quick-stat-label">Orders Today</div>
        </div>
        <div class="quick-stat" data-aos="zoom-in" data-aos-duration="500" data-aos-delay="100">
            <div class="quick-stat-value"><?php echo $user_baru_hari_ini; ?></div>
            <div class="quick-stat-label">New Users</div>
        </div>
        <div class="quick-stat" data-aos="zoom-in" data-aos-duration="500" data-aos-delay="200">
            <div class="quick-stat-value"><?php echo $stok_menipis; ?></div>
            <div class="quick-stat-label">Low Stock</div>
        </div>
        <div class="quick-stat" data-aos="zoom-in" data-aos-duration="500" data-aos-delay="300">
            <div class="quick-stat-value"><?php echo $pesanan_pending; ?></div>
            <div class="quick-stat-label">Pending Orders</div>
        </div>
    </div>
    
    <!-- Charts -->
    <div class="charts-section">
        <div class="chart-card" data-aos="fade-right" data-aos-duration="600">
            <div class="chart-title">
                <i class="fas fa-chart-line"></i>
                <span>Revenue Overview (Last 7 Days)</span>
            </div>
            <canvas id="revenueChart"></canvas>
        </div>
        <div class="chart-card" data-aos="fade-left" data-aos-duration="600">
            <div class="chart-title">
                <i class="fas fa-chart-pie"></i>
                <span>Order Status Distribution</span>
            </div>
            <canvas id="statusChart"></canvas>
        </div>
    </div>
    
    <!-- Recent Orders & Top Products -->
    <div class="recent-section">
        <div class="data-card" data-aos="fade-up" data-aos-duration="600">
            <div class="card-header-custom">
                <h4><i class="fas fa-clock" style="color: #667eea;"></i> Recent Orders</h4>
                <a href="kelola_pesanan.php" class="view-link">View All <i class="fas fa-arrow-right ms-1"></i></a>
            </div>
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr><th>Order ID</th><th>Customer</th><th>Date</th><th>Amount</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($pesanan_terbaru) > 0): ?>
                            <?php while($order = mysqli_fetch_assoc($pesanan_terbaru)): ?>
                            <tr>
                                <td>#<?php echo str_pad($order['id'], 6, '0', STR_PAD_LEFT); ?></td>
                                <td class="fw-medium"><?php echo htmlspecialchars($order['nama_lengkap']); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($order['created_at'])); ?></td>
                                <td class="fw-bold text-primary"><?php echo formatRupiah($order['total']); ?></td>
                                <td><span class="status-badge status-<?php echo $order['status']; ?>"><?php echo ucfirst($order['status']); ?></span></td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <td><td colspan="5" style="text-align: center; padding: 40px;">No orders yet</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="data-card" data-aos="fade-up" data-aos-duration="600" data-aos-delay="200">
            <div class="card-header-custom">
                <h4><i class="fas fa-fire" style="color: #f5576c;"></i> Top Selling Products</h4>
                <a href="kelola_produk.php" class="view-link">View All <i class="fas fa-arrow-right ms-1"></i></a>
            </div>
            <div class="product-list">
                <?php if(mysqli_num_rows($produk_terlaris) > 0): ?>
                    <?php while($product = mysqli_fetch_assoc($produk_terlaris)): ?>
                    <div class="product-item">
                        <img src="../img/<?php echo $product['gambar']; ?>" class="product-img" onerror="this.src='https://via.placeholder.com/50'">
                        <div class="product-info">
                            <div class="product-name"><?php echo htmlspecialchars($product['nama']); ?></div>
                            <div class="product-sold">Sold: <?php echo $product['total_terjual']; ?> items</div>
                        </div>
                        <div class="product-price"><?php echo formatRupiah($product['harga']); ?></div>
                    </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div style="text-align: center; padding: 40px;">No products yet</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<script>
    // Initialize AOS
    AOS.init({
        duration: 800,
        once: true,
        offset: 50,
        easing: 'ease-in-out'
    });
    
    // Revenue Chart
    const revenueCtx = document.getElementById('revenueChart').getContext('2d');
    new Chart(revenueCtx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($labels); ?>,
            datasets: [{
                label: 'Revenue (Rp)',
                data: <?php echo json_encode($pendapatan_harian); ?>,
                borderColor: '#667eea',
                backgroundColor: 'rgba(102, 126, 234, 0.05)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#764ba2',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 5,
                pointHoverRadius: 8,
                pointHoverBackgroundColor: '#f093fb'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return 'Rp ' + context.raw.toLocaleString('id-ID');
                        }
                    },
                    backgroundColor: '#2d3a5e',
                    titleColor: '#fff',
                    bodyColor: '#fff'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(0,0,0,0.05)' },
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    }
                },
                x: {
                    grid: { display: false }
                }
            }
        }
    });
    
    // Status Chart
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: ['Pending', 'Processing', 'Shipped', 'Completed', 'Cancelled'],
            datasets: [{
                data: <?php echo json_encode($status_counts); ?>,
                backgroundColor: ['#ff9800', '#2196f3', '#3f51b5', '#4caf50', '#f44336'],
                borderWidth: 0,
                hoverOffset: 10
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            cutout: '65%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        usePointStyle: true,
                        padding: 15,
                        font: { size: 11, weight: '600' }
                    }
                },
                tooltip: {
                    backgroundColor: '#2d3a5e',
                    titleColor: '#fff',
                    bodyColor: '#fff'
                }
            }
        }
    });
    
    // Sidebar Toggle for Mobile
    const sidebar = document.getElementById('sidebar');
    function toggleSidebar() {
        sidebar.classList.toggle('active');
    }
    
    // Live Clock Update
    function updateDateTime() {
        const now = new Date();
        const days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        const months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
        
        const dayName = days[now.getDay()];
        const monthName = months[now.getMonth()];
        const date = now.getDate();
        const year = now.getFullYear();
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        
        document.querySelector('.date').textContent = `${dayName}, ${date} ${monthName} ${year}`;
        document.querySelector('.time').textContent = `${hours}:${minutes} WIB`;
    }
    setInterval(updateDateTime, 1000);
    
    // Hover animation for stat cards
    document.querySelectorAll('.stat-card').forEach(card => {
        card.addEventListener('mouseenter', () => {
            const icon = card.querySelector('.stat-icon i');
            if (icon) {
                icon.style.transform = 'scale(1.2)';
                setTimeout(() => { icon.style.transform = 'scale(1)'; }, 300);
            }
        });
    });
</script>

</body>
</html>