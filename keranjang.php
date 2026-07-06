<?php
include 'koneksi.php';

if(!isset($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = [];
}

$keranjang = $_SESSION['keranjang'];
$total = 0;
$total_items = 0;

// Hitung total
foreach($keranjang as $item) {
    $total += $item['harga'] * $item['jumlah'];
    $total_items += $item['jumlah'];
}

// Hitung diskon
$diskon = 0;
$total_setelah_diskon = $total;
if($total > 200000) {
    $diskon = 20000;
    $total_setelah_diskon = $total - $diskon;
}
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - Thrifting Premium</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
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
        
        /* Page Header */
        .page-header {
            background: var(--gradient-dark);
            padding: 60px 0 40px;
            border-bottom: 1px solid var(--border-dark);
            position: relative;
            overflow: hidden;
        }
        
        .page-header::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 50%;
            height: 100%;
            background: radial-gradient(circle at 70% 50%, rgba(0, 255, 157, 0.08) 0%, transparent 70%);
        }
        
        .page-title {
            font-size: 2.8rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            background: linear-gradient(135deg, var(--light-text) 0%, var(--accent-green) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        /* Steps Indicator */
        .checkout-steps {
            display: flex;
            justify-content: center;
            gap: 2rem;
            margin-top: 2rem;
        }
        
        .step {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            opacity: 0.5;
            transition: all 0.3s ease;
        }
        
        .step.active {
            opacity: 1;
        }
        
        .step.completed {
            opacity: 1;
        }
        
        .step-number {
            width: 40px;
            height: 40px;
            background: var(--card-dark);
            border: 2px solid var(--border-dark);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            transition: all 0.3s ease;
        }
        
        .step.active .step-number {
            background: var(--gradient-primary);
            border-color: transparent;
            color: #000;
        }
        
        .step.completed .step-number {
            background: var(--accent-green);
            border-color: transparent;
            color: #000;
        }
        
        .step.completed .step-number::before {
            content: '✓';
        }
        
        .step.completed .step-number span {
            display: none;
        }
        
        .step-label {
            font-weight: 600;
            font-size: 0.9rem;
        }
        
        /* Empty Cart */
        .empty-cart {
            background: var(--card-dark);
            border: 1px solid var(--border-dark);
            border-radius: 24px;
            padding: 5rem 2rem;
            text-align: center;
            animation: fadeInUp 0.5s ease-out;
        }
        
        .empty-cart-icon {
            width: 120px;
            height: 120px;
            background: rgba(0, 255, 157, 0.05);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 3.5rem;
            color: var(--muted-text);
        }
        
        /* Cart Container */
        .cart-container {
            background: var(--card-dark);
            border: 1px solid var(--border-dark);
            border-radius: 24px;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .cart-container:hover {
            border-color: rgba(0, 255, 157, 0.2);
        }
        
        .cart-header {
            background: rgba(0, 255, 157, 0.03);
            padding: 1.5rem;
            border-bottom: 1px solid var(--border-dark);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .cart-header-title {
            font-size: 1.25rem;
            font-weight: 700;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .cart-header-title i {
            color: var(--accent-green);
        }
        
        .cart-count-badge {
            background: rgba(0, 255, 157, 0.15);
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.85rem;
            color: var(--accent-green);
        }
        
        /* Cart Item */
        .cart-item {
            padding: 1.5rem;
            border-bottom: 1px solid var(--border-dark);
            transition: all 0.3s ease;
        }
        
        .cart-item:hover {
            background: rgba(0, 255, 157, 0.02);
        }
        
        .cart-item:last-child {
            border-bottom: none;
        }
        
        .product-image-container {
            width: 110px;
            height: 110px;
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid var(--border-dark);
            background: var(--secondary-dark);
            flex-shrink: 0;
        }
        
        .product-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }
        
        .cart-item:hover .product-image {
            transform: scale(1.05);
        }
        
        .product-info {
            flex: 1;
            padding-left: 1.5rem;
        }
        
        .product-title {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: var(--light-text);
        }
        
        .product-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 0.75rem;
        }
        
        .meta-item {
            color: var(--muted-text);
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }
        
        .product-actions {
            display: flex;
            gap: 1rem;
            margin-top: 0.5rem;
        }
        
        .product-actions a {
            font-size: 0.85rem;
            text-decoration: none;
            transition: all 0.2s ease;
        }
        
        .product-actions .remove-link {
            color: #ff6b8b;
        }
        
        .product-actions .remove-link:hover {
            color: #ff4757;
        }
        
        .product-actions .detail-link {
            color: var(--accent-green);
        }
        
        .product-actions .detail-link:hover {
            text-decoration: underline;
        }
        
        /* Price & Quantity */
        .price-container {
            text-align: center;
            min-width: 140px;
        }
        
        .price-label {
            display: block;
            color: var(--muted-text);
            font-size: 0.75rem;
            margin-bottom: 0.25rem;
        }
        
        .price-value {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--light-text);
        }
        
        .quantity-container {
            text-align: center;
            min-width: 140px;
        }
        
        .quantity-controls {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: var(--secondary-dark);
            border: 1px solid var(--border-dark);
            border-radius: 40px;
            padding: 0.25rem;
        }
        
        .quantity-btn {
            width: 34px;
            height: 34px;
            border: none;
            background: rgba(0, 255, 157, 0.1);
            color: var(--accent-green);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
        }
        
        .quantity-btn:hover {
            background: rgba(0, 255, 157, 0.2);
            transform: scale(1.05);
        }
        
        .quantity-input {
            width: 45px;
            text-align: center;
            background: transparent;
            border: none;
            color: var(--light-text);
            font-weight: 600;
            font-size: 1rem;
        }
        
        .subtotal-container {
            text-align: center;
            min-width: 140px;
        }
        
        .subtotal-value {
            font-size: 1.2rem;
            font-weight: 800;
            color: var(--accent-green);
        }
        
        /* Cart Actions */
        .cart-actions {
            padding: 1.5rem;
            background: var(--secondary-dark);
            border-top: 1px solid var(--border-dark);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }
        
        /* Order Summary */
        .order-summary-card {
            background: var(--card-dark);
            border: 1px solid var(--border-dark);
            border-radius: 24px;
            overflow: hidden;
            position: sticky;
            top: 100px;
            transition: all 0.3s ease;
        }
        
        .order-summary-card:hover {
            border-color: rgba(0, 255, 157, 0.2);
            box-shadow: var(--shadow-lg);
        }
        
        .summary-header {
            background: linear-gradient(135deg, rgba(0, 255, 157, 0.1), rgba(0, 198, 255, 0.05));
            padding: 1.5rem;
            border-bottom: 1px solid var(--border-dark);
        }
        
        .summary-header h5 {
            margin: 0;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .summary-body {
            padding: 1.5rem;
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 0.75rem 0;
            border-bottom: 1px solid var(--border-dark);
        }
        
        .summary-row:last-child {
            border-bottom: none;
        }
        
        .summary-total {
            font-size: 1.3rem;
            font-weight: 800;
            color: var(--accent-green);
        }
        
        .discount-badge {
            background: rgba(0, 255, 157, 0.15);
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 600;
            color: var(--accent-green);
        }
        
        /* Promo Code */
        .promo-section {
            margin: 1.5rem 0;
            padding: 1rem;
            background: var(--secondary-dark);
            border-radius: 16px;
        }
        
        .promo-input-group {
            display: flex;
            gap: 0.5rem;
        }
        
        .promo-input {
            flex: 1;
            background: var(--card-dark);
            border: 1px solid var(--border-dark);
            border-radius: 12px;
            padding: 0.75rem 1rem;
            color: var(--light-text);
            font-size: 0.9rem;
        }
        
        .promo-input:focus {
            outline: none;
            border-color: var(--accent-green);
        }
        
        .promo-btn {
            background: rgba(0, 255, 157, 0.1);
            border: 1px solid var(--accent-green);
            border-radius: 12px;
            padding: 0.75rem 1.25rem;
            color: var(--accent-green);
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        
        .promo-btn:hover {
            background: rgba(0, 255, 157, 0.2);
        }
        
        /* Payment Methods Mini */
        .payment-methods-mini {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin: 1.5rem 0;
        }
        
        .payment-icon-mini {
            width: 45px;
            height: 45px;
            background: var(--secondary-dark);
            border: 1px solid var(--border-dark);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            transition: all 0.2s ease;
        }
        
        .payment-icon-mini:hover {
            border-color: var(--accent-green);
            transform: translateY(-2px);
        }
        
        .payment-icon-mini.bca { color: #0066b3; }
        .payment-icon-mini.mandiri { color: #ff0000; }
        .payment-icon-mini.dana { color: #00b894; }
        .payment-icon-mini.gopay { color: #00a859; }
        .payment-icon-mini.qris { color: #4e73df; }
        
        /* Security Info */
        .security-info {
            background: rgba(0, 255, 157, 0.05);
            border-left: 4px solid var(--accent-green);
            padding: 1rem;
            border-radius: 0 12px 12px 0;
            margin-top: 1.5rem;
        }
        
        /* Help Card */
        .help-card {
            background: var(--secondary-dark);
            border: 1px solid var(--border-dark);
            border-radius: 20px;
            padding: 1.5rem;
            text-align: center;
            margin-top: 1.5rem;
        }
        
        /* Buttons */
        .btn-primary-custom {
            background: var(--gradient-primary);
            border: none;
            border-radius: 14px;
            padding: 14px 28px;
            color: #000;
            font-weight: 700;
            transition: all 0.3s ease;
        }
        
        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }
        
        .btn-outline-custom {
            background: transparent;
            border: 1px solid var(--border-dark);
            border-radius: 14px;
            padding: 12px 24px;
            color: var(--muted-text);
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-outline-custom:hover {
            border-color: var(--accent-green);
            color: var(--accent-green);
        }
        
        .btn-danger-custom {
            background: rgba(255, 71, 87, 0.1);
            border: 1px solid rgba(255, 71, 87, 0.3);
            border-radius: 14px;
            padding: 12px 24px;
            color: #ff6b8b;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-danger-custom:hover {
            background: rgba(255, 71, 87, 0.2);
            border-color: #ff4757;
            color: #ff4757;
        }
        
        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .cart-item {
            animation: fadeInUp 0.4s ease-out forwards;
            opacity: 0;
        }
        
        .cart-item:nth-child(1) { animation-delay: 0.05s; }
        .cart-item:nth-child(2) { animation-delay: 0.1s; }
        .cart-item:nth-child(3) { animation-delay: 0.15s; }
        .cart-item:nth-child(4) { animation-delay: 0.2s; }
        .cart-item:nth-child(5) { animation-delay: 0.25s; }
        
        /* Responsive */
        @media (max-width: 992px) {
            .order-summary-card {
                position: static;
                margin-top: 2rem;
            }
        }
        
        @media (max-width: 768px) {
            .page-title {
                font-size: 2rem;
            }
            
            .checkout-steps {
                gap: 1rem;
            }
            
            .step-label {
                display: none;
            }
            
            .cart-item {
                flex-direction: column;
                text-align: center;
            }
            
            .product-image-container {
                width: 100%;
                height: 200px;
                margin-bottom: 1rem;
            }
            
            .product-info {
                padding-left: 0;
                margin-bottom: 1rem;
            }
            
            .product-meta {
                justify-content: center;
            }
            
            .product-actions {
                justify-content: center;
            }
            
            .price-container,
            .quantity-container,
            .subtotal-container {
                margin: 0.75rem 0;
            }
            
            .cart-header {
                flex-direction: column;
                gap: 0.5rem;
                text-align: center;
            }
            
            .cart-actions {
                flex-direction: column;
            }
            
            .cart-actions .btn {
                width: 100%;
            }
        }
        
        @media (max-width: 576px) {
            .summary-body {
                padding: 1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <?php include 'navbar.php'; ?>
    
    <!-- Page Header -->
    <div class="page-header">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <h1 class="page-title">Keranjang Belanja</h1>
                    <p class="text-muted mb-0">Review dan kelola produk dalam keranjang Anda</p>
                </div>
            </div>
            
            <!-- Steps Indicator -->
            <div class="checkout-steps">
                <div class="step completed">
                    <div class="step-number"><span>1</span></div>
                    <div class="step-label">Keranjang</div>
                </div>
                <div class="step">
                    <div class="step-number"><span>2</span></div>
                    <div class="step-label">Checkout</div>
                </div>
                <div class="step">
                    <div class="step-number"><span>3</span></div>
                    <div class="step-label">Pembayaran</div>
                </div>
                <div class="step">
                    <div class="step-number"><span>4</span></div>
                    <div class="step-label">Selesai</div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Cart Section -->
    <div class="container py-5">
        <?php if(empty($keranjang)): ?>
        <!-- Empty Cart -->
        <div class="empty-cart">
            <div class="empty-cart-icon">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <h3 class="fw-bold mb-3">Keranjang Anda Kosong</h3>
            <p class="text-muted mb-4">
                Belum ada produk yang ditambahkan ke keranjang. Ayo mulai berbelanja!
            </p>
            <a href="produk.php" class="btn btn-primary-custom btn-lg">
                <i class="fas fa-shopping-bag me-2"></i>Mulai Belanja
            </a>
        </div>
        <?php else: ?>
        <div class="row g-4">
            <!-- Cart Items Column -->
            <div class="col-lg-8">
                <div class="cart-container">
                    <div class="cart-header">
                        <h5 class="cart-header-title">
                            <i class="fas fa-shopping-cart"></i>
                            Produk dalam Keranjang
                        </h5>
                        <div class="cart-count-badge">
                            <i class="fas fa-box me-1"></i> <?php echo count($keranjang); ?> Produk
                        </div>
                    </div>
                    
                    <?php foreach($keranjang as $id => $item): 
                        $subtotal = $item['harga'] * $item['jumlah'];
                    ?>
                    <div class="cart-item d-flex flex-column flex-md-row align-items-center">
                        <!-- Product Image & Info -->
                        <div class="d-flex flex-column flex-md-row align-items-start w-100">
                            <div class="product-image-container">
                                <img src="img/<?php echo $item['gambar']; ?>" 
                                     class="product-image" 
                                     alt="<?php echo $item['nama']; ?>"
                                     onerror="this.onerror=null; this.src='https://placehold.co/400x400?text=Product'">
                            </div>
                            
                            <div class="product-info">
                                <h5 class="product-title"><?php echo htmlspecialchars($item['nama']); ?></h5>
                                
                                <div class="product-meta">
                                    <span class="meta-item">
                                        <i class="fas fa-ruler-combined"></i> Size: <?php echo $item['ukuran']; ?>
                                    </span>
                                    <span class="meta-item">
                                        <i class="fas fa-tag"></i> <?php echo $item['kategori']; ?>
                                    </span>
                                </div>
                                
                                <div class="product-actions">
                                    <a href="proses.php?aksi=hapus_keranjang&id=<?php echo $id; ?>" 
                                       class="remove-link"
                                       onclick="return confirm('Hapus produk dari keranjang?')">
                                        <i class="fas fa-trash-alt me-1"></i>Hapus
                                    </a>
                                    <a href="detail_produk.php?id=<?php echo $id; ?>" 
                                       class="detail-link">
                                        <i class="fas fa-eye me-1"></i>Detail
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Price -->
                        <div class="price-container mt-3 mt-md-0">
                            <span class="price-label">Harga Satuan</span>
                            <div class="price-value">
                                Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?>
                            </div>
                        </div>
                        
                        <!-- Quantity -->
                        <div class="quantity-container mt-3 mt-md-0">
                            <span class="price-label">Jumlah</span>
                            <div class="quantity-controls">
                                <a href="proses.php?aksi=kurang_jumlah&id=<?php echo $id; ?>" 
                                   class="quantity-btn">
                                    <i class="fas fa-minus"></i>
                                </a>
                                <input type="text" class="quantity-input" 
                                       value="<?php echo $item['jumlah']; ?>" readonly>
                                <a href="proses.php?aksi=tambah_jumlah&id=<?php echo $id; ?>" 
                                   class="quantity-btn">
                                    <i class="fas fa-plus"></i>
                                </a>
                            </div>
                        </div>
                        
                        <!-- Subtotal -->
                        <div class="subtotal-container mt-3 mt-md-0">
                            <span class="price-label">Subtotal</span>
                            <div class="subtotal-value">
                                Rp <?php echo number_format($subtotal, 0, ',', '.'); ?>
                            </div>
                        </div>
                        
                        <!-- Remove Button (Mobile) -->
                        <div class="mt-3 d-md-none">
                            <button class="btn btn-sm btn-outline-danger w-100"
                                    onclick="if(confirm('Hapus produk dari keranjang?')) window.location.href='proses.php?aksi=hapus_keranjang&id=<?php echo $id; ?>'">
                                <i class="fas fa-trash-alt me-1"></i> Hapus
                            </button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    
                    <!-- Cart Actions -->
                    <div class="cart-actions">
                        <a href="produk.php" class="btn-outline-custom">
                            <i class="fas fa-arrow-left me-2"></i>Lanjut Belanja
                        </a>
                        <a href="proses.php?aksi=kosongkan_keranjang" 
                           class="btn-danger-custom"
                           onclick="return confirm('Apakah Anda yakin ingin mengosongkan keranjang?')">
                            <i class="fas fa-trash-alt me-2"></i>Kosongkan Keranjang
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Order Summary Column -->
            <div class="col-lg-4">
                <div class="order-summary-card">
                    <div class="summary-header">
                        <h5>
                            <i class="fas fa-receipt" style="color: var(--accent-green);"></i>
                            Ringkasan Belanja
                        </h5>
                    </div>
                    
                    <div class="summary-body">
                        <div class="summary-row">
                            <span>Total Barang</span>
                            <span class="fw-bold"><?php echo $total_items; ?> item</span>
                        </div>
                        <div class="summary-row">
                            <span>Subtotal</span>
                            <span>Rp <?php echo number_format($total, 0, ',', '.'); ?></span>
                        </div>
                        <div class="summary-row">
                            <span>Ongkos Kirim</span>
                            <span class="text-success">Gratis</span>
                        </div>
                        <?php if($diskon > 0): ?>
                        <div class="summary-row">
                            <span>
                                Diskon 
                                <span class="discount-badge ms-2">Min. Belanja 200k</span>
                            </span>
                            <span class="text-success">- Rp <?php echo number_format($diskon, 0, ',', '.'); ?></span>
                        </div>
                        <?php endif; ?>
                        <div class="summary-row pt-2 mt-2 border-top border-secondary">
                            <span class="fw-bold fs-5">Total Pembayaran</span>
                            <span class="summary-total">
                                Rp <?php echo number_format($total_setelah_diskon, 0, ',', '.'); ?>
                            </span>
                        </div>
                    </div>
                    
                    <!-- Promo Code -->
                    <div class="promo-section">
                        <label class="form-label fw-bold mb-2">
                            <i class="fas fa-ticket-alt me-1" style="color: var(--accent-green);"></i>
                            Kode Promo
                        </label>
                        <div class="promo-input-group">
                            <input type="text" class="promo-input" id="promoCode" placeholder="Masukkan kode promo">
                            <button class="promo-btn" id="applyPromoBtn">
                                <i class="fas fa-check"></i> Terapkan
                            </button>
                        </div>
                        <div class="text-muted small mt-2">
                            <i class="fas fa-info-circle"></i> Gunakan kode "I1HAMG4NT3NG" untuk diskon 10% (min. 300k)
                        </div>
                    </div>
                    
                    <!-- Checkout Button -->
                    <div class="px-3 pb-3">
                        <a href="checkout.php" class="btn btn-primary-custom w-100 py-3 mb-3">
                            <i class="fas fa-shopping-bag me-2"></i>Lanjut ke Checkout
                            <i class="fas fa-chevron-right ms-2"></i>
                        </a>
                        
                        <!-- Payment Methods Mini -->
                        <div class="payment-methods-mini">
                            <div class="payment-icon-mini qris" title="QRIS">
                                <i class="fas fa-qrcode"></i>
                            </div>
                            <div class="payment-icon-mini dana" title="DANA">
                                <i class="fas fa-wallet"></i>
                            </div>
                            <div class="payment-icon-mini gopay" title="GoPay">
                                <i class="fab fa-google-pay"></i>
                            </div>
                            <div class="payment-icon-mini bca" title="BCA">
                                <i class="fas fa-university"></i>
                            </div>
                            <div class="payment-icon-mini mandiri" title="Mandiri">
                                <i class="fas fa-university"></i>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Security Info -->
                    <div class="px-3 pb-3">
                        <div class="security-info">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-shield-alt fa-2x me-3" style="color: var(--accent-green);"></i>
                                <div>
                                    <h6 class="fw-bold mb-0">Pembayaran 100% Aman</h6>
                                    <small class="text-muted">Transaksi Anda terenkripsi dan aman</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Need Help -->
                <div class="help-card">
                    <div class="help-icon mb-3" style="font-size: 2.5rem; color: var(--accent-green);">
                        <i class="fas fa-headset"></i>
                    </div>
                    <h6 class="fw-bold mb-2">Butuh Bantuan?</h6>
                    <p class="text-muted small mb-3">
                        Hubungi customer service kami
                    </p>
                    <a href="https://wa.me/6281385727874" 
                       target="_blank" 
                       class="btn btn-outline-success btn-sm">
                        <i class="fab fa-whatsapp me-2"></i>Chat WhatsApp
                    </a>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
    
    <!-- Footer -->
    <?php include 'footer.php'; ?>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Promo Code functionality
        const promoBtn = document.getElementById('applyPromoBtn');
        const promoInput = document.getElementById('promoCode');
        let voucherApplied = false;
        let originalTotal = <?php echo $total_setelah_diskon; ?>;
        let voucherDiscount = 0;
        
        promoBtn?.addEventListener('click', function() {
            const code = promoInput.value.trim().toUpperCase();
            
            if (!code) {
                showNotification('Masukkan kode promo terlebih dahulu!', 'warning');
                return;
            }
            
            if (voucherApplied) {
                showNotification('Kode promo sudah diterapkan!', 'info');
                return;
            }
            
            if (code === 'I1HAMG4NT3NG') {
                if (originalTotal >= 300000) {
                    voucherDiscount = Math.floor(originalTotal * 0.1);
                    const newTotal = originalTotal - voucherDiscount;
                    
                    // Update total display
                    const totalElement = document.querySelector('.summary-total');
                    const totalRow = document.querySelector('.summary-row:last-child .fw-bold');
                    
                    if (totalElement) {
                        totalElement.textContent = `Rp ${newTotal.toLocaleString('id-ID')}`;
                    }
                    
                    // Add discount row if not exists
                    const summaryBody = document.querySelector('.summary-body');
                    const existingDiscountRow = document.querySelector('.discount-row');
                    
                    if (!existingDiscountRow) {
                        const discountRow = document.createElement('div');
                        discountRow.className = 'summary-row discount-row';
                        discountRow.innerHTML = `
                            <span>Diskon (10%) <span class="discount-badge ms-2">Kode I1HAMG4NT3NG</span></span>
                            <span class="text-success">- Rp ${voucherDiscount.toLocaleString('id-ID')}</span>
                        `;
                        const subtotalRow = document.querySelector('.summary-row:nth-child(2)');
                        if (subtotalRow) {
                            subtotalRow.insertAdjacentElement('afterend', discountRow);
                        }
                    }
                    
                    voucherApplied = true;
                    promoBtn.innerHTML = '<i class="fas fa-check"></i> Terapkan';
                    promoBtn.style.background = 'rgba(0, 255, 157, 0.2)';
                    promoInput.disabled = true;
                    
                    showNotification('✅ Kode promo berhasil! Diskon 10% telah diterapkan.', 'success');
                } else {
                    showNotification('Minimal belanja Rp 300.000 untuk menggunakan kode ini!', 'warning');
                }
            } else {
                showNotification('Kode promo tidak valid!', 'error');
            }
        });
        
        // Quantity update animation
        const quantityBtns = document.querySelectorAll('.quantity-btn');
        
        quantityBtns.forEach(btn => {
            btn.addEventListener('click', function(e) {
                // Show loading animation
                const originalHTML = this.innerHTML;
                this.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                
                setTimeout(() => {
                    this.innerHTML = originalHTML;
                }, 300);
            });
        });
        
        // Notification system
        function showNotification(message, type = 'info') {
            const notification = document.createElement('div');
            notification.className = 'position-fixed top-0 end-0 p-3';
            notification.style.zIndex = '9999';
            notification.style.animation = 'fadeInUp 0.3s ease-out';
            
            const bgColor = type === 'success' ? 'linear-gradient(135deg, #00ff9d, #00cc7d)' :
                            type === 'warning' ? 'linear-gradient(135deg, #ffcc00, #ffaa00)' :
                            type === 'error' ? 'linear-gradient(135deg, #ff4757, #cc2c4c)' :
                            'linear-gradient(135deg, #00c6ff, #0099cc)';
            
            const textColor = type === 'warning' ? '#000' : '#fff';
            
            notification.innerHTML = `
                <div class="d-flex align-items-center gap-3 p-3 rounded-3 shadow-lg" style="background: ${bgColor}; color: ${textColor}; min-width: 280px;">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'warning' ? 'exclamation-triangle' : type === 'error' ? 'times-circle' : 'info-circle'} fa-lg"></i>
                    <span>${message}</span>
                    <button class="btn-close btn-close-${textColor === '#fff' ? 'white' : ''}" onclick="this.parentElement.parentElement.remove()"></button>
                </div>
            `;
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.remove();
            }, 4000);
        }
        
        // Animate elements on scroll
        const animatedElements = document.querySelectorAll('.cart-container, .order-summary-card');
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, { threshold: 0.1 });
        
        animatedElements.forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(20px)';
            el.style.transition = 'all 0.5s ease-out';
            observer.observe(el);
        });
    });
    </script>
</body>
</html>