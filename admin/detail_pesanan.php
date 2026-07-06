<?php
session_start();

include dirname(__DIR__) . '/koneksi.php';

// Cek login dan role admin
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

if(!isset($_GET['id'])) {
    header("Location: kelola_pesanan.php");
    exit();
}

$pesanan_id = intval($_GET['id']);

// Ambil data pesanan
$query = "SELECT p.*, u.* FROM pesanan p 
          JOIN users u ON p.user_id = u.id 
          WHERE p.id = $pesanan_id";
$pesanan_result = mysqli_query($koneksi, $query);
$pesanan = mysqli_fetch_assoc($pesanan_result);

if(!$pesanan) {
    header("Location: kelola_pesanan.php");
    exit();
}

// Ambil detail pesanan
$detail_query = "SELECT dp.*, pr.nama, pr.gambar, pr.kategori, pr.ukuran 
                FROM detail_pesanan dp 
                JOIN produk pr ON dp.produk_id = pr.id 
                WHERE dp.pesanan_id = $pesanan_id";
$detail_result = mysqli_query($koneksi, $detail_query);

function formatRupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

function statusBadge($status) {
    $badges = [
        'pending' => ['class' => 'status-pending', 'text' => 'Pending'],
        'diproses' => ['class' => 'status-diproses', 'text' => 'Processing'],
        'dikirim' => ['class' => 'status-dikirim', 'text' => 'Shipped'],
        'selesai' => ['class' => 'status-selesai', 'text' => 'Completed'],
        'dibatalkan' => ['class' => 'status-dibatalkan', 'text' => 'Cancelled']
    ];
    $info = $badges[$status] ?? ['class' => 'status-pending', 'text' => ucfirst($status)];
    return '<span class="status-badge ' . $info['class'] . '">' . $info['text'] . '</span>';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details #<?php echo str_pad($pesanan_id, 6, '0', STR_PAD_LEFT); ?> | Admin</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 30px;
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
        
        /* Invoice Container */
        .invoice-container {
            max-width: 1100px;
            margin: 0 auto;
            background: white;
            border-radius: 32px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.05);
            animation: fadeInUp 0.5s ease-out;
        }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        
        /* Invoice Header */
        .invoice-header {
            background: linear-gradient(135deg, #f8f9ff, #f0f2ff);
            padding: 30px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }
        .invoice-title {
            font-size: 1.8rem;
            font-weight: 800;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 5px;
        }
        .order-number { font-size: 1.2rem; font-weight: 800; color: #667eea; }
        
        /* Status Badge */
        .status-badge {
            display: inline-block;
            padding: 6px 16px;
            border-radius: 30px;
            font-size: 0.75rem;
            font-weight: 700;
        }
        .status-pending { background: #fff3e0; color: #ff9800; }
        .status-diproses { background: #e3f2fd; color: #2196f3; }
        .status-dikirim { background: #e8eaf6; color: #3f51b5; }
        .status-selesai { background: #e8f5e9; color: #4caf50; }
        .status-dibatalkan { background: #ffebee; color: #f44336; }
        
        /* Info Cards */
        .info-card {
            background: white;
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.03);
            border: 1px solid rgba(0, 0, 0, 0.03);
            transition: all 0.3s ease;
            height: 100%;
        }
        .info-card:hover { transform: translateY(-3px); box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08); }
        .info-card-title {
            font-weight: 700;
            color: #2d3a5e;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .info-card-title i { color: #667eea; }
        .info-row { margin-bottom: 12px; }
        .info-label {
            font-size: 0.7rem;
            color: #888;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }
        .info-value { font-weight: 600; color: #2d3a5e; }
        
        /* Order Items Table */
        .items-table { width: 100%; border-collapse: collapse; }
        .items-table th {
            background: #f8f9ff;
            padding: 15px 20px;
            text-align: left;
            font-size: 0.75rem;
            font-weight: 700;
            color: #888;
            text-transform: uppercase;
        }
        .items-table td {
            padding: 15px 20px;
            border-bottom: 1px solid #f0f0f0;
        }
        .product-img {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            object-fit: cover;
        }
        
        /* Summary Card */
        .summary-card {
            background: linear-gradient(135deg, #f8f9ff, #f0f2ff);
            border-radius: 20px;
            padding: 20px;
        }
        .summary-row { display: flex; justify-content: space-between; padding: 10px 0; }
        .summary-row.total {
            border-top: 1px solid rgba(0, 0, 0, 0.05);
            margin-top: 10px;
            padding-top: 15px;
            font-weight: 800;
            font-size: 1.1rem;
        }
        .payment-info {
            background: #f8f9ff;
            border-radius: 20px;
            padding: 20px;
        }
        
        /* Action Buttons */
        .action-buttons {
            padding: 20px 30px;
            background: #f8f9ff;
            border-top: 1px solid rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }
        .btn-custom {
            padding: 10px 20px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.85rem;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-back { background: #f0f0f0; color: #888; }
        .btn-back:hover { background: #e0e0e0; transform: translateY(-2px); }
        .btn-print { background: rgba(0, 0, 0, 0.05); color: #888; }
        .btn-print:hover { background: rgba(0, 0, 0, 0.1); transform: translateY(-2px); }
        .btn-process { background: linear-gradient(135deg, #4facfe, #00f2fe); color: white; }
        .btn-process:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(79, 172, 254, 0.4); }
        .btn-ship { background: linear-gradient(135deg, #667eea, #764ba2); color: white; }
        .btn-ship:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4); }
        .btn-complete { background: linear-gradient(135deg, #43e97b, #38f9d7); color: white; }
        .btn-complete:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(67, 233, 123, 0.4); }
        
        /* Responsive */
        @media (max-width: 1200px) {
            .sidebar { width: 80px; padding: 20px 10px; }
            .sidebar .logo-text, .sidebar .logo-sub, .sidebar .nav-text, .sidebar .user-info { display: none; }
            .main-content { margin-left: 80px; }
        }
        @media (max-width: 768px) {
            body { padding: 15px; }
            .sidebar { transform: translateX(-100%); }
            .sidebar.active { transform: translateX(0); width: 280px; }
            .main-content { margin-left: 0; }
            .top-bar { flex-direction: column; gap: 15px; text-align: center; }
            .action-buttons { flex-direction: column; }
            .action-buttons > div { width: 100%; display: flex; flex-direction: column; gap: 10px; }
            .btn-custom { justify-content: center; }
        }
        @media print {
            .sidebar, .action-buttons, .floating-bg, .top-bar { display: none; }
            .main-content { margin-left: 0; }
            .invoice-container { box-shadow: none; margin: 0; }
            body { background: white; padding: 0; }
        }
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
            <h1>Order Details</h1>
            <p>Manage order #<?php echo str_pad($pesanan_id, 6, '0', STR_PAD_LEFT); ?></p>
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
    
    <div class="invoice-container">
        <!-- Invoice Header -->
        <div class="invoice-header">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1 class="invoice-title">INVOICE</h1>
                    <p class="text-muted mb-0">Ilham Boy Furtune Archive</p>
                    <p class="text-muted small">Jl. Thrifting No. 123, Jakarta | admin@boyfurtune.com</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <div class="order-number">#<?php echo str_pad($pesanan_id, 6, '0', STR_PAD_LEFT); ?></div>
                    <p class="mb-1 text-muted small">Date: <?php echo date('d/m/Y', strtotime($pesanan['created_at'])); ?></p>
                    <p class="mb-0">Status: <?php echo statusBadge($pesanan['status']); ?></p>
                </div>
            </div>
        </div>
        
        <!-- Customer & Shipping Info -->
        <div class="p-30" style="padding: 30px;">
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="info-card">
                        <div class="info-card-title">
                            <i class="fas fa-user-circle fa-lg"></i>
                            <span>Customer Information</span>
                        </div>
                        <div class="info-row">
                            <div class="info-label">Full Name</div>
                            <div class="info-value"><?php echo htmlspecialchars($pesanan['nama_penerima']); ?></div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">Email Address</div>
                            <div class="info-value"><?php echo htmlspecialchars($pesanan['email']); ?></div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">Phone Number</div>
                            <div class="info-value"><?php echo htmlspecialchars($pesanan['telepon']); ?></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="info-card">
                        <div class="info-card-title">
                            <i class="fas fa-truck"></i>
                            <span>Shipping Information</span>
                        </div>
                        <div class="info-row">
                            <div class="info-label">Shipping Address</div>
                            <div class="info-value"><?php echo nl2br(htmlspecialchars($pesanan['alamat'])); ?></div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">Delivery Method</div>
                            <div class="info-value">Regular Shipping</div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">Estimation</div>
                            <div class="info-value">2-3 business days</div>
                        </div>
                        <?php if($pesanan['catatan']): ?>
                        <div class="info-row">
                            <div class="info-label">Notes</div>
                            <div class="info-value"><?php echo htmlspecialchars($pesanan['catatan']); ?></div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Order Items -->
        <div class="px-30" style="padding: 0 30px;">
            <div class="info-card" style="padding: 0; overflow: hidden;">
                <div class="info-card-title" style="padding: 20px 20px 0 20px; border-bottom: none;">
                    <i class="fas fa-shopping-cart"></i>
                    <span>Order Items</span>
                </div>
                <div class="table-responsive">
                    <table class="items-table">
                        <thead>
                            <tr><th>Product</th><th>Price</th><th>Quantity</th><th class="text-end">Subtotal</th></tr>
                        </thead>
                        <tbody>
                            <?php 
                            $total_price = 0;
                            mysqli_data_seek($detail_result, 0);
                            while($item = mysqli_fetch_assoc($detail_result)): 
                                $total_price += $item['subtotal'];
                            ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="../img/<?php echo $item['gambar']; ?>" class="product-img" onerror="this.src='https://via.placeholder.com/50'">
                                        <div>
                                            <div class="fw-bold"><?php echo htmlspecialchars($item['nama']); ?></div>
                                            <small class="text-muted"><?php echo $item['kategori']; ?> | Size: <?php echo $item['ukuran']; ?></small>
                                        </div>
                                    </div>
                                 </div>
                                <td><?php echo formatRupiah($item['harga_satuan']); ?> </div>
                                <td><?php echo $item['jumlah']; ?> </div>
                                <td class="text-end fw-bold text-primary"><?php echo formatRupiah($item['subtotal']); ?> </div>
                             </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Order Summary -->
        <div class="p-30" style="padding: 30px;">
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="payment-info">
                        <h6 class="fw-bold mb-3"><i class="fas fa-credit-card me-2"></i>Payment Information</h6>
                        <p class="mb-1 text-muted small">Transfer Bank: BCA 1234567890</p>
                        <p class="mb-1 text-muted small">E-Wallet: 081234567890 (DANA/OVO/ShopeePay)</p>
                        <p class="mb-0 text-muted small">Confirm payment: WhatsApp 081234567890</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="summary-card">
                        <div class="summary-row">
                            <span>Subtotal</span>
                            <span><?php echo formatRupiah($total_price); ?></span>
                        </div>
                        <div class="summary-row">
                            <span>Shipping Cost</span>
                            <span class="text-success">Free</span>
                        </div>
                        <?php if($total_price > 200000): ?>
                        <div class="summary-row">
                            <span>Discount</span>
                            <span class="text-danger">- Rp 20.000</span>
                        </div>
                        <?php endif; ?>
                        <div class="summary-row total">
                            <span>Total Amount</span>
                            <span class="text-primary"><?php echo formatRupiah($total_price > 200000 ? $total_price - 20000 : $total_price); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Action Buttons -->
        <div class="action-buttons">
            <div class="d-flex gap-2">
                <a href="kelola_pesanan.php" class="btn-custom btn-back">
                    <i class="fas fa-arrow-left"></i> Back to Orders
                </a>
                <button onclick="window.print()" class="btn-custom btn-print">
                    <i class="fas fa-print"></i> Print Invoice
                </button>
            </div>
            <div class="d-flex gap-2">
                <?php if($pesanan['status'] == 'pending'): ?>
                <form method="POST" action="kelola_pesanan.php" class="d-inline">
                    <input type="hidden" name="pesanan_id" value="<?php echo $pesanan_id; ?>">
                    <input type="hidden" name="status" value="diproses">
                    <input type="hidden" name="update_status" value="1">
                    <button type="submit" class="btn-custom btn-process">
                        <i class="fas fa-check-circle"></i> Process Order
                    </button>
                </form>
                <?php elseif($pesanan['status'] == 'diproses'): ?>
                <form method="POST" action="kelola_pesanan.php" class="d-inline">
                    <input type="hidden" name="pesanan_id" value="<?php echo $pesanan_id; ?>">
                    <input type="hidden" name="status" value="dikirim">
                    <input type="hidden" name="update_status" value="1">
                    <button type="submit" class="btn-custom btn-ship">
                        <i class="fas fa-truck"></i> Mark as Shipped
                    </button>
                </form>
                <?php elseif($pesanan['status'] == 'dikirim'): ?>
                <form method="POST" action="kelola_pesanan.php" class="d-inline">
                    <input type="hidden" name="pesanan_id" value="<?php echo $pesanan_id; ?>">
                    <input type="hidden" name="status" value="selesai">
                    <input type="hidden" name="update_status" value="1">
                    <button type="submit" class="btn-custom btn-complete">
                        <i class="fas fa-check-double"></i> Mark as Completed
                    </button>
                </form>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Footer Note -->
        <div class="text-center p-3 border-top">
            <small class="text-muted">Thank you for shopping at Ilham Boy Furtune Archive</small>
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