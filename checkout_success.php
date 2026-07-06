<?php
include 'koneksi.php';

// Cek jika ada pesanan_id di session
if(!isset($_SESSION['pesanan_id'])) {
    header("Location: index.php");
    exit();
}

$pesanan_id = $_SESSION['pesanan_id'];

// Ambil data pesanan
$query = "SELECT p.*, u.nama_lengkap, u.email, u.telepon 
          FROM pesanan p 
          JOIN users u ON p.user_id = u.id 
          WHERE p.id = $pesanan_id";
$result = mysqli_query($koneksi, $query);
$pesanan = mysqli_fetch_assoc($result);

// Ambil detail pesanan
$detail_query = "SELECT dp.*, pr.nama, pr.gambar 
                 FROM detail_pesanan dp 
                 JOIN produk pr ON dp.produk_id = pr.id 
                 WHERE dp.pesanan_id = $pesanan_id";
$detail_result = mysqli_query($koneksi, $detail_query);

// Hitung total items
$total_items = 0;
while($detail = mysqli_fetch_assoc($detail_result)) {
    $total_items += $detail['jumlah'];
}
mysqli_data_seek($detail_result, 0);

// Hapus pesanan_id dari session setelah ditampilkan
unset($_SESSION['pesanan_id']);
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Berhasil - BoyFurtune Archive</title>
    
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
            min-height: 100vh;
            padding: 40px 0;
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
        
        /* Success Container */
        .success-container {
            max-width: 1000px;
            width: 100%;
            margin: 0 auto;
        }
        
        /* Success Card */
        .success-card {
            background: var(--card-dark);
            border: 1px solid var(--border-dark);
            border-radius: 32px;
            overflow: hidden;
            box-shadow: var(--shadow-xl);
            transition: all 0.3s ease;
        }
        
        .success-card:hover {
            border-color: rgba(0, 255, 157, 0.2);
        }
        
        /* Success Header */
        .success-header {
            background: linear-gradient(135deg, rgba(0, 255, 157, 0.1), rgba(0, 198, 255, 0.05));
            padding: 3rem 2rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .success-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(0, 255, 157, 0.15) 0%, transparent 70%);
            border-radius: 50%;
        }
        
        .success-header::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -10%;
            width: 250px;
            height: 250px;
            background: radial-gradient(circle, rgba(0, 198, 255, 0.1) 0%, transparent 70%);
            border-radius: 50%;
        }
        
        .success-icon {
            width: 100px;
            height: 100px;
            background: var(--gradient-primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 3rem;
            color: #000;
            box-shadow: var(--shadow-lg);
            animation: pulse 2s infinite;
            position: relative;
            z-index: 2;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(0, 255, 157, 0.4); }
            50% { transform: scale(1.05); box-shadow: 0 0 0 15px rgba(0, 255, 157, 0); }
            100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(0, 255, 157, 0); }
        }
        
        .success-header h1 {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            background: linear-gradient(135deg, var(--light-text) 0%, var(--accent-green) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            position: relative;
            z-index: 2;
        }
        
        .order-number {
            background: rgba(0, 255, 157, 0.1);
            border: 1px solid var(--accent-green);
            color: var(--accent-green);
            padding: 0.75rem 1.5rem;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1.1rem;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            margin-top: 1rem;
            backdrop-filter: blur(10px);
            position: relative;
            z-index: 2;
        }
        
        /* Steps Indicator */
        .success-steps {
            display: flex;
            justify-content: center;
            gap: 2rem;
            margin-top: 2rem;
            position: relative;
            z-index: 2;
        }
        
        .step {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            opacity: 0.5;
        }
        
        .step.completed {
            opacity: 1;
        }
        
        .step-number {
            width: 36px;
            height: 36px;
            background: var(--card-dark);
            border: 2px solid var(--border-dark);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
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
            font-size: 0.85rem;
            font-weight: 600;
        }
        
        /* Success Body */
        .success-body {
            padding: 2.5rem;
        }
        
        /* Email Notice */
        .email-notice {
            background: linear-gradient(135deg, rgba(0, 255, 157, 0.08), rgba(0, 198, 255, 0.03));
            border-left: 4px solid var(--accent-green);
            border-radius: 16px;
            padding: 1.25rem;
            margin-bottom: 2rem;
        }
        
        /* Summary Card */
        .summary-card {
            background: var(--secondary-dark);
            border: 1px solid var(--border-dark);
            border-radius: 24px;
            overflow: hidden;
            margin-bottom: 2rem;
        }
        
        .summary-header {
            padding: 1.5rem;
            border-bottom: 1px solid var(--border-dark);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }
        
        .summary-title {
            font-size: 1.25rem;
            font-weight: 700;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .summary-title i {
            color: var(--accent-green);
        }
        
        .order-date {
            color: var(--muted-text);
            font-size: 0.85rem;
        }
        
        /* Order Items */
        .order-items {
            padding: 0 1.5rem;
        }
        
        .order-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem 0;
            border-bottom: 1px solid var(--border-dark);
        }
        
        .order-item:last-child {
            border-bottom: none;
        }
        
        .item-image {
            width: 70px;
            height: 70px;
            border-radius: 16px;
            object-fit: cover;
            border: 1px solid var(--border-dark);
        }
        
        .item-details {
            flex: 1;
        }
        
        .item-name {
            font-weight: 600;
            margin-bottom: 0.25rem;
        }
        
        .item-meta {
            color: var(--muted-text);
            font-size: 0.8rem;
        }
        
        .item-total {
            font-weight: 700;
            color: var(--accent-green);
        }
        
        /* Order Total */
        .order-total {
            padding: 1.5rem;
            background: rgba(0, 255, 157, 0.03);
            border-top: 1px solid var(--border-dark);
        }
        
        .total-row {
            display: flex;
            justify-content: space-between;
            padding: 0.5rem 0;
        }
        
        .total-row:last-child {
            border-top: 1px solid var(--border-dark);
            margin-top: 0.5rem;
            padding-top: 1rem;
            font-size: 1.2rem;
            font-weight: 800;
            color: var(--accent-green);
        }
        
        /* Delivery Card */
        .delivery-card {
            background: var(--secondary-dark);
            border: 1px solid var(--border-dark);
            border-radius: 24px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .delivery-title {
            font-weight: 700;
            margin-bottom: 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .delivery-title i {
            color: var(--accent-green);
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
        }
        
        .info-label {
            color: var(--muted-text);
            font-size: 0.8rem;
            margin-bottom: 0.25rem;
        }
        
        .info-value {
            font-weight: 500;
        }
        
        /* Steps Card */
        .steps-card {
            background: var(--secondary-dark);
            border: 1px solid var(--border-dark);
            border-radius: 24px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .steps-title {
            font-weight: 700;
            margin-bottom: 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .steps-title i {
            color: var(--accent-green);
        }
        
        .steps-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .step-item {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            margin-bottom: 1.25rem;
            padding-bottom: 1.25rem;
            border-bottom: 1px solid var(--border-dark);
        }
        
        .step-item:last-child {
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: none;
        }
        
        .step-num {
            width: 32px;
            height: 32px;
            background: var(--gradient-primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: #000;
            flex-shrink: 0;
        }
        
        .step-content h6 {
            font-weight: 600;
            margin-bottom: 0.25rem;
        }
        
        .step-content p {
            color: var(--muted-text);
            margin: 0;
            font-size: 0.85rem;
        }
        
        /* Action Buttons */
        .action-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 2rem;
        }
        
        .action-btn {
            flex: 1;
            padding: 1rem;
            border-radius: 16px;
            font-weight: 700;
            text-decoration: none;
            text-align: center;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        
        .btn-primary-custom {
            background: var(--gradient-primary);
            color: #000;
        }
        
        .btn-primary-custom:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-lg);
            color: #000;
        }
        
        .btn-outline-custom {
            background: transparent;
            border: 2px solid var(--accent-green);
            color: var(--accent-green);
        }
        
        .btn-outline-custom:hover {
            background: rgba(0, 255, 157, 0.1);
            transform: translateY(-3px);
        }
        
        /* Support Card */
        .support-card {
            background: linear-gradient(135deg, rgba(0, 255, 157, 0.05), rgba(0, 198, 255, 0.02));
            border: 1px solid var(--border-dark);
            border-radius: 24px;
            padding: 1.5rem;
            text-align: center;
        }
        
        .support-icon {
            width: 60px;
            height: 60px;
            background: rgba(0, 255, 157, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 1.5rem;
            color: var(--accent-green);
        }
        
        /* Countdown */
        .countdown-box {
            text-align: center;
            margin-top: 1.5rem;
            padding: 1rem;
            background: rgba(0, 255, 157, 0.05);
            border-radius: 16px;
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
        
        .fade-in-up {
            animation: fadeInUp 0.5s ease-out forwards;
        }
        
        /* Confetti Canvas */
        #confetti-canvas {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 9999;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            body {
                padding: 20px 0;
            }
            
            .success-header {
                padding: 2rem 1rem;
            }
            
            .success-icon {
                width: 80px;
                height: 80px;
                font-size: 2.5rem;
            }
            
            .success-header h1 {
                font-size: 1.8rem;
            }
            
            .success-steps {
                gap: 0.5rem;
            }
            
            .step-label {
                display: none;
            }
            
            .success-body {
                padding: 1.5rem;
            }
            
            .summary-header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .info-grid {
                grid-template-columns: 1fr;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .order-item {
                flex-direction: column;
                text-align: center;
            }
            
            .item-image {
                margin: 0 auto;
            }
        }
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
    <!-- Confetti Canvas -->
    <canvas id="confetti-canvas"></canvas>
    
    <div class="container">
        <div class="success-container">
            <div class="success-card" data-aos="fade-up" data-aos-duration="800">
                <!-- Success Header -->
                <div class="success-header">
                    <div class="success-icon">
                        <i class="fas fa-check"></i>
                    </div>
                    <h1>Pembayaran Berhasil!</h1>
                    <p class="text-muted mb-3">Pesanan Anda telah dikonfirmasi dan sedang diproses</p>
                    <div class="order-number">
                        <i class="fas fa-receipt"></i>
                        ORDER #<?php echo str_pad($pesanan_id, 6, '0', STR_PAD_LEFT); ?>
                    </div>
                    
                    <!-- Steps Indicator -->
                    <div class="success-steps">
                        <div class="step completed">
                            <div class="step-number"><span>1</span></div>
                            <div class="step-label">Keranjang</div>
                        </div>
                        <div class="step completed">
                            <div class="step-number"><span>2</span></div>
                            <div class="step-label">Checkout</div>
                        </div>
                        <div class="step completed">
                            <div class="step-number"><span>3</span></div>
                            <div class="step-label">Pembayaran</div>
                        </div>
                        <div class="step completed">
                            <div class="step-number"><span>4</span></div>
                            <div class="step-label">Selesai</div>
                        </div>
                    </div>
                </div>
                
                <!-- Success Body -->
                <div class="success-body">
                    <!-- Email Confirmation -->
                    <div class="email-notice" data-aos="fade-up" data-aos-duration="600" data-aos-delay="100">
                        <div class="d-flex align-items-center gap-3">
                            <i class="fas fa-envelope fa-2x" style="color: var(--accent-green);"></i>
                            <div>
                                <strong>Konfirmasi email telah dikirim</strong>
                                <div class="text-muted small">Cek inbox atau spam folder untuk detail pesanan lengkap</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Order Summary -->
                    <div class="summary-card" data-aos="fade-up" data-aos-duration="600" data-aos-delay="150">
                        <div class="summary-header">
                            <h3 class="summary-title">
                                <i class="fas fa-receipt"></i> Ringkasan Pesanan
                            </h3>
                            <div class="order-date">
                                <i class="fas fa-calendar-alt"></i>
                                <?php echo date('d M Y, H:i', strtotime($pesanan['created_at'])); ?>
                            </div>
                        </div>
                        
                        <!-- Order Items -->
                        <div class="order-items">
                            <h6 class="fw-bold mb-3">Produk yang Dipesan (<?php echo $total_items; ?> item)</h6>
                            <?php while($detail = mysqli_fetch_assoc($detail_result)): ?>
                            <div class="order-item">
                                <img src="img/<?php echo $detail['gambar']; ?>" 
                                     class="item-image" 
                                     alt="<?php echo $detail['nama']; ?>"
                                     onerror="this.onerror=null; this.src='https://placehold.co/200x200?text=Product'">
                                <div class="item-details">
                                    <div class="item-name"><?php echo $detail['nama']; ?></div>
                                    <div class="item-meta">
                                        <?php echo $detail['jumlah']; ?> x Rp <?php echo number_format($detail['harga_satuan'], 0, ',', '.'); ?>
                                    </div>
                                </div>
                                <div class="item-total">
                                    Rp <?php echo number_format($detail['subtotal'], 0, ',', '.'); ?>
                                </div>
                            </div>
                            <?php endwhile; ?>
                        </div>
                        
                        <!-- Order Total -->
                        <div class="order-total">
                            <div class="total-row">
                                <span>Subtotal</span>
                                <span>Rp <?php echo number_format($pesanan['total'], 0, ',', '.'); ?></span>
                            </div>
                            <div class="total-row">
                                <span>Biaya Pengiriman</span>
                                <span class="text-success">Gratis</span>
                            </div>
                            <div class="total-row">
                                <span>Total Pembayaran</span>
                                <span>Rp <?php echo number_format($pesanan['total'], 0, ',', '.'); ?></span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Delivery Information -->
                    <div class="delivery-card" data-aos="fade-up" data-aos-duration="600" data-aos-delay="200">
                        <h4 class="delivery-title">
                            <i class="fas fa-truck"></i> Informasi Pengiriman
                        </h4>
                        <div class="info-grid">
                            <div>
                                <div class="info-item">
                                    <div class="info-label">Nama Penerima</div>
                                    <div class="info-value"><?php echo htmlspecialchars($pesanan['nama_penerima']); ?></div>
                                </div>
                                <div class="info-item">
                                    <div class="info-label">Telepon</div>
                                    <div class="info-value"><?php echo $pesanan['telepon']; ?></div>
                                </div>
                            </div>
                            <div>
                                <div class="info-item">
                                    <div class="info-label">Alamat Pengiriman</div>
                                    <div class="info-value"><?php echo nl2br(htmlspecialchars($pesanan['alamat'])); ?></div>
                                </div>
                                <?php if($pesanan['catatan']): ?>
                                <div class="info-item">
                                    <div class="info-label">Catatan</div>
                                    <div class="info-value"><?php echo htmlspecialchars($pesanan['catatan']); ?></div>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Next Steps -->
                    <div class="steps-card" data-aos="fade-up" data-aos-duration="600" data-aos-delay="250">
                        <h4 class="steps-title">
                            <i class="fas fa-list-check"></i> Langkah Selanjutnya
                        </h4>
                        <ul class="steps-list">
                            <li class="step-item">
                                <div class="step-num">1</div>
                                <div class="step-content">
                                    <h6>Konfirmasi Pembayaran</h6>
                                    <p>Pembayaran Anda sedang diverifikasi (1-2 jam kerja)</p>
                                </div>
                            </li>
                            <li class="step-item">
                                <div class="step-num">2</div>
                                <div class="step-content">
                                    <h6>Pesanan Diproses</h6>
                                    <p>Pesanan akan dipacking dan disiapkan untuk dikirim (1x24 jam)</p>
                                </div>
                            </li>
                            <li class="step-item">
                                <div class="step-num">3</div>
                                <div class="step-content">
                                    <h6>Pesanan Dikirim</h6>
                                    <p>Anda akan menerima notifikasi pengiriman via WhatsApp</p>
                                </div>
                            </li>
                            <li class="step-item">
                                <div class="step-num">4</div>
                                <div class="step-content">
                                    <h6>Pesanan Diterima</h6>
                                    <p>Konfirmasi penerimaan di halaman pesanan Anda</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="action-buttons" data-aos="fade-up" data-aos-duration="600" data-aos-delay="300">
                        <a href="pesanan_saya.php" class="action-btn btn-primary-custom">
                            <i class="fas fa-shopping-bag"></i> Lihat Pesanan Saya
                        </a>
                        <a href="index.php" class="action-btn btn-outline-custom">
                            <i class="fas fa-home"></i> Kembali ke Beranda
                        </a>
                        <a href="produk.php" class="action-btn btn-outline-custom">
                            <i class="fas fa-shopping-bag"></i> Lanjut Belanja
                        </a>
                    </div>
                    
                    <!-- Support Card -->
                    <div class="support-card" data-aos="fade-up" data-aos-duration="600" data-aos-delay="350">
                        <div class="support-icon">
                            <i class="fas fa-headset"></i>
                        </div>
                        <h5 class="fw-bold mb-2">Butuh Bantuan?</h5>
                        <p class="text-muted small mb-3">Tim support kami siap membantu 24/7</p>
                        <div class="d-flex justify-content-center gap-2">
                            <a href="https://wa.me/6281385727874" 
                               target="_blank" 
                               class="btn btn-sm" 
                               style="background: linear-gradient(135deg, #25D366, #128C7E); color: #fff; border: none;">
                                <i class="fab fa-whatsapp me-2"></i> WhatsApp
                            </a>
                            <button class="btn btn-sm btn-outline-secondary" onclick="shareOrder()">
                                <i class="fas fa-share-alt me-2"></i> Bagikan
                            </button>
                        </div>
                    </div>
                    
                    <!-- Countdown Redirect -->
                    <div class="countdown-box" id="countdownBox" style="display: none;">
                        <div class="text-muted small">
                            <i class="fas fa-clock me-1"></i>
                            Mengarahkan ke halaman pesanan dalam <span id="countdown">10</span> detik
                            <a href="pesanan_saya.php" class="ms-2 text-success">(Lewati)</a>
                        </div>
                    </div>
                    
                    <!-- Order Status Note -->
                    <div class="text-center mt-4">
                        <p class="text-muted small mb-0">
                            <i class="fas fa-info-circle me-1"></i>
                            Status pesanan dapat dilacak di halaman 
                            <a href="pesanan_saya.php" class="text-decoration-none text-success">Pesanan Saya</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- AOS Animation JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <!-- Canvas Confetti -->
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1"></script>
    
    <script>
    // Initialize AOS
    AOS.init({
        duration: 800,
        once: true,
        offset: 50,
        easing: 'ease-in-out'
    });
    
    // Confetti Effect
    function launchConfetti() {
        canvasConfetti({
            particleCount: 150,
            spread: 70,
            origin: { y: 0.6 },
            colors: ['#00ff9d', '#00c6ff', '#ffffff']
        });
        
        setTimeout(() => {
            canvasConfetti({
                particleCount: 100,
                spread: 100,
                origin: { y: 0.5, x: 0.3 },
                colors: ['#00ff9d', '#00cc7d']
            });
        }, 200);
        
        setTimeout(() => {
            canvasConfetti({
                particleCount: 100,
                spread: 100,
                origin: { y: 0.5, x: 0.7 },
                colors: ['#00c6ff', '#00ff9d']
            });
        }, 400);
        
        setTimeout(() => {
            canvasConfetti({
                particleCount: 200,
                spread: 120,
                origin: { y: 0.7 },
                startVelocity: 15,
                colors: ['#00ff9d', '#00c6ff', '#ffffff', '#ffd700']
            });
        }, 600);
    }
    
    // Trigger confetti on page load
    setTimeout(launchConfetti, 300);
    
    // Print invoice function
    function printInvoice() {
        const printWindow = window.open('', '_blank');
        printWindow.document.write(`
            <html>
            <head>
                <title>Invoice #<?php echo str_pad($pesanan_id, 6, '0', STR_PAD_LEFT); ?></title>
                <style>
                    body { font-family: Arial, sans-serif; padding: 20px; }
                    .invoice-header { text-align: center; margin-bottom: 30px; }
                    .invoice-header h1 { color: #00ff9d; }
                    table { width: 100%; border-collapse: collapse; margin: 20px 0; }
                    th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                    th { background-color: #f2f2f2; }
                    .total { font-weight: bold; font-size: 1.2em; }
                    .thank-you { text-align: center; margin-top: 30px; }
                    @media print {
                        button { display: none; }
                    }
                </style>
            </head>
            <body>
                <div class="invoice-header">
                    <h1>BOYFURTUNE ARCHIVE</h1>
                    <h2>INVOICE</h2>
                    <p>Order #<?php echo str_pad($pesanan_id, 6, '0', STR_PAD_LEFT); ?></p>
                    <p>Tanggal: <?php echo date('d/m/Y H:i'); ?></p>
                </div>
                <div class="invoice-details">
                    <h3>Detail Pesanan</h3>
                    <table>
                        <tr><th>Produk</th><th>Jumlah</th><th>Harga</th><th>Subtotal</th></tr>
                        <?php 
                        mysqli_data_seek($detail_result, 0);
                        while($item = mysqli_fetch_assoc($detail_result)): 
                        ?>
                        <tr>
                            <td><?php echo $item['nama']; ?></td>
                            <td><?php echo $item['jumlah']; ?></td>
                            <td>Rp <?php echo number_format($item['harga_satuan'], 0, ',', '.'); ?></td>
                            <td>Rp <?php echo number_format($item['subtotal'], 0, ',', '.'); ?></td>
                        </tr>
                        <?php endwhile; ?>
                        <tr class="total">
                            <td colspan="3" align="right"><strong>Total</strong></td>
                            <td><strong>Rp <?php echo number_format($pesanan['total'], 0, ',', '.'); ?></strong></td>
                        </tr>
                    </table>
                </div>
                <div class="thank-you">
                    <p>Terima kasih telah berbelanja di BoyFurtune Archive!</p>
                    <p>BoyFurtune Archive - Premium Sustainable Fashion</p>
                </div>
                <button onclick="window.print()">Cetak</button>
                <button onclick="window.close()">Tutup</button>
            </body>
            </html>
        `);
        printWindow.document.close();
    }
    
    // Share order function
    function shareOrder() {
        const orderNumber = '<?php echo str_pad($pesanan_id, 6, '0', STR_PAD_LEFT); ?>';
        const total = 'Rp <?php echo number_format($pesanan['total'], 0, ',', '.'); ?>';
        const message = `🎉 Pesanan #${orderNumber} berhasil!\n\nTotal: ${total}\n\nTerima kasih telah berbelanja di BoyFurtune Archive!\n\n#BoyFurtuneArchive #SustainableFashion`;
        
        if (navigator.share) {
            navigator.share({
                title: 'Pesanan Berhasil - BoyFurtune Archive',
                text: message,
                url: window.location.href
            }).catch(() => {});
        } else {
            navigator.clipboard.writeText(message).then(() => {
                showToast('Detail pesanan berhasil disalin!', 'success');
            });
        }
    }
    
    // Add print button
    const actionButtons = document.querySelector('.action-buttons');
    if (actionButtons) {
        const printBtn = document.createElement('a');
        printBtn.href = '#';
        printBtn.className = 'action-btn btn-outline-custom';
        printBtn.innerHTML = '<i class="fas fa-print me-2"></i> Cetak Invoice';
        printBtn.onclick = function(e) {
            e.preventDefault();
            printInvoice();
        };
        actionButtons.appendChild(printBtn);
    }
    
    // Toast notification function
    function showToast(message, type = 'info') {
        const toast = document.createElement('div');
        toast.className = 'position-fixed bottom-0 end-0 p-3';
        toast.style.zIndex = '9999';
        toast.style.animation = 'fadeInUp 0.3s ease-out';
        
        const bgColor = type === 'success' ? 'linear-gradient(135deg, #00ff9d, #00cc7d)' :
                        type === 'error' ? 'linear-gradient(135deg, #ff4757, #cc2c4c)' :
                        'linear-gradient(135deg, #00c6ff, #0099cc)';
        
        toast.innerHTML = `
            <div class="d-flex align-items-center gap-3 p-3 rounded-3 shadow-lg" style="background: ${bgColor}; color: ${type === 'success' ? '#000' : '#fff'}; min-width: 280px;">
                <i class="fas fa-${type === 'success' ? 'check-circle' : 'info-circle'} fa-lg"></i>
                <span>${message}</span>
                <button class="btn-close btn-close-${type === 'success' ? '' : 'white'}" onclick="this.parentElement.parentElement.remove()"></button>
            </div>
        `;
        
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 4000);
    }
    
    // Auto redirect countdown
    setTimeout(() => {
        const countdownBox = document.getElementById('countdownBox');
        countdownBox.style.display = 'block';
        
        let seconds = 10;
        const countdownElement = document.getElementById('countdown');
        const interval = setInterval(() => {
            seconds--;
            countdownElement.textContent = seconds;
            if (seconds <= 0) {
                clearInterval(interval);
                window.location.href = 'pesanan_saya.php';
            }
        }, 1000);
    }, 8000);
    
    // Animate success icon pulsing
    const successIcon = document.querySelector('.success-icon');
    setInterval(() => {
        successIcon.style.animation = 'none';
        setTimeout(() => {
            successIcon.style.animation = 'pulse 2s infinite';
        }, 10);
    }, 4000);
    </script>
</body>
</html>