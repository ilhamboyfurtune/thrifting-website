<?php
include 'koneksi.php';

// Ambil parameter filter
$kategori = isset($_GET['kategori']) ? clean_input($_GET['kategori']) : 'all';
$search = isset($_GET['search']) ? clean_input($_GET['search']) : '';
$sort = isset($_GET['sort']) ? clean_input($_GET['sort']) : 'terbaru';
$min_price = isset($_GET['min_price']) ? intval($_GET['min_price']) : 0;
$max_price = isset($_GET['max_price']) ? intval($_GET['max_price']) : 1000000;

// Build query - MENGGUNAKAN PREPARED STATEMENT UNTUK KEAMANAN
$query = "SELECT * FROM produk WHERE 1=1";
$params = [];
$types = "";

if($kategori != 'all') {
    $query .= " AND kategori = ?";
    $params[] = $kategori;
    $types .= "s";
}

if(!empty($search)) {
    $query .= " AND (nama LIKE ? OR deskripsi LIKE ?)";
    $search_param = "%$search%";
    $params[] = $search_param;
    $params[] = $search_param;
    $types .= "ss";
}

if($min_price > 0) {
    $query .= " AND harga >= ?";
    $params[] = $min_price;
    $types .= "i";
}

if($max_price > 0 && $max_price < 1000000) {
    $query .= " AND harga <= ?";
    $params[] = $max_price;
    $types .= "i";
}

// Sorting
switch($sort) {
    case 'termurah':
        $query .= " ORDER BY harga ASC";
        break;
    case 'termahal':
        $query .= " ORDER BY harga DESC";
        break;
    case 'terlaris':
        $query .= " ORDER BY stok ASC";
        break;
    case 'nama_asc':
        $query .= " ORDER BY nama ASC";
        break;
    case 'nama_desc':
        $query .= " ORDER BY nama DESC";
        break;
    default:
        $query .= " ORDER BY created_at DESC";
}

// Pagination
$limit = 12;
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $limit;

// Query untuk total data
$count_query = "SELECT COUNT(*) as total FROM produk WHERE 1=1";
$count_params = [];
$count_types = "";

if($kategori != 'all') {
    $count_query .= " AND kategori = ?";
    $count_params[] = $kategori;
    $count_types .= "s";
}
if(!empty($search)) {
    $count_query .= " AND (nama LIKE ? OR deskripsi LIKE ?)";
    $count_params[] = $search_param;
    $count_params[] = $search_param;
    $count_types .= "ss";
}

if(!empty($count_params)) {
    $count_stmt = mysqli_prepare($koneksi, $count_query);
    mysqli_stmt_bind_param($count_stmt, $count_types, ...$count_params);
    mysqli_stmt_execute($count_stmt);
    $count_result = mysqli_stmt_get_result($count_stmt);
} else {
    $count_result = mysqli_query($koneksi, $count_query);
}
$total_data = mysqli_fetch_assoc($count_result)['total'];
$total_pages = ceil($total_data / $limit);

// Tambah limit dan offset untuk query utama
$query .= " LIMIT ? OFFSET ?";
$params[] = $limit;
$params[] = $offset;
$types .= "ii";

$stmt = mysqli_prepare($koneksi, $query);
if(!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// Ambil semua kategori untuk filter
$kategori_query = "SELECT DISTINCT kategori, COUNT(*) as jumlah FROM produk GROUP BY kategori ORDER BY kategori";
$kategori_result = mysqli_query($koneksi, $kategori_query);

// Hitung produk terbaru
$new_count_query = "SELECT COUNT(*) as total FROM produk WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)";
$new_count_result = mysqli_query($koneksi, $new_count_query);
$new_products = mysqli_fetch_assoc($new_count_result)['total'];
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $kategori != 'all' ? $kategori . ' - ' : ''; ?>Products - BoyFurtune Archive</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- Price Range Slider CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/noUiSlider/15.7.0/nouislider.min.css">
    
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
            background: radial-gradient(circle at 20% 30%, rgba(0, 255, 157, 0.03) 0%, transparent 50%),
                        radial-gradient(circle at 80% 70%, rgba(0, 198, 255, 0.03) 0%, transparent 50%);
            pointer-events: none;
            z-index: -1;
        }
        
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: var(--secondary-dark);
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb {
            background: var(--accent-green);
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: var(--accent-green-dark);
        }
        
        .page-header {
            background: var(--gradient-dark);
            padding: 100px 0 60px;
            margin-bottom: 60px;
            position: relative;
            overflow: hidden;
            border-bottom: 1px solid rgba(0, 255, 157, 0.1);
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
        
        .breadcrumb-custom {
            background: transparent;
            padding: 0;
            margin-bottom: 1.5rem;
        }
        
        .breadcrumb-custom .breadcrumb-item a {
            color: var(--muted-text);
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }
        
        .breadcrumb-custom .breadcrumb-item a:hover {
            color: var(--accent-green);
        }
        
        .breadcrumb-custom .breadcrumb-item.active {
            color: var(--accent-green);
        }
        
        .breadcrumb-custom .breadcrumb-item + .breadcrumb-item::before {
            color: var(--muted-text);
            content: '›';
            font-size: 1.2rem;
        }
        
        .page-title {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            background: linear-gradient(135deg, var(--light-text) 0%, var(--accent-green) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .page-subtitle {
            color: var(--muted-text);
            font-size: 1.1rem;
            max-width: 600px;
        }
        
        .stats-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(0, 255, 157, 0.1);
            border-radius: 40px;
            padding: 0.5rem 1rem;
            margin-top: 1rem;
        }
        
        .filter-sidebar {
            background: var(--gradient-card);
            border: 1px solid var(--border-dark);
            border-radius: 28px;
            padding: 1.75rem;
            position: sticky;
            top: 100px;
            transition: all 0.3s ease;
        }
        
        .filter-sidebar:hover {
            border-color: rgba(0, 255, 157, 0.25);
            box-shadow: var(--shadow-lg);
        }
        
        .filter-header {
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 1.75rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--border-dark);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: var(--accent-green);
        }
        
        .filter-header i {
            font-size: 1.1rem;
        }
        
        .filter-group {
            margin-bottom: 1.75rem;
        }
        
        .filter-group:last-child {
            margin-bottom: 0;
        }
        
        .filter-label {
            font-weight: 600;
            font-size: 0.85rem;
            margin-bottom: 0.875rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--light-text);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .filter-label i {
            color: var(--accent-green);
            font-size: 0.8rem;
        }
        
        .search-input-wrapper {
            position: relative;
        }
        
        .search-input-wrapper i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--muted-text);
            font-size: 0.9rem;
        }
        
        .search-input-field {
            width: 100%;
            background: var(--secondary-dark);
            border: 1px solid var(--border-dark);
            border-radius: 14px;
            padding: 0.85rem 1rem 0.85rem 2.5rem;
            color: var(--light-text);
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }
        
        .search-input-field:focus {
            outline: none;
            border-color: var(--accent-green);
            box-shadow: 0 0 0 3px rgba(0, 255, 157, 0.1);
        }
        
        .category-list {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }
        
        .category-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.6rem 0.75rem;
            background: rgba(255, 255, 255, 0.02);
            border-radius: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .category-item:hover {
            background: rgba(0, 255, 157, 0.05);
            transform: translateX(5px);
        }
        
        .category-item input {
            accent-color: var(--accent-green);
            width: 18px;
            height: 18px;
            cursor: pointer;
        }
        
        .category-item label {
            flex: 1;
            cursor: pointer;
            margin-left: 0.75rem;
            font-size: 0.9rem;
            font-weight: 500;
        }
        
        .category-count {
            font-size: 0.7rem;
            color: var(--muted-text);
            background: rgba(255, 255, 255, 0.05);
            padding: 2px 8px;
            border-radius: 20px;
            font-weight: 600;
        }
        
        .price-slider-container {
            padding: 1rem 0;
        }
        
        .noUi-target {
            background: var(--secondary-dark);
            border: none;
            border-radius: 10px;
            height: 6px;
            box-shadow: none;
        }
        
        .noUi-connect {
            background: var(--gradient-primary);
        }
        
        .noUi-handle {
            width: 20px;
            height: 20px;
            border: 2px solid var(--accent-green);
            background: var(--card-dark);
            border-radius: 50%;
            box-shadow: var(--shadow-sm);
            cursor: pointer;
            right: -10px;
            top: -7px;
            transition: transform 0.2s ease;
        }
        
        .noUi-handle:before, .noUi-handle:after {
            display: none;
        }
        
        .noUi-handle:hover {
            transform: scale(1.2);
            background: var(--accent-green);
        }
        
        .price-values {
            display: flex;
            justify-content: space-between;
            margin-top: 1.25rem;
            gap: 1rem;
        }
        
        .price-value {
            flex: 1;
            background: var(--secondary-dark);
            border: 1px solid var(--border-dark);
            border-radius: 14px;
            padding: 0.6rem;
            text-align: center;
        }
        
        .price-value span:first-child {
            display: block;
            font-size: 0.7rem;
            color: var(--muted-text);
            margin-bottom: 0.25rem;
        }
        
        .price-value span:last-child {
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--accent-green);
        }
        
        .sort-select {
            width: 100%;
            background: var(--secondary-dark);
            border: 1px solid var(--border-dark);
            border-radius: 14px;
            padding: 0.85rem 1rem;
            color: var(--light-text);
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.3s ease;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%238a8a9e' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 1rem center;
        }
        
        .sort-select:focus {
            outline: none;
            border-color: var(--accent-green);
        }
        
        .filter-buttons {
            display: flex;
            gap: 0.75rem;
            margin-top: 1.75rem;
            padding-top: 1.25rem;
            border-top: 1px solid var(--border-dark);
        }
        
        .btn-filter {
            flex: 1;
            padding: 0.8rem;
            border-radius: 14px;
            font-weight: 600;
            font-size: 0.85rem;
            transition: all 0.3s ease;
            text-align: center;
            cursor: pointer;
        }
        
        .btn-apply {
            background: var(--gradient-primary);
            color: #000;
            border: none;
        }
        
        .btn-apply:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }
        
        .btn-reset {
            background: transparent;
            border: 1px solid var(--border-dark);
            color: var(--muted-text);
        }
        
        .btn-reset:hover {
            border-color: var(--accent-green);
            color: var(--accent-green);
            transform: translateY(-2px);
        }
        
        .products-header {
            background: var(--gradient-card);
            border: 1px solid var(--border-dark);
            border-radius: 20px;
            padding: 1.25rem 1.75rem;
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }
        
        .result-info h3 {
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
        }
        
        .result-info p {
            font-size: 0.85rem;
            color: var(--muted-text);
            margin: 0;
        }
        
        .view-controls {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .view-toggle {
            background: var(--secondary-dark);
            border: 1px solid var(--border-dark);
            border-radius: 14px;
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            color: var(--muted-text);
        }
        
        .view-toggle:hover, .view-toggle.active {
            background: rgba(0, 255, 157, 0.1);
            border-color: var(--accent-green);
            color: var(--accent-green);
        }
        
        .product-card {
            background: var(--gradient-card);
            border: 1px solid var(--border-dark);
            border-radius: 24px;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            height: 100%;
            position: relative;
        }
        
        .product-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--gradient-primary);
            opacity: 0;
            transition: opacity 0.3s ease;
            z-index: 1;
        }
        
        .product-card::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--accent-green), transparent);
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .product-card:hover::before {
            opacity: 1;
        }
        
        .product-card:hover::after {
            opacity: 0.5;
        }
        
        .product-card:hover {
            transform: translateY(-10px);
            border-color: rgba(0, 255, 157, 0.3);
            box-shadow: var(--shadow-xl);
        }
        
        .product-image-wrapper {
            position: relative;
            overflow: hidden;
            height: 280px;
            background: var(--secondary-dark);
        }
        
        .product-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.7s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .product-card:hover .product-image {
            transform: scale(1.08);
        }
        
        .product-badges {
            position: absolute;
            top: 1rem;
            left: 1rem;
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }
        
        .badge-custom {
            padding: 0.35rem 0.85rem;
            border-radius: 30px;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            backdrop-filter: blur(5px);
        }
        
        .badge-like-new {
            background: linear-gradient(135deg, #00ff9d, #00cc7d);
            color: #000;
        }
        
        .badge-sangat-baik {
            background: linear-gradient(135deg, #00c6ff, #0099cc);
            color: #fff;
        }
        
        .badge-baik {
            background: linear-gradient(135deg, #6c757d, #495057);
            color: #fff;
        }
        
        .badge-stock {
            background: #ff4757;
            color: #fff;
        }
        
        .badge-new {
            background: linear-gradient(135deg, #ffd700, #ffaa00);
            color: #000;
        }
        
        .product-content {
            padding: 1.25rem;
        }
        
        .product-category {
            display: inline-block;
            background: rgba(0, 255, 157, 0.1);
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 600;
            color: var(--accent-green);
            margin-bottom: 0.75rem;
        }
        
        .product-title {
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            color: var(--light-text);
        }
        
        .product-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.75rem;
            font-size: 0.75rem;
            color: var(--muted-text);
        }
        
        .product-price {
            font-size: 1.4rem;
            font-weight: 800;
            color: var(--accent-green);
            margin-bottom: 1rem;
        }
        
        .product-actions {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }
        
        .btn-detail {
            flex: 1;
            background: transparent;
            border: 1px solid var(--border-dark);
            border-radius: 14px;
            padding: 0.6rem;
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--muted-text);
            text-align: center;
            text-decoration: none;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .btn-detail:hover {
            border-color: var(--accent-green);
            color: var(--accent-green);
            transform: translateY(-2px);
        }
        
        .quick-view-btn {
            background: rgba(0, 255, 157, 0.1);
            border: 1px solid rgba(0, 255, 157, 0.3);
            color: var(--accent-green);
        }
        
        .quick-view-btn:hover {
            background: rgba(0, 255, 157, 0.2);
            transform: translateY(-2px);
        }
        
        .btn-cart {
            flex: 1;
            background: var(--gradient-primary);
            border: none;
            border-radius: 14px;
            padding: 0.6rem;
            font-size: 0.8rem;
            font-weight: 700;
            color: #000;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .btn-cart:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-sm);
        }
        
        .btn-cart:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
        }
        
        .action-buttons-row {
            display: flex;
            gap: 0.75rem;
            margin-bottom: 0.75rem;
        }
        
        .list-view .product-card {
            display: flex;
            flex-direction: row;
        }
        
        .list-view .product-image-wrapper {
            width: 260px;
            height: auto;
            flex-shrink: 0;
        }
        
        .list-view .product-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .pagination-custom {
            display: flex;
            justify-content: center;
            gap: 0.5rem;
            margin-top: 3rem;
            flex-wrap: wrap;
        }
        
        .page-btn {
            min-width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--card-dark);
            border: 1px solid var(--border-dark);
            border-radius: 14px;
            color: var(--muted-text);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .page-btn:hover {
            border-color: var(--accent-green);
            color: var(--accent-green);
            transform: translateY(-2px);
        }
        
        .page-btn.active {
            background: var(--gradient-primary);
            border-color: transparent;
            color: #000;
        }
        
        .page-btn.disabled {
            opacity: 0.5;
            cursor: not-allowed;
            pointer-events: none;
        }
        
        .empty-state {
            background: var(--gradient-card);
            border: 2px dashed var(--border-dark);
            border-radius: 32px;
            padding: 5rem 2rem;
            text-align: center;
        }
        
        .empty-icon {
            width: 120px;
            height: 120px;
            background: rgba(0, 255, 157, 0.05);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 3.5rem;
            color: var(--accent-green);
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .product-card {
            animation: fadeInUp 0.5s ease-out forwards;
            opacity: 0;
        }
        
        .product-card:nth-child(1) { animation-delay: 0.05s; }
        .product-card:nth-child(2) { animation-delay: 0.1s; }
        .product-card:nth-child(3) { animation-delay: 0.15s; }
        .product-card:nth-child(4) { animation-delay: 0.2s; }
        .product-card:nth-child(5) { animation-delay: 0.25s; }
        .product-card:nth-child(6) { animation-delay: 0.3s; }
        .product-card:nth-child(7) { animation-delay: 0.35s; }
        .product-card:nth-child(8) { animation-delay: 0.4s; }
        .product-card:nth-child(9) { animation-delay: 0.45s; }
        .product-card:nth-child(10) { animation-delay: 0.5s; }
        .product-card:nth-child(11) { animation-delay: 0.55s; }
        .product-card:nth-child(12) { animation-delay: 0.6s; }
        
        .quick-view-full {
            background: transparent;
            border: 1px solid var(--border-dark);
            color: var(--muted-text);
        }
        
        .quick-view-full:hover {
            border-color: var(--accent-green);
            color: var(--accent-green);
            background: rgba(0, 255, 157, 0.05);
        }
        
        @media (max-width: 1200px) {
            .page-title {
                font-size: 2.8rem;
            }
        }
        
        @media (max-width: 992px) {
            .filter-sidebar {
                position: static;
                margin-bottom: 2rem;
            }
            
            .list-view .product-card {
                flex-direction: column;
            }
            
            .list-view .product-image-wrapper {
                width: 100%;
                height: 280px;
            }
        }
        
        @media (max-width: 768px) {
            .page-header {
                padding: 70px 0 40px;
            }
            
            .page-title {
                font-size: 2rem;
            }
            
            .products-header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .product-image-wrapper {
                height: 240px;
            }
            
            .action-buttons-row {
                flex-direction: column;
            }
        }
        
        @media (max-width: 576px) {
            .filter-buttons {
                flex-direction: column;
            }
            
            .price-values {
                flex-direction: column;
            }
        }
        
        /* Global Toast Notification */
        .global-toast-notification {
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
            animation: slideInRightGlobal 0.3s ease-out;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
            font-family: 'Inter', sans-serif;
        }
        
        @keyframes slideInRightGlobal {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        
        @keyframes slideOutRightGlobal {
            from { transform: translateX(0); opacity: 1; }
            to { transform: translateX(100%); opacity: 0; }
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
    
    <!-- Page Header -->
    <div class="page-header">
        <div class="container">
            <div class="page-header-content" data-aos="fade-up" data-aos-duration="800">
                <nav aria-label="breadcrumb" class="breadcrumb-custom">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Products</li>
                        <?php if($kategori != 'all'): ?>
                        <li class="breadcrumb-item active" aria-current="page"><?php echo $kategori; ?></li>
                        <?php endif; ?>
                    </ol>
                </nav>
                
                <h1 class="page-title">
                    <?php echo $kategori != 'all' ? $kategori : 'Premium Collection'; ?>
                </h1>
                <p class="page-subtitle">
                    Discover our curated selection of sustainable fashion pieces, 
                    each item tells a unique story of style and sustainability.
                </p>
                
                <div class="stats-badge">
                    <i class="fas fa-tshirt"></i>
                    <span><?php echo $total_data; ?> Products Available</span>
                    <i class="fas fa-circle mx-1" style="font-size: 0.3rem;"></i>
                    <i class="fas fa-star"></i>
                    <span><?php echo $new_products; ?> New Arrivals</span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="container pb-5">
        <div class="row g-4">
            <!-- Filter Sidebar -->
            <div class="col-lg-3" data-aos="fade-right" data-aos-duration="800">
                <div class="filter-sidebar">
                    <div class="filter-header">
                        <i class="fas fa-sliders-h"></i>
                        <span>Filter Products</span>
                    </div>
                    
                    <form method="GET" action="produk.php" id="filterForm">
                        <div class="filter-group">
                            <div class="filter-label">
                                <i class="fas fa-search"></i>
                                <span>Search Products</span>
                            </div>
                            <div class="search-input-wrapper">
                                <i class="fas fa-search"></i>
                                <input type="text" name="search" class="search-input-field" 
                                       placeholder="Search by name or description..." 
                                       value="<?php echo htmlspecialchars($search); ?>">
                            </div>
                        </div>
                        
                        <div class="filter-group">
                            <div class="filter-label">
                                <i class="fas fa-tags"></i>
                                <span>Categories</span>
                            </div>
                            <div class="category-list">
                                <div class="category-item">
                                    <input type="radio" name="kategori" value="all" id="allCategories" 
                                           <?php echo $kategori == 'all' ? 'checked' : ''; ?>>
                                    <label for="allCategories">All Categories</label>
                                    <span class="category-count"><?php echo $total_data; ?></span>
                                </div>
                                <?php 
                                mysqli_data_seek($kategori_result, 0);
                                while($kat = mysqli_fetch_assoc($kategori_result)): 
                                ?>
                                <div class="category-item">
                                    <input type="radio" name="kategori" value="<?php echo $kat['kategori']; ?>" 
                                           id="cat<?php echo $kat['kategori']; ?>"
                                           <?php echo $kategori == $kat['kategori'] ? 'checked' : ''; ?>>
                                    <label for="cat<?php echo $kat['kategori']; ?>"><?php echo $kat['kategori']; ?></label>
                                    <span class="category-count"><?php echo $kat['jumlah']; ?></span>
                                </div>
                                <?php endwhile; ?>
                            </div>
                        </div>
                        
                        <div class="filter-group">
                            <div class="filter-label">
                                <i class="fas fa-dollar-sign"></i>
                                <span>Price Range</span>
                            </div>
                            <div class="price-slider-container">
                                <div id="priceSlider"></div>
                                <div class="price-values">
                                    <div class="price-value">
                                        <span>Min Price</span>
                                        <span id="minPriceValue">Rp <?php echo number_format($min_price, 0, ',', '.'); ?></span>
                                    </div>
                                    <div class="price-value">
                                        <span>Max Price</span>
                                        <span id="maxPriceValue">Rp <?php echo number_format($max_price, 0, ',', '.'); ?></span>
                                    </div>
                                </div>
                                <input type="hidden" name="min_price" id="minPrice" value="<?php echo $min_price; ?>">
                                <input type="hidden" name="max_price" id="maxPrice" value="<?php echo $max_price; ?>">
                            </div>
                        </div>
                        
                        <div class="filter-group">
                            <div class="filter-label">
                                <i class="fas fa-sort-amount-down"></i>
                                <span>Sort By</span>
                            </div>
                            <select name="sort" class="sort-select" id="sortSelect">
                                <option value="terbaru" <?php echo $sort == 'terbaru' ? 'selected' : ''; ?>>Newest First</option>
                                <option value="termurah" <?php echo $sort == 'termurah' ? 'selected' : ''; ?>>Price: Low to High</option>
                                <option value="termahal" <?php echo $sort == 'termahal' ? 'selected' : ''; ?>>Price: High to Low</option>
                                <option value="nama_asc" <?php echo $sort == 'nama_asc' ? 'selected' : ''; ?>>Name: A to Z</option>
                                <option value="nama_desc" <?php echo $sort == 'nama_desc' ? 'selected' : ''; ?>>Name: Z to A</option>
                            </select>
                        </div>
                        
                        <div class="filter-buttons">
                            <button type="submit" class="btn-filter btn-apply">
                                <i class="fas fa-check me-1"></i> Apply Filters
                            </button>
                            <a href="produk.php" class="btn-filter btn-reset">
                                <i class="fas fa-undo-alt me-1"></i> Reset
                            </a>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Products Section -->
            <div class="col-lg-9">
                <div class="products-header" data-aos="fade-left" data-aos-duration="800">
                    <div class="result-info">
                        <h3>Premium Products</h3>
                        <p>Showing <strong><?php echo ($page-1)*$limit+1; ?>-<?php echo min($page*$limit, $total_data); ?></strong> of <strong><?php echo $total_data; ?></strong> products</p>
                    </div>
                    <div class="view-controls">
                        <div class="view-toggle active" id="gridView" data-view="grid">
                            <i class="fas fa-th-large"></i>
                        </div>
                        <div class="view-toggle" id="listView" data-view="list">
                            <i class="fas fa-list"></i>
                        </div>
                    </div>
                </div>
                
                <div id="productContainer" class="row g-4 view-grid">
                    <?php if(mysqli_num_rows($result) > 0): ?>
                        <?php while($produk = mysqli_fetch_assoc($result)): 
                            $badge_class = '';
                            if($produk['kondisi'] == 'like new') {
                                $badge_class = 'badge-like-new';
                            } elseif($produk['kondisi'] == 'sangat baik') {
                                $badge_class = 'badge-sangat-baik';
                            } else {
                                $badge_class = 'badge-baik';
                            }
                            
                            $is_new = (strtotime($produk['created_at']) >= strtotime('-30 days'));
                        ?>
                        <div class="col-xl-4 col-lg-6 col-md-6 product-item">
                            <div class="product-card">
                                <div class="product-image-wrapper">
                                    <img src="img/<?php echo $produk['gambar']; ?>" 
                                         class="product-image" 
                                         alt="<?php echo $produk['nama']; ?>"
                                         loading="lazy"
                                         onerror="this.onerror=null; this.src='https://placehold.co/500x500?text=Product'">
                                    <div class="product-badges">
                                        <?php if($is_new): ?>
                                        <span class="badge-custom badge-new">
                                            <i class="fas fa-fire"></i> NEW
                                        </span>
                                        <?php endif; ?>
                                        <span class="badge-custom <?php echo $badge_class; ?>">
                                            <?php echo ucfirst($produk['kondisi']); ?>
                                        </span>
                                        <?php if($produk['stok'] < 3 && $produk['stok'] > 0): ?>
                                        <span class="badge-custom badge-stock">
                                            <i class="fas fa-exclamation-circle"></i> Only <?php echo $produk['stok']; ?> left
                                        </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="product-content">
                                    <span class="product-category"><?php echo $produk['kategori']; ?></span>
                                    <h5 class="product-title"><?php echo $produk['nama']; ?></h5>
                                    <div class="product-meta">
                                        <span><i class="fas fa-ruler"></i> <?php echo $produk['ukuran']; ?></span>
                                        <span class="<?php echo $produk['stok'] > 3 ? 'text-success' : 'text-danger'; ?>">
                                            <i class="fas fa-box"></i> <?php echo $produk['stok']; ?> pcs
                                        </span>
                                    </div>
                                    <div class="product-price">
                                        Rp <?php echo number_format($produk['harga'], 0, ',', '.'); ?>
                                    </div>
                                    <div class="product-actions">
                                        <div class="action-buttons-row">
                                            <button class="btn-detail quick-view-btn quick-view-full" data-product-id="<?php echo $produk['id']; ?>">
                                                <i class="fas fa-eye me-1"></i> Quick View
                                            </button>
                                            <a href="detail_produk.php?id=<?php echo $produk['id']; ?>" class="btn-detail">
                                                <i class="fas fa-info-circle me-1"></i> Detail
                                            </a>
                                        </div>
                                        <?php if(isset($_SESSION['user_id'])): ?>
                                        <button class="btn-cart add-to-cart-btn" data-id="<?php echo $produk['id']; ?>">
                                            <i class="fas fa-cart-plus me-1"></i> Add to Cart
                                        </button>
                                        <?php else: ?>
                                        <a href="login.php" class="btn-cart">
                                            <i class="fas fa-sign-in-alt me-1"></i> Login to Buy
                                        </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="col-12">
                            <div class="empty-state">
                                <div class="empty-icon">
                                    <i class="fas fa-search"></i>
                                </div>
                                <h3 class="fw-bold mb-3">No Products Found</h3>
                                <p class="text-muted mb-4">
                                    We couldn't find any products matching your criteria.<br>
                                    Try adjusting your filters or search terms.
                                </p>
                                <a href="produk.php" class="btn-apply" style="display: inline-flex; padding: 0.85rem 2rem; text-decoration: none;">
                                    <i class="fas fa-sync-alt me-2"></i> View All Products
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                
                <?php if($total_pages > 1): ?>
                <div class="pagination-custom">
                    <a href="?page=1&kategori=<?php echo $kategori; ?>&search=<?php echo $search; ?>&sort=<?php echo $sort; ?>&min_price=<?php echo $min_price; ?>&max_price=<?php echo $max_price; ?>" 
                       class="page-btn <?php echo $page == 1 ? 'disabled' : ''; ?>">
                        <i class="fas fa-angle-double-left"></i>
                    </a>
                    <a href="?page=<?php echo $page-1; ?>&kategori=<?php echo $kategori; ?>&search=<?php echo $search; ?>&sort=<?php echo $sort; ?>&min_price=<?php echo $min_price; ?>&max_price=<?php echo $max_price; ?>" 
                       class="page-btn <?php echo $page == 1 ? 'disabled' : ''; ?>">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                    
                    <?php for($i = 1; $i <= $total_pages; $i++): ?>
                        <?php if($i == 1 || $i == $total_pages || ($i >= $page-2 && $i <= $page+2)): ?>
                        <a href="?page=<?php echo $i; ?>&kategori=<?php echo $kategori; ?>&search=<?php echo $search; ?>&sort=<?php echo $sort; ?>&min_price=<?php echo $min_price; ?>&max_price=<?php echo $max_price; ?>" 
                           class="page-btn <?php echo $i == $page ? 'active' : ''; ?>">
                            <?php echo $i; ?>
                        </a>
                        <?php elseif($i == $page-3 || $i == $page+3): ?>
                        <span class="page-btn disabled">...</span>
                        <?php endif; ?>
                    <?php endfor; ?>
                    
                    <a href="?page=<?php echo $page+1; ?>&kategori=<?php echo $kategori; ?>&search=<?php echo $search; ?>&sort=<?php echo $sort; ?>&min_price=<?php echo $min_price; ?>&max_price=<?php echo $max_price; ?>" 
                       class="page-btn <?php echo $page == $total_pages ? 'disabled' : ''; ?>">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                    <a href="?page=<?php echo $total_pages; ?>&kategori=<?php echo $kategori; ?>&search=<?php echo $search; ?>&sort=<?php echo $sort; ?>&min_price=<?php echo $min_price; ?>&max_price=<?php echo $max_price; ?>" 
                       class="page-btn <?php echo $page == $total_pages ? 'disabled' : ''; ?>">
                        <i class="fas fa-angle-double-right"></i>
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Footer -->
    <?php include 'footer.php'; ?>
    
    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/noUiSlider/15.7.0/nouislider.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <script>
    // Initialize AOS
    AOS.init({
        duration: 800,
        once: true,
        offset: 50,
        easing: 'ease-in-out'
    });
    
    // Price Slider
    const priceSlider = document.getElementById('priceSlider');
    const minPriceInput = document.getElementById('minPrice');
    const maxPriceInput = document.getElementById('maxPrice');
    const minPriceValue = document.getElementById('minPriceValue');
    const maxPriceValue = document.getElementById('maxPriceValue');
    
    if (priceSlider) {
        noUiSlider.create(priceSlider, {
            start: [<?php echo $min_price; ?>, <?php echo $max_price; ?>],
            connect: true,
            range: {
                'min': 0,
                'max': 500000
            },
            step: 10000,
            tooltips: false
        });
        
        priceSlider.noUiSlider.on('update', function(values) {
            const min = Math.round(parseInt(values[0]) / 10000) * 10000;
            const max = Math.round(parseInt(values[1]) / 10000) * 10000;
            
            minPriceInput.value = min;
            maxPriceInput.value = max;
            
            minPriceValue.innerHTML = 'Rp ' + min.toLocaleString('id-ID');
            maxPriceValue.innerHTML = 'Rp ' + max.toLocaleString('id-ID');
        });
    }
    
    // Grid/List View Toggle
    const gridViewBtn = document.getElementById('gridView');
    const listViewBtn = document.getElementById('listView');
    const productContainer = document.getElementById('productContainer');
    
    gridViewBtn.addEventListener('click', function() {
        gridViewBtn.classList.add('active');
        listViewBtn.classList.remove('active');
        productContainer.classList.remove('list-view');
        productContainer.classList.add('view-grid');
        
        document.querySelectorAll('.product-item').forEach(item => {
            item.className = 'col-xl-4 col-lg-6 col-md-6 product-item';
        });
        
        localStorage.setItem('productView', 'grid');
    });
    
    listViewBtn.addEventListener('click', function() {
        listViewBtn.classList.add('active');
        gridViewBtn.classList.remove('active');
        productContainer.classList.remove('view-grid');
        productContainer.classList.add('list-view');
        
        document.querySelectorAll('.product-item').forEach(item => {
            item.className = 'col-12 product-item';
        });
        
        localStorage.setItem('productView', 'list');
    });
    
    const savedView = localStorage.getItem('productView');
    if (savedView === 'list') {
        listViewBtn.click();
    }
    
    const sortSelect = document.getElementById('sortSelect');
    sortSelect.addEventListener('change', function() {
        this.form.submit();
    });
    
    const categoryRadios = document.querySelectorAll('input[name="kategori"]');
    categoryRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            if (this.checked) {
                document.getElementById('filterForm').submit();
            }
        });
    });
    
    const filterForm = document.getElementById('filterForm');
    filterForm.addEventListener('submit', function() {
        const submitBtn = this.querySelector('.btn-apply');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Applying...';
        submitBtn.disabled = true;
        
        setTimeout(() => {
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }, 2000);
    });
    
    // ========== GLOBAL FUNCTIONS ==========
    function showNotificationGlobal(message, type = 'success') {
        const existingNotif = document.querySelector('.global-toast-notification');
        if (existingNotif) existingNotif.remove();
        
        const notification = document.createElement('div');
        notification.className = 'global-toast-notification';
        
        let bgColor, icon, textColor;
        
        if (type === 'success') {
            bgColor = 'linear-gradient(135deg, #00ff9d, #00cc7d)';
            icon = 'fa-check-circle';
            textColor = '#000';
        } else if (type === 'error') {
            bgColor = 'linear-gradient(135deg, #ff4757, #cc2c4c)';
            icon = 'fa-exclamation-circle';
            textColor = '#fff';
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
        
        setTimeout(() => {
            notification.style.animation = 'slideOutRightGlobal 0.3s ease-out';
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    }
    
    function updateCartCountGlobal() {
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
    
    // ========== ADD TO CART AJAX (untuk produk di halaman utama) ==========
    const addToCartButtons = document.querySelectorAll('.add-to-cart-btn');
    
    addToCartButtons.forEach(button => {
        const newButton = button.cloneNode(true);
        button.parentNode.replaceChild(newButton, button);
        
        newButton.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const productId = this.getAttribute('data-id');
            if (!productId) {
                showNotificationGlobal('Error: Product ID not found', 'error');
                return;
            }
            
            const originalHTML = this.innerHTML;
            
            this.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Adding...';
            this.disabled = true;
            this.style.opacity = '0.7';
            
            fetch(`proses.php?aksi=tambah_keranjang_ajax&id=${productId}`, {
                method: 'GET',
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotificationGlobal(data.message || 'Product added to cart!', 'success');
                    updateCartCountGlobal();
                    
                    this.innerHTML = '<i class="fas fa-check me-1"></i> Added!';
                    this.style.background = 'linear-gradient(135deg, #00ff9d, #00cc7d)';
                    setTimeout(() => {
                        this.innerHTML = originalHTML;
                        this.disabled = false;
                        this.style.opacity = '1';
                    }, 1500);
                } else {
                    showNotificationGlobal(data.message || 'Failed to add to cart', 'error');
                    this.innerHTML = originalHTML;
                    this.disabled = false;
                    this.style.opacity = '1';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotificationGlobal('Network error. Please try again.', 'error');
                this.innerHTML = originalHTML;
                this.disabled = false;
                this.style.opacity = '1';
            });
        });
    });
    
    // ========== QUICK VIEW FUNCTIONALITY ==========
    const quickViewButtons = document.querySelectorAll('.quick-view-btn');
    
    quickViewButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const productId = this.getAttribute('data-product-id');
            
            if (!productId) {
                showNotificationGlobal('Error: Product ID not found', 'error');
                return;
            }
            
            const originalHTML = this.innerHTML;
            this.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Loading...';
            this.disabled = true;
            
            fetch(`quick_view.php?id=${productId}`)
                .then(response => response.text())
                .then(html => {
                    if (html.includes('Product ID is required') || html.includes('Product not found')) {
                        showNotificationGlobal('Product not found!', 'error');
                        return;
                    }
                    
                    let modal = document.getElementById('quickViewModal');
                    if (modal) modal.remove();
                    
                    modal = document.createElement('div');
                    modal.className = 'modal fade';
                    modal.id = 'quickViewModal';
                    modal.setAttribute('tabindex', '-1');
                    modal.setAttribute('aria-hidden', 'true');
                    modal.innerHTML = html;
                    document.body.appendChild(modal);
                    
                    const modalInstance = new bootstrap.Modal(modal);
                    modalInstance.show();
                    
                    modal.addEventListener('hidden.bs.modal', function() {
                        modal.remove();
                    });
                })
                .catch(error => {
                    console.error('Error loading quick view:', error);
                    showNotificationGlobal('Failed to load product preview', 'error');
                })
                .finally(() => {
                    this.innerHTML = originalHTML;
                    this.disabled = false;
                });
        });
    });
    
    // ========== EVENT DELEGATION UNTUK QUICK VIEW TOMBOL ==========
    // Ini adalah kunci utama! Event listener di document.body akan menangani tombol di modal
    document.body.addEventListener('click', function(e) {
        // Handle Add to Cart di Quick View
        const addToCartBtn = e.target.closest('#quickAddToCart');
        if (addToCartBtn) {
            e.preventDefault();
            e.stopPropagation();
            const productId = addToCartBtn.getAttribute('data-id');
            if (!productId) {
                showNotificationGlobal('Error: Product ID not found', 'error');
                return;
            }
            
            const originalHTML = addToCartBtn.innerHTML;
            
            addToCartBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Adding...';
            addToCartBtn.disabled = true;
            addToCartBtn.style.opacity = '0.7';
            
            fetch(`proses.php?aksi=tambah_keranjang_ajax&id=${productId}`, {
                method: 'GET',
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotificationGlobal(data.message || 'Product added to cart!', 'success');
                    updateCartCountGlobal();
                    
                    addToCartBtn.innerHTML = '<i class="fas fa-check"></i> Added!';
                    addToCartBtn.style.background = 'linear-gradient(135deg, #00ff9d, #00cc7d)';
                    setTimeout(() => {
                        addToCartBtn.innerHTML = originalHTML;
                        addToCartBtn.disabled = false;
                        addToCartBtn.style.opacity = '1';
                    }, 1500);
                } else {
                    showNotificationGlobal(data.message || 'Failed to add to cart', 'error');
                    addToCartBtn.innerHTML = originalHTML;
                    addToCartBtn.disabled = false;
                    addToCartBtn.style.opacity = '1';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotificationGlobal('Network error. Please try again.', 'error');
                addToCartBtn.innerHTML = originalHTML;
                addToCartBtn.disabled = false;
                addToCartBtn.style.opacity = '1';
            });
            return;
        }
        
        // Handle Buy Now di Quick View
        const buyNowBtn = e.target.closest('#quickBuyNow');
        if (buyNowBtn) {
            e.preventDefault();
            e.stopPropagation();
            const productId = buyNowBtn.getAttribute('data-id');
            if (!productId) {
                showNotificationGlobal('Error: Product ID not found', 'error');
                return;
            }
            
            const originalHTML = buyNowBtn.innerHTML;
            
            buyNowBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
            buyNowBtn.disabled = true;
            buyNowBtn.style.opacity = '0.7';
            
            fetch(`proses.php?aksi=tambah_keranjang_ajax&id=${productId}`, {
                method: 'GET',
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.href = 'checkout.php';
                } else {
                    showNotificationGlobal(data.message || 'Failed to process order', 'error');
                    buyNowBtn.innerHTML = originalHTML;
                    buyNowBtn.disabled = false;
                    buyNowBtn.style.opacity = '1';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotificationGlobal('Network error. Please try again.', 'error');
                buyNowBtn.innerHTML = originalHTML;
                buyNowBtn.disabled = false;
                buyNowBtn.style.opacity = '1';
            });
            return;
        }
    });
    
    // Thumbnail handler untuk quick view (setelah modal muncul)
    const observerForModal = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            if (mutation.addedNodes.length) {
                mutation.addedNodes.forEach(function(node) {
                    if (node.nodeType === 1 && node.id === 'quickViewModal') {
                        setTimeout(function() {
                            const thumbnails = node.querySelectorAll('.thumbnail-item');
                            const mainImage = node.querySelector('#quickViewMainImage');
                            
                            thumbnails.forEach(thumb => {
                                thumb.addEventListener('click', function() {
                                    const imageSrc = this.dataset.image;
                                    if (imageSrc && mainImage) {
                                        mainImage.src = imageSrc;
                                        thumbnails.forEach(t => t.classList.remove('active'));
                                        this.classList.add('active');
                                    }
                                });
                            });
                        }, 100);
                    }
                });
            }
        });
    });
    
    observerForModal.observe(document.body, { childList: true, subtree: true });
    
    // Smooth scroll to top when filter applied
    const filterButtons = document.querySelectorAll('.btn-filter, .category-item input, .sort-select');
    filterButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            setTimeout(() => {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }, 100);
        });
    });
    
    console.log('Page loaded - Event delegation for Quick View is ready!');
    </script>
</body>
</html>