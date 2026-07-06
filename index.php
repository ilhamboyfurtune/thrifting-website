<?php
// Error reporting untuk debugging (hapus saat production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'koneksi.php';

// Pastikan session sudah dimulai
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Cek koneksi database
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Hitung total produk
$total_produk_query = "SELECT COUNT(*) as total FROM produk";
$total_produk_result = mysqli_query($koneksi, $total_produk_query);

if ($total_produk_result) {
    $total_produk = mysqli_fetch_assoc($total_produk_result)['total'];
} else {
    $total_produk = 0;
}

// Ambil 8 produk terbaru
$query_produk = "SELECT * FROM produk ORDER BY created_at DESC LIMIT 8";
$result_produk = mysqli_query($koneksi, $query_produk);

// Hitung total pesanan selesai untuk statistik
$pesanan_selesai_query = "SELECT COUNT(*) as total FROM pesanan WHERE status = 'selesai'";
$pesanan_selesai_result = mysqli_query($koneksi, $pesanan_selesai_query);

if ($pesanan_selesai_result) {
    $total_orders = mysqli_fetch_assoc($pesanan_selesai_result)['total'];
} else {
    $total_orders = 0;
}
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BoyFurtune Archive | Premium Sustainable Fashion</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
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
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            line-height: 1.6;
            overflow-x: hidden;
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
        
        /* Hero Section */
        .hero-section {
            background: var(--gradient-dark);
            position: relative;
            overflow: hidden;
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 120px 0 80px;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 20% 30%, rgba(0, 255, 157, 0.08) 0%, transparent 50%),
                radial-gradient(circle at 80% 70%, rgba(0, 198, 255, 0.08) 0%, transparent 50%);
            z-index: 1;
        }
        
        .hero-content {
            position: relative;
            z-index: 2;
        }
        
        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: rgba(0, 255, 157, 0.1);
            border: 1px solid rgba(0, 255, 157, 0.2);
            border-radius: 50px;
            padding: 10px 20px;
            margin-bottom: 30px;
            backdrop-filter: blur(10px);
        }
        
        .hero-badge i {
            color: var(--accent-green);
            font-size: 1.2rem;
        }
        
        .hero-badge span {
            font-weight: 600;
            font-size: 0.9rem;
            letter-spacing: 0.5px;
        }
        
        .display-title {
            font-size: 4.5rem;
            font-weight: 900;
            line-height: 1.1;
            margin-bottom: 1.5rem;
            letter-spacing: -0.02em;
        }
        
        .display-subtitle {
            font-size: 1.25rem;
            color: var(--muted-text);
            margin-bottom: 2.5rem;
            max-width: 600px;
            line-height: 1.7;
        }
        
        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin: 4rem 0;
        }
        
        .stat-card {
            background: var(--card-dark);
            border: 1px solid var(--border-dark);
            border-radius: 24px;
            padding: 2rem;
            text-align: center;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--gradient-primary);
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .stat-card:hover::before {
            opacity: 1;
        }
        
        .stat-card:hover {
            transform: translateY(-8px);
            border-color: rgba(0, 255, 157, 0.3);
            box-shadow: var(--shadow-xl);
        }
        
        .stat-icon {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: rgba(0, 255, 157, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 1.8rem;
            color: var(--accent-green);
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 0.5rem;
            line-height: 1;
        }
        
        /* Category Cards */
        .category-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.5rem;
            margin: 3rem 0;
        }
        
        .category-card {
            background: var(--card-dark);
            border: 1px solid var(--border-dark);
            border-radius: 20px;
            padding: 2rem 1.5rem;
            text-align: center;
            text-decoration: none;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            display: block;
        }
        
        .category-card::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--gradient-primary);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }
        
        .category-card:hover {
            transform: translateY(-8px);
            border-color: rgba(0, 255, 157, 0.3);
            box-shadow: var(--shadow-lg);
        }
        
        .category-card:hover::after {
            transform: scaleX(1);
        }
        
        .category-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: rgba(0, 255, 157, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.25rem;
            transition: all 0.3s ease;
            overflow: hidden;
        }
        
        .category-img {
            width: 45px;
            height: 45px;
            object-fit: contain;
            transition: transform 0.3s ease;
        }
        
        .category-card:hover .category-img {
            transform: scale(1.1);
        }
        
        .category-icon i {
            font-size: 2rem;
            color: var(--accent-green);
        }
        
        .category-card:hover .category-icon {
            background: rgba(0, 255, 157, 0.2);
            transform: scale(1.05);
        }
        
        .category-card h5 {
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: var(--light-text);
        }
        
        .category-card p {
            color: var(--muted-text);
            font-size: 0.75rem;
            margin-bottom: 0;
        }
        
        /* Product Cards Premium */
        .product-card {
            background: var(--card-dark);
            border: 1px solid var(--border-dark);
            border-radius: 24px;
            overflow: hidden;
            height: 100%;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }
        
        .product-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: var(--gradient-primary);
            opacity: 0;
            transition: opacity 0.3s ease;
            z-index: 1;
        }
        
        .product-card:hover::before {
            opacity: 1;
        }
        
        .product-card:hover {
            transform: translateY(-10px);
            border-color: rgba(0, 255, 157, 0.3);
            box-shadow: var(--shadow-xl);
        }
        
        .product-image-container {
            position: relative;
            width: 100%;
            height: 260px;
            overflow: hidden;
            background: var(--secondary-dark);
        }
        
        .product-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .product-card:hover .product-image {
            transform: scale(1.08);
        }
        
        .product-badge {
            position: absolute;
            top: 1rem;
            left: 1rem;
            background: var(--gradient-primary);
            color: #000;
            padding: 0.375rem 0.875rem;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            z-index: 2;
        }
        
        .product-body {
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            height: calc(100% - 260px);
        }
        
        .product-title {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: var(--light-text);
            display: -webkit-box;
            -webkit-line-clamp: 2;
            line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .product-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.75rem;
        }
        
        .product-category {
            color: var(--muted-text);
            font-size: 0.8rem;
        }
        
        .product-size {
            background: var(--secondary-dark);
            color: var(--light-text);
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 600;
        }
        
        .product-price {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--accent-green);
            margin: 0.5rem 0 1rem;
        }
        
        .product-actions {
            margin-top: auto;
            padding-top: 1rem;
            border-top: 1px solid var(--border-dark);
        }
        
        /* Welcome Alert Premium */
        .welcome-alert {
            background: linear-gradient(135deg, rgba(0, 255, 157, 0.1), rgba(0, 198, 255, 0.05));
            border: 1px solid rgba(0, 255, 157, 0.2);
            border-radius: 20px;
            padding: 1.25rem 1.5rem;
            margin: 1.5rem 0;
            animation: slideInDown 0.5s ease-out;
            backdrop-filter: blur(10px);
        }
        
        .welcome-alert .alert-content {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .welcome-alert .alert-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: rgba(0, 255, 157, 0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: var(--accent-green);
            flex-shrink: 0;
        }
        
        .welcome-alert .alert-text h6 {
            font-weight: 700;
            margin-bottom: 0.25rem;
            color: var(--light-text);
        }
        
        .welcome-alert .alert-text p {
            color: var(--muted-text);
            margin-bottom: 0;
            font-size: 0.9rem;
        }
        
        .welcome-alert .btn-close {
            filter: invert(1);
            opacity: 0.7;
            transition: opacity 0.2s ease;
        }
        
        .welcome-alert .btn-close:hover {
            opacity: 1;
        }
        
        /* Section Headers Premium */
        .section-header {
            margin-bottom: 3rem;
            text-align: center;
        }
        
        .section-title {
            font-size: 2.8rem;
            font-weight: 800;
            margin-bottom: 1rem;
            position: relative;
            display: inline-block;
            background: linear-gradient(135deg, var(--light-text) 0%, var(--accent-green) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -12px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: var(--gradient-primary);
            border-radius: 2px;
        }
        
        .section-subtitle {
            color: var(--muted-text);
            font-size: 1.125rem;
            margin-bottom: 0;
        }
        
        /* Testimonial Cards Premium */
        .testimonial-card {
            background: var(--card-dark);
            border: 1px solid var(--border-dark);
            border-radius: 24px;
            padding: 2rem;
            height: 100%;
            transition: all 0.4s ease;
        }
        
        .testimonial-card:hover {
            border-color: rgba(0, 255, 157, 0.3);
            transform: translateY(-8px);
            box-shadow: var(--shadow-lg);
        }
        
        .testimonial-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        
        .testimonial-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: var(--gradient-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: #000;
            font-weight: 700;
        }
        
        .testimonial-rating {
            color: #ffd700;
            margin-bottom: 0.5rem;
        }
        
        /* CTA Section Premium */
        .cta-section {
            background: linear-gradient(135deg, var(--card-dark), var(--secondary-dark));
            border-radius: 32px;
            padding: 5rem;
            margin: 5rem 0;
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(0, 255, 157, 0.1);
        }
        
        .cta-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 30% 50%, rgba(0, 255, 157, 0.05) 0%, transparent 60%);
        }
        
        .cta-section::after {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(0, 255, 157, 0.1) 0%, transparent 70%);
            border-radius: 50%;
        }
        
        .cta-content {
            position: relative;
            z-index: 2;
        }
        
        /* Buttons Premium */
        .btn {
            padding: 0.875rem 1.75rem;
            border-radius: 14px;
            font-weight: 600;
            font-size: 0.9375rem;
            letter-spacing: 0.3px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
        }
        
        .btn-primary {
            background: var(--gradient-primary);
            color: #000;
        }
        
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-lg);
            color: #000;
        }
        
        .btn-outline-primary {
            background: transparent;
            border: 2px solid var(--accent-green);
            color: var(--accent-green);
        }
        
        .btn-outline-primary:hover {
            background: var(--accent-green);
            color: #000;
            transform: translateY(-3px);
        }
        
        .btn-lg {
            padding: 1rem 2.5rem;
            font-size: 1rem;
        }
        
        /* Text Gradient */
        .text-gradient {
            background: linear-gradient(135deg, var(--accent-green), var(--accent-green-dark));
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        /* Animations */
        @keyframes slideInDown {
            from {
                transform: translateY(-30px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
        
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
        
        /* Floating Animation for Category Cards */
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        
        .category-card:nth-child(1) { animation: float 4s ease-in-out infinite; }
        .category-card:nth-child(2) { animation: float 4.5s ease-in-out infinite 0.5s; }
        .category-card:nth-child(3) { animation: float 5s ease-in-out infinite 1s; }
        .category-card:nth-child(4) { animation: float 3.5s ease-in-out infinite 1.5s; }
        .category-card:nth-child(5) { animation: float 4.2s ease-in-out infinite 2s; }
        .category-card:nth-child(6) { animation: float 4.8s ease-in-out infinite 2.5s; }
        .category-card:nth-child(7) { animation: float 3.8s ease-in-out infinite 3s; }
        .category-card:nth-child(8) { animation: float 4.5s ease-in-out infinite 3.5s; }
        
        /* Responsive Design */
        @media (max-width: 1200px) {
            .category-grid {
                grid-template-columns: repeat(4, 1fr);
            }
        }
        
        @media (max-width: 992px) {
            .display-title {
                font-size: 3.5rem;
            }
            .category-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }
        
        @media (max-width: 768px) {
            .display-title {
                font-size: 2.5rem;
            }
            
            .display-subtitle {
                font-size: 1rem;
            }
            
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 1rem;
            }
            
            .category-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 1rem;
            }
            
            .product-image-container {
                height: 200px;
            }
            
            .cta-section {
                padding: 3rem 1.5rem;
                margin: 3rem 0;
            }
            
            .section-title {
                font-size: 2rem;
            }
            
            .welcome-alert {
                margin: 1rem 0;
            }
            
            .welcome-alert .alert-content {
                flex-direction: column;
                text-align: center;
                gap: 1rem;
            }
            
            .welcome-alert .alert-icon {
                width: 40px;
                height: 40px;
                font-size: 1.25rem;
            }
        }
        
        @media (max-width: 576px) {
            .stats-grid,
            .category-grid {
                grid-template-columns: 1fr;
            }
            
            .display-title {
                font-size: 2rem;
            }
            
            .btn-lg {
                padding: 0.75rem 1.5rem;
                font-size: 0.9rem;
            }
        }
        
        /* Smooth Scroll */
        html {
            scroll-behavior: smooth;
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
    
    <!-- Welcome Message -->
    <?php if(isset($_SESSION['user_id'])): ?>
    <div class="container mt-4">
        <div class="welcome-alert alert-dismissible fade show" role="alert">
            <div class="alert-content">
                <div class="alert-icon">
                    <i class="fas fa-user-circle"></i>
                </div>
                <div class="alert-text flex-grow-1">
                    <h6>Welcome back, <span class="text-gradient"><?php echo isset($_SESSION['nama_lengkap']) ? htmlspecialchars($_SESSION['nama_lengkap']) : 'User'; ?></span>!</h6>
                    <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                    <p>You're logged in as <span class="badge bg-primary ms-1">Admin</span> | 
                    <a href="admin/dashboard.php" class="text-decoration-underline" style="color: var(--accent-green);">Go to Dashboard</a></p>
                    <?php else: ?>
                    <p>Ready to explore our premium collection?</p>
                    <?php endif; ?>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <div class="hero-content" data-aos="fade-right" data-aos-duration="1000">
                        <div class="hero-badge">
                            <i class="fas fa-leaf"></i>
                            <span>Premium Sustainable Fashion</span>
                        </div>
                        
                        <h1 class="display-title">
                            Redefine Style<br>
                            <span class="text-gradient">Reimagine Fashion</span>
                        </h1>
                        
                        <p class="display-subtitle">
                            Discover curated premium thrifted fashion where sustainability meets sophistication. 
                            Every piece tells a story, every purchase makes a difference.
                        </p>
                        
                        <div class="d-flex flex-wrap gap-3">
                            <?php if(!isset($_SESSION['user_id'])): ?>
                            <a href="register.php" class="btn btn-primary btn-lg">
                                <i class="fas fa-user-plus me-2"></i>Join Now
                            </a>
                            <a href="login.php" class="btn btn-outline-primary btn-lg">
                                <i class="fas fa-sign-in-alt me-2"></i>Sign In
                            </a>
                            <?php else: ?>
                            <a href="produk.php" class="btn btn-primary btn-lg">
                                <i class="fas fa-shopping-bag me-2"></i>Shop Collection
                            </a>
                            <a href="profile.php" class="btn btn-outline-primary btn-lg">
                                <i class="fas fa-user me-2"></i>My Profile
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6" data-aos="fade-left" data-aos-duration="1000">
                    <div class="row g-4">
                        <div class="col-6">
                            <div class="category-card">
                                <div class="category-icon">
                                    <i class="fas fa-recycle"></i>
                                </div>
                                <h5 class="fw-bold mb-2">Eco-Friendly</h5>
                                <p class="text-muted small mb-0">Sustainable fashion choices</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="category-card">
                                <div class="category-icon">
                                    <i class="fas fa-gem"></i>
                                </div>
                                <h5 class="fw-bold mb-2">Premium</h5>
                                <p class="text-muted small mb-0">Curated quality selection</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="category-card">
                                <div class="category-icon">
                                    <i class="fas fa-tag"></i>
                                </div>
                                <h5 class="fw-bold mb-2">Affordable</h5>
                                <p class="text-muted small mb-0">Luxury at thrift prices</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="category-card">
                                <div class="category-icon">
                                    <i class="fas fa-shipping-fast"></i>
                                </div>
                                <h5 class="fw-bold mb-2">Fast Delivery</h5>
                                <p class="text-muted small mb-0">Nationwide shipping</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Stats Section -->
    <section class="py-5">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-card" data-aos="zoom-in" data-aos-duration="600">
                    <div class="stat-icon">
                        <i class="fas fa-tshirt"></i>
                    </div>
                    <h3 class="stat-number"><?php echo number_format($total_produk); ?>+</h3>
                    <p class="text-muted mb-0">Premium Items</p>
                </div>
                
                <div class="stat-card" data-aos="zoom-in" data-aos-duration="600" data-aos-delay="100">
                    <div class="stat-icon">
                        <i class="fas fa-shopping-bag"></i>
                    </div>
                    <h3 class="stat-number"><?php echo $total_orders ?: '500'; ?>+</h3>
                    <p class="text-muted mb-0">Orders Completed</p>
                </div>
                
                <div class="stat-card" data-aos="zoom-in" data-aos-duration="600" data-aos-delay="200">
                    <div class="stat-icon">
                        <i class="fas fa-shipping-fast"></i>
                    </div>
                    <h3 class="stat-number">24/7</h3>
                    <p class="text-muted mb-0">Fast Delivery</p>
                </div>
                
                <div class="stat-card" data-aos="zoom-in" data-aos-duration="600" data-aos-delay="300">
                    <div class="stat-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3 class="stat-number">98%</h3>
                    <p class="text-muted mb-0">Satisfaction</p>
                </div>
            </div>
        </div>
    </section>
    
    <!-- New Arrivals Section -->
    <section class="py-5">
        <div class="container">
            <div class="section-header" data-aos="fade-up" data-aos-duration="800">
                <h2 class="section-title">New Arrivals</h2>
                <p class="section-subtitle">Freshly curated premium pieces just for you</p>
            </div>
            
            <div class="row g-4">
                <?php 
                $delay = 0;
                if ($result_produk && mysqli_num_rows($result_produk) > 0):
                    while($produk = mysqli_fetch_assoc($result_produk)): 
                ?>
                <div class="col-xl-3 col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="600" data-aos-delay="<?php echo $delay; ?>">
                    <div class="product-card">
                        <div class="product-image-container">
                            <img src="img/<?php echo htmlspecialchars($produk['gambar']); ?>" 
                                 class="product-image" 
                                 alt="<?php echo htmlspecialchars($produk['nama']); ?>"
                                 onerror="this.onerror=null; this.src='https://placehold.co/500x500?text=Product'">
                            <div class="product-badge">
                                <?php echo ucfirst(htmlspecialchars($produk['kondisi'])); ?>
                            </div>
                        </div>
                        
                        <div class="product-body">
                            <div class="product-meta">
                                <span class="product-category"><?php echo htmlspecialchars($produk['kategori']); ?></span>
                                <span class="product-size"><?php echo htmlspecialchars($produk['ukuran']); ?></span>
                            </div>
                            
                            <h5 class="product-title"><?php echo htmlspecialchars($produk['nama']); ?></h5>
                            
                            <div class="product-price">
                                Rp <?php echo number_format($produk['harga'], 0, ',', '.'); ?>
                            </div>
                            
                            <div class="product-actions">
                                <div class="d-grid gap-2">
                                    <a href="detail_produk.php?id=<?php echo $produk['id']; ?>" 
                                       class="btn btn-outline-primary">
                                        <i class="fas fa-eye me-2"></i>View Details
                                    </a>
                                    <?php if(isset($_SESSION['user_id'])): ?>
                                    <a href="proses.php?aksi=tambah_keranjang&id=<?php echo $produk['id']; ?>" 
                                       class="btn btn-primary">
                                        <i class="fas fa-shopping-cart me-2"></i>Add to Cart
                                    </a>
                                    <?php else: ?>
                                    <a href="login.php" class="btn btn-primary">
                                        <i class="fas fa-sign-in-alt me-2"></i>Login to Buy
                                    </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php 
                $delay += 100;
                endwhile; 
                else:
                ?>
                <div class="col-12 text-center py-5">
                    <p class="text-muted">No products available at the moment.</p>
                </div>
                <?php endif; ?>
            </div>
            
            <div class="text-center mt-5" data-aos="fade-up" data-aos-duration="600" data-aos-delay="400">
                <a href="produk.php" class="btn btn-outline-primary btn-lg">
                    View All Products <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </section>
    
    <!-- Categories Section - Menggunakan Gambar dengan Fallback -->
    <section class="py-5" style="background: var(--secondary-dark);">
        <div class="container">
            <div class="section-header" data-aos="fade-up" data-aos-duration="800">
                <h2 class="section-title">Shop by Category</h2>
                <p class="section-subtitle">Find your perfect style in our curated collections</p>
            </div>
            
            <div class="category-grid">
                <!-- Kaos / T-Shirts -->
                <a href="produk.php?kategori=Kaos" class="category-card" data-aos="zoom-in" data-aos-duration="500" data-aos-delay="0">
                    <div class="category-icon">
                        <img src="img/icons/kaos.png" 
                             alt="Kaos" 
                             class="category-img"
                             onerror="this.onerror=null; this.parentElement.innerHTML = '<i class=\'fas fa-tshirt\'></i>';">
                    </div>
                    <h5 class="fw-bold mb-2">Kaos</h5>
                    <p class="text-muted small mb-0">T-Shirts Collection</p>
                </a>
                
                <!-- Kemeja / Shirts -->
                <a href="produk.php?kategori=Kemeja" class="category-card" data-aos="zoom-in" data-aos-duration="500" data-aos-delay="50">
                    <div class="category-icon">
                        <img src="img/icons/kemeja.png" 
                             alt="Kemeja" 
                             class="category-img"
                             onerror="this.onerror=null; this.parentElement.innerHTML = '<i class=\'fas fa-shirt\'></i>';">
                    </div>
                    <h5 class="fw-bold mb-2">Kemeja</h5>
                    <p class="text-muted small mb-0">Shirts Collection</p>
                </a>
                
                <!-- Jaket / Jackets -->
                <a href="produk.php?kategori=Jaket" class="category-card" data-aos="zoom-in" data-aos-duration="500" data-aos-delay="100">
                    <div class="category-icon">
                        <img src="img/icons/jaket.png" 
                             alt="Jaket" 
                             class="category-img"
                             onerror="this.onerror=null; this.parentElement.innerHTML = '<i class=\'fas fa-vest\'></i>';">
                    </div>
                    <h5 class="fw-bold mb-2">Jaket</h5>
                    <p class="text-muted small mb-0">Jackets Collection</p>
                </a>
                
                <!-- Celana / Pants -->
                <a href="produk.php?kategori=Celana" class="category-card" data-aos="zoom-in" data-aos-duration="500" data-aos-delay="150">
                    <div class="category-icon">
                        <img src="img/icons/celana.png" 
                             alt="Celana" 
                             class="category-img"
                             onerror="this.onerror=null; this.parentElement.innerHTML = '<i class=\'fas fa-shopping-bag\'></i>';">
                    </div>
                    <h5 class="fw-bold mb-2">Celana</h5>
                    <p class="text-muted small mb-0">Pants Collection</p>
                </a>
                
                <!-- Dress / Dresses -->
                <a href="produk.php?kategori=Dress" class="category-card" data-aos="zoom-in" data-aos-duration="500" data-aos-delay="200">
                    <div class="category-icon">
                        <img src="img/icons/dress.png" 
                             alt="Dress" 
                             class="category-img"
                             onerror="this.onerror=null; this.parentElement.innerHTML = '<i class=\'fas fa-female\'></i>';">
                    </div>
                    <h5 class="fw-bold mb-2">Dress</h5>
                    <p class="text-muted small mb-0">Dresses Collection</p>
                </a>
                
                <!-- Hoodie / Hoodies -->
                <a href="produk.php?kategori=Hoodie" class="category-card" data-aos="zoom-in" data-aos-duration="500" data-aos-delay="250">
                    <div class="category-icon">
                        <img src="img/icons/hoodie.png" 
                             alt="Hoodie" 
                             class="category-img"
                             onerror="this.onerror=null; this.parentElement.innerHTML = '<i class=\'fas fa-tshirt\'></i>';">
                    </div>
                    <h5 class="fw-bold mb-2">Hoodie</h5>
                    <p class="text-muted small mb-0">Hoodies Collection</p>
                </a>
                
                <!-- Sweater / Sweaters -->
                <a href="produk.php?kategori=Sweater" class="category-card" data-aos="zoom-in" data-aos-duration="500" data-aos-delay="300">
                    <div class="category-icon">
                        <img src="img/icons/sweater.png" 
                             alt="Sweater" 
                             class="category-img"
                             onerror="this.onerror=null; this.parentElement.innerHTML = '<i class=\'fas fa-thermometer-half\'></i>';">
                    </div>
                    <h5 class="fw-bold mb-2">Sweater</h5>
                    <p class="text-muted small mb-0">Sweaters Collection</p>
                </a>
                
                <!-- Aksesoris / Accessories -->
                <a href="produk.php?kategori=Aksesoris" class="category-card" data-aos="zoom-in" data-aos-duration="500" data-aos-delay="350">
                    <div class="category-icon">
                        <img src="img/icons/aksesoris.png" 
                             alt="Aksesoris" 
                             class="category-img"
                             onerror="this.onerror=null; this.parentElement.innerHTML = '<i class=\'fas fa-gem\'></i>';">
                    </div>
                    <h5 class="fw-bold mb-2">Aksesoris</h5>
                    <p class="text-muted small mb-0">Accessories Collection</p>
                </a>
            </div>
        </div>
    </section>
    
    <!-- Testimonials Section -->
    <section class="py-5">
        <div class="container">
            <div class="section-header" data-aos="fade-up" data-aos-duration="800">
                <h2 class="section-title">Client Stories</h2>
                <p class="section-subtitle">What our community says about us</p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4" data-aos="fade-up" data-aos-duration="600" data-aos-delay="0">
                    <div class="testimonial-card">
                        <div class="testimonial-header">
                            <div class="testimonial-avatar">
                                S
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1">Sarah M.</h5>
                                <div class="testimonial-rating">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                            </div>
                        </div>
                        <p class="text-muted mb-0">
                            "The quality of thrifted items here is exceptional! I've shopped multiple times 
                            and always received items in perfect condition. Sustainable fashion never looked so good."
                        </p>
                    </div>
                </div>
                
                <div class="col-md-4" data-aos="fade-up" data-aos-duration="600" data-aos-delay="100">
                    <div class="testimonial-card">
                        <div class="testimonial-header">
                            <div class="testimonial-avatar">
                                D
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1">David L.</h5>
                                <div class="testimonial-rating">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star-half-alt"></i>
                                </div>
                            </div>
                        </div>
                        <p class="text-muted mb-0">
                            "Amazing value for the quality. Fast shipping and perfect packaging. 
                            Highly recommended for anyone looking for unique, sustainable fashion!"
                        </p>
                    </div>
                </div>
                
                <div class="col-md-4" data-aos="fade-up" data-aos-duration="600" data-aos-delay="200">
                    <div class="testimonial-card">
                        <div class="testimonial-header">
                            <div class="testimonial-avatar">
                                E
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1">Emma R.</h5>
                                <div class="testimonial-rating">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                            </div>
                        </div>
                        <p class="text-muted mb-0">
                            "I love the vintage dress collection here. Unique pieces that you won't find elsewhere. 
                            Service is friendly and very helpful. Truly premium thrifting experience."
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- CTA Section -->
    <section class="cta-section">
        <div class="cta-content">
            <div class="row align-items-center">
                <div class="col-lg-8" data-aos="fade-right" data-aos-duration="800">
                    <h2 class="fw-bold mb-3 display-4">Ready to Join the Sustainable Fashion Movement?</h2>
                    <p class="lead text-secondary mb-4">
                        Start your journey with us and discover premium thrifted fashion that makes a difference.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end mt-3 mt-lg-0" data-aos="fade-left" data-aos-duration="800">
                    <?php if(!isset($_SESSION['user_id'])): ?>
                    <a href="register.php" class="btn btn-primary btn-lg">
                        <i class="fas fa-user-plus me-2"></i>Join Now
                    </a>
                    <?php else: ?>
                    <a href="produk.php" class="btn btn-primary btn-lg">
                        <i class="fas fa-shopping-bag me-2"></i>Shop Now
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Footer -->
    <?php include 'footer.php'; ?>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- AOS Animation JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize AOS
        AOS.init({
            duration: 800,
            once: true,
            offset: 100,
            easing: 'ease-in-out'
        });
        
        // Auto dismiss welcome alert after 8 seconds
        const welcomeAlert = document.querySelector('.welcome-alert');
        if (welcomeAlert) {
            setTimeout(() => {
                const bsAlert = bootstrap.Alert.getOrCreateInstance(welcomeAlert);
                if (bsAlert) bsAlert.close();
            }, 8000);
        }
        
        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
        
        // Add hover effect for category cards
        const categoryCards = document.querySelectorAll('.category-card');
        categoryCards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-10px)';
            });
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
    });
    </script>
</body>
</html>