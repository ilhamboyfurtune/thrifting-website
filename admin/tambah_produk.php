<?php
// FILE: admin/tambah_produk.php
require_once 'cek_session.php';
require_once 'csrf.php';
require_once 'log_activity.php';

include dirname(__DIR__) . '/koneksi.php';

// Fungsi validasi dan upload gambar yang aman
function validateAndUploadImage($file, $target_dir) {
    // Cek error upload
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors = [
            UPLOAD_ERR_INI_SIZE => 'File too large (server limit)',
            UPLOAD_ERR_FORM_SIZE => 'File too large (form limit)',
            UPLOAD_ERR_PARTIAL => 'File only partially uploaded',
            UPLOAD_ERR_NO_FILE => 'No file uploaded',
            UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder',
            UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk',
            UPLOAD_ERR_EXTENSION => 'File upload stopped by extension'
        ];
        return ['error' => $errors[$file['error']] ?? 'Unknown upload error'];
    }
    
    // Cek ukuran (max 2MB)
    if ($file['size'] > 2 * 1024 * 1024) {
        return ['error' => 'File terlalu besar. Maksimal 2MB'];
    }
    
    // Cek tipe file menggunakan finfo (lebih aman)
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime_type = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    $allowed_mimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    if (!in_array($mime_type, $allowed_mimes)) {
        return ['error' => 'Tipe file tidak valid. Hanya JPG, PNG, GIF, WEBP'];
    }
    
    // Ekstensi dari mime type
    $extensions = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
        'image/webp' => 'webp'
    ];
    $extension = $extensions[$mime_type];
    
    // Generate nama unik dan aman
    $new_filename = uniqid() . '_' . bin2hex(random_bytes(8)) . '.' . $extension;
    $target_file = $target_dir . $new_filename;
    
    // Pindahkan file
    if (move_uploaded_file($file['tmp_name'], $target_file)) {
        // Set permission yang aman
        chmod($target_file, 0644);
        return ['success' => true, 'filename' => $new_filename];
    }
    
    return ['error' => 'Gagal memindahkan file'];
}

$error = '';
$success = '';
$nama = $harga = $deskripsi = $kategori = $ukuran = $kondisi = $stok = '';

if($_SERVER["REQUEST_METHOD"] == "POST") {
    // Verify CSRF token
    if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
        $error = "Invalid security token! Please refresh the page and try again.";
    } else {
        $nama = clean_input($_POST['nama']);
        $harga = intval($_POST['harga']);
        $deskripsi = clean_input($_POST['deskripsi']);
        $kategori = clean_input($_POST['kategori']);
        $ukuran = clean_input($_POST['ukuran']);
        $kondisi = clean_input($_POST['kondisi']);
        $stok = intval($_POST['stok']);
        
        $gambar = '';
        if(isset($_FILES['gambar']) && $_FILES['gambar']['error'] != UPLOAD_ERR_NO_FILE) {
            $target_dir = dirname(__DIR__) . "/img/";
            
            if (!file_exists($target_dir)) {
                mkdir($target_dir, 0755, true);
            }
            
            $upload_result = validateAndUploadImage($_FILES['gambar'], $target_dir);
            if (isset($upload_result['error'])) {
                $error = $upload_result['error'];
            } else {
                $gambar = $upload_result['filename'];
            }
        } else {
            $error = "Gambar produk harus diupload!";
        }
        
        if(empty($error)) {
            if(empty($nama) || empty($harga) || empty($kategori)) {
                $error = "Nama, harga, dan kategori harus diisi!";
            } elseif($harga <= 0) {
                $error = "Harga harus berupa angka positif!";
            } elseif($stok < 0) {
                $error = "Stok harus berupa angka non-negatif!";
            } else {
                $query = "INSERT INTO produk (nama, harga, deskripsi, kategori, ukuran, kondisi, gambar, stok, created_at) 
                         VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())";
                $stmt = mysqli_prepare($koneksi, $query);
                mysqli_stmt_bind_param($stmt, "sisssssi", $nama, $harga, $deskripsi, $kategori, $ukuran, $kondisi, $gambar, $stok);
                
                if(mysqli_stmt_execute($stmt)) {
                    $success = "Produk berhasil ditambahkan!";
                    logAdminActivity('add_product', ['product_name' => $nama, 'product_price' => $harga]);
                    $nama = $harga = $deskripsi = $kategori = $ukuran = $kondisi = $stok = '';
                    
                    // Reset gambar preview
                    echo '<script>document.getElementById("imagePreview").innerHTML = `<div class="upload-placeholder"><i class="fas fa-cloud-upload-alt"></i><p>Click to upload image</p><small>Max. 2MB | JPG, PNG, GIF</small></div>`;</script>';
                } else {
                    $error = "Gagal menambahkan produk: " . mysqli_error($koneksi);
                }
                mysqli_stmt_close($stmt);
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
    <title>Add Product | Ilham Boy Furtune Admin</title>
    <?php echo csrf_meta(); ?>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        /* [STYLE SAMA DENGAN FILE SEBELUMNYA - SISIPKAN DI SINI] */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            position: relative;
        }
        .theme-toggle {
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border: none;
            color: white;
            cursor: pointer;
            z-index: 999;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .theme-toggle:hover { transform: scale(1.1); }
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
            padding: 30px;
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
        
        /* Loading Spinner */
        .loading-spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 2px solid rgba(255,255,255,0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 0.8s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }
        
        /* Form Container */
        .form-container {
            background: white;
            border-radius: 28px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            animation: fadeInUp 0.5s ease-out;
        }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        .section-title {
            font-weight: 800;
            color: #2d3a5e;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1rem;
        }
        .section-title i { color: #667eea; }
        .form-label {
            font-weight: 600;
            color: #2d3a5e;
            margin-bottom: 8px;
            font-size: 0.8rem;
            display: block;
        }
        .required-field::after { content: ' *'; color: #f44336; }
        .form-control, .form-select {
            background: #f8f9ff;
            border: 1px solid rgba(0, 0, 0, 0.05);
            border-radius: 14px;
            padding: 12px 16px;
            color: #2d3a5e;
            transition: all 0.3s ease;
            width: 100%;
        }
        .form-control:focus, .form-select:focus {
            background: white;
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
            outline: none;
        }
        textarea.form-control { min-height: 120px; resize: vertical; }
        
        /* Radio Group */
        .radio-group { display: flex; gap: 20px; flex-wrap: wrap; }
        .radio-item { display: flex; align-items: center; gap: 8px; cursor: pointer; }
        .radio-item input { width: 18px; height: 18px; cursor: pointer; accent-color: #667eea; }
        .radio-label { color: #5a6a85; cursor: pointer; font-size: 0.85rem; }
        
        /* Image Upload */
        .image-upload-container { text-align: center; }
        .image-preview {
            width: 100%;
            max-width: 300px;
            height: 250px;
            margin: 0 auto 15px;
            background: #f8f9ff;
            border: 2px dashed rgba(0, 0, 0, 0.1);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .image-preview:hover { border-color: #667eea; background: rgba(102, 126, 234, 0.05); }
        .upload-placeholder { text-align: center; color: #888; padding: 20px; }
        .upload-placeholder i { font-size: 3rem; margin-bottom: 10px; color: #667eea; }
        
        /* Preview Card */
        .preview-card {
            background: #f8f9ff;
            border-radius: 20px;
            padding: 20px;
            margin-top: 25px;
        }
        .preview-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }
        .preview-header h6 { font-weight: 800; color: #2d3a5e; margin: 0; }
        .preview-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }
        .preview-item:last-child { border-bottom: none; }
        .preview-label { color: #888; font-size: 0.75rem; }
        .preview-value { font-weight: 700; color: #2d3a5e; }
        
        /* Buttons */
        .btn-custom {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.85rem;
            text-decoration: none;
            transition: all 0.3s ease;
            cursor: pointer;
            border: none;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
        }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4); }
        .btn-outline {
            background: transparent;
            border: 1px solid rgba(0, 0, 0, 0.1);
            color: #888;
        }
        .btn-outline:hover { background: rgba(0, 0, 0, 0.05); transform: translateY(-2px); color: #667eea; border-color: #667eea; }
        .btn-reset {
            background: transparent;
            border: 1px solid rgba(0, 0, 0, 0.1);
            color: #888;
        }
        .btn-reset:hover { background: rgba(0, 0, 0, 0.05); border-color: #ff9800; color: #ff9800; }
        
        /* Action Buttons */
        .action-buttons {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid rgba(0, 0, 0, 0.05);
            flex-wrap: wrap;
            gap: 15px;
        }
        
        /* Alert */
        .alert-custom {
            border-radius: 16px;
            padding: 15px 20px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            animation: fadeInUp 0.3s ease-out;
        }
        .alert-success { background: #e8f5e9; color: #4caf50; border-left: 4px solid #4caf50; }
        .alert-danger { background: #ffebee; color: #f44336; border-left: 4px solid #f44336; }
        
        /* Loading Overlay */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(5px);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }
        .loading-overlay.active { opacity: 1; visibility: visible; }
        .loading-spinner-large {
            width: 50px;
            height: 50px;
            border: 3px solid rgba(255, 255, 255, 0.1);
            border-top-color: #667eea;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-bottom: 15px;
        }
        .loading-text { color: white; font-size: 0.9rem; }
        .char-counter { text-align: right; font-size: 0.7rem; color: #888; margin-top: 5px; }
        
        /* Responsive */
        @media (max-width: 1200px) {
            .sidebar { width: 80px; padding: 20px 10px; }
            .sidebar .logo-text, .sidebar .logo-sub, .sidebar .nav-text, .sidebar .user-info { display: none; }
            .main-content { margin-left: 80px; }
        }
        @media (max-width: 992px) { .radio-group { flex-direction: column; gap: 10px; } }
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.active { transform: translateX(0); width: 280px; }
            .main-content { margin-left: 0; }
            .top-bar { flex-direction: column; gap: 15px; text-align: center; }
            .action-buttons { flex-direction: column; }
            .action-buttons > div { width: 100%; display: flex; flex-direction: column; gap: 10px; }
            .btn-custom { justify-content: center; }
        }
        
        /* Light Mode */
        [data-bs-theme="light"] body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
        }
        [data-bs-theme="light"] .sidebar {
            background: rgba(255, 255, 255, 0.98);
        }
        [data-bs-theme="light"] .form-container,
        [data-bs-theme="light"] .stat-card,
        [data-bs-theme="light"] .filter-card,
        [data-bs-theme="light"] .orders-container {
            background: white;
        }
    </style>
</head>
<body>

<!-- Loading Overlay -->
<div class="loading-overlay" id="loadingOverlay">
    <div class="loading-spinner-large"></div>
    <div class="loading-text">Adding product...</div>
</div>

<div class="floating-bg bg-1"></div>
<div class="floating-bg bg-2"></div>
<div class="floating-bg bg-3"></div>

<!-- Theme Toggle Button -->
<button class="theme-toggle" onclick="toggleTheme()" title="Toggle Dark/Light Mode">
    <i class="fas fa-moon"></i>
</button>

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
        <li class="nav-item"><a href="tambah_produk.php" class="nav-link active"><i class="fas fa-plus-circle"></i><span>Add Product</span></a></li>
        <li class="nav-item"><a href="kelola_pesanan.php" class="nav-link"><i class="fas fa-shopping-bag"></i><span>Orders</span></a></li>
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
            <h1>Add New Product</h1>
            <p>Add a new product to your catalog</p>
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
    
    <!-- Alerts -->
    <?php if($error): ?>
    <div class="alert-custom alert-danger">
        <i class="fas fa-exclamation-circle fa-lg"></i>
        <div><?php echo $error; ?></div>
    </div>
    <?php endif; ?>
    
    <?php if($success): ?>
    <div class="alert-custom alert-success">
        <i class="fas fa-check-circle fa-lg"></i>
        <div><?php echo $success; ?></div>
    </div>
    <?php endif; ?>
    
    <!-- Form Container -->
    <div class="form-container">
        <form method="POST" action="" enctype="multipart/form-data" id="productForm">
            <?php echo csrf_field(); ?>
            <div class="row g-4">
                <!-- Left Column -->
                <div class="col-lg-8">
                    <div class="section-title">
                        <i class="fas fa-info-circle"></i>
                        <span>Basic Information</span>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label required-field">Product Name</label>
                        <input type="text" name="nama" class="form-control" value="<?php echo htmlspecialchars($nama); ?>" required placeholder="Enter product name" maxlength="100">
                        <div class="char-counter" id="namaCounter">0/100</div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">Description</label>
                        <textarea name="deskripsi" class="form-control" rows="5" placeholder="Describe the product in detail" maxlength="500"><?php echo htmlspecialchars($deskripsi); ?></textarea>
                        <div class="char-counter" id="deskripsiCounter">0/500</div>
                    </div>
                    
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label required-field">Price (Rp)</label>
                            <input type="number" name="harga" class="form-control" value="<?php echo htmlspecialchars($harga); ?>" required min="1" placeholder="0">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required-field">Stock</label>
                            <input type="number" name="stok" class="form-control" value="<?php echo htmlspecialchars($stok ?: '1'); ?>" required min="0" placeholder="Quantity">
                        </div>
                    </div>
                    
                    <div class="section-title">
                        <i class="fas fa-tags"></i>
                        <span>Product Details</span>
                    </div>
                    
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label required-field">Category</label>
                            <select name="kategori" class="form-select" required>
                                <option value="">Select Category</option>
                                <option value="Kaos" <?php echo $kategori == 'Kaos' ? 'selected' : ''; ?>>T-Shirt</option>
                                <option value="Kemeja" <?php echo $kategori == 'Kemeja' ? 'selected' : ''; ?>>Shirt</option>
                                <option value="Jaket" <?php echo $kategori == 'Jaket' ? 'selected' : ''; ?>>Jacket</option>
                                <option value="Celana" <?php echo $kategori == 'Celana' ? 'selected' : ''; ?>>Pants</option>
                                <option value="Dress" <?php echo $kategori == 'Dress' ? 'selected' : ''; ?>>Dress</option>
                                <option value="Hoodie" <?php echo $kategori == 'Hoodie' ? 'selected' : ''; ?>>Hoodie</option>
                                <option value="Sweater" <?php echo $kategori == 'Sweater' ? 'selected' : ''; ?>>Sweater</option>
                                <option value="Blazer" <?php echo $kategori == 'Blazer' ? 'selected' : ''; ?>>Blazer</option>
                                <option value="Rok" <?php echo $kategori == 'Rok' ? 'selected' : ''; ?>>Skirt</option>
                                <option value="Aksesoris" <?php echo $kategori == 'Aksesoris' ? 'selected' : ''; ?>>Accessories</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Size</label>
                            <select name="ukuran" class="form-select">
                                <option value="">Select Size</option>
                                <option value="XS" <?php echo $ukuran == 'XS' ? 'selected' : ''; ?>>XS</option>
                                <option value="S" <?php echo $ukuran == 'S' ? 'selected' : ''; ?>>S</option>
                                <option value="M" <?php echo $ukuran == 'M' ? 'selected' : ''; ?>>M</option>
                                <option value="L" <?php echo $ukuran == 'L' ? 'selected' : ''; ?>>L</option>
                                <option value="XL" <?php echo $ukuran == 'XL' ? 'selected' : ''; ?>>XL</option>
                                <option value="XXL" <?php echo $ukuran == 'XXL' ? 'selected' : ''; ?>>XXL</option>
                                <option value="Universal" <?php echo $ukuran == 'Universal' ? 'selected' : ''; ?>>Universal</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">Condition</label>
                        <div class="radio-group">
                            <div class="radio-item">
                                <input type="radio" name="kondisi" value="baik" id="kondisiBaik" <?php echo (!isset($kondisi) || $kondisi == 'baik') ? 'checked' : ''; ?>>
                                <label for="kondisiBaik" class="radio-label">Good</label>
                            </div>
                            <div class="radio-item">
                                <input type="radio" name="kondisi" value="sangat baik" id="kondisiSangatBaik" <?php echo (isset($kondisi) && $kondisi == 'sangat baik') ? 'checked' : ''; ?>>
                                <label for="kondisiSangatBaik" class="radio-label">Very Good</label>
                            </div>
                            <div class="radio-item">
                                <input type="radio" name="kondisi" value="like new" id="kondisiLikeNew" <?php echo (isset($kondisi) && $kondisi == 'like new') ? 'checked' : ''; ?>>
                                <label for="kondisiLikeNew" class="radio-label">Like New</label>
                            </div>
                            <div class="radio-item">
                                <input type="radio" name="kondisi" value="baru" id="kondisiBaru" <?php echo (isset($kondisi) && $kondisi == 'baru') ? 'checked' : ''; ?>>
                                <label for="kondisiBaru" class="radio-label">New</label>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Right Column -->
                <div class="col-lg-4">
                    <div class="section-title">
                        <i class="fas fa-image"></i>
                        <span>Product Image</span>
                    </div>
                    
                    <div class="image-upload-container">
                        <div class="image-preview" id="imagePreview" onclick="document.getElementById('imageInput').click()">
                            <div class="upload-placeholder">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <p>Click to upload image</p>
                                <small>Max. 2MB | JPG, PNG, GIF, WEBP</small>
                            </div>
                        </div>
                        <input type="file" name="gambar" id="imageInput" accept="image/jpeg,image/png,image/gif,image/webp" style="display: none;" required>
                        <small class="text-muted d-block text-center mt-2">Recommended: 800x800px</small>
                    </div>
                    
                    <div class="preview-card">
                        <div class="preview-header">
                            <i class="fas fa-eye" style="color: #667eea;"></i>
                            <h6>Product Preview</h6>
                        </div>
                        <div class="preview-item">
                            <span class="preview-label">Name:</span>
                            <span class="preview-value" id="previewNama">-</span>
                        </div>
                        <div class="preview-item">
                            <span class="preview-label">Price:</span>
                            <span class="preview-value" id="previewHarga">-</span>
                        </div>
                        <div class="preview-item">
                            <span class="preview-label">Category:</span>
                            <span class="preview-value" id="previewKategori">-</span>
                        </div>
                        <div class="preview-item">
                            <span class="preview-label">Size:</span>
                            <span class="preview-value" id="previewUkuran">-</span>
                        </div>
                        <div class="preview-item">
                            <span class="preview-label">Stock:</span>
                            <span class="preview-value" id="previewStok">-</span>
                        </div>
                        <div class="preview-item">
                            <span class="preview-label">Status:</span>
                            <span class="preview-value" id="previewStatus" style="color: #4caf50;">Available</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="action-buttons">
                <div class="d-flex gap-2">
                    <a href="kelola_produk.php" class="btn-custom btn-outline">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                    <button type="reset" class="btn-custom btn-reset" id="resetBtn">
                        <i class="fas fa-undo-alt"></i> Reset Form
                    </button>
                </div>
                <button type="submit" class="btn-custom btn-primary" id="submitBtn">
                    <i class="fas fa-plus-circle"></i> Add Product
                </button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ duration: 800, once: true });
    
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('active');
    }
    
    // Theme Toggle
    function toggleTheme() {
        const html = document.documentElement;
        const currentTheme = html.getAttribute('data-bs-theme');
        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
        html.setAttribute('data-bs-theme', newTheme);
        localStorage.setItem('admin_theme', newTheme);
        
        const btn = document.querySelector('.theme-toggle i');
        if (newTheme === 'dark') {
            btn.className = 'fas fa-moon';
        } else {
            btn.className = 'fas fa-sun';
        }
    }
    
    const savedTheme = localStorage.getItem('admin_theme');
    if (savedTheme) {
        document.documentElement.setAttribute('data-bs-theme', savedTheme);
        const btn = document.querySelector('.theme-toggle i');
        if (savedTheme === 'light') {
            btn.className = 'fas fa-sun';
        }
    }
    
    // Image preview
    const imageInput = document.getElementById('imageInput');
    const imagePreview = document.getElementById('imagePreview');
    
    imageInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            if (file.size > 2 * 1024 * 1024) {
                alert('File size too large. Max 2MB.');
                this.value = '';
                return;
            }
            const validTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            if (!validTypes.includes(file.type)) {
                alert('Invalid file type. Use JPG, PNG, GIF, or WEBP.');
                this.value = '';
                return;
            }
            const reader = new FileReader();
            reader.onload = function(e) {
                imagePreview.innerHTML = `<img src="${e.target.result}" style="max-width:100%;max-height:100%;object-fit:contain;">`;
            }
            reader.readAsDataURL(file);
        }
    });
    
    imagePreview.addEventListener('click', () => imageInput.click());
    
    // Live preview update
    function updatePreview() {
        const nama = document.querySelector('input[name="nama"]')?.value || '-';
        const harga = document.querySelector('input[name="harga"]')?.value;
        const kategori = document.querySelector('select[name="kategori"]')?.value || '-';
        const ukuran = document.querySelector('select[name="ukuran"]')?.value || '-';
        const stok = document.querySelector('input[name="stok"]')?.value || '0';
        
        document.getElementById('previewNama').textContent = nama;
        if (harga) document.getElementById('previewHarga').textContent = 'Rp ' + parseInt(harga).toLocaleString('id-ID');
        else document.getElementById('previewHarga').textContent = '-';
        document.getElementById('previewKategori').textContent = kategori;
        document.getElementById('previewUkuran').textContent = ukuran;
        document.getElementById('previewStok').textContent = stok;
        
        const statusEl = document.getElementById('previewStatus');
        if (parseInt(stok) > 0) {
            statusEl.textContent = 'Available';
            statusEl.style.color = '#4caf50';
        } else {
            statusEl.textContent = 'Out of Stock';
            statusEl.style.color = '#f44336';
        }
        
        const namaInput = document.querySelector('input[name="nama"]');
        if (namaInput) {
            document.getElementById('namaCounter').textContent = `${namaInput.value.length}/100`;
        }
        const deskripsiInput = document.querySelector('textarea[name="deskripsi"]');
        if (deskripsiInput) {
            document.getElementById('deskripsiCounter').textContent = `${deskripsiInput.value.length}/500`;
        }
    }
    
    document.querySelectorAll('input, select, textarea').forEach(el => {
        el.addEventListener('input', updatePreview);
        el.addEventListener('change', updatePreview);
    });
    
    updatePreview();
    
    // Reset form
    const resetBtn = document.getElementById('resetBtn');
    if (resetBtn) {
        resetBtn.addEventListener('click', function() {
            setTimeout(() => {
                updatePreview();
                imagePreview.innerHTML = `<div class="upload-placeholder"><i class="fas fa-cloud-upload-alt"></i><p>Click to upload image</p><small>Max. 2MB | JPG, PNG, GIF, WEBP</small></div>`;
                imageInput.value = '';
            }, 100);
        });
    }
    
    // Form submit loading
    const productForm = document.getElementById('productForm');
    const submitBtn = document.getElementById('submitBtn');
    
    productForm.addEventListener('submit', function() {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<div class="loading-spinner me-2"></div> Processing...';
        document.getElementById('loadingOverlay').classList.add('active');
    });
    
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