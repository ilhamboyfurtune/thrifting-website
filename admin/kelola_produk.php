<?php
session_start();

include dirname(__DIR__) . '/koneksi.php';

// Fungsi clean_input jika belum ada di koneksi.php
if (!function_exists('clean_input')) {
    function clean_input($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }
}

// Cek login dan role admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Hapus produk dengan prepared statement
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // Ambil nama gambar
    $stmt = mysqli_prepare($koneksi, "SELECT gambar FROM produk WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $produk = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    
    if ($produk && $produk['gambar'] && file_exists(dirname(__DIR__) . "/img/" . $produk['gambar'])) {
        unlink(dirname(__DIR__) . "/img/" . $produk['gambar']);
    }
    
    $stmt = mysqli_prepare($koneksi, "DELETE FROM produk WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    
    $_SESSION['success'] = "Product deleted successfully!";
    header("Location: kelola_produk.php");
    exit();
}

// Ambil semua produk dengan filter (menggunakan prepared statement)
$search = isset($_GET['search']) ? clean_input($_GET['search']) : '';
$kategori = isset($_GET['kategori']) ? clean_input($_GET['kategori']) : 'all';
$sort = isset($_GET['sort']) ? clean_input($_GET['sort']) : 'newest';

$query = "SELECT * FROM produk WHERE 1=1";
$params = [];
$types = "";

if (!empty($search)) {
    $query .= " AND (nama LIKE ? OR deskripsi LIKE ?)";
    $like = "%$search%";
    $params[] = $like;
    $params[] = $like;
    $types .= "ss";
}
if ($kategori != 'all') {
    $query .= " AND kategori = ?";
    $params[] = $kategori;
    $types .= "s";
}

if ($sort == 'price_low') {
    $query .= " ORDER BY harga ASC";
} elseif ($sort == 'price_high') {
    $query .= " ORDER BY harga DESC";
} elseif ($sort == 'name') {
    $query .= " ORDER BY nama ASC";
} elseif ($sort == 'stock_low') {
    $query .= " ORDER BY stok ASC";
} else {
    $query .= " ORDER BY created_at DESC";
}

$stmt = mysqli_prepare($koneksi, $query);
if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$total_produk = mysqli_num_rows($result);

// Hitung statistik (tetap menggunakan query biasa karena aman)
$stats = [
    'total' => $total_produk,
    'stok_habis' => mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM produk WHERE stok = 0"))['total'],
    'stok_menipis' => mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM produk WHERE stok < 5 AND stok > 0"))['total'],
    'stok_aman' => mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM produk WHERE stok >= 5"))['total']
];

/**
 * Format angka ke Rupiah
 * 
 * @param int|float $angka Nilai yang akan diformat
 * @return string
 */
function formatRupiah($angka): string {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Management | Ilham Boy Furtune Admin</title>
    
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
            background-clip: text;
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
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .page-title p {
            font-size: 0.85rem;
            color: #888;
            margin-top: 4px;
        }
        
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
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }
        
        .stat-number {
            font-size: 2rem;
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
        
        /* Products Table */
        .products-table {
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
        
        .table {
            margin: 0;
            color: #2d3a5e;
        }
        
        .table thead {
            background: #fafafa;
        }
        
        .table th {
            border: none;
            padding: 15px 20px;
            font-weight: 700;
            color: #888;
            text-transform: uppercase;
            font-size: 0.7rem;
            letter-spacing: 0.5px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .table td {
            border: none;
            padding: 15px 20px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            vertical-align: middle;
        }
        
        .table tbody tr:hover td {
            background: #f8f9ff;
        }
        
        .product-img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 12px;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        /* Badges */
        .badge-custom {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 0.7rem;
            font-weight: 600;
        }
        
        .badge-primary {
            background: rgba(102, 126, 234, 0.1);
            color: #667eea;
        }
        
        .badge-success {
            background: rgba(76, 175, 80, 0.1);
            color: #4caf50;
        }
        
        .badge-info {
            background: rgba(33, 150, 243, 0.1);
            color: #2196f3;
        }
        
        .badge-secondary {
            background: rgba(0, 0, 0, 0.05);
            color: #888;
        }
        
        /* Stock Badge */
        .stock-high {
            background: rgba(76, 175, 80, 0.1);
            color: #4caf50;
        }
        
        .stock-low {
            background: rgba(255, 152, 0, 0.1);
            color: #ff9800;
        }
        
        .stock-out {
            background: rgba(244, 67, 54, 0.1);
            color: #f44336;
        }
        
        .product-price {
            font-weight: 800;
            color: #667eea;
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
            text-decoration: none;
            transition: all 0.3s ease;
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
        
        .btn-edit {
            background: rgba(255, 152, 0, 0.1);
            color: #ff9800;
        }
        
        .btn-edit:hover {
            background: #ff9800;
            color: white;
            transform: translateY(-2px);
        }
        
        .btn-delete {
            background: rgba(244, 67, 54, 0.1);
            color: #f44336;
        }
        
        .btn-delete:hover {
            background: #f44336;
            color: white;
            transform: translateY(-2px);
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
        
        .btn-add-first {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 12px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }
        
        .btn-add-first:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
            color: white;
        }
        
        /* Add Product Button */
        .btn-add-product {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 12px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            margin-left: 15px;
        }
        
        .btn-add-product:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
            color: white;
        }
        
        .top-bar-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .search-input {
            background: #f8f9ff;
            border: 1px solid rgba(0, 0, 0, 0.05);
            border-radius: 12px;
            padding: 10px 15px;
            width: 250px;
            font-size: 0.85rem;
            transition: all 0.3s ease;
        }
        
        .search-input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        }
        
        /* Responsive */
        @media (max-width: 1200px) {
            .sidebar { width: 80px; padding: 20px 10px; }
            .sidebar .logo-text, .sidebar .logo-sub, .sidebar .nav-text, .sidebar .user-info { display: none; }
            .main-content { margin-left: 80px; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
        }
        
        @media (max-width: 992px) {
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .top-bar { flex-direction: column; gap: 15px; text-align: center; }
            .top-bar-right { justify-content: center; }
        }
        
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.active { transform: translateX(0); width: 280px; }
            .main-content { margin-left: 0; }
            .stats-grid { grid-template-columns: 1fr; }
            .table-header { flex-direction: column; gap: 15px; align-items: flex-start; }
            .action-buttons { justify-content: center; }
            .top-bar-right { flex-wrap: wrap; justify-content: center; }
            .search-input { width: 100%; }
        }
        
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .fade-in {
            animation: fadeInUp 0.5s ease-out;
        }
        
        .product-info h6 {
            font-weight: 700;
            color: #2d3a5e;
            margin-bottom: 4px;
        }
        
        .product-info small {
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
        <li class="nav-item"><a href="kelola_produk.php" class="nav-link active"><i class="fas fa-tshirt"></i><span>Products</span></a></li>
        <li class="nav-item"><a href="kelola_pesanan.php" class="nav-link"><i class="fas fa-shopping-bag"></i><span>Orders</span></a></li>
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
            <h1>Product Management</h1>
            <p>Manage your product catalog</p>
        </div>
        <div class="top-bar-right">
            <input type="text" id="globalSearch" class="search-input" placeholder="Search products..." value="<?php echo htmlspecialchars($search); ?>">
            <a href="tambah_produk.php" class="btn-add-product">
                <i class="fas fa-plus"></i> Add Product
            </a>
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
            <div class="stat-label">Total Products</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?php echo $stats['stok_aman']; ?></div>
            <div class="stat-label">Stock Safe</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?php echo $stats['stok_menipis']; ?></div>
            <div class="stat-label">Low Stock</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?php echo $stats['stok_habis']; ?></div>
            <div class="stat-label">Out of Stock</div>
        </div>
    </div>
    
    <!-- Filter Card -->
    <div class="filter-card fade-in">
        <form method="GET" class="row g-3" id="filterForm">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Search product name or description..." value="<?php echo htmlspecialchars($search); ?>">
            </div>
            <div class="col-md-3">
                <select name="kategori" class="form-select">
                    <option value="all" <?php echo $kategori == 'all' ? 'selected' : ''; ?>>All Categories</option>
                    <option value="Kaos" <?php echo $kategori == 'Kaos' ? 'selected' : ''; ?>>T-Shirt</option>
                    <option value="Kemeja" <?php echo $kategori == 'Kemeja' ? 'selected' : ''; ?>>Shirt</option>
                    <option value="Jaket" <?php echo $kategori == 'Jaket' ? 'selected' : ''; ?>>Jacket</option>
                    <option value="Celana" <?php echo $kategori == 'Celana' ? 'selected' : ''; ?>>Pants</option>
                    <option value="Dress" <?php echo $kategori == 'Dress' ? 'selected' : ''; ?>>Dress</option>
                    <option value="Hoodie" <?php echo $kategori == 'Hoodie' ? 'selected' : ''; ?>>Hoodie</option>
                    <option value="Aksesoris" <?php echo $kategori == 'Aksesoris' ? 'selected' : ''; ?>>Accessories</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="sort" class="form-select">
                    <option value="newest" <?php echo $sort == 'newest' ? 'selected' : ''; ?>>Newest</option>
                    <option value="name" <?php echo $sort == 'name' ? 'selected' : ''; ?>>Name (A-Z)</option>
                    <option value="price_low" <?php echo $sort == 'price_low' ? 'selected' : ''; ?>>Price (Low-High)</option>
                    <option value="price_high" <?php echo $sort == 'price_high' ? 'selected' : ''; ?>>Price (High-Low)</option>
                    <option value="stock_low" <?php echo $sort == 'stock_low' ? 'selected' : ''; ?>>Stock (Low-High)</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn-primary w-100"><i class="fas fa-search me-2"></i>Search</button>
            </div>
        </form>
    </div>
    
    <!-- Products Table -->
    <div class="products-table fade-in">
        <div class="table-header">
            <h3><i class="fas fa-box me-2" style="color: #667eea;"></i>Product List</h3>
            <div><small class="text-muted">Showing <?php echo $total_produk; ?> products</small></div>
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr><th>Image</th><th>Product Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Condition</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($result) > 0): ?>
                        <?php while($produk = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td>
                                <img src="../img/<?php echo $produk['gambar']; ?>" class="product-img"
                                     onerror="this.src='https://via.placeholder.com/60?text=No+Image'"
                                     alt="<?php echo htmlspecialchars($produk['nama']); ?>">
                             </div>
                            <td>
                                <div class="product-info">
                                    <h6><?php echo htmlspecialchars($produk['nama']); ?></h6>
                                    <small>Size: <?php echo htmlspecialchars($produk['ukuran']); ?></small>
                                </div>
                             </div>
                            <td><span class="badge-custom badge-primary"><?php echo htmlspecialchars($produk['kategori']); ?></span></div>
                            <td class="product-price"><?php echo formatRupiah($produk['harga']); ?></div>
                            <td>
                                <?php if($produk['stok'] > 0): ?>
                                    <?php if($produk['stok'] < 5): ?>
                                        <span class="badge-custom stock-low"><?php echo $produk['stok']; ?> pcs</span>
                                    <?php else: ?>
                                        <span class="badge-custom stock-high"><?php echo $produk['stok']; ?> pcs</span>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="badge-custom stock-out">Out of stock</span>
                                <?php endif; ?>
                             </div>
                            <td>
                                <?php
                                $condition_badge = 'badge-secondary';
                                $condition_text = ucfirst($produk['kondisi']);
                                if($produk['kondisi'] == 'like new') $condition_badge = 'badge-success';
                                if($produk['kondisi'] == 'sangat baik') $condition_badge = 'badge-info';
                                ?>
                                <span class="badge-custom <?php echo $condition_badge; ?>"><?php echo $condition_text; ?></span>
                             </div>
                            <td>
                                <div class="action-buttons">
                                    <a href="../detail_produk.php?id=<?php echo $produk['id']; ?>" target="_blank" class="btn-icon btn-view" title="View Product">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="edit_produk.php?id=<?php echo $produk['id']; ?>" class="btn-icon btn-edit" title="Edit Product">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="?action=delete&id=<?php echo $produk['id']; ?>" class="btn-icon btn-delete" onclick="return confirm('Are you sure you want to delete this product?')" title="Delete Product">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                </div>
                             </div>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <i class="fas fa-tshirt"></i>
                                    <h5>No products found</h5>
                                    <p class="text-muted">Add your first product to get started</p>
                                    <a href="tambah_produk.php" class="btn-add-first mt-3">
                                        <i class="fas fa-plus me-2"></i>Add Your First Product
                                    </a>
                                </div>
                             </div>
                        </tr>
                    <?php endif; ?>
                </tbody>
             </table>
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
    
    // Global Search on Enter
    const globalSearch = document.getElementById('globalSearch');
    if (globalSearch) {
        globalSearch.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                window.location.href = `kelola_produk.php?search=${encodeURIComponent(this.value)}`;
            }
        });
    }
    
    // Auto-submit on filter change
    document.querySelectorAll('select[name="kategori"], select[name="sort"]').forEach(select => {
        select.addEventListener('change', function() {
            this.form.submit();
        });
    });
    
    // Live clock update
    function updateDateTime() {
        const now = new Date();
        const days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        const months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
        const dateEl = document.querySelector('.date');
        const timeEl = document.querySelector('.time');
        if (dateEl) dateEl.textContent = `${days[now.getDay()]}, ${now.getDate()} ${months[now.getMonth()]} ${now.getFullYear()}`;
        if (timeEl) timeEl.textContent = `${String(now.getHours()).padStart(2, '0')}:${String(now.getMinutes()).padStart(2, '0')} WIB`;
    }
    setInterval(updateDateTime, 1000);
</script>

</body>
</html>