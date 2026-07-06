<?php
include 'koneksi.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

// Ambil data user
$query = "SELECT * FROM users WHERE id = $user_id";
$result = mysqli_query($koneksi, $query);
$user = mysqli_fetch_assoc($result);

// Update profile
if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_profile'])) {
    $nama_lengkap = clean_input($_POST['nama_lengkap']);
    $email = clean_input($_POST['email']);
    $telepon = clean_input($_POST['telepon']);
    $alamat = clean_input($_POST['alamat']);
    
    $update_query = "UPDATE users SET nama_lengkap = '$nama_lengkap', email = '$email', 
                     telepon = '$telepon', alamat = '$alamat' WHERE id = $user_id";
    
    if(mysqli_query($koneksi, $update_query)) {
        $_SESSION['nama_lengkap'] = $nama_lengkap;
        $_SESSION['email'] = $email;
        $success = "Profile berhasil diperbarui!";
    } else {
        $error = "Gagal memperbarui profile: " . mysqli_error($koneksi);
    }
}

// Update password
if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_password'])) {
    $current_password = clean_input($_POST['current_password']);
    $new_password = clean_input($_POST['new_password']);
    $confirm_password = clean_input($_POST['confirm_password']);
    
    $current_password_md5 = md5($current_password);
    
    $check_query = "SELECT * FROM users WHERE id = $user_id AND password = '$current_password_md5'";
    $check_result = mysqli_query($koneksi, $check_query);
    
    if(mysqli_num_rows($check_result) == 0) {
        $error = "Password saat ini salah!";
    } elseif($new_password != $confirm_password) {
        $error = "Password baru tidak cocok!";
    } elseif(strlen($new_password) < 6) {
        $error = "Password baru minimal 6 karakter!";
    } else {
        $new_password_md5 = md5($new_password);
        $update_query = "UPDATE users SET password = '$new_password_md5' WHERE id = $user_id";
        
        if(mysqli_query($koneksi, $update_query)) {
            $success = "Password berhasil diubah!";
        } else {
            $error = "Gagal mengubah password: " . mysqli_error($koneksi);
        }
    }
}

// Hitung jumlah pesanan
$order_query = "SELECT COUNT(*) as total FROM pesanan WHERE user_id = $user_id";
$order_result = mysqli_query($koneksi, $order_query);
$total_orders = mysqli_fetch_assoc($order_result)['total'];

// Hitung total belanja
$total_spent_query = "SELECT COALESCE(SUM(total), 0) as total FROM pesanan WHERE user_id = $user_id AND status = 'selesai'";
$total_spent_result = mysqli_query($koneksi, $total_spent_query);
$total_spent = mysqli_fetch_assoc($total_spent_result)['total'];

// Hitung total produk dibeli
$total_products_query = "SELECT COALESCE(SUM(dp.jumlah), 0) as total 
                         FROM detail_pesanan dp 
                         JOIN pesanan p ON dp.pesanan_id = p.id 
                         WHERE p.user_id = $user_id AND p.status = 'selesai'";
$total_products_result = mysqli_query($koneksi, $total_products_query);
$total_products = mysqli_fetch_assoc($total_products_result)['total'];
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - BoyFurtune Archive</title>
    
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
            --accent-blue: #00c6ff;
            --light-text: #f0f0f5;
            --muted-text: #8a8a9e;
            --card-dark: #181820;
            --border-dark: #2a2a35;
            --gradient-primary: linear-gradient(135deg, #00ff9d 0%, #00c6ff 100%);
            --gradient-dark: linear-gradient(135deg, #0a0a0f 0%, #121218 100%);
            --gradient-card: linear-gradient(135deg, #181820 0%, #1a1a25 100%);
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
        
        /* Profile Header Premium */
        .profile-header {
            background: var(--gradient-dark);
            padding: 80px 0 50px;
            position: relative;
            overflow: hidden;
            border-bottom: 1px solid var(--border-dark);
        }
        
        .profile-header::before {
            content: '';
            position: absolute;
            top: -100px;
            right: -100px;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(0, 255, 157, 0.08) 0%, transparent 70%);
            border-radius: 50%;
        }
        
        .profile-header::after {
            content: '';
            position: absolute;
            bottom: -50px;
            left: -50px;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(0, 198, 255, 0.06) 0%, transparent 70%);
            border-radius: 50%;
        }
        
        .profile-avatar {
            width: 140px;
            height: 140px;
            border-radius: 50%;
            background: var(--gradient-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3.5rem;
            color: #000;
            margin: 0 auto 20px;
            border: 4px solid var(--card-dark);
            box-shadow: var(--shadow-xl);
            transition: all 0.3s ease;
        }
        
        .profile-avatar:hover {
            transform: scale(1.05);
        }
        
        .profile-badge {
            background: var(--gradient-primary);
            color: #000;
            padding: 0.3rem 1.2rem;
            border-radius: 30px;
            font-weight: 700;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        /* Stats Cards Premium */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-top: -40px;
            position: relative;
            z-index: 10;
        }
        
        .stat-card {
            background: var(--gradient-card);
            border: 1px solid var(--border-dark);
            border-radius: 20px;
            padding: 1.5rem;
            text-align: center;
            transition: all 0.3s ease;
            height: 100%;
        }
        
        .stat-card:hover {
            transform: translateY(-8px);
            border-color: rgba(0, 255, 157, 0.3);
            box-shadow: var(--shadow-lg);
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            background: rgba(0, 255, 157, 0.1);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 1.5rem;
            color: var(--accent-green);
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: 800;
            color: var(--accent-green);
            margin-bottom: 0.5rem;
            line-height: 1;
        }
        
        /* Tabs Navigation Premium */
        .profile-tabs {
            background: var(--card-dark);
            border-radius: 20px;
            border: 1px solid var(--border-dark);
            margin: 2rem 0;
            overflow: hidden;
        }
        
        .nav-tabs-custom {
            border: none;
            padding: 0.5rem;
            display: flex;
            gap: 0.25rem;
            background: var(--secondary-dark);
        }
        
        .nav-tabs-custom .nav-link {
            border: none;
            color: var(--muted-text);
            font-weight: 600;
            padding: 1rem 1.5rem;
            border-radius: 14px;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }
        
        .nav-tabs-custom .nav-link:hover {
            background: rgba(0, 255, 157, 0.1);
            color: var(--accent-green);
        }
        
        .nav-tabs-custom .nav-link.active {
            background: var(--gradient-primary);
            color: #000;
        }
        
        /* Tab Content Premium */
        .tab-content-custom {
            background: var(--gradient-card);
            border-radius: 20px;
            padding: 2rem;
        }
        
        .tab-pane-custom {
            animation: fadeInUp 0.4s ease-out;
        }
        
        /* Form Elements Premium */
        .form-label-custom {
            font-weight: 600;
            font-size: 0.85rem;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--light-text);
        }
        
        .form-label-custom i {
            color: var(--accent-green);
            font-size: 0.8rem;
        }
        
        .form-control-custom {
            background: var(--secondary-dark);
            border: 2px solid var(--border-dark);
            color: var(--light-text);
            border-radius: 14px;
            padding: 0.85rem 1rem;
            transition: all 0.3s ease;
        }
        
        .form-control-custom:focus {
            background: var(--secondary-dark);
            border-color: var(--accent-green);
            box-shadow: 0 0 0 4px rgba(0, 255, 157, 0.1);
            outline: none;
        }
        
        .form-control-custom[readonly] {
            background: rgba(255, 255, 255, 0.03);
            cursor: not-allowed;
        }
        
        .input-group-custom .input-group-text {
            background: var(--secondary-dark);
            border: 2px solid var(--border-dark);
            border-right: none;
            color: var(--muted-text);
            border-radius: 14px 0 0 14px;
        }
        
        /* Password Strength Premium */
        .password-strength {
            margin-top: 0.75rem;
        }
        
        .strength-bar {
            height: 6px;
            background: var(--border-dark);
            border-radius: 3px;
            overflow: hidden;
            margin-bottom: 0.5rem;
        }
        
        .strength-fill {
            height: 100%;
            width: 0%;
            transition: width 0.3s ease;
            border-radius: 3px;
        }
        
        .strength-weak { background: #ff4757; }
        .strength-medium { background: #ffcc00; }
        .strength-strong { background: var(--accent-green); }
        
        /* Orders Table Premium */
        .orders-table {
            background: var(--secondary-dark);
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid var(--border-dark);
        }
        
        .orders-table th {
            background: rgba(0, 255, 157, 0.08);
            color: var(--accent-green);
            font-weight: 600;
            border: none;
            padding: 1rem;
            font-size: 0.85rem;
        }
        
        .orders-table td {
            border-color: var(--border-dark);
            padding: 1rem;
            vertical-align: middle;
        }
        
        /* Settings Cards */
        .settings-card {
            background: var(--secondary-dark);
            border: 1px solid var(--border-dark);
            border-radius: 16px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            transition: all 0.3s ease;
        }
        
        .settings-card:hover {
            border-color: rgba(0, 255, 157, 0.2);
        }
        
        /* Alert Custom */
        .alert-custom {
            border-radius: 16px;
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
            animation: fadeInUp 0.3s ease-out;
        }
        
        .alert-success-custom {
            background: rgba(0, 255, 157, 0.1);
            border-left: 4px solid var(--accent-green);
            color: var(--accent-green);
        }
        
        .alert-danger-custom {
            background: rgba(255, 71, 87, 0.1);
            border-left: 4px solid #ff4757;
            color: #ff6b8b;
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 3rem;
        }
        
        .empty-state-icon {
            width: 80px;
            height: 80px;
            background: rgba(0, 255, 157, 0.05);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 2rem;
            color: var(--accent-green);
        }
        
        /* Buttons */
        .btn-primary-custom {
            background: var(--gradient-primary);
            border: none;
            border-radius: 14px;
            padding: 0.85rem 1.75rem;
            font-weight: 700;
            color: #000;
            transition: all 0.3s ease;
        }
        
        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }
        
        .btn-outline-custom {
            background: transparent;
            border: 1px solid var(--border-dark);
            border-radius: 14px;
            padding: 0.85rem 1.75rem;
            font-weight: 600;
            color: var(--muted-text);
            transition: all 0.3s ease;
        }
        
        .btn-outline-custom:hover {
            border-color: var(--accent-green);
            color: var(--accent-green);
            transform: translateY(-2px);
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
        
        /* Responsive */
        @media (max-width: 992px) {
            .profile-header {
                padding: 60px 0 30px;
            }
            
            .profile-avatar {
                width: 100px;
                height: 100px;
                font-size: 2.5rem;
            }
        }
        
        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 1rem;
            }
            
            .nav-tabs-custom {
                flex-direction: column;
            }
            
            .tab-content-custom {
                padding: 1.5rem;
            }
            
            .orders-table {
                font-size: 0.85rem;
            }
        }
        
        @media (max-width: 576px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .profile-header {
                text-align: center;
            }
            
            .d-flex.align-items-center {
                justify-content: center !important;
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
    <!-- Navbar -->
    <?php include 'navbar.php'; ?>
    
    <!-- Profile Header -->
    <div class="profile-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-3 text-center" data-aos="fade-right" data-aos-duration="800">
                    <div class="profile-avatar">
                        <i class="fas fa-user"></i>
                    </div>
                </div>
                <div class="col-lg-9" data-aos="fade-left" data-aos-duration="800">
                    <div class="d-flex flex-wrap align-items-center justify-content-between mb-3">
                        <div>
                            <h1 class="fw-bold mb-2" style="font-size: 2.5rem;"><?php echo htmlspecialchars($user['nama_lengkap']); ?></h1>
                            <div class="d-flex flex-wrap align-items-center gap-3">
                                <span class="text-muted">
                                    <i class="fas fa-user-circle me-2"></i>@<?php echo htmlspecialchars($user['username']); ?>
                                </span>
                                <span class="profile-badge">
                                    <i class="fas fa-crown me-1"></i> <?php echo ucfirst($user['role']); ?>
                                </span>
                            </div>
                        </div>
                        <div class="mt-3 mt-lg-0">
                            <span class="text-muted d-block text-end">
                                <i class="fas fa-calendar-alt me-1"></i> Member Since
                            </span>
                            <span class="fw-bold"><?php echo date('d F Y', strtotime($user['created_at'])); ?></span>
                        </div>
                    </div>
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-envelope text-success me-3" style="width: 20px;"></i>
                                <span><?php echo htmlspecialchars($user['email']); ?></span>
                            </div>
                        </div>
                        <?php if($user['telepon']): ?>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-phone text-success me-3" style="width: 20px;"></i>
                                <span><?php echo htmlspecialchars($user['telepon']); ?></span>
                            </div>
                        </div>
                        <?php endif; ?>
                        <?php if($user['alamat']): ?>
                        <div class="col-12">
                            <div class="d-flex align-items-start">
                                <i class="fas fa-map-marker-alt text-success me-3 mt-1" style="width: 20px;"></i>
                                <span><?php echo nl2br(htmlspecialchars($user['alamat'])); ?></span>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Stats Cards -->
    <div class="container">
        <div class="stats-grid" data-aos="fade-up" data-aos-duration="600">
            <a href="pesanan_saya.php" class="text-decoration-none">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-shopping-bag"></i>
                    </div>
                    <div class="stat-number"><?php echo $total_orders; ?></div>
                    <p class="text-muted mb-0">Total Orders</p>
                </div>
            </a>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-box"></i>
                </div>
                <div class="stat-number"><?php echo $total_products; ?></div>
                <p class="text-muted mb-0">Products Purchased</p>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div class="stat-number">Rp <?php echo number_format($total_spent, 0, ',', '.'); ?></div>
                <p class="text-muted mb-0">Total Spent</p>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <div class="stat-number">
                    <?php echo isset($_SESSION['keranjang']) ? count($_SESSION['keranjang']) : 0; ?>
                </div>
                <p class="text-muted mb-0">Cart Items</p>
            </div>
        </div>
    </div>
    
    <!-- Alert Messages -->
    <div class="container mt-4">
        <?php if($success): ?>
        <div class="alert-custom alert-success-custom" data-aos="fade-up" data-aos-duration="500">
            <div class="d-flex align-items-center gap-3">
                <i class="fas fa-check-circle fa-lg"></i>
                <div><?php echo $success; ?></div>
            </div>
        </div>
        <?php endif; ?>
        
        <?php if($error): ?>
        <div class="alert-custom alert-danger-custom" data-aos="fade-up" data-aos-duration="500">
            <div class="d-flex align-items-center gap-3">
                <i class="fas fa-exclamation-circle fa-lg"></i>
                <div><?php echo $error; ?></div>
            </div>
        </div>
        <?php endif; ?>
    </div>
    
    <!-- Profile Content -->
    <div class="container mb-5">
        <!-- Tabs Navigation -->
        <div class="profile-tabs" data-aos="fade-up" data-aos-duration="600">
            <ul class="nav nav-tabs-custom" id="profileTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="profile-tab" data-bs-toggle="tab" 
                            data-bs-target="#profile" type="button" role="tab">
                        <i class="fas fa-user me-2"></i>Profile
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="password-tab" data-bs-toggle="tab" 
                            data-bs-target="#password" type="button" role="tab">
                        <i class="fas fa-key me-2"></i>Security
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="orders-tab" data-bs-toggle="tab" 
                            data-bs-target="#orders" type="button" role="tab">
                        <i class="fas fa-shopping-bag me-2"></i>Orders
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="settings-tab" data-bs-toggle="tab" 
                            data-bs-target="#settings" type="button" role="tab">
                        <i class="fas fa-sliders-h me-2"></i>Preferences
                    </button>
                </li>
            </ul>
        </div>
        
        <!-- Tab Content -->
        <div class="tab-content-custom" data-aos="fade-up" data-aos-duration="600">
            <!-- Tab Profile -->
            <div class="tab-pane fade show active tab-pane-custom" id="profile" role="tabpanel">
                <h3 class="fw-bold mb-4">
                    <i class="fas fa-user-edit text-success me-2"></i>Edit Profile
                </h3>
                <form method="POST" action="">
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label-custom">
                                <i class="fas fa-user"></i> Username
                            </label>
                            <div class="input-group input-group-custom">
                                <span class="input-group-text">
                                    <i class="fas fa-at"></i>
                                </span>
                                <input type="text" class="form-control form-control-custom" 
                                       value="<?php echo htmlspecialchars($user['username']); ?>" readonly>
                            </div>
                            <small class="text-muted">Username cannot be changed</small>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="form-label-custom">
                                <i class="fas fa-id-card"></i> Full Name *
                            </label>
                            <div class="input-group input-group-custom">
                                <span class="input-group-text">
                                    <i class="fas fa-user"></i>
                                </span>
                                <input type="text" name="nama_lengkap" class="form-control form-control-custom" 
                                       value="<?php echo htmlspecialchars($user['nama_lengkap']); ?>" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label-custom">
                                <i class="fas fa-envelope"></i> Email Address *
                            </label>
                            <div class="input-group input-group-custom">
                                <span class="input-group-text">
                                    <i class="fas fa-envelope"></i>
                                </span>
                                <input type="email" name="email" class="form-control form-control-custom" 
                                       value="<?php echo htmlspecialchars($user['email']); ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="form-label-custom">
                                <i class="fas fa-phone"></i> Phone Number
                            </label>
                            <div class="input-group input-group-custom">
                                <span class="input-group-text">
                                    <i class="fas fa-phone"></i>
                                </span>
                                <input type="text" name="telepon" class="form-control form-control-custom" 
                                       value="<?php echo htmlspecialchars($user['telepon']); ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label-custom">
                            <i class="fas fa-map-marker-alt"></i> Shipping Address
                        </label>
                        <div class="input-group input-group-custom">
                            <span class="input-group-text">
                                <i class="fas fa-location-dot"></i>
                            </span>
                            <textarea name="alamat" class="form-control form-control-custom" rows="4"><?php echo htmlspecialchars($user['alamat']); ?></textarea>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between gap-3">
                        <a href="index.php" class="btn-outline-custom">
                            <i class="fas fa-arrow-left me-2"></i>Back to Home
                        </a>
                        <button type="submit" name="update_profile" class="btn-primary-custom">
                            <i class="fas fa-save me-2"></i>Save Changes
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Tab Password -->
            <div class="tab-pane fade tab-pane-custom" id="password" role="tabpanel">
                <h3 class="fw-bold mb-4">
                    <i class="fas fa-lock text-success me-2"></i>Change Password
                </h3>
                <form method="POST" action="">
                    <div class="mb-4">
                        <label class="form-label-custom">
                            <i class="fas fa-key"></i> Current Password *
                        </label>
                        <div class="input-group input-group-custom">
                            <span class="input-group-text">
                                <i class="fas fa-lock"></i>
                            </span>
                            <input type="password" name="current_password" id="currentPassword" 
                                   class="form-control form-control-custom" required>
                            <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('currentPassword', this)">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label-custom">
                                <i class="fas fa-key"></i> New Password *
                            </label>
                            <div class="input-group input-group-custom">
                                <span class="input-group-text">
                                    <i class="fas fa-lock"></i>
                                </span>
                                <input type="password" name="new_password" id="newPassword" 
                                       class="form-control form-control-custom" required minlength="6">
                                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('newPassword', this)">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <div class="password-strength">
                                <div class="strength-bar">
                                    <div class="strength-fill" id="passwordStrengthBar"></div>
                                </div>
                                <small id="passwordStrengthText" class="text-muted">Min. 6 characters</small>
                            </div>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="form-label-custom">
                                <i class="fas fa-check-circle"></i> Confirm New Password *
                            </label>
                            <div class="input-group input-group-custom">
                                <span class="input-group-text">
                                    <i class="fas fa-lock"></i>
                                </span>
                                <input type="password" name="confirm_password" id="confirmPassword" 
                                       class="form-control form-control-custom" required>
                                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('confirmPassword', this)">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <small id="passwordMatchText" class="text-muted"></small>
                        </div>
                    </div>
                    
                    <div class="alert alert-info mb-4" style="background: rgba(0, 255, 157, 0.05); border: none; border-radius: 14px;">
                        <div class="d-flex gap-3">
                            <i class="fas fa-shield-alt fa-lg text-success"></i>
                            <div>
                                <strong>Password Guidelines:</strong>
                                <small class="d-block text-muted">Use at least 8 characters with a mix of letters, numbers, and symbols</small>
                            </div>
                        </div>
                    </div>
                    
                    <button type="submit" name="update_password" class="btn-primary-custom">
                        <i class="fas fa-key me-2"></i>Update Password
                    </button>
                </form>
            </div>
            
            <!-- Tab Orders -->
            <div class="tab-pane fade tab-pane-custom" id="orders" role="tabpanel">
                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                    <h3 class="fw-bold mb-0">
                        <i class="fas fa-history text-success me-2"></i>Order History
                    </h3>
                    <a href="pesanan_saya.php" class="btn-outline-custom" style="padding: 0.5rem 1rem;">
                        <i class="fas fa-external-link-alt me-2"></i>View All Orders
                    </a>
                </div>
                
                <?php
                $orders_query = "SELECT * FROM pesanan WHERE user_id = $user_id ORDER BY created_at DESC LIMIT 5";
                $orders_result = mysqli_query($koneksi, $orders_query);
                
                if(mysqli_num_rows($orders_result) > 0):
                ?>
                <div class="table-responsive">
                    <table class="table orders-table">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Date</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($order = mysqli_fetch_assoc($orders_result)): 
                                $status_colors = [
                                    'pending' => '#ffcc00',
                                    'diproses' => '#00b4d8',
                                    'dikirim' => '#4361ee',
                                    'selesai' => '#00ff9d',
                                    'dibatalkan' => '#ff4757'
                                ];
                                $status_color = $status_colors[$order['status']] ?? '#6c757d';
                            ?>
                            <tr>
                                <td class="fw-bold">#<?php echo str_pad($order['id'], 6, '0', STR_PAD_LEFT); ?></td>
                                <td><?php echo date('d M Y', strtotime($order['created_at'])); ?></td>
                                <td class="fw-bold text-success">Rp <?php echo number_format($order['total'], 0, ',', '.'); ?></td>
                                <td>
                                    <span class="badge" style="background: <?php echo $status_color; ?>; color: <?php echo in_array($order['status'], ['selesai', 'pending']) ? '#000' : '#fff'; ?>; padding: 0.35rem 0.85rem; border-radius: 20px;">
                                        <?php echo ucfirst($order['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="pesanan_detail.php?id=<?php echo $order['id']; ?>" 
                                       class="btn btn-sm btn-outline-success">
                                        <i class="fas fa-eye me-1"></i> Detail
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <i class="fas fa-shopping-bag"></i>
                    </div>
                    <h4 class="fw-bold mb-2">No Orders Yet</h4>
                    <p class="text-muted mb-4">Start shopping to see your orders here</p>
                    <a href="produk.php" class="btn-primary-custom">
                        <i class="fas fa-shopping-bag me-2"></i>Start Shopping
                    </a>
                </div>
                <?php endif; ?>
            </div>
            
            <!-- Tab Settings -->
            <div class="tab-pane fade tab-pane-custom" id="settings" role="tabpanel">
                <h3 class="fw-bold mb-4">
                    <i class="fas fa-sliders-h text-success me-2"></i>Preferences
                </h3>
                
                <div class="settings-card">
                    <h5 class="fw-bold mb-3">
                        <i class="fas fa-bell text-success me-2"></i>Notifications
                    </h5>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="notifEmail" checked>
                        <label class="form-check-label" for="notifEmail">
                            Email notifications
                        </label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="notifWhatsApp" checked>
                        <label class="form-check-label" for="notifWhatsApp">
                            WhatsApp notifications
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="notifPromo">
                        <label class="form-check-label" for="notifPromo">
                            Promo & special offers
                        </label>
                    </div>
                </div>
                
                <div class="settings-card">
                    <h5 class="fw-bold mb-3">
                        <i class="fas fa-globe text-success me-2"></i>Language
                    </h5>
                    <select class="form-select form-control-custom">
                        <option selected>Bahasa Indonesia</option>
                        <option>English (US)</option>
                    </select>
                </div>
                
                <div class="settings-card">
                    <h5 class="fw-bold mb-3">
                        <i class="fas fa-trash-alt text-danger me-2"></i>Danger Zone
                    </h5>
                    <p class="text-muted small mb-3">
                        Once you delete your account, there is no going back. Please be certain.
                    </p>
                    <button class="btn btn-outline-danger" onclick="confirmDelete()">
                        <i class="fas fa-trash-alt me-2"></i>Delete Account
                    </button>
                </div>
                
                <div class="d-flex justify-content-end gap-3 mt-4">
                    <button class="btn-outline-custom" onclick="resetSettings()">
                        <i class="fas fa-undo-alt me-2"></i>Reset
                    </button>
                    <button class="btn-primary-custom" onclick="saveSettings()">
                        <i class="fas fa-save me-2"></i>Save Preferences
                    </button>
                </div>
            </div>
        </div>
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
    
    // Toggle password visibility
    function togglePassword(inputId, button) {
        const input = document.getElementById(inputId);
        const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
        input.setAttribute('type', type);
        button.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
    }
    
    // Password strength checker
    const newPassword = document.getElementById('newPassword');
    if (newPassword) {
        newPassword.addEventListener('input', function() {
            const password = this.value;
            const strengthBar = document.getElementById('passwordStrengthBar');
            const strengthText = document.getElementById('passwordStrengthText');
            
            let score = 0;
            let text = '';
            let strengthClass = '';
            
            if (password.length >= 6) score += 20;
            if (password.length >= 8) score += 20;
            if (/[A-Z]/.test(password)) score += 20;
            if (/[0-9]/.test(password)) score += 20;
            if (/[^A-Za-z0-9]/.test(password)) score += 20;
            
            if (score === 0) {
                text = 'Enter password';
                strengthClass = '';
            } else if (score <= 40) {
                text = 'Weak';
                strengthClass = 'strength-weak';
            } else if (score <= 80) {
                text = 'Medium';
                strengthClass = 'strength-medium';
            } else {
                text = 'Strong';
                strengthClass = 'strength-strong';
            }
            
            strengthBar.style.width = score + '%';
            strengthBar.className = 'strength-fill ' + strengthClass;
            strengthText.textContent = text;
            strengthText.className = strengthClass === 'strength-strong' ? 'text-success' : 
                                   strengthClass === 'strength-medium' ? 'text-warning' : 'text-danger';
        });
    }
    
    // Password confirmation check
    const confirmPassword = document.getElementById('confirmPassword');
    if (confirmPassword) {
        confirmPassword.addEventListener('input', function() {
            const newPass = document.getElementById('newPassword').value;
            const confirmPass = this.value;
            const matchText = document.getElementById('passwordMatchText');
            
            if (confirmPass === '') {
                matchText.textContent = '';
            } else if (newPass === confirmPass) {
                matchText.textContent = '✓ Passwords match';
                matchText.className = 'text-success';
            } else {
                matchText.textContent = '✗ Passwords do not match';
                matchText.className = 'text-danger';
            }
        });
    }
    
    // Settings functions
    function resetSettings() {
        document.querySelectorAll('#settings input[type="checkbox"]').forEach(checkbox => {
            if (checkbox.id === 'notifEmail') checkbox.checked = true;
            if (checkbox.id === 'notifWhatsApp') checkbox.checked = true;
            if (checkbox.id === 'notifPromo') checkbox.checked = false;
        });
        document.querySelector('#settings select').value = 'Bahasa Indonesia';
        showToast('Settings have been reset', 'info');
    }
    
    function saveSettings() {
        showToast('Preferences saved successfully!', 'success');
    }
    
    function confirmDelete() {
        if (confirm('Are you sure you want to delete your account? This action cannot be undone.')) {
            showToast('Account deletion feature is under development', 'warning');
        }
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
    
    // Auto hide alerts
    setTimeout(() => {
        document.querySelectorAll('.alert-custom').forEach(alert => {
            alert.style.opacity = '0';
            alert.style.transition = 'opacity 0.5s ease';
            setTimeout(() => alert.remove(), 500);
        });
    }, 5000);
    </script>
</body>
</html>