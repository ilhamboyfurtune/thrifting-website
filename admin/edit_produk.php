<?php
session_start();

include dirname(__DIR__) . '/koneksi.php';

// Cek login dan role admin
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

if(!isset($_GET['id'])) {
    header("Location: kelola_produk.php");
    exit();
}

$id = intval($_GET['id']);

// Ambil data produk
$stmt = mysqli_prepare($koneksi, "SELECT * FROM produk WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$produk = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if(!$produk) {
    header("Location: kelola_produk.php");
    exit();
}

$error = '';
$success = '';

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $harga = intval($_POST['harga']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $kategori = mysqli_real_escape_string($koneksi, $_POST['kategori']);
    $ukuran = mysqli_real_escape_string($koneksi, $_POST['ukuran']);
    $kondisi = mysqli_real_escape_string($koneksi, $_POST['kondisi']);
    $stok = intval($_POST['stok']);
    
    $gambar = $produk['gambar'];
    
    if(isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $target_dir = dirname(__DIR__) . "/img/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $imageFileType = strtolower(pathinfo($_FILES["gambar"]["name"], PATHINFO_EXTENSION));
        $new_filename = uniqid() . '.' . $imageFileType;
        $target_file = $target_dir . $new_filename;
        
        $check = getimagesize($_FILES["gambar"]["tmp_name"]);
        if($check === false) {
            $error = "File bukan gambar.";
        } elseif ($_FILES["gambar"]["size"] > 2000000) {
            $error = "Ukuran file terlalu besar. Maksimal 2MB.";
        } elseif(!in_array($imageFileType, ['jpg', 'png', 'jpeg', 'gif'])) {
            $error = "Hanya file JPG, JPEG, PNG & GIF yang diperbolehkan.";
        } else {
            if(move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file)) {
                if($gambar && file_exists($target_dir . $gambar) && $gambar != 'default.jpg') {
                    unlink($target_dir . $gambar);
                }
                $gambar = $new_filename;
            } else {
                $error = "Terjadi kesalahan saat mengupload gambar.";
            }
        }
    }
    
    if(empty($nama) || empty($harga) || empty($kategori)) {
        $error = "Nama, harga, dan kategori harus diisi!";
    } elseif($harga <= 0) {
        $error = "Harga harus berupa angka positif!";
    } elseif($stok < 0) {
        $error = "Stok harus berupa angka non-negatif!";
    } else {
        // PERBAIKAN: Hapus updated_at = NOW() karena kolom tidak ada
        $update_stmt = mysqli_prepare($koneksi, "UPDATE produk SET 
                  nama = ?, harga = ?, deskripsi = ?, kategori = ?, 
                  ukuran = ?, kondisi = ?, gambar = ?, stok = ?
                  WHERE id = ?");
        mysqli_stmt_bind_param($update_stmt, "sisssssii", 
            $nama, $harga, $deskripsi, $kategori, $ukuran, $kondisi, $gambar, $stok, $id);
        
        if(mysqli_stmt_execute($update_stmt)) {
            $success = "Produk berhasil diperbarui!";
            // Refresh data produk
            $refresh_stmt = mysqli_prepare($koneksi, "SELECT * FROM produk WHERE id = ?");
            mysqli_stmt_bind_param($refresh_stmt, "i", $id);
            mysqli_stmt_execute($refresh_stmt);
            $result = mysqli_stmt_get_result($refresh_stmt);
            $produk = mysqli_fetch_assoc($result);
            mysqli_stmt_close($refresh_stmt);
        } else {
            $error = "Gagal memperbarui produk: " . mysqli_error($koneksi);
        }
        mysqli_stmt_close($update_stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product | Ilham Boy Furtune Admin</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            position: relative;
        }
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
        
        /* Form Container */
        .form-container {
            background: white;
            border-radius: 28px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            animation: fadeInUp 0.5s ease-out;
        }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        .form-label {
            font-weight: 600;
            color: #2d3a5e;
            margin-bottom: 8px;
            font-size: 0.85rem;
        }
        .form-control, .form-select {
            background: #f8f9ff;
            border: 1px solid rgba(0, 0, 0, 0.05);
            border-radius: 14px;
            padding: 12px 16px;
            color: #2d3a5e;
            transition: all 0.3s ease;
        }
        .form-control:focus, .form-select:focus {
            background: white;
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
            outline: none;
        }
        textarea.form-control { min-height: 120px; resize: vertical; }
        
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
        .image-preview img { max-width: 100%; max-height: 100%; object-fit: contain; }
        .upload-placeholder { text-align: center; color: #888; }
        .upload-placeholder i { font-size: 3rem; margin-bottom: 10px; color: #667eea; }
        
        /* Radio Group */
        .radio-group { display: flex; gap: 20px; flex-wrap: wrap; }
        .radio-item { display: flex; align-items: center; gap: 8px; cursor: pointer; }
        .radio-item input { width: 18px; height: 18px; cursor: pointer; accent-color: #667eea; }
        .radio-label { color: #5a6a85; cursor: pointer; font-size: 0.9rem; }
        
        /* Info Card */
        .info-card {
            background: linear-gradient(135deg, #f8f9ff, #f0f2ff);
            border-radius: 20px;
            padding: 20px;
            margin-top: 20px;
        }
        .info-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }
        .info-item:last-child { border-bottom: none; }
        .info-label { color: #888; font-size: 0.8rem; }
        .info-value { font-weight: 600; color: #2d3a5e; }
        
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
        .btn-outline:hover { background: rgba(0, 0, 0, 0.05); transform: translateY(-2px); }
        .btn-danger {
            background: linear-gradient(135deg, #ff6b6b, #ee5a24);
            color: white;
        }
        .btn-danger:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(255, 107, 107, 0.4); }
        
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
    </style>
</head>
<body>

<div class="floating-bg bg-1"></div>
<div class="floating-bg bg-2"></div>
<div class="floating-bg bg-3"></div>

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
        <li class="nav-item"><a href="kelola_produk.php" class="nav-link active"><i class="fas fa-tshirt"></i><span>Products</span></a></li>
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
            <h1>Edit Product</h1>
            <p>Update product information #<?php echo str_pad($produk['id'], 6, '0', STR_PAD_LEFT); ?></p>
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
    
    <!-- Form Container -->
    <div class="form-container">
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
        
        <form method="POST" action="" enctype="multipart/form-data">
            <div class="row g-4">
                <!-- Left Column -->
                <div class="col-lg-8">
                    <div class="mb-4">
                        <label class="form-label">Product Name *</label>
                        <input type="text" name="nama" class="form-control" value="<?php echo htmlspecialchars($produk['nama']); ?>" required placeholder="Enter product name">
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">Description</label>
                        <textarea name="deskripsi" class="form-control" rows="5" placeholder="Describe the product in detail"><?php echo htmlspecialchars($produk['deskripsi']); ?></textarea>
                    </div>
                    
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Price (Rp) *</label>
                            <input type="number" name="harga" class="form-control" value="<?php echo $produk['harga']; ?>" required min="1">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Stock *</label>
                            <input type="number" name="stok" class="form-control" value="<?php echo $produk['stok']; ?>" required min="0">
                        </div>
                    </div>
                    
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Category *</label>
                            <select name="kategori" class="form-select" required>
                                <option value="">Select Category</option>
                                <option value="Kaos" <?php echo $produk['kategori'] == 'Kaos' ? 'selected' : ''; ?>>T-Shirt</option>
                                <option value="Kemeja" <?php echo $produk['kategori'] == 'Kemeja' ? 'selected' : ''; ?>>Shirt</option>
                                <option value="Jaket" <?php echo $produk['kategori'] == 'Jaket' ? 'selected' : ''; ?>>Jacket</option>
                                <option value="Celana" <?php echo $produk['kategori'] == 'Celana' ? 'selected' : ''; ?>>Pants</option>
                                <option value="Dress" <?php echo $produk['kategori'] == 'Dress' ? 'selected' : ''; ?>>Dress</option>
                                <option value="Hoodie" <?php echo $produk['kategori'] == 'Hoodie' ? 'selected' : ''; ?>>Hoodie</option>
                                <option value="Sweater" <?php echo $produk['kategori'] == 'Sweater' ? 'selected' : ''; ?>>Sweater</option>
                                <option value="Blazer" <?php echo $produk['kategori'] == 'Blazer' ? 'selected' : ''; ?>>Blazer</option>
                                <option value="Rok" <?php echo $produk['kategori'] == 'Rok' ? 'selected' : ''; ?>>Skirt</option>
                                <option value="Aksesoris" <?php echo $produk['kategori'] == 'Aksesoris' ? 'selected' : ''; ?>>Accessories</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Size</label>
                            <select name="ukuran" class="form-select">
                                <option value="">Select Size</option>
                                <option value="XS" <?php echo $produk['ukuran'] == 'XS' ? 'selected' : ''; ?>>XS</option>
                                <option value="S" <?php echo $produk['ukuran'] == 'S' ? 'selected' : ''; ?>>S</option>
                                <option value="M" <?php echo $produk['ukuran'] == 'M' ? 'selected' : ''; ?>>M</option>
                                <option value="L" <?php echo $produk['ukuran'] == 'L' ? 'selected' : ''; ?>>L</option>
                                <option value="XL" <?php echo $produk['ukuran'] == 'XL' ? 'selected' : ''; ?>>XL</option>
                                <option value="XXL" <?php echo $produk['ukuran'] == 'XXL' ? 'selected' : ''; ?>>XXL</option>
                                <option value="Universal" <?php echo $produk['ukuran'] == 'Universal' ? 'selected' : ''; ?>>Universal</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">Condition</label>
                        <div class="radio-group">
                            <div class="radio-item">
                                <input type="radio" name="kondisi" value="baik" id="kondisiBaik" <?php echo $produk['kondisi'] == 'baik' ? 'checked' : ''; ?>>
                                <label for="kondisiBaik" class="radio-label">Good</label>
                            </div>
                            <div class="radio-item">
                                <input type="radio" name="kondisi" value="sangat baik" id="kondisiSangatBaik" <?php echo $produk['kondisi'] == 'sangat baik' ? 'checked' : ''; ?>>
                                <label for="kondisiSangatBaik" class="radio-label">Very Good</label>
                            </div>
                            <div class="radio-item">
                                <input type="radio" name="kondisi" value="like new" id="kondisiLikeNew" <?php echo $produk['kondisi'] == 'like new' ? 'checked' : ''; ?>>
                                <label for="kondisiLikeNew" class="radio-label">Like New</label>
                            </div>
                            <div class="radio-item">
                                <input type="radio" name="kondisi" value="baru" id="kondisiBaru" <?php echo $produk['kondisi'] == 'baru' ? 'checked' : ''; ?>>
                                <label for="kondisiBaru" class="radio-label">New</label>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Right Column -->
                <div class="col-lg-4">
                    <div class="image-upload-container">
                        <label class="form-label">Product Image</label>
                        <div class="image-preview" id="imagePreview" onclick="document.getElementById('imageInput').click()">
                            <?php if($produk['gambar'] && file_exists(dirname(__DIR__) . '/img/' . $produk['gambar'])): ?>
                                <img src="../img/<?php echo $produk['gambar']; ?>" alt="<?php echo htmlspecialchars($produk['nama']); ?>">
                            <?php else: ?>
                                <div class="upload-placeholder">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                    <p>Click to upload image</p>
                                    <small>Max. 2MB</small>
                                </div>
                            <?php endif; ?>
                        </div>
                        <input type="file" name="gambar" id="imageInput" accept="image/*" style="display: none;">
                        <small class="text-muted d-block text-center mt-2">
                            JPG, PNG, GIF. Max 2MB. Leave empty to keep current image.
                        </small>
                    </div>
                    
                    <div class="info-card">
                        <h6 class="fw-bold mb-3"><i class="fas fa-info-circle me-2" style="color: #667eea;"></i>Product Info</h6>
                        <div class="info-item">
                            <span class="info-label">Product ID</span>
                            <span class="info-value">#<?php echo str_pad($produk['id'], 6, '0', STR_PAD_LEFT); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Created</span>
                            <span class="info-value"><?php echo date('d/m/Y', strtotime($produk['created_at'])); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Last Update</span>
                            <span class="info-value"><?php echo isset($produk['updated_at']) && $produk['updated_at'] ? date('d/m/Y H:i', strtotime($produk['updated_at'])) : '-'; ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Status</span>
                            <span class="info-value" style="color: <?php echo $produk['stok'] > 0 ? '#4caf50' : '#f44336'; ?>;">
                                <?php echo $produk['stok'] > 0 ? 'Active' : 'Out of Stock'; ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="action-buttons">
                <div class="d-flex gap-2">
                    <a href="../detail_produk.php?id=<?php echo $produk['id']; ?>" target="_blank" class="btn-custom btn-outline">
                        <i class="fas fa-eye"></i> View Product
                    </a>
                    <button type="button" class="btn-custom btn-danger" onclick="confirmDelete()">
                        <i class="fas fa-trash-alt"></i> Delete Product
                    </button>
                </div>
                <div class="d-flex gap-2">
                    <a href="kelola_produk.php" class="btn-custom btn-outline">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                    <button type="submit" class="btn-custom btn-primary">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                </div>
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
            const validTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/jpg'];
            if (!validTypes.includes(file.type)) {
                alert('Invalid file type. Use JPG, PNG, or GIF.');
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
    
    function confirmDelete() {
        if (confirm('Are you sure you want to delete this product?\nThis action cannot be undone.')) {
            window.location.href = 'kelola_produk.php?action=delete&id=<?php echo $id; ?>';
        }
    }
    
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