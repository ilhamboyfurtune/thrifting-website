<?php
session_start();
include 'koneksi.php';
include 'payment_methods.php';

if (!isset($_GET['order_id']) || !isset($_SESSION['user_id'])) {
    $_SESSION['error'] = "Akses ditolak!";
    header("Location: index.php");
    exit();
}

$order_id = intval($_GET['order_id']);
$user_id = $_SESSION['user_id'];

$query = "SELECT p.*, u.nama_lengkap, u.email, u.telepon 
          FROM pesanan p 
          JOIN users u ON p.user_id = u.id 
          WHERE p.id = $order_id AND p.user_id = $user_id";
$result = mysqli_query($koneksi, $query);

if (mysqli_num_rows($result) == 0) {
    $_SESSION['error'] = "Pesanan tidak ditemukan!";
    header("Location: pesanan_saya.php");
    exit();
}

$order = mysqli_fetch_assoc($result);

if ($order['status'] !== 'pending') {
    header("Location: checkout_success.php");
    exit();
}

$payment_method = isset($_GET['method']) ? clean_input($_GET['method']) : 'qris';
$method_info = PaymentMethods::getMethod($payment_method);

if (!$method_info) {
    $_SESSION['error'] = "Metode pembayaran tidak valid!";
    header("Location: checkout.php");
    exit();
}

$payment_expires = date('Y-m-d H:i:s', strtotime('+15 minutes'));
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - Order #<?php echo str_pad($order_id, 6, '0', STR_PAD_LEFT); ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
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
        
        /* Page Header */
        .page-header {
            text-align: center;
            margin-bottom: 40px;
            animation: fadeInUp 0.5s ease-out;
        }
        
        .order-badge {
            background: var(--gradient-primary);
            color: #000;
            padding: 10px 24px;
            border-radius: 50px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
            box-shadow: var(--shadow-md);
        }
        
        .page-title {
            font-size: 2.5rem;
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
        
        /* Payment Container */
        .payment-container {
            max-width: 1000px;
            width: 100%;
            margin: 0 auto;
        }
        
        /* Payment Card */
        .payment-card {
            background: var(--card-dark);
            border: 1px solid var(--border-dark);
            border-radius: 28px;
            overflow: hidden;
            box-shadow: var(--shadow-xl);
            transition: all 0.3s ease;
            animation: fadeInUp 0.5s ease-out 0.1s both;
        }
        
        .payment-card:hover {
            border-color: rgba(0, 255, 157, 0.3);
            box-shadow: var(--shadow-xl);
        }
        
        .payment-card-header {
            background: linear-gradient(135deg, rgba(0, 255, 157, 0.1), rgba(0, 198, 255, 0.05));
            padding: 2rem;
            text-align: center;
            border-bottom: 1px solid var(--border-dark);
        }
        
        .payment-method-icon {
            width: 80px;
            height: 80px;
            background: rgba(0, 255, 157, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 2.5rem;
        }
        
        .payment-card-header h2 {
            font-weight: 800;
            margin: 0;
            font-size: 1.8rem;
            color: var(--light-text);
        }
        
        .payment-card-body {
            padding: 2rem;
        }
        
        /* Payment Amount */
        .payment-amount {
            text-align: center;
            margin-bottom: 30px;
            padding: 1.5rem;
            background: var(--secondary-dark);
            border-radius: 20px;
        }
        
        .amount-label {
            color: var(--muted-text);
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 10px;
        }
        
        .amount-value {
            font-size: 3.5rem;
            font-weight: 800;
            color: var(--accent-green);
            line-height: 1;
        }
        
        /* Countdown */
        .countdown-container {
            background: rgba(255, 183, 77, 0.08);
            border: 1px solid rgba(255, 183, 77, 0.2);
            border-radius: 20px;
            padding: 1.5rem;
            text-align: center;
            margin-bottom: 30px;
        }
        
        .countdown-label {
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: var(--muted-text);
        }
        
        .countdown-timer {
            font-size: 3rem;
            font-weight: 800;
            color: #ffb74d;
            margin: 10px 0;
            font-family: 'Monaco', 'Courier New', monospace;
        }
        
        /* QR Container */
        .qr-container {
            background: #fff;
            border-radius: 24px;
            padding: 2rem;
            text-align: center;
            max-width: 400px;
            margin: 0 auto 30px;
            box-shadow: var(--shadow-lg);
        }
        
        .qr-code {
            width: 250px;
            height: 250px;
            margin: 0 auto 20px;
            display: block;
            object-fit: contain;
        }
        
        .merchant-info {
            color: #333;
            text-align: center;
        }
        
        .merchant-name {
            font-weight: 800;
            font-size: 1.1rem;
            margin-bottom: 10px;
        }
        
        /* Account Container */
        .account-container {
            background: linear-gradient(135deg, rgba(0, 255, 157, 0.05), rgba(0, 198, 255, 0.02));
            border: 1px solid var(--border-dark);
            border-radius: 20px;
            padding: 2rem;
            margin-bottom: 30px;
        }
        
        .account-number {
            font-size: 2rem;
            font-weight: 800;
            color: var(--accent-green);
            word-break: break-all;
            text-align: center;
            font-family: 'Monaco', 'Courier New', monospace;
            letter-spacing: 2px;
        }
        
        .account-name {
            text-align: center;
            font-size: 1.1rem;
            margin-top: 1rem;
        }
        
        /* Payment Steps */
        .payment-steps {
            background: var(--secondary-dark);
            border-radius: 20px;
            padding: 1.5rem;
            margin-bottom: 30px;
        }
        
        .steps-title {
            font-weight: 700;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--accent-green);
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
        
        .step-number-circle {
            width: 32px;
            height: 32px;
            background: var(--gradient-primary);
            color: #000;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            flex-shrink: 0;
        }
        
        .step-text {
            flex: 1;
        }
        
        .step-text strong {
            display: block;
            margin-bottom: 4px;
        }
        
        .step-text small {
            color: var(--muted-text);
            font-size: 0.85rem;
        }
        
        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 1rem;
            margin-top: 30px;
        }
        
        .btn-payment {
            flex: 1;
            padding: 1rem;
            border-radius: 16px;
            font-weight: 700;
            text-align: center;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            transition: all 0.3s ease;
            cursor: pointer;
            border: none;
            font-size: 1rem;
        }
        
        .btn-confirm {
            background: var(--gradient-primary);
            color: #000;
        }
        
        .btn-confirm:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }
        
        .btn-back {
            background: transparent;
            border: 1px solid var(--border-dark);
            color: var(--light-text);
        }
        
        .btn-back:hover {
            border-color: var(--accent-green);
            color: var(--accent-green);
            transform: translateX(-2px);
        }
        
        /* Copy Button */
        .copy-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            margin: 1rem 0;
        }
        
        .copy-btn {
            background: rgba(0, 255, 157, 0.1);
            border: 1px solid var(--accent-green);
            border-radius: 12px;
            padding: 0.5rem 1rem;
            color: var(--accent-green);
            font-size: 0.85rem;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        
        .copy-btn:hover {
            background: rgba(0, 255, 157, 0.2);
            transform: scale(1.02);
        }
        
        /* Payment Note */
        .payment-note {
            background: rgba(255, 183, 77, 0.08);
            border-left: 4px solid #ffb74d;
            padding: 1rem 1.25rem;
            border-radius: 12px;
            margin: 20px 0;
        }
        
        /* Support Section */
        .support-section {
            text-align: center;
            margin-top: 2rem;
            padding: 1.5rem;
            background: var(--secondary-dark);
            border-radius: 20px;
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
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.02); }
        }
        
        .pulse {
            animation: pulse 2s infinite;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            body {
                padding: 20px 0;
            }
            
            .page-title {
                font-size: 1.8rem;
            }
            
            .checkout-steps {
                gap: 1rem;
            }
            
            .step-label {
                display: none;
            }
            
            .amount-value {
                font-size: 2.5rem;
            }
            
            .countdown-timer {
                font-size: 2rem;
            }
            
            .qr-code {
                width: 200px;
                height: 200px;
            }
            
            .account-number {
                font-size: 1.3rem;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .payment-card-header h2 {
                font-size: 1.4rem;
            }
            
            .payment-method-icon {
                width: 60px;
                height: 60px;
                font-size: 1.8rem;
            }
        }
        
        @media (max-width: 576px) {
            .payment-card-body {
                padding: 1.5rem;
            }
            
            .step-item {
                gap: 0.75rem;
            }
            
            .step-number-circle {
                width: 28px;
                height: 28px;
                font-size: 0.9rem;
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
    <div class="container">
        <div class="payment-container">
            <!-- Page Header -->
            <div class="page-header">
                <div class="order-badge">
                    <i class="fas fa-receipt"></i>
                    ORDER #<?php echo str_pad($order_id, 6, '0', STR_PAD_LEFT); ?>
                </div>
                <h1 class="page-title">Pembayaran</h1>
                <p class="text-muted">Selesaikan pembayaran Anda dalam 15 menit</p>
            </div>
            
            <!-- Steps Indicator -->
            <div class="checkout-steps">
                <div class="step completed">
                    <div class="step-number"><span>1</span></div>
                    <div class="step-label">Keranjang</div>
                </div>
                <div class="step completed">
                    <div class="step-number"><span>2</span></div>
                    <div class="step-label">Checkout</div>
                </div>
                <div class="step active">
                    <div class="step-number"><span>3</span></div>
                    <div class="step-label">Pembayaran</div>
                </div>
                <div class="step">
                    <div class="step-number"><span>4</span></div>
                    <div class="step-label">Selesai</div>
                </div>
            </div>
            
            <!-- Payment Card -->
            <div class="payment-card">
                <div class="payment-card-header">
                    <div class="payment-method-icon">
                        <?php echo $method_info['icon']; ?>
                    </div>
                    <h2><?php echo $method_info['name']; ?></h2>
                    <p class="text-muted mb-0"><?php echo $method_info['description']; ?></p>
                </div>
                
                <div class="payment-card-body">
                    <!-- Payment Amount -->
                    <div class="payment-amount">
                        <div class="amount-label">TOTAL PEMBAYARAN</div>
                        <div class="amount-value">
                            Rp <?php echo number_format($order['total'], 0, ',', '.'); ?>
                        </div>
                        <?php if($method_info['fee'] > 0): ?>
                        <div class="text-warning small mt-2">
                            <i class="fas fa-info-circle"></i> Termasuk biaya admin Rp <?php echo number_format($method_info['fee'], 0, ',', '.'); ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Countdown Timer -->
                    <div class="countdown-container">
                        <div class="countdown-label">
                            <i class="fas fa-hourglass-half"></i> WAKA TU TERSISA
                        </div>
                        <div class="countdown-timer" id="countdownTimer">15:00</div>
                        <div class="text-muted small">
                            Berakhir: <?php echo date('H:i', strtotime($payment_expires)); ?> WIB
                        </div>
                    </div>
                    
                    <!-- QRIS Section -->
                    <?php if ($payment_method === 'qris'): ?>
                    <div class="qr-container">
                        <img src="img/qris.jpeg" class="qr-code" alt="QRIS" id="qrCodeImage">
                        <div class="merchant-info">
                            <div class="merchant-name"><?php echo $method_info['account_name']; ?></div>
                            <p class="mb-1"><strong>NMID:</strong> <?php echo $method_info['account_number']; ?></p>
                            <p class="mb-0 small"><?php echo $method_info['note']; ?></p>
                        </div>
                    </div>
                    
                    <div class="payment-steps">
                        <div class="steps-title">
                            <i class="fas fa-qrcode"></i> Cara Pembayaran QRIS
                        </div>
                        <div class="step-item">
                            <div class="step-number-circle">1</div>
                            <div class="step-text">
                                <strong>Buka Aplikasi</strong>
                                <small>Buka e-wallet atau mobile banking (DANA, GoPay, OVO, ShopeePay, dll)</small>
                            </div>
                        </div>
                        <div class="step-item">
                            <div class="step-number-circle">2</div>
                            <div class="step-text">
                                <strong>Pilih Scan QRIS</strong>
                                <small>Pilih menu "Scan QR" atau "QRIS" di aplikasi Anda</small>
                            </div>
                        </div>
                        <div class="step-item">
                            <div class="step-number-circle">3</div>
                            <div class="step-text">
                                <strong>Scan QR Code</strong>
                                <small>Arahkan kamera ke QR Code di atas</small>
                            </div>
                        </div>
                        <div class="step-item">
                            <div class="step-number-circle">4</div>
                            <div class="step-text">
                                <strong>Konfirmasi Pembayaran</strong>
                                <small>Periksa jumlah dan nama merchant, lalu konfirmasi</small>
                            </div>
                        </div>
                    </div>
                    
                    <!-- E-Wallet Section -->
                    <?php elseif (in_array($payment_method, ['dana', 'gopay', 'shopeepay', 'ovo'])): ?>
                    <div class="account-container">
                        <div class="text-center mb-3">
                            <i class="fas fa-wallet fa-2x" style="color: var(--accent-green);"></i>
                        </div>
                        <div class="account-number" id="accountNumber"><?php echo $method_info['account_number']; ?></div>
                        <div class="copy-wrapper">
                            <button class="copy-btn" onclick="copyToClipboard('<?php echo $method_info['account_number']; ?>')">
                                <i class="fas fa-copy"></i> Salin Nomor
                            </button>
                        </div>
                        <div class="account-name">
                            <strong>Atas Nama:</strong> <?php echo $method_info['account_name']; ?>
                        </div>
                        <div class="text-center mt-3">
                            <strong>Jumlah:</strong> Rp <?php echo number_format($order['total'], 0, ',', '.'); ?>
                        </div>
                    </div>
                    
                    <div class="payment-steps">
                        <div class="steps-title">
                            <i class="fas fa-mobile-alt"></i> Cara Pembayaran <?php echo $method_info['name']; ?>
                        </div>
                        <div class="step-item">
                            <div class="step-number-circle">1</div>
                            <div class="step-text">
                                <strong>Buka Aplikasi <?php echo $method_info['name']; ?></strong>
                                <small>Buka aplikasi <?php echo $method_info['name']; ?> di smartphone Anda</small>
                            </div>
                        </div>
                        <div class="step-item">
                            <div class="step-number-circle">2</div>
                            <div class="step-text">
                                <strong>Pilih Kirim Uang</strong>
                                <small>Pilih menu "Kirim Uang" atau "Transfer"</small>
                            </div>
                        </div>
                        <div class="step-item">
                            <div class="step-number-circle">3</div>
                            <div class="step-text">
                                <strong>Masukkan Data</strong>
                                <small>Nomor: <?php echo $method_info['account_number']; ?></small>
                                <small>Nama: <?php echo $method_info['account_name']; ?></small>
                                <small>Jumlah: Rp <?php echo number_format($order['total'], 0, ',', '.'); ?></small>
                            </div>
                        </div>
                        <div class="step-item">
                            <div class="step-number-circle">4</div>
                            <div class="step-text">
                                <strong>Konfirmasi Transfer</strong>
                                <small>Tambahkan keterangan "Order #<?php echo str_pad($order_id, 6, '0', STR_PAD_LEFT); ?>"</small>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Bank Transfer Section -->
                    <?php elseif (in_array($payment_method, ['seabank', 'bri', 'bjb'])): ?>
                    <div class="account-container">
                        <div class="text-center mb-3">
                            <i class="fas fa-university fa-2x" style="color: var(--accent-green);"></i>
                        </div>
                        <div class="account-number" id="accountNumber"><?php echo $method_info['account_number']; ?></div>
                        <div class="copy-wrapper">
                            <button class="copy-btn" onclick="copyToClipboard('<?php echo $method_info['account_number']; ?>')">
                                <i class="fas fa-copy"></i> Salin Rekening
                            </button>
                        </div>
                        <div class="account-name">
                            <strong>Atas Nama:</strong> <?php echo $method_info['account_name']; ?>
                        </div>
                        <div class="text-center mt-3">
                            <strong>Jumlah:</strong> Rp <?php echo number_format($order['total'], 0, ',', '.'); ?>
                        </div>
                    </div>
                    
                    <div class="payment-steps">
                        <div class="steps-title">
                            <i class="fas fa-university"></i> Cara Pembayaran <?php echo $method_info['name']; ?>
                        </div>
                        <div class="step-item">
                            <div class="step-number-circle">1</div>
                            <div class="step-text">
                                <strong>Buka Aplikasi <?php echo $method_info['name']; ?></strong>
                                <small>Buka mobile banking atau datang ke ATM terdekat</small>
                            </div>
                        </div>
                        <div class="step-item">
                            <div class="step-number-circle">2</div>
                            <div class="step-text">
                                <strong>Pilih Transfer</strong>
                                <small>Pilih menu "Transfer" dan pilih rekening tujuan</small>
                            </div>
                        </div>
                        <div class="step-item">
                            <div class="step-number-circle">3</div>
                            <div class="step-text">
                                <strong>Masukkan Data</strong>
                                <small>Rekening: <?php echo $method_info['account_number']; ?></small>
                                <small>Nama: <?php echo $method_info['account_name']; ?></small>
                                <small>Jumlah: Rp <?php echo number_format($order['total'], 0, ',', '.'); ?></small>
                            </div>
                        </div>
                        <div class="step-item">
                            <div class="step-number-circle">4</div>
                            <div class="step-text">
                                <strong>Konfirmasi Transfer</strong>
                                <small>Tambahkan berita "Order #<?php echo str_pad($order_id, 6, '0', STR_PAD_LEFT); ?>"</small>
                            </div>
                        </div>
                    </div>
                    
                    <!-- COD Section -->
                    <?php elseif ($payment_method === 'cod'): ?>
                    <div class="account-container">
                        <div class="text-center mb-3">
                            <i class="fas fa-money-bill-wave fa-2x" style="color: var(--accent-green);"></i>
                        </div>
                        <div class="alert alert-info text-center" style="background: rgba(0, 255, 157, 0.1); border: none;">
                            <i class="fas fa-info-circle"></i> Anda tidak perlu melakukan pembayaran sekarang
                        </div>
                        <div class="text-center">
                            <div class="account-number text-warning" style="font-size: 1.8rem;">
                                Rp <?php echo number_format($order['total'] + $method_info['fee'], 0, ',', '.'); ?>
                            </div>
                            <div class="text-muted mt-2">
                                Termasuk biaya COD Rp <?php echo number_format($method_info['fee'], 0, ',', '.'); ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="payment-steps">
                        <div class="steps-title">
                            <i class="fas fa-truck"></i> Proses COD
                        </div>
                        <div class="step-item">
                            <div class="step-number-circle">1</div>
                            <div class="step-text">
                                <strong>Pesanan Diproses</strong>
                                <small>Pesanan Anda akan segera dipacking dan dikirim</small>
                            </div>
                        </div>
                        <div class="step-item">
                            <div class="step-number-circle">2</div>
                            <div class="step-text">
                                <strong>Barang Dikirim</strong>
                                <small>Anda akan menerima notifikasi pengiriman via WhatsApp</small>
                            </div>
                        </div>
                        <div class="step-item">
                            <div class="step-number-circle">3</div>
                            <div class="step-text">
                                <strong>Barang Diterima</strong>
                                <small>Terima barang dari kurir dan periksa kondisi</small>
                            </div>
                        </div>
                        <div class="step-item">
                            <div class="step-number-circle">4</div>
                            <div class="step-text">
                                <strong>Bayar ke Kurir</strong>
                                <small>Bayar sesuai total yang tertera di atas kepada kurir</small>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Payment Note -->
                    <div class="payment-note">
                        <div class="d-flex gap-3">
                            <i class="fas fa-exclamation-circle fa-lg" style="color: #ffb74d;"></i>
                            <div>
                                <strong>Penting:</strong> Simpan bukti pembayaran Anda.
                                <?php if ($payment_method !== 'cod'): ?>
                                Setelah membayar, klik tombol <strong>"Sudah Bayar"</strong> untuk mempercepat proses verifikasi.
                                <?php else: ?>
                                Tidak perlu konfirmasi pembayaran untuk COD.
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="action-buttons">
                        <a href="pesanan_saya.php" class="btn-payment btn-back">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                        <?php if ($payment_method !== 'cod'): ?>
                        <button class="btn-payment btn-confirm" id="confirmPaymentBtn">
                            <i class="fas fa-check-circle"></i> Sudah Bayar
                        </button>
                        <?php else: ?>
                        <button class="btn-payment btn-confirm" id="confirmCOD">
                            <i class="fas fa-check-circle"></i> Konfirmasi COD
                        </button>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Support Section -->
                    <div class="support-section">
                        <i class="fas fa-headset fa-2x mb-2" style="color: var(--accent-green);"></i>
                        <h6 class="fw-bold mb-2">Butuh Bantuan?</h6>
                        <p class="text-muted small mb-3">Tim support kami siap membantu 24/7</p>
                        <a href="https://wa.me/6281385727874" target="_blank" class="btn btn-outline-success btn-sm">
                            <i class="fab fa-whatsapp me-2"></i> Chat WhatsApp Support
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    // Countdown Timer
    let countdown = 15 * 60;
    const timerElement = document.getElementById('countdownTimer');
    const timerInterval = setInterval(() => {
        const minutes = Math.floor(countdown / 60);
        const seconds = countdown % 60;
        timerElement.textContent = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
        
        // Change color when time is running out
        if (countdown <= 300) {
            timerElement.style.color = '#ff4757';
            timerElement.classList.add('pulse');
        }
        if (countdown <= 60) {
            timerElement.style.color = '#ff0000';
        }
        
        if (countdown <= 0) {
            clearInterval(timerInterval);
            timerElement.textContent = '00:00';
            showNotification('Waktu pembayaran telah habis! Silakan ulangi proses checkout.', 'error');
            setTimeout(() => {
                window.location.href = 'pesanan_saya.php';
            }, 3000);
        }
        countdown--;
    }, 1000);
    
    // Copy to clipboard function
    function copyToClipboard(text) {
        navigator.clipboard.writeText(text).then(() => {
            showNotification('Nomor berhasil disalin!', 'success');
        }).catch(() => {
            showNotification('Gagal menyalin nomor', 'error');
        });
    }
    
    // Show notification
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
    
    // Confirm payment function
    function confirmPayment() {
        const btn = document.querySelector('#confirmPaymentBtn, #confirmCOD');
        const originalText = btn.innerHTML;
        
        btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Memproses...';
        btn.disabled = true;
        
        fetch('confirm_payment.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `order_id=<?php echo $order_id; ?>&payment_method=<?php echo $payment_method; ?>`
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                showNotification('Pembayaran berhasil dikonfirmasi!', 'success');
                btn.innerHTML = '<i class="fas fa-check-circle me-2"></i> Berhasil!';
                btn.style.background = 'linear-gradient(135deg, #00ff9d, #00cc7d)';
                setTimeout(() => {
                    window.location.href = 'checkout_success.php';
                }, 2000);
                clearInterval(timerInterval);
            } else {
                showNotification(data.message || 'Gagal mengkonfirmasi pembayaran', 'error');
                btn.innerHTML = originalText;
                btn.disabled = false;
            }
        })
        .catch(() => {
            showNotification('Terjadi kesalahan jaringan', 'error');
            btn.innerHTML = originalText;
            btn.disabled = false;
        });
    }
    
    document.getElementById('confirmPaymentBtn')?.addEventListener('click', confirmPayment);
    document.getElementById('confirmCOD')?.addEventListener('click', confirmPayment);
    
    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            window.location.href = 'pesanan_saya.php';
        }
    });
    
    // Refresh QR Code every 2 minutes (for QRIS)
    <?php if ($payment_method === 'qris'): ?>
    setInterval(() => {
        const qrImage = document.getElementById('qrCodeImage');
        if (qrImage) {
            qrImage.src = 'img/qris.jpeg?t=' + new Date().getTime();
        }
    }, 120000);
    <?php endif; ?>
    </script>
</body>
</html>