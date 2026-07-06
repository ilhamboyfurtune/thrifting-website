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

if(!isset($_GET['id'])) {
    header("Location: produk.php");
    exit();
}

$id = intval($_GET['id']);

// ========== MENGGUNAKAN PREPARED STATEMENT ==========
$query = "SELECT * FROM produk WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if(mysqli_num_rows($result) == 0) {
    header("Location: produk.php");
    exit();
}

$produk = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

// Ambil produk terkait berdasarkan kategori dengan prepared statement
$related_query = "SELECT * FROM produk WHERE kategori = ? AND id != ? ORDER BY RAND() LIMIT 4";
$related_stmt = mysqli_prepare($koneksi, $related_query);
mysqli_stmt_bind_param($related_stmt, "si", $produk['kategori'], $id);
mysqli_stmt_execute($related_stmt);
$related_result = mysqli_stmt_get_result($related_stmt);

// Hitung rating rata-rata (simulasi)
$avg_rating = 4.8;
$total_reviews = 127;
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($produk['nama']); ?> - BoyFurtune Archive</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- Lightbox CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.min.css" rel="stylesheet">
    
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
        
        /* Breadcrumb Premium */
        .custom-breadcrumb {
            background: transparent;
            padding: 1.5rem 0;
        }
        
        .breadcrumb-item a {
            color: var(--muted-text);
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .breadcrumb-item a:hover {
            color: var(--accent-green);
        }
        
        .breadcrumb-item.active {
            color: var(--accent-green);
        }
        
        /* Product Gallery Premium */
        .product-gallery {
            background: var(--card-dark);
            border-radius: 28px;
            padding: 2rem;
            border: 1px solid var(--border-dark);
            transition: all 0.3s ease;
        }
        
        .product-gallery:hover {
            border-color: rgba(0, 255, 157, 0.2);
            box-shadow: var(--shadow-lg);
        }
        
        .main-image-container {
            position: relative;
            overflow: hidden;
            border-radius: 20px;
            background: var(--secondary-dark);
        }
        
        .main-image {
            width: 100%;
            height: 500px;
            object-fit: contain;
            transition: transform 0.5s ease;
            cursor: zoom-in;
        }
        
        .main-image:hover {
            transform: scale(1.02);
        }
        
        .thumbnail-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-top: 20px;
        }
        
        .thumbnail {
            width: 100%;
            height: 90px;
            object-fit: cover;
            border-radius: 14px;
            cursor: pointer;
            border: 2px solid transparent;
            transition: all 0.3s ease;
        }
        
        .thumbnail:hover {
            transform: translateY(-3px);
            border-color: rgba(0, 255, 157, 0.5);
        }
        
        .thumbnail.active {
            border-color: var(--accent-green);
            box-shadow: var(--shadow-sm);
        }
        
        .thumbnail-placeholder {
            height: 90px;
            background: var(--secondary-dark);
            border: 2px dashed var(--border-dark);
            border-radius: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .thumbnail-placeholder:hover {
            border-color: var(--accent-green);
            background: rgba(0, 255, 157, 0.05);
        }
        
        /* Product Info Premium */
        .product-header {
            border-bottom: 1px solid var(--border-dark);
            padding-bottom: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .product-badges {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 1rem;
        }
        
        .badge-custom {
            padding: 0.5rem 1rem;
            border-radius: 30px;
            font-weight: 600;
            font-size: 0.8rem;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .product-title {
            font-size: 2.2rem;
            font-weight: 800;
            margin-bottom: 1rem;
            line-height: 1.2;
        }
        
        .product-rating {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
        }
        
        .stars {
            color: #ffd700;
            font-size: 1rem;
        }
        
        .rating-count {
            color: var(--muted-text);
            font-size: 0.9rem;
        }
        
        /* Price Display Premium */
        .price-display {
            background: linear-gradient(135deg, rgba(0, 255, 157, 0.05), rgba(0, 198, 255, 0.02));
            padding: 2rem;
            border-radius: 24px;
            border: 1px solid var(--border-dark);
            margin-bottom: 2rem;
        }
        
        .price-amount {
            font-size: 3.5rem;
            font-weight: 800;
            color: var(--accent-green);
            line-height: 1;
        }
        
        .price-original {
            text-decoration: line-through;
            color: var(--muted-text);
            font-size: 1.2rem;
            margin-left: 1rem;
        }
        
        /* Stock Info Premium */
        .stock-info {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 1.25rem;
            background: rgba(0, 255, 157, 0.05);
            border-radius: 20px;
            border-left: 4px solid var(--accent-green);
            margin-bottom: 2rem;
        }
        
        /* Action Buttons Premium */
        .action-buttons {
            display: grid;
            gap: 1rem;
            margin-bottom: 2rem;
        }
        
        .btn-action {
            padding: 1rem 1.5rem;
            font-weight: 700;
            font-size: 1rem;
            border-radius: 16px;
            transition: all 0.3s ease;
            text-align: center;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            cursor: pointer;
            border: none;
        }
        
        .btn-primary-custom {
            background: var(--gradient-primary);
            color: #000;
            border: none;
        }
        
        .btn-primary-custom:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-lg);
        }
        
        .btn-primary-custom:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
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
        
        .btn-outline-custom:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
        }
        
        .btn-danger-custom {
            background: rgba(255, 71, 87, 0.1);
            border: 1px solid rgba(255, 71, 87, 0.3);
            color: #ff6b8b;
        }
        
        /* Features Grid Premium */
        .features-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
            margin-top: 1rem;
        }
        
        .feature-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            background: rgba(255, 255, 255, 0.02);
            border-radius: 16px;
            border: 1px solid var(--border-dark);
            transition: all 0.3s ease;
        }
        
        .feature-item:hover {
            border-color: rgba(0, 255, 157, 0.3);
            transform: translateY(-2px);
        }
        
        .feature-icon {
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
        
        /* Quantity Selector */
        .quantity-selector {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        
        .quantity-label {
            font-weight: 600;
            color: var(--light-text);
        }
        
        .quantity-control {
            display: inline-flex;
            align-items: center;
            background: var(--secondary-dark);
            border: 1px solid var(--border-dark);
            border-radius: 40px;
            padding: 0.25rem;
        }
        
        .quantity-minus, .quantity-plus {
            width: 38px;
            height: 38px;
            border: none;
            background: rgba(0, 255, 157, 0.1);
            color: var(--accent-green);
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        
        .quantity-minus:hover, .quantity-plus:hover {
            background: rgba(0, 255, 157, 0.2);
            transform: scale(1.05);
        }
        
        .quantity-number {
            width: 50px;
            text-align: center;
            background: transparent;
            border: none;
            color: var(--light-text);
            font-weight: 700;
            font-size: 1.1rem;
        }
        
        /* Description Section Premium */
        .description-section {
            background: var(--card-dark);
            border-radius: 28px;
            padding: 2rem;
            border: 1px solid var(--border-dark);
            margin-top: 3rem;
        }
        
        .description-tabs {
            display: flex;
            gap: 1rem;
            border-bottom: 1px solid var(--border-dark);
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }
        
        .desc-tab {
            padding: 0.75rem 1.5rem;
            cursor: pointer;
            font-weight: 600;
            color: var(--muted-text);
            border-bottom: 3px solid transparent;
            transition: all 0.3s ease;
        }
        
        .desc-tab:hover {
            color: var(--accent-green);
        }
        
        .desc-tab.active {
            color: var(--accent-green);
            border-bottom-color: var(--accent-green);
        }
        
        .tab-content {
            display: none;
            animation: fadeInUp 0.3s ease-out;
        }
        
        .tab-content.active {
            display: block;
        }
        
        /* Specs Table */
        .specs-table {
            width: 100%;
        }
        
        .specs-table tr {
            border-bottom: 1px solid var(--border-dark);
        }
        
        .specs-table td {
            padding: 1rem 0;
        }
        
        .specs-table td:first-child {
            width: 40%;
            color: var(--muted-text);
            font-weight: 500;
        }
        
        .specs-table td:last-child {
            font-weight: 600;
        }
        
        /* Related Products Premium */
        .related-section {
            margin-top: 4rem;
        }
        
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            gap: 1rem;
        }
        
        .section-title {
            font-size: 1.8rem;
            font-weight: 800;
            margin: 0;
            background: linear-gradient(135deg, var(--light-text) 0%, var(--accent-green) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .related-product-card {
            background: var(--card-dark);
            border: 1px solid var(--border-dark);
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.4s ease;
            height: 100%;
        }
        
        .related-product-card:hover {
            transform: translateY(-8px);
            border-color: rgba(0, 255, 157, 0.3);
            box-shadow: var(--shadow-xl);
        }
        
        .related-product-image {
            width: 100%;
            height: 220px;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .related-product-card:hover .related-product-image {
            transform: scale(1.05);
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
        
        .fade-in-up {
            animation: fadeInUp 0.5s ease-out forwards;
        }
        
        /* Toast Notification */
        .detail-toast {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 99999;
            padding: 12px 20px;
            border-radius: 12px;
            font-size: 0.9rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 12px;
            animation: slideInRight 0.3s ease-out;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
            font-family: 'Inter', sans-serif;
        }
        
        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        @keyframes slideOutRight {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(100%);
                opacity: 0;
            }
        }
        
        /* Responsive */
        @media (max-width: 992px) {
            .product-title {
                font-size: 1.8rem;
            }
            
            .price-amount {
                font-size: 2.5rem;
            }
        }
        
        @media (max-width: 768px) {
            .product-gallery {
                padding: 1rem;
            }
            
            .main-image {
                height: 350px;
            }
            
            .thumbnail {
                height: 70px;
            }
            
            .features-grid {
                grid-template-columns: 1fr;
            }
            
            .section-header {
                flex-direction: column;
                text-align: center;
            }
            
            .quantity-selector {
                flex-wrap: wrap;
            }
        }
        
        @media (max-width: 576px) {
            .description-tabs {
                justify-content: center;
            }
            
            .desc-tab {
                padding: 0.5rem 1rem;
                font-size: 0.8rem;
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
    
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="custom-breadcrumb" data-aos="fade-down" data-aos-duration="600">
        <div class="container">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php"><i class="fas fa-home me-1"></i>Home</a></li>
                <li class="breadcrumb-item"><a href="produk.php">Products</a></li>
                <li class="breadcrumb-item"><a href="produk.php?kategori=<?php echo urlencode($produk['kategori']); ?>"><?php echo htmlspecialchars($produk['kategori']); ?></a></li>
                <li class="breadcrumb-item active"><?php echo htmlspecialchars(substr($produk['nama'], 0, 40)); ?>...</li>
            </ol>
        </div>
    </nav>
    
    <!-- Product Detail -->
    <div class="container py-4">
        <div class="row g-5">
            <!-- Product Gallery -->
            <div class="col-lg-6" data-aos="fade-right" data-aos-duration="800">
                <div class="product-gallery">
                    <div class="main-image-container">
                        <a href="img/<?php echo htmlspecialchars($produk['gambar']); ?>" data-lightbox="product-gallery">
                            <img src="img/<?php echo htmlspecialchars($produk['gambar']); ?>" 
                                 id="mainImage"
                                 class="main-image" 
                                 alt="<?php echo htmlspecialchars($produk['nama']); ?>"
                                 onerror="this.onerror=null; this.src='https://placehold.co/800x800?text=Product'">
                        </a>
                    </div>
                    
                    <div class="thumbnail-grid">
                        <img src="img/<?php echo htmlspecialchars($produk['gambar']); ?>" 
                             class="thumbnail active"
                             onclick="changeImage(this.src, this)"
                             alt="Thumbnail 1"
                             onerror="this.onerror=null; this.src='https://placehold.co/200x200?text=Image'">
                        
                        <div class="thumbnail-placeholder" 
                             onclick="showPlaceholderImage(this)">
                            <i class="fas fa-plus fa-lg text-muted"></i>
                        </div>
                        
                        <div class="thumbnail-placeholder"
                             onclick="showPlaceholderImage(this)">
                            <i class="fas fa-plus fa-lg text-muted"></i>
                        </div>
                        
                        <div class="thumbnail-placeholder"
                             onclick="showPlaceholderImage(this)">
                            <i class="fas fa-plus fa-lg text-muted"></i>
                        </div>
                    </div>
                    
                    <div class="text-center mt-3">
                        <small class="text-muted">
                            <i class="fas fa-expand me-1"></i> Klik gambar untuk memperbesar
                        </small>
                    </div>
                </div>
            </div>
            
            <!-- Product Info -->
            <div class="col-lg-6" data-aos="fade-left" data-aos-duration="800">
                <!-- Product Badges -->
                <div class="product-badges">
                    <span class="badge-custom" style="background: var(--gradient-primary); color: #000;">
                        <i class="fas fa-tag"></i> <?php echo htmlspecialchars(ucfirst($produk['kategori'])); ?>
                    </span>
                    <span class="badge-custom" style="background: <?php 
                        echo $produk['kondisi'] == 'like new' ? 'linear-gradient(135deg, #00ff9d, #00cc7d)' : 
                        ($produk['kondisi'] == 'sangat baik' ? 'linear-gradient(135deg, #00c6ff, #0099cc)' : 'linear-gradient(135deg, #6c757d, #495057)');
                    ?>; color: <?php echo $produk['kondisi'] == 'like new' ? '#000' : '#fff'; ?>;">
                        <i class="fas fa-star"></i> <?php echo htmlspecialchars(ucfirst($produk['kondisi'])); ?>
                    </span>
                    <span class="badge-custom" style="background: rgba(0, 255, 157, 0.1); border: 1px solid rgba(0, 255, 157, 0.2);">
                        <i class="fas fa-ruler"></i> Size: <?php echo htmlspecialchars($produk['ukuran']); ?>
                    </span>
                </div>
                
                <!-- Product Title -->
                <h1 class="product-title"><?php echo htmlspecialchars($produk['nama']); ?></h1>
                
                <!-- Rating -->
                <div class="product-rating">
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <span class="rating-count"><?php echo $avg_rating; ?> (<?php echo $total_reviews; ?> reviews)</span>
                </div>
                
                <!-- Price Display -->
                <div class="price-display">
                    <div class="d-flex align-items-baseline flex-wrap">
                        <div class="price-amount">
                            Rp <?php echo number_format($produk['harga'], 0, ',', '.'); ?>
                        </div>
                        <?php if($produk['kondisi'] == 'like new'): ?>
                        <div class="price-original">
                            Rp <?php echo number_format($produk['harga'] * 1.5, 0, ',', '.'); ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    <small class="text-muted">Termasuk semua biaya dan pajak</small>
                </div>
                
                <!-- Stock Info -->
                <div class="stock-info">
                    <div class="stock-icon">
                        <i class="fas fa-boxes fa-2x"></i>
                    </div>
                    <div class="flex-grow-1">
                        <h5 class="fw-bold mb-1">
                            Stok Tersedia: 
                            <span class="<?php echo $produk['stok'] < 3 ? 'text-danger' : 'text-success'; ?>">
                                <?php echo $produk['stok']; ?> unit
                            </span>
                        </h5>
                        <?php if($produk['stok'] < 3): ?>
                        <p class="mb-0 text-danger">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Stok terbatas! Segera pesan sebelum habis.
                        </p>
                        <?php else: ?>
                        <p class="mb-0 text-muted">
                            <i class="fas fa-check-circle me-2 text-success"></i>
                            Siap dikirim dalam 1x24 jam
                        </p>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Quantity Selector -->
                <div class="quantity-selector">
                    <span class="quantity-label">Jumlah:</span>
                    <div class="quantity-control">
                        <button class="quantity-minus" id="minusBtn" type="button">
                            <i class="fas fa-minus"></i>
                        </button>
                        <input type="text" class="quantity-number" id="quantityInput" value="1" readonly>
                        <button class="quantity-plus" id="plusBtn" type="button">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                    <small class="text-muted">Maksimal <?php echo $produk['stok']; ?> unit</small>
                </div>
                
                <!-- Action Buttons -->
                <div class="action-buttons">
                    <?php if($produk['stok'] > 0): ?>
                        <?php if(isset($_SESSION['user_id'])): ?>
                        <button class="btn-action btn-primary-custom" id="addToCartBtn" data-id="<?php echo $produk['id']; ?>" data-qty="1">
                            <i class="fas fa-cart-plus"></i> Tambah ke Keranjang
                        </button>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <button class="btn-action btn-outline-custom w-100" id="buyNowBtn" data-id="<?php echo $produk['id']; ?>">
                                    <i class="fas fa-bolt"></i> Beli Langsung
                                </button>
                            </div>
                            <div class="col-md-6">
                                <!-- Tombol Wishlist sudah dihapus -->
                            </div>
                        </div>
                        <?php else: ?>
                        <a href="login.php" class="btn-action btn-primary-custom">
                            <i class="fas fa-sign-in-alt"></i> Login untuk Membeli
                        </a>
                        <?php endif; ?>
                    <?php else: ?>
                    <button class="btn-action btn-danger-custom" disabled>
                        <i class="fas fa-times-circle"></i> Stok Habis
                    </button>
                    <?php endif; ?>
                </div>
                
                <!-- Quick Features -->
                <div class="features-grid">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-shipping-fast"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0">Gratis Ongkir</h6>
                            <small class="text-muted">Min. belanja Rp 200k</small>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-undo-alt"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0">Garansi 7 Hari</h6>
                            <small class="text-muted">Return jika tidak sesuai</small>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0">Authenticity</h6>
                            <small class="text-muted">100% asli terjamin</small>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-headset"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0">Support 24/7</h6>
                            <small class="text-muted">Bantuan kapan saja</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Description Section with Tabs -->
        <div class="description-section" data-aos="fade-up" data-aos-duration="800">
            <div class="description-tabs">
                <div class="desc-tab active" data-tab="desc">Deskripsi</div>
                <div class="desc-tab" data-tab="specs">Spesifikasi</div>
                <div class="desc-tab" data-tab="shipping">Pengiriman</div>
            </div>
            
            <div id="desc" class="tab-content active">
                <h5 class="fw-bold mb-3">Detail Produk</h5>
                <p class="text-muted" style="line-height: 1.8;">
                    <?php echo nl2br(htmlspecialchars($produk['deskripsi'] ?: 'Deskripsi produk belum tersedia. Silakan hubungi customer service untuk informasi lebih lanjut.')); ?>
                </p>
            </div>
            
            <div id="specs" class="tab-content">
                <h5 class="fw-bold mb-3">Spesifikasi Produk</h5>
                <table class="specs-table">
                    <tr>
                        <td>Nama Produk</td>
                        <td><?php echo htmlspecialchars($produk['nama']); ?></td>
                    </tr>
                    <tr>
                        <td>Kategori</td>
                        <td><?php echo htmlspecialchars(ucfirst($produk['kategori'])); ?></td>
                    </tr>
                    <tr>
                        <td>Ukuran</td>
                        <td><?php echo htmlspecialchars($produk['ukuran']); ?></td>
                    </tr>
                    <tr>
                        <td>Kondisi</td>
                        <td>
                            <span class="badge" style="background: <?php 
                                echo $produk['kondisi'] == 'like new' ? '#00ff9d' : 
                                ($produk['kondisi'] == 'sangat baik' ? '#00c6ff' : '#6c757d');
                            ?>; color: #000;">
                                <?php echo htmlspecialchars(ucfirst($produk['kondisi'])); ?>
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td>Stok Tersedia</td>
                        <td class="text-success"><?php echo $produk['stok']; ?> unit</td>
                    </tr>
                    <tr>
                        <td>Harga</td>
                        <td class="text-success">Rp <?php echo number_format($produk['harga'], 0, ',', '.'); ?></td>
                    </tr>
                    <tr>
                        <td>Terakhir Update</td>
                        <td><?php echo date('d M Y', strtotime($produk['updated_at'] ?? $produk['created_at'])); ?></td>
                    </tr>
                </table>
            </div>
            
            <div id="shipping" class="tab-content">
                <h5 class="fw-bold mb-3">Informasi Pengiriman</h5>
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="d-flex gap-3 p-3 rounded-3" style="background: var(--secondary-dark);">
                            <i class="fas fa-truck fa-2x text-success"></i>
                            <div>
                                <h6 class="fw-bold mb-1">Gratis Ongkir</h6>
                                <p class="text-muted small mb-0">Minimal belanja Rp 200.000</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex gap-3 p-3 rounded-3" style="background: var(--secondary-dark);">
                            <i class="fas fa-clock fa-2x text-success"></i>
                            <div>
                                <h6 class="fw-bold mb-1">Estimasi Pengiriman</h6>
                                <p class="text-muted small mb-0">2-5 hari kerja (Jabodetabek), 3-7 hari (Luar Jawa)</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex gap-3 p-3 rounded-3" style="background: var(--secondary-dark);">
                            <i class="fas fa-box-open fa-2x text-success"></i>
                            <div>
                                <h6 class="fw-bold mb-1">Kurir Tersedia</h6>
                                <p class="text-muted small mb-0">JNE, J&T, SiCepat, Sicepat</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex gap-3 p-3 rounded-3" style="background: var(--secondary-dark);">
                            <i class="fas fa-map-marker-alt fa-2x text-success"></i>
                            <div>
                                <h6 class="fw-bold mb-1">Layanan COD</h6>
                                <p class="text-muted small mb-0">Tersedia untuk area Jabodetabek</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Related Products -->
        <?php if(mysqli_num_rows($related_result) > 0): ?>
        <div class="related-section" data-aos="fade-up" data-aos-duration="800">
            <div class="section-header">
                <h2 class="section-title">Produk Serupa</h2>
                <a href="produk.php?kategori=<?php echo urlencode($produk['kategori']); ?>" class="btn btn-outline-custom btn-sm">
                    Lihat Semua <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
            
            <div class="row g-4">
                <?php while($related = mysqli_fetch_assoc($related_result)): ?>
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="related-product-card">
                        <div class="position-relative overflow-hidden">
                            <img src="img/<?php echo htmlspecialchars($related['gambar']); ?>" 
                                 class="related-product-image" 
                                 alt="<?php echo htmlspecialchars($related['nama']); ?>"
                                 onerror="this.onerror=null; this.src='https://placehold.co/400x400?text=Product'">
                            <span class="badge position-absolute top-0 end-0 m-2" style="background: var(--gradient-primary); color: #000;">
                                <?php echo htmlspecialchars(ucfirst($related['kondisi'])); ?>
                            </span>
                        </div>
                        <div class="p-3">
                            <h6 class="fw-bold mb-2"><?php echo htmlspecialchars($related['nama']); ?></h6>
                            <div class="text-success fw-bold mb-3">
                                Rp <?php echo number_format($related['harga'], 0, ',', '.'); ?>
                            </div>
                            <div class="d-grid gap-2">
                                <a href="detail_produk.php?id=<?php echo $related['id']; ?>" 
                                   class="btn btn-sm btn-outline-custom">Detail</a>
                                <?php if(isset($_SESSION['user_id'])): ?>
                                <button class="btn btn-sm btn-primary-custom add-to-cart-related" data-id="<?php echo $related['id']; ?>">
                                    <i class="fas fa-cart-plus me-1"></i>Keranjang
                                </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
    
    <!-- Footer -->
    <?php include 'footer.php'; ?>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- AOS Animation -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <!-- Lightbox JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/js/lightbox.min.js"></script>
    
    <script>
    // Initialize AOS
    AOS.init({
        duration: 800,
        once: true,
        offset: 50,
        easing: 'ease-in-out'
    });
    
    // ========== DETAIL PRODUK - AJAX FUNCTIONALITY ==========
    document.addEventListener('DOMContentLoaded', function() {
        
        // Variabel untuk quantity
        let currentQty = 1;
        const maxStock = <?php echo $produk['stok']; ?>;
        const productId = <?php echo $produk['id']; ?>;
        
        // Element references
        const minusBtn = document.getElementById('minusBtn');
        const plusBtn = document.getElementById('plusBtn');
        const quantityInput = document.getElementById('quantityInput');
        const addToCartBtn = document.getElementById('addToCartBtn');
        const buyNowBtn = document.getElementById('buyNowBtn');
        
        // ========== QUANTITY CONTROLS ==========
        if (minusBtn && plusBtn && quantityInput) {
            minusBtn.addEventListener('click', function() {
                if (currentQty > 1) {
                    currentQty--;
                    quantityInput.value = currentQty;
                    if (addToCartBtn) addToCartBtn.setAttribute('data-qty', currentQty);
                }
            });
            
            plusBtn.addEventListener('click', function() {
                if (currentQty < maxStock) {
                    currentQty++;
                    quantityInput.value = currentQty;
                    if (addToCartBtn) addToCartBtn.setAttribute('data-qty', currentQty);
                } else {
                    showDetailToast('Stok maksimal ' + maxStock + ' unit', 'warning');
                }
            });
        }
        
        // ========== TOAST NOTIFICATION ==========
        function showDetailToast(message, type = 'success') {
            // Remove existing notification
            const existingNotif = document.querySelector('.detail-toast');
            if (existingNotif) {
                existingNotif.remove();
            }
            
            const notification = document.createElement('div');
            notification.className = 'detail-toast';
            
            let bgColor, icon, textColor;
            
            if (type === 'success') {
                bgColor = 'linear-gradient(135deg, #00ff9d, #00cc7d)';
                icon = 'fa-check-circle';
                textColor = '#000';
            } else if (type === 'error') {
                bgColor = 'linear-gradient(135deg, #ff4757, #cc2c4c)';
                icon = 'fa-exclamation-circle';
                textColor = '#fff';
            } else if (type === 'warning') {
                bgColor = 'linear-gradient(135deg, #ffcc00, #ffaa00)';
                icon = 'fa-exclamation-triangle';
                textColor = '#000';
            } else {
                bgColor = 'linear-gradient(135deg, #00c6ff, #0099cc)';
                icon = 'fa-info-circle';
                textColor = '#fff';
            }
            
            notification.style.cssText = `
                background: ${bgColor};
                color: ${textColor};
            `;
            
            notification.innerHTML = '<i class="fas ' + icon + ' fa-lg"></i> ' + message;
            
            document.body.appendChild(notification);
            
            // Auto remove after 3 seconds
            setTimeout(function() {
                notification.style.animation = 'slideOutRight 0.3s ease-out';
                setTimeout(function() {
                    if (notification.parentNode) {
                        notification.remove();
                    }
                }, 300);
            }, 3000);
        }
        
        // ========== UPDATE CART COUNT ==========
        function updateCartCount() {
            fetch('get_cart_count.php')
                .then(response => response.json())
                .then(data => {
                    const cartBadges = document.querySelectorAll('.cart-count, .cart-badge');
                    cartBadges.forEach(badge => {
                        if (data.count > 0) {
                            badge.textContent = data.count;
                            badge.style.display = 'flex';
                        } else {
                            badge.style.display = 'none';
                        }
                    });
                })
                .catch(error => console.error('Error:', error));
        }
        
        // ========== ADD TO CART AJAX ==========
        if (addToCartBtn) {
            addToCartBtn.addEventListener('click', function(e) {
                e.preventDefault();
                
                const qty = parseInt(this.getAttribute('data-qty') || currentQty);
                const originalHTML = this.innerHTML;
                
                // Loading state
                this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menambahkan...';
                this.disabled = true;
                this.style.opacity = '0.7';
                
                fetch(`proses.php?aksi=tambah_keranjang_ajax&id=${productId}&qty=${qty}`, {
                    method: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showDetailToast(data.message || 'Produk berhasil ditambahkan ke keranjang!', 'success');
                        updateCartCount();
                        
                        // Animasi sukses
                        this.innerHTML = '<i class="fas fa-check"></i> Ditambahkan!';
                        this.style.background = 'linear-gradient(135deg, #00ff9d, #00cc7d)';
                        setTimeout(() => {
                            this.innerHTML = originalHTML;
                            this.disabled = false;
                            this.style.opacity = '1';
                        }, 1500);
                    } else {
                        showDetailToast(data.message || 'Gagal menambahkan ke keranjang', 'error');
                        this.innerHTML = originalHTML;
                        this.disabled = false;
                        this.style.opacity = '1';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showDetailToast('Gagal terhubung ke server', 'error');
                    this.innerHTML = originalHTML;
                    this.disabled = false;
                    this.style.opacity = '1';
                });
            });
        }
        
        // ========== BUY NOW AJAX (LANGSUNG KE CHECKOUT) ==========
        if (buyNowBtn) {
            buyNowBtn.addEventListener('click', function(e) {
                e.preventDefault();
                
                const qty = currentQty;
                const originalHTML = this.innerHTML;
                
                // Loading state
                this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
                this.disabled = true;
                this.style.opacity = '0.7';
                
                // Add to cart dulu
                fetch(`proses.php?aksi=tambah_keranjang_ajax&id=${productId}&qty=${qty}`, {
                    method: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Redirect ke halaman checkout
                        window.location.href = 'checkout.php';
                    } else {
                        showDetailToast(data.message || 'Gagal memproses pesanan', 'error');
                        this.innerHTML = originalHTML;
                        this.disabled = false;
                        this.style.opacity = '1';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showDetailToast('Gagal terhubung ke server', 'error');
                    this.innerHTML = originalHTML;
                    this.disabled = false;
                    this.style.opacity = '1';
                });
            });
        }
        
        // ========== RELATED PRODUCTS ADD TO CART ==========
        const relatedAddToCartButtons = document.querySelectorAll('.add-to-cart-related');
        relatedAddToCartButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const prodId = this.getAttribute('data-id');
                const originalHTML = this.innerHTML;
                
                this.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                this.disabled = true;
                
                fetch(`proses.php?aksi=tambah_keranjang_ajax&id=${prodId}`, {
                    method: 'GET',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showDetailToast('Produk ditambahkan ke keranjang!', 'success');
                        updateCartCount();
                        this.innerHTML = '<i class="fas fa-check"></i> Ditambahkan!';
                        setTimeout(() => {
                            this.innerHTML = originalHTML;
                            this.disabled = false;
                        }, 1500);
                    } else {
                        showDetailToast(data.message || 'Gagal', 'error');
                        this.innerHTML = originalHTML;
                        this.disabled = false;
                    }
                })
                .catch(error => {
                    showDetailToast('Error', 'error');
                    this.innerHTML = originalHTML;
                    this.disabled = false;
                });
            });
        });
        
        // ========== GALLERY FUNCTIONS ==========
        window.changeImage = function(src, element) {
            const mainImage = document.getElementById('mainImage');
            const lightboxLink = document.querySelector('.main-image-container a');
            const thumbnails = document.querySelectorAll('.thumbnail');
            
            if (mainImage) mainImage.src = src;
            if (lightboxLink) lightboxLink.href = src;
            
            thumbnails.forEach(thumb => thumb.classList.remove('active'));
            element.classList.add('active');
        };
        
        window.showPlaceholderImage = function(element) {
            showDetailToast('Gambar tambahan akan segera ditambahkan', 'info');
            element.style.borderColor = 'var(--accent-green)';
            setTimeout(() => {
                element.style.borderColor = '';
            }, 1000);
        };
        
        // ========== TAB FUNCTIONALITY ==========
        const tabs = document.querySelectorAll('.desc-tab');
        const contents = document.querySelectorAll('.tab-content');
        
        tabs.forEach(tab => {
            tab.addEventListener('click', () => {
                const target = tab.dataset.tab;
                
                tabs.forEach(t => t.classList.remove('active'));
                contents.forEach(c => c.classList.remove('active'));
                
                tab.classList.add('active');
                document.getElementById(target).classList.add('active');
            });
        });
        
        // Animasi quantity button
        const quantityBtns = document.querySelectorAll('.quantity-minus, .quantity-plus');
        quantityBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                this.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    this.style.transform = '';
                }, 150);
            });
        });
        
    });
    </script>
</body>
</html>