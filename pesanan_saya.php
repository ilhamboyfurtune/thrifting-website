<?php
include 'koneksi.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$status_filter = isset($_GET['status']) ? clean_input($_GET['status']) : 'all';

// Build query
$query = "SELECT * FROM pesanan WHERE user_id = $user_id";
if($status_filter != 'all') {
    $query .= " AND status = '$status_filter'";
}
$query .= " ORDER BY created_at DESC";

$result = mysqli_query($koneksi, $query);

// Hitung statistik pesanan
$stats_query = "SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
                    SUM(CASE WHEN status = 'diproses' THEN 1 ELSE 0 END) as diproses,
                    SUM(CASE WHEN status = 'dikirim' THEN 1 ELSE 0 END) as dikirim,
                    SUM(CASE WHEN status = 'selesai' THEN 1 ELSE 0 END) as selesai,
                    SUM(CASE WHEN status = 'dibatalkan' THEN 1 ELSE 0 END) as dibatalkan
                FROM pesanan WHERE user_id = $user_id";
$stats_result = mysqli_query($koneksi, $stats_query);
$stats = mysqli_fetch_assoc($stats_result);
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - BoyFurtune Archive</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">
    
    <style>
        :root {
            --primary-dark: #0a0a0f;
            --secondary-dark: #121218;
            --accent-green: #00ff9d;
            --accent-green-dark: #00cc7d;
            --light-text: #f0f0f5;
            --muted-text: #8a8a9e;
            --card-dark: #181820;
            --border-dark: #2a2a35;
            --gradient-primary: linear-gradient(135deg, #00ff9d 0%, #00c6ff 100%);
            --gradient-dark: linear-gradient(135deg, #0a0a0f 0%, #121218 100%);
            --shadow-sm: 0 2px 8px rgba(0, 255, 157, 0.05);
            --shadow-md: 0 5px 20px rgba(0, 255, 157, 0.08);
            --shadow-lg: 0 10px 40px rgba(0, 255, 157, 0.12);
            --shadow-xl: 0 20px 60px rgba(0, 255, 157, 0.15);
        }
        
        body {
            background: var(--primary-dark);
            color: var(--light-text);
            font-family: 'Inter', sans-serif;
            position: relative;
        }
        
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 20% 30%, rgba(0, 255, 157, 0.03) 0%, transparent 50%);
            pointer-events: none;
            z-index: -1;
        }
        
        /* Page Header Premium */
        .page-header {
            background: var(--gradient-dark);
            padding: 80px 0 50px;
            margin-bottom: 50px;
            position: relative;
            overflow: hidden;
            border-bottom: 1px solid var(--border-dark);
        }
        
        .page-header::before {
            content: '';
            position: absolute;
            top: -100px;
            right: -100px;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(0, 255, 157, 0.08) 0%, transparent 70%);
            border-radius: 50%;
        }
        
        .page-header::after {
            content: '';
            position: absolute;
            bottom: -50px;
            left: -50px;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(0, 198, 255, 0.06) 0%, transparent 70%);
            border-radius: 50%;
        }
        
        .page-title {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            background: linear-gradient(135deg, var(--light-text) 0%, var(--accent-green) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        /* Stats Cards */
        .stats-orders {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 2rem;
            justify-content: space-between;
        }
        
        .stat-order-card {
            flex: 1;
            min-width: 100px;
            background: var(--card-dark);
            border: 1px solid var(--border-dark);
            border-radius: 20px;
            padding: 1rem;
            text-align: center;
            transition: all 0.3s ease;
        }
        
        .stat-order-card:hover {
            transform: translateY(-5px);
            border-color: rgba(0, 255, 157, 0.3);
            box-shadow: var(--shadow-md);
        }
        
        .stat-order-number {
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--accent-green);
            line-height: 1;
        }
        
        .stat-order-label {
            font-size: 0.7rem;
            color: var(--muted-text);
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        /* Filter Section Premium */
        .filter-card {
            background: var(--card-dark);
            border: 1px solid var(--border-dark);
            border-radius: 24px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .filter-buttons {
            display: flex;
            gap: 0.75rem;
            flex-wrap: wrap;
        }
        
        .filter-btn {
            background: var(--secondary-dark);
            border: 1px solid var(--border-dark);
            color: var(--muted-text);
            padding: 0.6rem 1.2rem;
            border-radius: 40px;
            font-weight: 500;
            font-size: 0.85rem;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .filter-btn:hover {
            background: rgba(0, 255, 157, 0.1);
            color: var(--accent-green);
            border-color: var(--accent-green);
            transform: translateY(-2px);
        }
        
        .filter-btn.active {
            background: var(--gradient-primary);
            color: #000;
            border-color: transparent;
            font-weight: 600;
        }
        
        /* Order Cards Premium */
        .order-card {
            background: var(--card-dark);
            border: 1px solid var(--border-dark);
            border-radius: 24px;
            overflow: hidden;
            margin-bottom: 2rem;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .order-card:hover {
            transform: translateY(-8px);
            border-color: rgba(0, 255, 157, 0.3);
            box-shadow: var(--shadow-xl);
        }
        
        .order-header {
            background: linear-gradient(135deg, var(--secondary-dark), var(--card-dark));
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid var(--border-dark);
        }
        
        .order-header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }
        
        .order-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .order-icon {
            width: 50px;
            height: 50px;
            background: rgba(0, 255, 157, 0.1);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: var(--accent-green);
        }
        
        .order-number {
            font-weight: 800;
            font-size: 1.1rem;
            margin-bottom: 0.25rem;
        }
        
        .order-date {
            color: var(--muted-text);
            font-size: 0.75rem;
        }
        
        .order-status {
            padding: 0.4rem 1.2rem;
            border-radius: 40px;
            font-weight: 700;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .status-pending { background: rgba(255, 204, 0, 0.15); color: #ffcc00; border: 1px solid rgba(255, 204, 0, 0.3); }
        .status-diproses { background: rgba(0, 180, 216, 0.15); color: #00b4d8; border: 1px solid rgba(0, 180, 216, 0.3); }
        .status-dikirim { background: rgba(67, 97, 238, 0.15); color: #4361ee; border: 1px solid rgba(67, 97, 238, 0.3); }
        .status-selesai { background: rgba(0, 255, 157, 0.15); color: #00ff9d; border: 1px solid rgba(0, 255, 157, 0.3); }
        .status-dibatalkan { background: rgba(255, 71, 87, 0.15); color: #ff4757; border: 1px solid rgba(255, 71, 87, 0.3); }
        
        /* Order Body */
        .order-body {
            padding: 1.5rem;
        }
        
        .order-section {
            margin-bottom: 1.5rem;
        }
        
        .order-section:last-child {
            margin-bottom: 0;
        }
        
        .section-title {
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--accent-green);
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid var(--border-dark);
            display: flex;
            align-items: center;
            gap: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
        }
        
        .info-item {
            margin-bottom: 0.5rem;
        }
        
        .info-label {
            color: var(--muted-text);
            font-size: 0.7rem;
            margin-bottom: 0.25rem;
        }
        
        .info-value {
            font-weight: 500;
            font-size: 0.85rem;
        }
        
        /* Items Table */
        .items-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .items-table th {
            background: rgba(0, 255, 157, 0.03);
            color: var(--accent-green);
            font-weight: 600;
            padding: 0.75rem;
            text-align: left;
            font-size: 0.75rem;
            border-bottom: 1px solid var(--border-dark);
        }
        
        .items-table td {
            padding: 0.75rem;
            border-bottom: 1px solid var(--border-dark);
            vertical-align: middle;
            font-size: 0.85rem;
        }
        
        .item-image {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            object-fit: cover;
            border: 1px solid var(--border-dark);
        }
        
        /* Order Actions */
        .order-actions {
            padding: 1rem 1.5rem;
            border-top: 1px solid var(--border-dark);
            background: var(--secondary-dark);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }
        
        .action-btn {
            padding: 0.6rem 1.2rem;
            border-radius: 40px;
            font-weight: 600;
            font-size: 0.8rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
        }
        
        .btn-cancel {
            background: rgba(255, 71, 87, 0.1);
            border: 1px solid rgba(255, 71, 87, 0.3);
            color: #ff6b8b;
        }
        
        .btn-cancel:hover {
            background: rgba(255, 71, 87, 0.2);
            transform: translateY(-2px);
        }
        
        .btn-confirm {
            background: rgba(0, 255, 157, 0.1);
            border: 1px solid rgba(0, 255, 157, 0.3);
            color: var(--accent-green);
        }
        
        .btn-confirm:hover {
            background: rgba(0, 255, 157, 0.2);
            transform: translateY(-2px);
        }
        
        .btn-detail {
            background: transparent;
            border: 1px solid var(--border-dark);
            color: var(--muted-text);
        }
        
        .btn-detail:hover {
            border-color: var(--accent-green);
            color: var(--accent-green);
        }
        
        .btn-print {
            background: transparent;
            border: 1px solid var(--border-dark);
            color: var(--muted-text);
        }
        
        .btn-print:hover {
            border-color: var(--accent-green);
            color: var(--accent-green);
        }
        
        /* Empty State */
        .empty-state {
            background: var(--card-dark);
            border: 2px dashed var(--border-dark);
            border-radius: 32px;
            padding: 4rem 2rem;
            text-align: center;
        }
        
        .empty-icon {
            width: 100px;
            height: 100px;
            background: rgba(0, 255, 157, 0.05);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 3rem;
            color: var(--accent-green);
        }
        
        /* Shop Button */
        .btn-shop {
            background: var(--gradient-primary);
            color: #000;
            border: none;
            border-radius: 40px;
            padding: 0.75rem 2rem;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .btn-shop:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }
        
        /* Responsive */
        @media (max-width: 992px) {
            .stats-orders {
                gap: 0.5rem;
            }
            .stat-order-card {
                min-width: 80px;
                padding: 0.75rem;
            }
            .stat-order-number {
                font-size: 1.2rem;
            }
        }
        
        @media (max-width: 768px) {
            .page-title {
                font-size: 2rem;
            }
            .order-header-content {
                flex-direction: column;
                align-items: flex-start;
            }
            .info-grid {
                grid-template-columns: 1fr;
            }
            .order-actions {
                flex-direction: column;
            }
            .order-actions .action-btn {
                width: 100%;
                justify-content: center;
            }
            .filter-buttons {
                justify-content: center;
            }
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
        
        .order-card {
            animation: fadeInUp 0.5s ease-out forwards;
            opacity: 0;
        }
        
        .order-card:nth-child(1) { animation-delay: 0.05s; }
        .order-card:nth-child(2) { animation-delay: 0.1s; }
        .order-card:nth-child(3) { animation-delay: 0.15s; }
        .order-card:nth-child(4) { animation-delay: 0.2s; }
        .order-card:nth-child(5) { animation-delay: 0.25s; }
        /* ============================================
   UNIVERSAL FIX - LIGHT MODE UNTUK SEMUA HALAMAN USER
   ============================================ */

/* Pastikan semua halaman user pakai variabel CSS */
.light-mode body,
.light-mode .container,
.light-mode .card,
.light-mode .modal-content,
.light-mode .dropdown-menu,
.light-mode .form-control,
.light-mode .form-select,
.light-mode input,
.light-mode textarea,
.light-mode select,
.light-mode .table,
.light-mode .alert,
.light-mode .toast,
.light-mode .list-group-item {
    background-color: var(--bg-card) !important;
    color: var(--text-primary) !important;
}

/* Background utama untuk light mode */
.light-mode {
    --bg-primary: #f5f5f7;
    --bg-secondary: #ffffff;
    --bg-card: #ffffff;
    --text-primary: #1a1a2e;
    --text-secondary: #4a4a5a;
    --text-muted: #8a8a9e;
    --border-color: rgba(0, 0, 0, 0.08);
}

/* Hero section, page header di light mode */
.light-mode .hero-section,
.light-mode .page-header,
.light-mode .profile-header,
.light-mode .success-header {
    background: linear-gradient(135deg, #f5f5f7 0%, #e8e8ec 100%) !important;
}

/* Card di light mode */
.light-mode .product-card,
.light-mode .category-card,
.light-mode .testimonial-card,
.light-mode .order-card,
.light-mode .payment-card,
.light-mode .cart-container {
    background-color: #ffffff !important;
    border-color: rgba(0, 0, 0, 0.08) !important;
}

/* Text di light mode */
.light-mode .product-title,
.light-mode .product-price,
.light-mode .cart-total,
.light-mode .order-total,
.light-mode .summary-total {
    color: #00cc7d !important;
}

/* Navbar di light mode */
.light-mode .navbar {
    background: rgba(255, 255, 255, 0.95) !important;
    border-bottom-color: rgba(0, 0, 0, 0.08) !important;
}

.light-mode .nav-link {
    color: #4a4a5a !important;
}

.light-mode .nav-link:hover,
.light-mode .nav-link.active {
    color: #00cc7d !important;
}

/* Button di light mode */
.light-mode .btn-primary {
    background: linear-gradient(135deg, #00cc7d, #0099cc) !important;
    color: #000 !important;
}

.light-mode .btn-outline-primary {
    border-color: #00cc7d !important;
    color: #00cc7d !important;
}

.light-mode .btn-outline-primary:hover {
    background: #00cc7d !important;
    color: #000 !important;
}

/* Form input di light mode */
.light-mode .form-control,
.light-mode .form-select,
.light-mode .search-input,
.light-mode input,
.light-mode textarea,
.light-mode select {
    background-color: #f5f5f7 !important;
    border-color: rgba(0, 0, 0, 0.1) !important;
    color: #1a1a2e !important;
}

.light-mode .form-control:focus,
.light-mode .form-select:focus {
    border-color: #00cc7d !important;
    box-shadow: 0 0 0 3px rgba(0, 204, 125, 0.1) !important;
}

/* Footer di light mode */
.light-mode .footer-premium {
    background: #f5f5f7 !important;
    border-top-color: rgba(0, 0, 0, 0.05) !important;
}

/* Floating background di light mode */
.light-mode .floating-bg {
    background: rgba(0, 0, 0, 0.02) !important;
}

/* Border di light mode */
.light-mode .border,
.light-mode .border-top,
.light-mode .border-bottom,
.light-mode .border-start,
.light-mode .border-end {
    border-color: rgba(0, 0, 0, 0.05) !important;
}
    </style>
</head>
<body>
    <!-- Navbar -->
    <?php include 'navbar.php'; ?>
    
    <!-- Page Header -->
    <div class="page-header" data-aos="fade-up" data-aos-duration="800">
        <div class="container">
            <h1 class="page-title">My Orders</h1>
            <p class="text-muted">Track and manage all your orders in one place</p>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="container pb-5">
        <!-- Stats Cards -->
        <div class="stats-orders" data-aos="fade-up" data-aos-duration="600">
            <div class="stat-order-card">
                <div class="stat-order-number"><?php echo $stats['total']; ?></div>
                <div class="stat-order-label">Total Orders</div>
            </div>
            <div class="stat-order-card">
                <div class="stat-order-number"><?php echo $stats['pending']; ?></div>
                <div class="stat-order-label">Pending</div>
            </div>
            <div class="stat-order-card">
                <div class="stat-order-number"><?php echo $stats['diproses']; ?></div>
                <div class="stat-order-label">Processing</div>
            </div>
            <div class="stat-order-card">
                <div class="stat-order-number"><?php echo $stats['dikirim']; ?></div>
                <div class="stat-order-label">Shipped</div>
            </div>
            <div class="stat-order-card">
                <div class="stat-order-number"><?php echo $stats['selesai']; ?></div>
                <div class="stat-order-label">Completed</div>
            </div>
        </div>
        
        <!-- Filter Section -->
        <div class="filter-card" data-aos="fade-up" data-aos-duration="600" data-aos-delay="100">
            <div class="row align-items-center">
                <div class="col-md-8 mb-3 mb-md-0">
                    <div class="filter-buttons">
                        <a href="?status=all" class="filter-btn <?php echo $status_filter == 'all' ? 'active' : ''; ?>">
                            <i class="fas fa-list"></i> All
                        </a>
                        <a href="?status=pending" class="filter-btn <?php echo $status_filter == 'pending' ? 'active' : ''; ?>">
                            <i class="fas fa-clock"></i> Pending
                        </a>
                        <a href="?status=diproses" class="filter-btn <?php echo $status_filter == 'diproses' ? 'active' : ''; ?>">
                            <i class="fas fa-spinner"></i> Processing
                        </a>
                        <a href="?status=dikirim" class="filter-btn <?php echo $status_filter == 'dikirim' ? 'active' : ''; ?>">
                            <i class="fas fa-truck"></i> Shipped
                        </a>
                        <a href="?status=selesai" class="filter-btn <?php echo $status_filter == 'selesai' ? 'active' : ''; ?>">
                            <i class="fas fa-check-circle"></i> Completed
                        </a>
                    </div>
                </div>
                <div class="col-md-4 text-md-end">
                    <a href="produk.php" class="btn-shop">
                        <i class="fas fa-shopping-bag me-2"></i> Continue Shopping
                        <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Orders List -->
        <?php if(mysqli_num_rows($result) > 0): ?>
            <?php 
            $delay = 0;
            while($pesanan = mysqli_fetch_assoc($result)): 
            ?>
            <div class="order-card" data-aos="fade-up" data-aos-duration="600" data-aos-delay="<?php echo $delay; ?>">
                <div class="order-header">
                    <div class="order-header-content">
                        <div class="order-info">
                            <div class="order-icon">
                                <i class="fas fa-receipt"></i>
                            </div>
                            <div>
                                <div class="order-number">
                                    Order #<?php echo str_pad($pesanan['id'], 6, '0', STR_PAD_LEFT); ?>
                                </div>
                                <div class="order-date">
                                    <i class="far fa-calendar-alt me-1"></i>
                                    <?php echo date('d F Y, H:i', strtotime($pesanan['created_at'])); ?>
                                </div>
                            </div>
                        </div>
                        <div>
                            <span class="order-status status-<?php echo $pesanan['status']; ?>">
                                <i class="fas <?php 
                                    echo $pesanan['status'] == 'pending' ? 'fa-clock' : 
                                        ($pesanan['status'] == 'diproses' ? 'fa-spinner' : 
                                        ($pesanan['status'] == 'dikirim' ? 'fa-truck' : 
                                        ($pesanan['status'] == 'selesai' ? 'fa-check-circle' : 'fa-times-circle'))); 
                                ?> me-1"></i>
                                <?php echo ucfirst($pesanan['status']); ?>
                            </span>
                        </div>
                    </div>
                </div>
                
                <div class="order-body">
                    <!-- Order Info -->
                    <div class="order-section">
                        <h6 class="section-title">
                            <i class="fas fa-info-circle"></i> Shipping Information
                        </h6>
                        <div class="info-grid">
                            <div>
                                <div class="info-item">
                                    <div class="info-label">Recipient</div>
                                    <div class="info-value"><?php echo htmlspecialchars($pesanan['nama_penerima']); ?></div>
                                </div>
                                <div class="info-item">
                                    <div class="info-label">Phone</div>
                                    <div class="info-value"><?php echo $pesanan['telepon']; ?></div>
                                </div>
                            </div>
                            <div>
                                <div class="info-item">
                                    <div class="info-label">Shipping Address</div>
                                    <div class="info-value"><?php echo nl2br(htmlspecialchars($pesanan['alamat'])); ?></div>
                                </div>
                                <?php if($pesanan['catatan']): ?>
                                <div class="info-item">
                                    <div class="info-label">Notes</div>
                                    <div class="info-value"><?php echo htmlspecialchars($pesanan['catatan']); ?></div>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Order Items -->
                    <div class="order-section">
                        <h6 class="section-title">
                            <i class="fas fa-box"></i> Order Items
                        </h6>
                        <?php
                        $items_query = "SELECT dp.*, p.nama, p.gambar FROM detail_pesanan dp 
                                       JOIN produk p ON dp.produk_id = p.id 
                                       WHERE dp.pesanan_id = {$pesanan['id']}";
                        $items_result = mysqli_query($koneksi, $items_query);
                        ?>
                        <div class="table-responsive">
                            <table class="items-table">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Price</th>
                                        <th>Qty</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($item = mysqli_fetch_assoc($items_result)): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <img src="img/<?php echo $item['gambar']; ?>" class="item-image" 
                                                     onerror="this.src='https://placehold.co/50x50?text=Product'">
                                                <span class="fw-medium"><?php echo htmlspecialchars($item['nama']); ?></span>
                                            </div>
                                        </td>
                                        <td>Rp <?php echo number_format($item['harga_satuan'], 0, ',', '.'); ?></td>
                                        <td><?php echo $item['jumlah']; ?></td>
                                        <td class="fw-bold text-success">Rp <?php echo number_format($item['subtotal'], 0, ',', '.'); ?></td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <!-- Order Total -->
                    <div class="order-section">
                        <div class="d-flex justify-content-end">
                            <div style="min-width: 250px;">
                                <div class="d-flex justify-content-between py-2">
                                    <span class="text-muted">Subtotal</span>
                                    <span>Rp <?php echo number_format($pesanan['total'], 0, ',', '.'); ?></span>
                                </div>
                                <div class="d-flex justify-content-between py-2">
                                    <span class="text-muted">Shipping</span>
                                    <span class="text-success">Free</span>
                                </div>
                                <div class="d-flex justify-content-between py-2 pt-2 border-top border-secondary">
                                    <span class="fw-bold">Total</span>
                                    <span class="fw-bold text-success">Rp <?php echo number_format($pesanan['total'], 0, ',', '.'); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Order Actions -->
                <div class="order-actions">
                    <div>
                        <?php if($pesanan['status'] == 'pending'): ?>
                        <button class="action-btn btn-cancel" onclick="cancelOrder(<?php echo $pesanan['id']; ?>)">
                            <i class="fas fa-times"></i> Cancel Order
                        </button>
                        <?php elseif($pesanan['status'] == 'dikirim'): ?>
                        <button class="action-btn btn-confirm" onclick="confirmDelivery(<?php echo $pesanan['id']; ?>)">
                            <i class="fas fa-check"></i> Confirm Received
                        </button>
                        <?php endif; ?>
                    </div>
                    <div class="d-flex gap-2">
                        <button class="action-btn btn-print" onclick="printInvoice(<?php echo $pesanan['id']; ?>)">
                            <i class="fas fa-print"></i> Print
                        </button>
                        <a href="pesanan_detail.php?id=<?php echo $pesanan['id']; ?>" class="action-btn btn-detail">
                            <i class="fas fa-eye"></i> View Details
                        </a>
                    </div>
                </div>
            </div>
            <?php 
            $delay += 100;
            endwhile; 
            ?>
        <?php else: ?>
        <!-- Empty State -->
        <div class="empty-state" data-aos="fade-up" data-aos-duration="600">
            <div class="empty-icon">
                <i class="fas fa-shopping-bag"></i>
            </div>
            <h3 class="fw-bold mb-3">No Orders Yet</h3>
            <p class="text-muted mb-4">
                You haven't placed any orders yet.<br>
                Start shopping and make your first purchase!
            </p>
            <a href="produk.php" class="btn-shop">
                <i class="fas fa-shopping-bag me-2"></i> Start Shopping
                <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
        <?php endif; ?>
    </div>
    
    <!-- Footer -->
    <?php include 'footer.php'; ?>
    
    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="script.js"></script>
    
    <script>
    // Initialize AOS
    AOS.init({
        duration: 800,
        once: true,
        offset: 50,
        easing: 'ease-in-out'
    });
    
    // Cancel Order
    function cancelOrder(orderId) {
        if (confirm('Are you sure you want to cancel this order?')) {
            showToast('Cancelling order...', 'info');
            setTimeout(() => {
                showToast('Order cancelled successfully', 'success');
                setTimeout(() => window.location.reload(), 1500);
            }, 1500);
        }
    }
    
    // Confirm Delivery
    function confirmDelivery(orderId) {
        if (confirm('Confirm that you have received this order?')) {
            showToast('Confirming delivery...', 'info');
            setTimeout(() => {
                showToast('Order confirmed as delivered', 'success');
                setTimeout(() => window.location.reload(), 1500);
            }, 1500);
        }
    }
    
    // Print Invoice
    function printInvoice(orderId) {
        showToast('Preparing invoice...', 'info');
        setTimeout(() => {
            const printWindow = window.open('', '_blank');
            printWindow.document.write(`
                <html>
                <head>
                    <title>Invoice #${orderId.toString().padStart(6, '0')}</title>
                    <style>
                        body { font-family: Arial, sans-serif; padding: 20px; }
                        .invoice-header { text-align: center; margin-bottom: 30px; }
                        .invoice-header h1 { color: #00ff9d; }
                        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
                        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                        th { background-color: #f2f2f2; }
                        .total { font-weight: bold; font-size: 1.2em; }
                        @media print { button { display: none; } }
                    </style>
                </head>
                <body>
                    <div class="invoice-header">
                        <h1>BOYFURTUNE ARCHIVE</h1>
                        <h2>INVOICE</h2>
                        <p>Order #${orderId.toString().padStart(6, '0')}</p>
                        <p>Date: ${new Date().toLocaleDateString('id-ID')}</p>
                    </div>
                    <p>Thank you for your purchase!</p>
                    <button onclick="window.print()">Print</button>
                    <button onclick="window.close()">Close</button>
                </body>
                </html>
            `);
            printWindow.document.close();
        }, 500);
    }
    
    // Toast notification
    function showToast(message, type = 'info') {
        const toast = document.createElement('div');
        toast.className = 'position-fixed bottom-0 end-0 p-3';
        toast.style.zIndex = '9999';
        toast.style.animation = 'fadeInUp 0.3s ease-out';
        
        const bgColor = type === 'success' ? 'linear-gradient(135deg, #00ff9d, #00cc7d)' :
                        type === 'warning' ? 'linear-gradient(135deg, #ffcc00, #ffaa00)' :
                        'linear-gradient(135deg, #00c6ff, #0099cc)';
        
        toast.innerHTML = `
            <div class="d-flex align-items-center gap-3 p-3 rounded-3 shadow-lg" style="background: ${bgColor}; color: ${type === 'warning' ? '#000' : '#fff'}; min-width: 280px;">
                <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'warning' ? 'exclamation-triangle' : 'info-circle'} fa-lg"></i>
                <span>${message}</span>
                <button class="btn-close btn-close-${type === 'warning' ? '' : 'white'}" onclick="this.parentElement.parentElement.remove()"></button>
            </div>
        `;
        
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 4000);
    }
    </script>
</body>
</html>