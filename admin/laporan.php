<?php
session_start();

include dirname(__DIR__) . '/koneksi.php';

// Cek login dan role admin
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// Set default periode (bulan ini)
$start_date = isset($_GET['start_date']) ? clean_input($_GET['start_date']) : date('Y-m-01');
$end_date = isset($_GET['end_date']) ? clean_input($_GET['end_date']) : date('Y-m-t');
$report_type = isset($_GET['report_type']) ? clean_input($_GET['report_type']) : 'sales';

// Data untuk chart penjualan per hari
$sales_data = [];
$sales_labels = [];

$current_date = $start_date;
while (strtotime($current_date) <= strtotime($end_date)) {
    $sales_labels[] = date('d M', strtotime($current_date));
    
    $query = "SELECT COALESCE(SUM(total), 0) as total 
              FROM pesanan 
              WHERE DATE(created_at) = '$current_date' 
              AND status = 'selesai'";
    $result = mysqli_query($koneksi, $query);
    $data = mysqli_fetch_assoc($result);
    $sales_data[] = floatval($data['total']);
    
    $current_date = date('Y-m-d', strtotime($current_date . ' +1 day'));
}

// Total penjualan periode ini
$total_sales_query = "SELECT COALESCE(SUM(total), 0) as total FROM pesanan 
                     WHERE DATE(created_at) BETWEEN '$start_date' AND '$end_date' 
                     AND status = 'selesai'";
$total_sales_result = mysqli_query($koneksi, $total_sales_query);
$total_sales = mysqli_fetch_assoc($total_sales_result)['total'];

// Total pesanan periode ini
$total_orders_query = "SELECT COUNT(*) as total FROM pesanan 
                      WHERE DATE(created_at) BETWEEN '$start_date' AND '$end_date' 
                      AND status = 'selesai'";
$total_orders_result = mysqli_query($koneksi, $total_orders_query);
$total_orders = mysqli_fetch_assoc($total_orders_result)['total'];

// Total produk terjual
$total_products_query = "SELECT COALESCE(SUM(dp.jumlah), 0) as total 
                        FROM detail_pesanan dp 
                        JOIN pesanan p ON dp.pesanan_id = p.id 
                        WHERE DATE(p.created_at) BETWEEN '$start_date' AND '$end_date' 
                        AND p.status = 'selesai'";
$total_products_result = mysqli_query($koneksi, $total_products_query);
$total_products = mysqli_fetch_assoc($total_products_result)['total'];

// Rata-rata nilai pesanan
$avg_order_value = $total_orders > 0 ? $total_sales / $total_orders : 0;

// Produk terlaris periode ini
$top_products_query = "SELECT pr.nama, pr.kategori, pr.harga, 
                       SUM(dp.jumlah) as total_terjual,
                       SUM(dp.subtotal) as total_pendapatan
                       FROM detail_pesanan dp 
                       JOIN produk pr ON dp.produk_id = pr.id 
                       JOIN pesanan p ON dp.pesanan_id = p.id 
                       WHERE DATE(p.created_at) BETWEEN '$start_date' AND '$end_date' 
                       AND p.status = 'selesai'
                       GROUP BY pr.id 
                       ORDER BY total_terjual DESC 
                       LIMIT 10";
$top_products_result = mysqli_query($koneksi, $top_products_query);

// Kategori terlaris
$top_categories_query = "SELECT pr.kategori, 
                         SUM(dp.jumlah) as total_terjual,
                         SUM(dp.subtotal) as total_pendapatan
                         FROM detail_pesanan dp 
                         JOIN produk pr ON dp.produk_id = pr.id 
                         JOIN pesanan p ON dp.pesanan_id = p.id 
                         WHERE DATE(p.created_at) BETWEEN '$start_date' AND '$end_date' 
                         AND p.status = 'selesai'
                         GROUP BY pr.kategori 
                         ORDER BY total_pendapatan DESC";
$top_categories_result = mysqli_query($koneksi, $top_categories_query);

function formatRupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analytics Report | Ilham Boy Furtune Admin</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            position: relative;
        }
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
        @keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-5px); } }
        .logo-text {
            font-weight: 800;
            font-size: 1.2rem;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .logo-sub { font-size: 0.65rem; color: #888; margin-top: -2px; }
        .nav-menu { list-style: none; margin-top: 20px; }
        .nav-item { margin-bottom: 8px; }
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
        .nav-link:hover { background: rgba(102, 126, 234, 0.05); color: #667eea; transform: translateX(5px); }
        .nav-link.active { background: rgba(102, 126, 234, 0.1); color: #667eea; }
        .nav-link i { width: 24px; }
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
        .user-name { font-weight: 700; color: #2d3a5e; }
        .user-role { font-size: 0.7rem; color: #888; }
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
        .logout-btn:hover { background: #ff6b6b; color: white; }
        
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
        @keyframes slideDown { from { opacity: 0; transform: translateY(-30px); } to { opacity: 1; transform: translateY(0); } }
        .page-title h1 {
            font-size: 1.6rem;
            font-weight: 800;
            background: linear-gradient(135deg, #2d3a5e, #667eea);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .page-title p { font-size: 0.85rem; color: #888; margin-top: 4px; }
        .right-header { display: flex; align-items: center; gap: 20px; }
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
        .btn-visit-website:hover { transform: translateY(-2px); box-shadow: 0 5px 20px rgba(0, 255, 157, 0.4); color: #000; }
        .datetime { text-align: right; }
        .date { font-weight: 700; color: #2d3a5e; }
        .time { font-size: 0.8rem; color: #888; }
        
        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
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
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1); }
        .stat-number { font-size: 1.8rem; font-weight: 800; color: #667eea; line-height: 1; }
        .stat-label { font-size: 0.7rem; color: #888; margin-top: 8px; text-transform: uppercase; letter-spacing: 0.5px; }
        .stat-period { font-size: 0.65rem; color: #ccc; margin-top: 5px; }
        
        /* Filter Card */
        .filter-card {
            background: white;
            border-radius: 24px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.03);
            border: 1px solid rgba(0, 0, 0, 0.03);
        }
        .form-label { font-weight: 600; color: #2d3a5e; margin-bottom: 8px; font-size: 0.8rem; }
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
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4); }
        .btn-outline {
            background: transparent;
            border: 1px solid rgba(0, 0, 0, 0.1);
            color: #888;
            padding: 8px 16px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-outline:hover { background: rgba(0, 0, 0, 0.05); color: #667eea; border-color: #667eea; }
        
        /* Chart Container */
        .chart-container {
            background: white;
            border-radius: 24px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.03);
            border: 1px solid rgba(0, 0, 0, 0.03);
        }
        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 10px;
        }
        .chart-header h3 { font-size: 1rem; font-weight: 800; margin: 0; color: #2d3a5e; }
        .chart-wrapper { position: relative; height: 300px; width: 100%; }
        
        /* Data Table */
        .data-table {
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.03);
            border: 1px solid rgba(0, 0, 0, 0.03);
            margin-bottom: 30px;
        }
        .table-header {
            padding: 20px 25px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }
        .table-header h3 { font-size: 1rem; font-weight: 800; margin: 0; color: #2d3a5e; }
        .custom-table { width: 100%; border-collapse: collapse; }
        .custom-table th {
            padding: 15px 20px;
            text-align: left;
            font-weight: 700;
            color: #888;
            text-transform: uppercase;
            font-size: 0.7rem;
            letter-spacing: 0.5px;
            background: #fafafa;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }
        .custom-table td {
            padding: 15px 20px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            font-size: 0.85rem;
        }
        .custom-table tr:hover td { background: #f8f9ff; }
        
        /* Progress Bar */
        .progress { background: #f0f0f0; border-radius: 10px; height: 8px; overflow: hidden; }
        .progress-bar { background: linear-gradient(135deg, #667eea, #764ba2); border-radius: 10px; }
        
        /* Badges */
        .badge-custom { display: inline-block; padding: 4px 10px; border-radius: 12px; font-size: 0.7rem; font-weight: 600; }
        .badge-success { background: rgba(76, 175, 80, 0.1); color: #4caf50; }
        .badge-info { background: rgba(33, 150, 243, 0.1); color: #2196f3; }
        
        /* Export Grid */
        .export-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-top: 20px; }
        .info-box {
            background: #f8f9ff;
            border-radius: 16px;
            padding: 15px 20px;
            margin-top: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .info-box i { color: #667eea; font-size: 1.2rem; }
        .empty-state { text-align: center; padding: 60px 20px; }
        .empty-state i { font-size: 3rem; color: #ccc; margin-bottom: 15px; }
        
        /* Responsive */
        @media (max-width: 1200px) {
            .sidebar { width: 80px; padding: 20px 10px; }
            .sidebar .logo-text, .sidebar .logo-sub, .sidebar .nav-text, .sidebar .user-info { display: none; }
            .main-content { margin-left: 80px; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 992px) {
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.active { transform: translateX(0); width: 280px; }
            .main-content { margin-left: 0; }
            .top-bar { flex-direction: column; gap: 15px; text-align: center; }
            .stats-grid { grid-template-columns: 1fr; }
            .chart-header { flex-direction: column; align-items: flex-start; }
            .table-header { flex-direction: column; align-items: flex-start; }
            .export-grid { grid-template-columns: 1fr; }
        }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .fade-in { animation: fadeInUp 0.5s ease-out; }
    </style>
</head>
<body>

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
        <li class="nav-item"><a href="kelola_pesanan.php" class="nav-link"><i class="fas fa-shopping-bag"></i><span>Orders</span></a></li>
        <li class="nav-item"><a href="kelola_user.php" class="nav-link"><i class="fas fa-users"></i><span>Customers</span></a></li>
        <li class="nav-item"><a href="laporan.php" class="nav-link active"><i class="fas fa-chart-line"></i><span>Analytics</span></a></li>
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
            <h1>Analytics Report</h1>
            <p>Dashboard analisis dan laporan penjualan</p>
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
    
    <!-- Stats Cards -->
    <div class="stats-grid fade-in">
        <div class="stat-card">
            <div class="stat-number"><?php echo formatRupiah($total_sales); ?></div>
            <div class="stat-label">Total Revenue</div>
            <div class="stat-period"><?php echo date('d M Y', strtotime($start_date)); ?> - <?php echo date('d M Y', strtotime($end_date)); ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?php echo $total_orders; ?></div>
            <div class="stat-label">Total Orders</div>
            <div class="stat-period">Completed orders</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?php echo $total_products; ?></div>
            <div class="stat-label">Products Sold</div>
            <div class="stat-period">Total units sold</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?php echo formatRupiah($avg_order_value); ?></div>
            <div class="stat-label">Avg Order Value</div>
            <div class="stat-period">Per transaction</div>
        </div>
    </div>
    
    <!-- Filter Card -->
    <div class="filter-card fade-in">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Report Type</label>
                <select name="report_type" class="form-select">
                    <option value="sales" <?php echo $report_type == 'sales' ? 'selected' : ''; ?>>Sales Report</option>
                    <option value="products" <?php echo $report_type == 'products' ? 'selected' : ''; ?>>Products Report</option>
                    <option value="customers" <?php echo $report_type == 'customers' ? 'selected' : ''; ?>>Customer Report</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Start Date</label>
                <input type="date" name="start_date" class="form-control" value="<?php echo $start_date; ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">End Date</label>
                <input type="date" name="end_date" class="form-control" value="<?php echo $end_date; ?>">
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn-primary w-100"><i class="fas fa-filter me-2"></i>Apply Filter</button>
            </div>
        </form>
    </div>
    
    <!-- Chart -->
    <div class="chart-container fade-in">
        <div class="chart-header">
            <h3><i class="fas fa-chart-line me-2" style="color: #667eea;"></i>Daily Sales Chart</h3>
            <div class="d-flex gap-2">
                <button class="btn-outline btn-sm" onclick="toggleChartType()"><i class="fas fa-chart-line"></i> Toggle Chart</button>
                <button class="btn-outline btn-sm" onclick="downloadChart()"><i class="fas fa-download"></i> Download</button>
            </div>
        </div>
        <div class="chart-wrapper">
            <canvas id="salesChart"></canvas>
        </div>
    </div>
    
    <div class="row">
        <!-- Top Products -->
        <div class="col-lg-6 mb-4">
            <div class="data-table fade-in">
                <div class="table-header">
                    <h3><i class="fas fa-fire me-2" style="color: #f5576c;"></i>Top 10 Products</h3>
                    <small class="text-muted">Best selling items</small>
                </div>
                <div class="table-responsive">
                    <table class="custom-table">
                        <thead>
                            <tr><th>Product</th><th class="text-center">Sold</th><th class="text-end">Revenue</th></tr>
                        </thead>
                        <tbody>
                            <?php if(mysqli_num_rows($top_products_result) > 0): ?>
                                <?php while($product = mysqli_fetch_assoc($top_products_result)): ?>
                                <tr>
                                    <td><div class="fw-bold"><?php echo htmlspecialchars($product['nama']); ?></div><small class="text-muted"><?php echo $product['kategori']; ?></small></td>
                                    <td class="text-center"><span class="badge-custom badge-info"><?php echo $product['total_terjual']; ?> pcs</span></td>
                                    <td class="text-end fw-bold text-primary"><?php echo formatRupiah($product['total_pendapatan']); ?></td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="3" class="text-center py-5">No sales data available</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Top Categories -->
        <div class="col-lg-6 mb-4">
            <div class="data-table fade-in">
                <div class="table-header">
                    <h3><i class="fas fa-tags me-2" style="color: #4caf50;"></i>Top Categories</h3>
                    <small class="text-muted">By revenue</small>
                </div>
                <div class="table-responsive">
                    <table class="custom-table">
                        <thead>
                            <tr><th>Category</th><th class="text-center">Sold</th><th class="text-end">Revenue</th><th class="text-end">%</th></tr>
                        </thead>
                        <tbody>
                            <?php if(mysqli_num_rows($top_categories_result) > 0): 
                                $total_category_sales = 0;
                                mysqli_data_seek($top_categories_result, 0);
                                while($cat = mysqli_fetch_assoc($top_categories_result)) {
                                    $total_category_sales += $cat['total_pendapatan'];
                                }
                                mysqli_data_seek($top_categories_result, 0);
                                while($category = mysqli_fetch_assoc($top_categories_result)):
                                    $percentage = $total_category_sales > 0 ? ($category['total_pendapatan'] / $total_category_sales) * 100 : 0;
                            ?>
                            <tr>
                                <td><div class="fw-bold"><?php echo $category['kategori']; ?></div></td>
                                <td class="text-center"><span class="badge-custom badge-success"><?php echo $category['total_terjual']; ?> pcs</span></td>
                                <td class="text-end fw-bold"><?php echo formatRupiah($category['total_pendapatan']); ?></td>
                                <td class="text-end">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="progress flex-grow-1"><div class="progress-bar" style="width: <?php echo $percentage; ?>%"></div></div>
                                        <span style="min-width: 40px;"><?php echo round($percentage, 1); ?>%</span>
                                    </div>
                                 </div>
                            </tr>
                            <?php endwhile; ?>
                            <?php else: ?>
                            <tr><td colspan="4" class="text-center py-5">No category data available</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Export Section -->
    <div class="chart-container fade-in">
        <div class="chart-header">
            <h3><i class="fas fa-download me-2" style="color: #667eea;"></i>Export Report</h3>
            <small class="text-muted">Download in various formats</small>
        </div>
        <div class="export-grid">
            <a href="export_pdf.php?start_date=<?php echo $start_date; ?>&end_date=<?php echo $end_date; ?>" class="btn-outline" target="_blank">
                <i class="fas fa-file-pdf"></i> PDF Report
            </a>
            <a href="export_excel.php?start_date=<?php echo $start_date; ?>&end_date=<?php echo $end_date; ?>" class="btn-outline" target="_blank">
                <i class="fas fa-file-excel"></i> Excel Report
            </a>
            <button onclick="printReport()" class="btn-outline">
                <i class="fas fa-print"></i> Print Report
            </button>
            <a href="laporan.php" class="btn-outline">
                <i class="fas fa-sync-alt"></i> Refresh Data
            </a>
        </div>
        <div class="info-box">
            <i class="fas fa-info-circle"></i>
            <small>Report is based on completed orders only (status: "selesai")</small>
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
    
    Chart.defaults.font.family = "'Plus Jakarta Sans', 'Inter', sans-serif";
    
    let chartType = 'bar';
    const salesCtx = document.getElementById('salesChart').getContext('2d');
    let salesChart = new Chart(salesCtx, {
        type: chartType,
        data: {
            labels: <?php echo json_encode($sales_labels); ?>,
            datasets: [{
                label: 'Revenue (Rp)',
                data: <?php echo json_encode($sales_data); ?>,
                backgroundColor: 'rgba(102, 126, 234, 0.7)',
                borderColor: '#667eea',
                borderWidth: 0,
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'top', labels: { color: '#2d3a5e', font: { weight: '600' } } },
                tooltip: { callbacks: { label: function(ctx) { return 'Rp ' + ctx.raw.toLocaleString('id-ID'); } } }
            },
            scales: {
                y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.05)' }, ticks: { callback: function(v) { return 'Rp ' + v.toLocaleString(); } } },
                x: { grid: { display: false } }
            }
        }
    });
    
    function toggleChartType() {
        chartType = chartType === 'bar' ? 'line' : 'bar';
        salesChart.destroy();
        salesChart = new Chart(salesCtx, {
            type: chartType,
            data: {
                labels: <?php echo json_encode($sales_labels); ?>,
                datasets: [{
                    label: 'Revenue (Rp)',
                    data: <?php echo json_encode($sales_data); ?>,
                    backgroundColor: chartType === 'bar' ? 'rgba(102, 126, 234, 0.7)' : 'rgba(102, 126, 234, 0.1)',
                    borderColor: '#667eea',
                    borderWidth: chartType === 'bar' ? 0 : 2,
                    fill: chartType !== 'bar',
                    tension: 0.4,
                    pointBackgroundColor: '#667eea',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 5
                }]
            },
            options: salesChart.options
        });
    }
    
    function downloadChart() {
        const link = document.createElement('a');
        link.download = 'sales-chart.png';
        link.href = salesChart.toBase64Image();
        link.click();
    }
    
    function printReport() {
        window.print();
    }
    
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