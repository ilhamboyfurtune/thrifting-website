<?php
include 'koneksi.php';
include 'payment_methods.php';

// Cek login
if(!isset($_SESSION['user_id'])) {
    $_SESSION['redirect_url'] = 'checkout.php';
    header("Location: login.php");
    exit();
}

// Cek keranjang
if(!isset($_SESSION['keranjang']) || empty($_SESSION['keranjang'])) {
    header("Location: keranjang.php");
    exit();
}

$keranjang = $_SESSION['keranjang'];
$total = 0;
$total_items = 0;

// Hitung total
foreach($keranjang as $item) {
    $total += $item['harga'] * $item['jumlah'];
    $total_items += $item['jumlah'];
}

// Ambil data user
$user_id = $_SESSION['user_id'];
$user_query = "SELECT * FROM users WHERE id = $user_id";
$user_result = mysqli_query($koneksi, $user_query);
$user = mysqli_fetch_assoc($user_result);

// Ambil metode pembayaran
$payment_methods = PaymentMethods::getAllMethods();

// Hitung total setelah diskon
$total_setelah_diskon = $total;
$diskon = 0;
if($total > 200000) {
    $diskon = 20000;
    $total_setelah_diskon = $total - $diskon;
}

// Proses checkout
if($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_penerima = clean_input($_POST['nama_penerima']);
    $telepon = clean_input($_POST['telepon']);
    $alamat = clean_input($_POST['alamat']);
    $catatan = clean_input($_POST['catatan']);
    $metode_pembayaran = clean_input($_POST['metode_pembayaran']);
    
    if(empty($nama_penerima) || empty($telepon) || empty($alamat)) {
        $error = "Nama, telepon, dan alamat harus diisi!";
    } elseif(empty($metode_pembayaran)) {
        $error = "Pilih metode pembayaran!";
    } else {
        $validation = PaymentMethods::validateAmount($metode_pembayaran, $total_setelah_diskon);
        if(!$validation['valid']) {
            $error = $validation['message'];
        } else {
            mysqli_begin_transaction($koneksi);
            
            try {
                $payment_code = PaymentMethods::generatePaymentCode(0, $metode_pembayaran);
                $insert_pesanan = "INSERT INTO pesanan (user_id, nama_penerima, telepon, alamat, total, catatan, status, payment_method, payment_code) 
                                  VALUES ($user_id, '$nama_penerima', '$telepon', '$alamat', $total_setelah_diskon, '$catatan', 'pending', '$metode_pembayaran', '$payment_code')";
                mysqli_query($koneksi, $insert_pesanan);
                $pesanan_id = mysqli_insert_id($koneksi);
                
                $payment_code = PaymentMethods::generatePaymentCode($pesanan_id, $metode_pembayaran);
                mysqli_query($koneksi, "UPDATE pesanan SET payment_code = '$payment_code' WHERE id = $pesanan_id");
                
                foreach($keranjang as $id => $item) {
                    $produk_id = $id;
                    $jumlah = $item['jumlah'];
                    $harga_satuan = $item['harga'];
                    $subtotal = $harga_satuan * $jumlah;
                    
                    $insert_detail = "INSERT INTO detail_pesanan (pesanan_id, produk_id, jumlah, harga_satuan, subtotal) 
                                     VALUES ($pesanan_id, $produk_id, $jumlah, $harga_satuan, $subtotal)";
                    mysqli_query($koneksi, $insert_detail);
                    
                    $update_stok = "UPDATE produk SET stok = stok - $jumlah WHERE id = $produk_id";
                    mysqli_query($koneksi, $update_stok);
                }
                
                mysqli_commit($koneksi);
                unset($_SESSION['keranjang']);
                $_SESSION['pesanan_id'] = $pesanan_id;
                $_SESSION['payment_method'] = $metode_pembayaran;
                
                header("Location: payment.php?order_id=$pesanan_id&method=$metode_pembayaran");
                exit();
                
            } catch (Exception $e) {
                mysqli_rollback($koneksi);
                $error = "Terjadi kesalahan: " . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Thrifting Premium</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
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
        
        .step.completed .step-number::before {
            font-size: 1.2rem;
        }
        
        .step-label {
            font-weight: 600;
            font-size: 0.9rem;
        }
        
        /* Form Cards */
        .form-card {
            background: var(--card-dark);
            border: 1px solid var(--border-dark);
            border-radius: 24px;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .form-card:hover {
            border-color: rgba(0, 255, 157, 0.3);
            box-shadow: var(--shadow-lg);
        }
        
        .form-card-header {
            background: rgba(0, 255, 157, 0.05);
            padding: 1.5rem 2rem;
            border-bottom: 1px solid var(--border-dark);
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .form-card-header-icon {
            width: 45px;
            height: 45px;
            background: rgba(0, 255, 157, 0.1);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            color: var(--accent-green);
        }
        
        .form-card-header h4 {
            margin: 0;
            font-weight: 700;
            font-size: 1.25rem;
        }
        
        .form-card-header p {
            margin: 0;
            font-size: 0.85rem;
            color: var(--muted-text);
        }
        
        .form-card-body {
            padding: 2rem;
        }
        
        /* Form Elements */
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-label {
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--light-text);
        }
        
        .form-label i {
            color: var(--accent-green);
            font-size: 0.85rem;
        }
        
        .required::after {
            content: '*';
            color: #ff4757;
            margin-left: 4px;
        }
        
        .form-control, .form-select {
            background: var(--secondary-dark);
            border: 1px solid var(--border-dark);
            border-radius: 12px;
            padding: 12px 16px;
            color: var(--light-text);
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }
        
        .form-control:focus, .form-select:focus {
            background: var(--secondary-dark);
            border-color: var(--accent-green);
            box-shadow: 0 0 0 4px rgba(0, 255, 157, 0.1);
            outline: none;
        }
        
        textarea.form-control {
            resize: vertical;
            min-height: 100px;
        }
        
        /* Payment Methods */
        .payment-section {
            margin-top: 1rem;
        }
        
        .payment-categories {
            margin-bottom: 1.5rem;
        }
        
        .category-tabs {
            display: flex;
            gap: 0.75rem;
            flex-wrap: wrap;
        }
        
        .category-tab {
            padding: 10px 20px;
            background: var(--secondary-dark);
            border: 1px solid var(--border-dark);
            border-radius: 40px;
            color: var(--muted-text);
            font-size: 0.85rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .category-tab:hover {
            border-color: var(--accent-green);
            color: var(--light-text);
        }
        
        .category-tab.active {
            background: rgba(0, 255, 157, 0.15);
            border-color: var(--accent-green);
            color: var(--accent-green);
        }
        
        .payment-methods-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 1rem;
        }
        
        .payment-card {
            background: var(--secondary-dark);
            border: 2px solid var(--border-dark);
            border-radius: 16px;
            padding: 1.25rem;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
            position: relative;
        }
        
        .payment-card:hover {
            transform: translateY(-3px);
            border-color: var(--accent-green);
            box-shadow: var(--shadow-md);
        }
        
        .payment-card.selected {
            border-color: var(--accent-green);
            background: rgba(0, 255, 157, 0.05);
            box-shadow: 0 0 0 3px rgba(0, 255, 157, 0.15);
        }
        
        .payment-card.selected::before {
            content: '✓';
            position: absolute;
            top: -10px;
            right: -10px;
            width: 25px;
            height: 25px;
            background: var(--accent-green);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #000;
            font-size: 0.8rem;
            font-weight: bold;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        }
        
        .payment-icon-img {
            width: 55px;
            height: 55px;
            object-fit: contain;
            margin-bottom: 10px;
            transition: transform 0.3s ease;
        }
        
        .payment-card:hover .payment-icon-img {
            transform: scale(1.05);
        }
        
        .bank-icon {
            background: white;
            border-radius: 12px;
            padding: 5px;
        }
        
        .payment-name {
            font-weight: 700;
            font-size: 1rem;
            margin-bottom: 4px;
        }
        
        .payment-desc {
            font-size: 0.7rem;
            color: var(--muted-text);
            margin-bottom: 8px;
        }
        
        .payment-fee {
            font-size: 0.7rem;
            padding: 3px 8px;
            border-radius: 20px;
            background: rgba(255, 183, 77, 0.15);
            color: #ffb74d;
            display: inline-block;
        }
        
        .payment-free {
            background: rgba(0, 255, 157, 0.15);
            color: var(--accent-green);
        }
        
        /* Order Summary */
        .order-summary-card {
            background: var(--card-dark);
            border: 1px solid var(--border-dark);
            border-radius: 24px;
            overflow: hidden;
            position: sticky;
            top: 100px;
        }
        
        .order-summary-header {
            background: linear-gradient(135deg, rgba(0, 255, 157, 0.1), rgba(0, 198, 255, 0.05));
            padding: 1.5rem;
            border-bottom: 1px solid var(--border-dark);
        }
        
        .order-summary-header h5 {
            font-weight: 700;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .order-items {
            padding: 1.5rem;
            max-height: 320px;
            overflow-y: auto;
        }
        
        .order-items::-webkit-scrollbar {
            width: 4px;
        }
        
        .order-items::-webkit-scrollbar-track {
            background: var(--border-dark);
            border-radius: 10px;
        }
        
        .order-items::-webkit-scrollbar-thumb {
            background: var(--accent-green);
            border-radius: 10px;
        }
        
        .order-item {
            display: flex;
            gap: 1rem;
            padding: 1rem 0;
            border-bottom: 1px solid var(--border-dark);
        }
        
        .order-item:last-child {
            border-bottom: none;
        }
        
        .order-item-img {
            width: 70px;
            height: 70px;
            border-radius: 12px;
            object-fit: cover;
            border: 1px solid var(--border-dark);
        }
        
        .order-item-details {
            flex: 1;
        }
        
        .order-item-name {
            font-weight: 600;
            margin-bottom: 4px;
            font-size: 0.9rem;
        }
        
        .order-item-meta {
            font-size: 0.75rem;
            color: var(--muted-text);
        }
        
        .order-item-price {
            font-weight: 700;
            color: var(--accent-green);
            font-size: 0.9rem;
        }
        
        .order-total {
            padding: 1.5rem;
            background: var(--secondary-dark);
            border-top: 1px solid var(--border-dark);
        }
        
        .total-row {
            display: flex;
            justify-content: space-between;
            padding: 0.5rem 0;
            font-size: 0.9rem;
        }
        
        .total-row.total {
            border-top: 1px solid var(--border-dark);
            margin-top: 0.75rem;
            padding-top: 1rem;
            font-size: 1.2rem;
            font-weight: 800;
            color: var(--accent-green);
        }
        
        .total-row.discount {
            color: var(--accent-green);
        }
        
        /* Voucher Section */
        .voucher-section {
            padding: 1rem 1.5rem 1.5rem;
        }
        
        .voucher-input-group {
            display: flex;
            gap: 0.75rem;
        }
        
        .voucher-input {
            flex: 1;
            background: var(--secondary-dark);
            border: 1px solid var(--border-dark);
            border-radius: 12px;
            padding: 10px 14px;
            color: var(--light-text);
            font-size: 0.85rem;
        }
        
        .voucher-input:focus {
            outline: none;
            border-color: var(--accent-green);
        }
        
        .voucher-btn {
            background: rgba(0, 255, 157, 0.1);
            border: 1px solid var(--accent-green);
            border-radius: 12px;
            padding: 10px 18px;
            color: var(--accent-green);
            font-weight: 600;
            font-size: 0.85rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .voucher-btn:hover {
            background: rgba(0, 255, 157, 0.2);
        }
        
        /* Payment Summary */
        .payment-summary {
            background: rgba(0, 255, 157, 0.03);
            border-radius: 16px;
            padding: 1rem;
            margin-top: 1rem;
        }
        
        /* Action Buttons */
        .action-buttons {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid var(--border-dark);
        }
        
        .btn-back {
            background: transparent;
            border: 1px solid var(--border-dark);
            border-radius: 14px;
            padding: 14px 28px;
            color: var(--muted-text);
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .btn-back:hover {
            border-color: var(--accent-green);
            color: var(--accent-green);
            transform: translateX(-3px);
        }
        
        .btn-checkout {
            background: var(--gradient-primary);
            border: none;
            border-radius: 14px;
            padding: 14px 32px;
            color: #000;
            font-weight: 700;
            font-size: 1rem;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .btn-checkout:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }
        
        /* Security Badge */
        .security-badge {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            margin-top: 1.5rem;
            padding: 1rem;
            background: rgba(0, 255, 157, 0.03);
            border-radius: 12px;
        }
        
        .security-badge i {
            font-size: 1.5rem;
            color: var(--accent-green);
        }
        
        /* Alert */
        .alert-custom {
            border-radius: 16px;
            border: none;
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
            background: rgba(255, 71, 87, 0.1);
            border-left: 4px solid #ff4757;
            color: #ff6b8b;
        }
        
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
            
            .form-card-body {
                padding: 1.5rem;
            }
            
            .payment-methods-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .btn-back, .btn-checkout {
                width: 100%;
                justify-content: center;
            }
        }
        
        @media (max-width: 576px) {
            .payment-methods-grid {
                grid-template-columns: 1fr;
            }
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
        
        .animate-in {
            animation: fadeInUp 0.5s ease-out forwards;
        }
        
        .payment-card {
            animation: fadeInUp 0.4s ease-out forwards;
            opacity: 0;
        }
        
        .payment-card:nth-child(1) { animation-delay: 0.05s; }
        .payment-card:nth-child(2) { animation-delay: 0.1s; }
        .payment-card:nth-child(3) { animation-delay: 0.15s; }
        .payment-card:nth-child(4) { animation-delay: 0.2s; }
        .payment-card:nth-child(5) { animation-delay: 0.25s; }
        .payment-card:nth-child(6) { animation-delay: 0.3s; }
        .payment-card:nth-child(7) { animation-delay: 0.35s; }
        .payment-card:nth-child(8) { animation-delay: 0.4s; }
        .payment-card:nth-child(9) { animation-delay: 0.45s; }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <!-- Page Header -->
    <div class="page-header">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <h1 class="page-title">Checkout</h1>
                    <p class="text-muted mb-0">Lengkapi informasi untuk menyelesaikan pembelian Anda</p>
                </div>
            </div>
            
            <!-- Steps Indicator -->
            <div class="checkout-steps">
                <div class="step completed">
                    <div class="step-number"><span>1</span></div>
                    <div class="step-label">Keranjang</div>
                </div>
                <div class="step active">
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
    
    <!-- Main Content -->
    <div class="container py-5">
        <?php if(isset($error)): ?>
        <div class="alert-custom animate-in">
            <div class="d-flex align-items-center gap-3">
                <i class="fas fa-exclamation-circle fa-lg"></i>
                <div><?php echo $error; ?></div>
            </div>
        </div>
        <?php endif; ?>
        
        <div class="row g-4">
            <!-- Left Column - Form -->
            <div class="col-lg-7">
                <div class="form-card animate-in">
                    <div class="form-card-header">
                        <div class="form-card-header-icon">
                            <i class="fas fa-truck"></i>
                        </div>
                        <div>
                            <h4>Informasi Pengiriman</h4>
                            <p>Data ini akan digunakan untuk pengiriman pesanan</p>
                        </div>
                    </div>
                    
                    <div class="form-card-body">
                        <form method="POST" action="" id="checkoutForm">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label required"><i class="fas fa-user"></i> Nama Penerima</label>
                                        <input type="text" name="nama_penerima" class="form-control" 
                                               value="<?php echo htmlspecialchars($user['nama_lengkap']); ?>" 
                                               placeholder="Masukkan nama lengkap" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label required"><i class="fas fa-phone"></i> No. Telepon</label>
                                        <input type="tel" name="telepon" class="form-control" 
                                               value="<?php echo htmlspecialchars($user['telepon']); ?>" 
                                               placeholder="0812-3456-7890" required>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <label class="form-label required"><i class="fas fa-map-marker-alt"></i> Alamat Lengkap</label>
                                        <textarea name="alamat" class="form-control" rows="3" 
                                                  placeholder="Jl. Contoh No. 123, RT/RW, Kelurahan, Kecamatan, Kota, Kode Pos" required><?php echo htmlspecialchars($user['alamat']); ?></textarea>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <label class="form-label"><i class="fas fa-sticky-note"></i> Catatan (Opsional)</label>
                                        <textarea name="catatan" class="form-control" rows="2" 
                                                  placeholder="Contoh: Tolong dibungkus rapi, warna spesifik, dll."></textarea>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Payment Method Selection -->
                            <div class="payment-section">
                                <div class="form-card-header" style="margin-top: 1rem; margin-bottom: 1.5rem; padding: 0 0 1rem 0;">
                                    <div class="form-card-header-icon">
                                        <i class="fas fa-credit-card"></i>
                                    </div>
                                    <div>
                                        <h4>Metode Pembayaran</h4>
                                        <p>Pilih metode pembayaran yang tersedia</p>
                                    </div>
                                </div>
                                
                                <input type="hidden" name="metode_pembayaran" id="selectedPayment" required>
                                
                                <div class="payment-categories">
                                    <div class="category-tabs">
                                        <div class="category-tab active" data-category="all">Semua</div>
                                        <div class="category-tab" data-category="digital">QRIS</div>
                                        <div class="category-tab" data-category="ewallet">E-Wallet</div>
                                        <div class="category-tab" data-category="bank">Bank Transfer</div>
                                        <div class="category-tab" data-category="cod">COD</div>
                                    </div>
                                </div>
                                
                                <div class="payment-methods-grid">
                                    <?php foreach($payment_methods as $method): ?>
                                    <div class="payment-card" 
                                         data-method="<?php echo $method['id']; ?>"
                                         data-category="<?php echo $method['category']; ?>"
                                         data-fee="<?php echo $method['fee']; ?>">
                                        <?php echo $method['icon']; ?>
                                        <div class="payment-name"><?php echo $method['name']; ?></div>
                                        <div class="payment-desc"><?php echo $method['description']; ?></div>
                                        <?php if($method['fee'] > 0): ?>
                                        <div class="payment-fee">+Rp <?php echo number_format($method['fee'], 0, ',', '.'); ?></div>
                                        <?php else: ?>
                                        <div class="payment-fee payment-free">Gratis Biaya</div>
                                        <?php endif; ?>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            
                            <!-- Payment Summary -->
                            <div class="payment-summary" id="paymentSummary">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Biaya Admin</span>
                                    <span id="feeDisplay" class="text-warning">Rp 0</span>
                                </div>
                                <div class="d-flex justify-content-between fw-bold fs-5 mt-2 pt-2 border-top border-secondary">
                                    <span>Total Pembayaran</span>
                                    <span id="totalDisplay" class="text-success">Rp <?php echo number_format($total_setelah_diskon, 0, ',', '.'); ?></span>
                                </div>
                            </div>
                            
                            <div class="alert alert-info mt-3" id="codWarning" style="display: none; background: rgba(255, 183, 77, 0.1); border: none; border-left: 4px solid #ffb74d;">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <strong>Perhatian COD:</strong> Maksimal pembelian Rp 500.000. Biaya tambahan Rp 5.000.
                            </div>
                            
                            <div class="form-check mt-4">
                                <input class="form-check-input" type="checkbox" id="agreeTerms" required>
                                <label class="form-check-label text-muted" for="agreeTerms">
                                    Saya menyetujui <a href="#" class="text-success">Syarat & Ketentuan</a> dan 
                                    <a href="#" class="text-success">Kebijakan Privasi</a> yang berlaku
                                </label>
                            </div>
                            
                            <div class="action-buttons">
                                <a href="keranjang.php" class="btn-back">
                                    <i class="fas fa-arrow-left"></i> Kembali ke Keranjang
                                </a>
                                <button type="submit" class="btn-checkout" id="submitBtn">
                                    <i class="fas fa-lock"></i> Bayar Sekarang
                                    <i class="fas fa-chevron-right"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Right Column - Order Summary -->
            <div class="col-lg-5">
                <div class="order-summary-card animate-in">
                    <div class="order-summary-header">
                        <h5>
                            <i class="fas fa-receipt" style="color: var(--accent-green);"></i>
                            Ringkasan Pesanan
                        </h5>
                        <p class="text-muted small mb-0"><?php echo $total_items; ?> produk dalam keranjang</p>
                    </div>
                    
                    <div class="order-items">
                        <?php foreach($keranjang as $id => $item): 
                            $subtotal = $item['harga'] * $item['jumlah'];
                        ?>
                        <div class="order-item">
                            <img src="img/<?php echo $item['gambar']; ?>" class="order-item-img" 
                                 onerror="this.src='https://placehold.co/70x70?text=Product'">
                            <div class="order-item-details">
                                <div class="order-item-name"><?php echo htmlspecialchars($item['nama']); ?></div>
                                <div class="order-item-meta">
                                    Size: <?php echo $item['ukuran']; ?> | Qty: <?php echo $item['jumlah']; ?>
                                </div>
                                <div class="order-item-price mt-1">
                                    Rp <?php echo number_format($subtotal, 0, ',', '.'); ?>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="order-total">
                        <div class="total-row">
                            <span>Subtotal</span>
                            <span>Rp <?php echo number_format($total, 0, ',', '.'); ?></span>
                        </div>
                        <div class="total-row">
                            <span>Ongkos Kirim</span>
                            <span class="text-success">Gratis</span>
                        </div>
                        <?php if($diskon > 0): ?>
                        <div class="total-row discount">
                            <span>Diskon <span class="badge bg-success text-dark ms-2">Min. Belanja 200k</span></span>
                            <span>- Rp <?php echo number_format($diskon, 0, ',', '.'); ?></span>
                        </div>
                        <?php endif; ?>
                        <div class="total-row total">
                            <span>Total</span>
                            <span>Rp <?php echo number_format($total_setelah_diskon, 0, ',', '.'); ?></span>
                        </div>
                    </div>
                    
                    <!-- Voucher Section -->
                    <div class="voucher-section">
                        <div class="voucher-input-group">
                            <input type="text" class="voucher-input" placeholder="Masukkan kode promo" id="voucherCode">
                            <button class="voucher-btn" id="applyVoucher">
                                <i class="fas fa-ticket-alt me-1"></i> Terapkan
                            </button>
                        </div>
                        <div class="text-muted small mt-2">
                            <i class="fas fa-gift"></i> Gunakan kode "I1HAMG4NT3NG" untuk diskon 10% (min. belanja 300k)
                        </div>
                    </div>
                    
                    <!-- Security Badge -->
                    <div class="security-badge">
                        <i class="fas fa-shield-alt"></i>
                        <div>
                            <strong>Pembayaran 100% Aman</strong>
                            <div class="small text-muted">Data Anda terenkripsi dan aman</div>
                        </div>
                    </div>
                    
                    <!-- Help -->
                    <div class="text-center p-3 border-top border-secondary">
                        <small class="text-muted">Butuh bantuan?</small>
                        <a href="https://wa.me/6281385727874" target="_blank" class="d-block text-success text-decoration-none mt-1">
                            <i class="fab fa-whatsapp me-1"></i> Chat Customer Support
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php include 'footer.php'; ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    // Payment methods data
    const paymentMethods = <?php echo json_encode($payment_methods); ?>;
    const baseTotal = <?php echo $total_setelah_diskon; ?>;
    
    // DOM Elements
    const paymentCards = document.querySelectorAll('.payment-card');
    const selectedPaymentInput = document.getElementById('selectedPayment');
    const feeDisplay = document.getElementById('feeDisplay');
    const totalDisplay = document.getElementById('totalDisplay');
    const codWarning = document.getElementById('codWarning');
    const categoryTabs = document.querySelectorAll('.category-tab');
    const submitBtn = document.getElementById('submitBtn');
    const agreeTerms = document.getElementById('agreeTerms');
    
    let currentFee = 0;
    let currentMethod = 'qris';
    
    // Category filtering
    categoryTabs.forEach(tab => {
        tab.addEventListener('click', function() {
            categoryTabs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            
            const category = this.dataset.category;
            paymentCards.forEach(card => {
                if (category === 'all' || card.dataset.category === category) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });
    
    // Payment selection
    paymentCards.forEach(card => {
        card.addEventListener('click', function() {
            paymentCards.forEach(c => c.classList.remove('selected'));
            this.classList.add('selected');
            
            const methodId = this.dataset.method;
            const fee = parseInt(this.dataset.fee) || 0;
            
            currentMethod = methodId;
            currentFee = fee;
            selectedPaymentInput.value = methodId;
            
            // Update fee display
            if (fee > 0) {
                feeDisplay.textContent = `+Rp ${fee.toLocaleString('id-ID')}`;
                feeDisplay.style.color = '#ffb74d';
                totalDisplay.textContent = `Rp ${(baseTotal + fee).toLocaleString('id-ID')}`;
            } else {
                feeDisplay.textContent = 'Gratis';
                feeDisplay.style.color = 'var(--accent-green)';
                totalDisplay.textContent = `Rp ${baseTotal.toLocaleString('id-ID')}`;
            }
            
            // Show COD warning
            if (methodId === 'cod') {
                codWarning.style.display = 'block';
                if (baseTotal > 500000) {
                    codWarning.innerHTML = '<i class="fas fa-exclamation-triangle me-2"></i> <strong>Perhatian COD:</strong> Maksimal pembelian Rp 500.000. Silakan pilih metode pembayaran lain.';
                    submitBtn.disabled = true;
                } else {
                    codWarning.innerHTML = '<i class="fas fa-exclamation-triangle me-2"></i> <strong>Perhatian COD:</strong> Maksimal pembelian Rp 500.000. Biaya tambahan Rp 5.000.';
                    submitBtn.disabled = false;
                }
            } else {
                codWarning.style.display = 'none';
                submitBtn.disabled = false;
            }
            
            // Animation feedback
            this.style.transform = 'scale(0.98)';
            setTimeout(() => {
                this.style.transform = '';
            }, 150);
        });
    });
    
    // Auto-select QRIS
    document.querySelector('[data-method="qris"]')?.click();
    
    // Voucher functionality
    const applyVoucher = document.getElementById('applyVoucher');
    const voucherCode = document.getElementById('voucherCode');
    let voucherApplied = false;
    let voucherDiscount = 0;
    
    applyVoucher.addEventListener('click', function() {
        const code = voucherCode.value.trim().toUpperCase();
        
        if (code === 'I1HAMG4NT3NG' && !voucherApplied) {
            if (baseTotal >= 300000) {
                voucherDiscount = Math.floor(baseTotal * 0.1);
                const newTotal = baseTotal + currentFee - voucherDiscount;
                
                totalDisplay.textContent = `Rp ${newTotal.toLocaleString('id-ID')}`;
                showNotification('✅ Kode promo berhasil! Diskon 10% telah diterapkan.', 'success');
                voucherApplied = true;
                this.textContent = '✓ Terapkan';
                this.style.background = 'rgba(0, 255, 157, 0.2)';
            } else {
                showNotification('Minimal belanja Rp 300.000 untuk menggunakan kode ini!', 'warning');
            }
        } else if (voucherApplied) {
            showNotification('Kode promo sudah diterapkan!', 'info');
        } else if (code === '') {
            showNotification('Masukkan kode promo terlebih dahulu!', 'warning');
        } else {
            showNotification('Kode promo tidak valid!', 'error');
        }
    });
    
    // Form validation
    const checkoutForm = document.getElementById('checkoutForm');
    
    checkoutForm.addEventListener('submit', function(e) {
        if (!selectedPaymentInput.value) {
            e.preventDefault();
            showNotification('Pilih metode pembayaran terlebih dahulu!', 'warning');
            return false;
        }
        
        if (!agreeTerms.checked) {
            e.preventDefault();
            showNotification('Setujui syarat dan ketentuan terlebih dahulu!', 'warning');
            return false;
        }
        
        // Show loading state
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Memproses...';
        submitBtn.disabled = true;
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
    
    // Phone number formatting
    const phoneInput = document.querySelector('input[name="telepon"]');
    phoneInput?.addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, '');
        if (value.length > 0) {
            if (value.length <= 4) {
                value = value;
            } else if (value.length <= 8) {
                value = value.replace(/(\d{4})(\d+)/, '$1-$2');
            } else {
                value = value.replace(/(\d{4})(\d{4})(\d+)/, '$1-$2-$3');
            }
        }
        e.target.value = value;
    });
    
    // Auto-close alerts
    setTimeout(() => {
        document.querySelectorAll('.alert-custom').forEach(alert => {
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 300);
        });
    }, 5000);
    
    // Initialize animations
    document.addEventListener('DOMContentLoaded', function() {
        // Animate elements on scroll
        const animatedElements = document.querySelectorAll('.animate-in');
        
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