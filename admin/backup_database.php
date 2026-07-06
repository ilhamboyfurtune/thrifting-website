<?php
session_start();

include dirname(__DIR__) . '/koneksi.php';

// Cek login dan role admin
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// Validasi backup type
$allowed_types = ['full', 'sql', 'csv'];
$backup_type = isset($_GET['type']) ? $_GET['type'] : 'full';

if (!in_array($backup_type, $allowed_types)) {
    die("Invalid backup type");
}

// Ambil nama database
$db_name_result = mysqli_query($koneksi, "SELECT DATABASE()");
$db_name_row = mysqli_fetch_row($db_name_result);
$database_name = $db_name_row[0] ?? 'thrifting_store';

$filename = 'backup_thrifting_' . date('Y-m-d_H-i-s');

if($backup_type == 'sql') {
    // Export SQL
    header('Content-Type: application/sql');
    header('Content-Disposition: attachment; filename="' . $filename . '.sql"');
    
    $tables = [];
    $result = mysqli_query($koneksi, 'SHOW TABLES');
    
    while($row = mysqli_fetch_row($result)) {
        $tables[] = $row[0];
    }
    
    $output = "-- ============================================\n";
    $output .= "-- Database Backup: Thrifting Store\n";
    $output .= "-- Generated: " . date('Y-m-d H:i:s') . "\n";
    $output .= "-- Database: " . $database_name . "\n";
    $output .= "-- ============================================\n\n";
    $output .= "SET FOREIGN_KEY_CHECKS=0;\n\n";
    
    foreach($tables as $table) {
        $output .= "-- ----------------------------------------\n";
        $output .= "-- Table structure for `$table`\n";
        $output .= "-- ----------------------------------------\n";
        $output .= "DROP TABLE IF EXISTS `$table`;\n";
        
        $create_result = mysqli_query($koneksi, "SHOW CREATE TABLE `$table`");
        $create = mysqli_fetch_assoc($create_result);
        $output .= $create['Create Table'] . ";\n\n";
        
        $data_result = mysqli_query($koneksi, "SELECT * FROM `$table`");
        if(mysqli_num_rows($data_result) > 0) {
            $output .= "-- Dumping data for table `$table`\n";
            $output .= "INSERT INTO `$table` VALUES\n";
            $rows = [];
            while($row = mysqli_fetch_assoc($data_result)) {
                $values = [];
                foreach($row as $value) {
                    $values[] = is_null($value) ? 'NULL' : "'" . mysqli_real_escape_string($koneksi, $value) . "'";
                }
                $rows[] = "(" . implode(', ', $values) . ")";
            }
            $output .= implode(",\n", $rows) . ";\n\n";
        }
    }
    
    $output .= "SET FOREIGN_KEY_CHECKS=1;\n";
    echo $output;
    
} elseif($backup_type == 'csv') {
    // Export CSV
    $export_type = isset($_GET['export']) ? $_GET['export'] : 'orders';
    $allowed_exports = ['orders', 'products', 'users'];
    if (!in_array($export_type, $allowed_exports)) $export_type = 'orders';
    
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="' . $filename . '_' . $export_type . '.csv"');
    
    $output = fopen('php://output', 'w');
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
    
    switch($export_type) {
        case 'orders':
            fputcsv($output, ['ID Pesanan', 'Tanggal', 'Customer', 'Email', 'Telepon', 'Alamat', 'Total', 'Status', 'Catatan']);
            $query = "SELECT p.id, p.created_at, u.nama_lengkap, u.email, u.telepon, p.alamat, p.total, p.status, p.catatan
                      FROM pesanan p JOIN users u ON p.user_id = u.id ORDER BY p.created_at DESC";
            $result = mysqli_query($koneksi, $query);
            while($row = mysqli_fetch_assoc($result)) {
                fputcsv($output, [$row['id'], $row['created_at'], $row['nama_lengkap'], $row['email'], $row['telepon'] ?? '-', $row['alamat'] ?? '-', $row['total'], $row['status'], $row['catatan'] ?? '-']);
            }
            break;
        case 'products':
            fputcsv($output, ['ID', 'Nama Produk', 'Kategori', 'Harga', 'Stok', 'Ukuran', 'Kondisi', 'Deskripsi']);
            $query = "SELECT id, nama, kategori, harga, stok, ukuran, kondisi, deskripsi FROM produk ORDER BY id DESC";
            $result = mysqli_query($koneksi, $query);
            while($row = mysqli_fetch_assoc($result)) {
                fputcsv($output, [$row['id'], $row['nama'], $row['kategori'], $row['harga'], $row['stok'], $row['ukuran'] ?? '-', $row['kondisi'] ?? '-', $row['deskripsi'] ?? '-']);
            }
            break;
        case 'users':
            fputcsv($output, ['ID', 'Username', 'Nama Lengkap', 'Email', 'Telepon', 'Role', 'Tanggal Daftar']);
            $query = "SELECT id, username, nama_lengkap, email, telepon, role, created_at FROM users ORDER BY id DESC";
            $result = mysqli_query($koneksi, $query);
            while($row = mysqli_fetch_assoc($result)) {
                fputcsv($output, [$row['id'], $row['username'], $row['nama_lengkap'], $row['email'], $row['telepon'] ?? '-', $row['role'], $row['created_at']]);
            }
            break;
    }
    fclose($output);
    
} else {
    // Halaman utama backup (sama seperti sebelumnya, hanya tambah tombol Visit Store)
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Database Backup | Ilham Boy Furtune Admin</title>
        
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
                overflow-x: hidden;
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
            
            /* Backup Container */
            .backup-container { max-width: 800px; margin: 0 auto; }
            .backup-card {
                background: white;
                border-radius: 32px;
                padding: 40px;
                box-shadow: 0 20px 40px rgba(0, 0, 0, 0.05);
                border: 1px solid rgba(0, 0, 0, 0.03);
                transition: all 0.3s ease;
                animation: fadeInUp 0.5s ease-out;
            }
            @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
            .backup-card:hover { transform: translateY(-5px); box-shadow: 0 25px 50px rgba(0, 0, 0, 0.1); }
            .backup-header { text-align: center; margin-bottom: 30px; }
            .backup-icon {
                width: 80px;
                height: 80px;
                background: linear-gradient(135deg, #667eea, #764ba2);
                border-radius: 24px;
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0 auto 20px;
                animation: float 3s ease-in-out infinite;
            }
            .backup-icon i { font-size: 2.5rem; color: white; }
            .backup-header h2 { font-size: 1.8rem; font-weight: 800; color: #2d3a5e; margin-bottom: 10px; }
            .backup-header p { color: #888; }
            
            /* Stats Info */
            .stats-info {
                display: flex;
                justify-content: space-between;
                gap: 20px;
                margin-bottom: 30px;
                padding: 20px;
                background: linear-gradient(135deg, #f8f9ff, #f0f2ff);
                border-radius: 24px;
            }
            .stat-item { text-align: center; flex: 1; }
            .stat-number { font-size: 1.5rem; font-weight: 800; color: #667eea; }
            .stat-label { font-size: 0.7rem; color: #888; margin-top: 5px; }
            
            /* Button Grid */
            .button-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 30px; }
            .backup-btn {
                display: flex;
                align-items: center;
                gap: 15px;
                padding: 20px;
                border-radius: 20px;
                text-decoration: none;
                transition: all 0.3s ease;
                border: 1px solid rgba(0, 0, 0, 0.05);
                background: white;
            }
            .backup-btn:hover { transform: translateY(-3px); box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1); }
            .btn-icon {
                width: 50px;
                height: 50px;
                border-radius: 16px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 1.3rem;
            }
            .btn-sql .btn-icon { background: linear-gradient(135deg, #667eea, #764ba2); color: white; }
            .btn-orders .btn-icon { background: linear-gradient(135deg, #4facfe, #00f2fe); color: white; }
            .btn-products .btn-icon { background: linear-gradient(135deg, #43e97b, #38f9d7); color: white; }
            .btn-users .btn-icon { background: linear-gradient(135deg, #f093fb, #f5576c); color: white; }
            .btn-content { flex: 1; }
            .btn-title { font-weight: 700; color: #2d3a5e; margin-bottom: 4px; }
            .btn-desc { font-size: 0.7rem; color: #888; }
            
            /* Action Buttons */
            .action-buttons {
                display: flex;
                gap: 15px;
                margin-top: 20px;
                padding-top: 20px;
                border-top: 1px solid rgba(0, 0, 0, 0.05);
            }
            .btn-action {
                flex: 1;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 10px;
                padding: 12px;
                border-radius: 16px;
                text-decoration: none;
                font-weight: 600;
                transition: all 0.3s ease;
            }
            .btn-back { background: rgba(0, 0, 0, 0.05); color: #888; }
            .btn-back:hover { background: rgba(0, 0, 0, 0.1); }
            .btn-website { background: linear-gradient(135deg, #667eea, #764ba2); color: white; }
            .btn-website:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4); }
            .info-box {
                background: #f8f9ff;
                border-radius: 20px;
                padding: 15px 20px;
                margin-top: 20px;
                display: flex;
                align-items: center;
                gap: 12px;
            }
            .info-box i { font-size: 1.2rem; color: #ff9800; }
            .info-box small { color: #888; flex: 1; }
            
            /* Responsive */
            @media (max-width: 1200px) {
                .sidebar { width: 80px; padding: 20px 10px; }
                .sidebar .logo-text, .sidebar .logo-sub, .sidebar .nav-text, .sidebar .user-info { display: none; }
                .main-content { margin-left: 80px; }
                .button-grid { grid-template-columns: 1fr; }
            }
            @media (max-width: 768px) {
                .sidebar { transform: translateX(-100%); }
                .sidebar.active { transform: translateX(0); width: 280px; }
                .main-content { margin-left: 0; }
                .top-bar { flex-direction: column; gap: 15px; text-align: center; }
                .stats-info { flex-direction: column; }
                .action-buttons { flex-direction: column; }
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
                <li class="nav-item"><a href="kelola_produk.php" class="nav-link"><i class="fas fa-tshirt"></i><span>Products</span></a></li>
                <li class="nav-item"><a href="kelola_pesanan.php" class="nav-link"><i class="fas fa-shopping-bag"></i><span>Orders</span></a></li>
                <li class="nav-item"><a href="kelola_user.php" class="nav-link"><i class="fas fa-users"></i><span>Customers</span></a></li>
                <li class="nav-item"><a href="laporan.php" class="nav-link"><i class="fas fa-chart-line"></i><span>Analytics</span></a></li>
                <li class="nav-item"><a href="pengaturan.php" class="nav-link active"><i class="fas fa-cog"></i><span>Settings</span></a></li>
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
                    <h1>Database Backup</h1>
                    <p>Secure your data with regular backups</p>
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
            
            <!-- Backup Container -->
            <div class="backup-container">
                <div class="backup-card">
                    <div class="backup-header">
                        <div class="backup-icon"><i class="fas fa-database"></i></div>
                        <h2>Backup Database</h2>
                        <p>Choose your preferred backup format</p>
                    </div>
                    
                    <?php
                    $table_count = mysqli_num_rows(mysqli_query($koneksi, "SHOW TABLES"));
                    $user_count = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM users"))['total'];
                    $order_count = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pesanan"))['total'];
                    ?>
                    <div class="stats-info">
                        <div class="stat-item"><div class="stat-number"><?php echo $table_count; ?></div><div class="stat-label">Tables</div></div>
                        <div class="stat-item"><div class="stat-number"><?php echo $user_count; ?></div><div class="stat-label">Users</div></div>
                        <div class="stat-item"><div class="stat-number"><?php echo $order_count; ?></div><div class="stat-label">Orders</div></div>
                    </div>
                    
                    <div class="button-grid">
                        <a href="?type=sql" class="backup-btn btn-sql">
                            <div class="btn-icon"><i class="fas fa-file-code"></i></div>
                            <div class="btn-content"><div class="btn-title">Full SQL Backup</div><div class="btn-desc">Complete database export (.sql)</div></div>
                            <i class="fas fa-chevron-right" style="color: #ccc;"></i>
                        </a>
                        <a href="?type=csv&export=orders" class="backup-btn btn-orders">
                            <div class="btn-icon"><i class="fas fa-file-csv"></i></div>
                            <div class="btn-content"><div class="btn-title">Export Orders</div><div class="btn-desc">Orders data to CSV</div></div>
                            <i class="fas fa-chevron-right" style="color: #ccc;"></i>
                        </a>
                        <a href="?type=csv&export=products" class="backup-btn btn-products">
                            <div class="btn-icon"><i class="fas fa-tshirt"></i></div>
                            <div class="btn-content"><div class="btn-title">Export Products</div><div class="btn-desc">Products data to CSV</div></div>
                            <i class="fas fa-chevron-right" style="color: #ccc;"></i>
                        </a>
                        <a href="?type=csv&export=users" class="backup-btn btn-users">
                            <div class="btn-icon"><i class="fas fa-users"></i></div>
                            <div class="btn-content"><div class="btn-title">Export Users</div><div class="btn-desc">Users data to CSV</div></div>
                            <i class="fas fa-chevron-right" style="color: #ccc;"></i>
                        </a>
                    </div>
                    
                    <div class="action-buttons">
                        <a href="pengaturan.php" class="btn-action btn-back"><i class="fas fa-arrow-left"></i> Back to Settings</a>
                        <a href="../index.php" target="_blank" class="btn-action btn-website"><i class="fas fa-globe"></i> Visit Website</a>
                    </div>
                    
                    <div class="info-box">
                        <i class="fas fa-info-circle"></i>
                        <small>Regular backups are recommended to keep your data safe. Download and store backups securely.</small>
                    </div>
                </div>
            </div>
        </div>
        
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
        <script>
            AOS.init({ duration: 800, once: true });
            
            function updateDateTime() {
                const now = new Date();
                const days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
                const months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
                document.querySelector('.date').textContent = `${days[now.getDay()]}, ${now.getDate()} ${months[now.getMonth()]} ${now.getFullYear()}`;
                document.querySelector('.time').textContent = `${String(now.getHours()).padStart(2, '0')}:${String(now.getMinutes()).padStart(2, '0')} WIB`;
            }
            setInterval(updateDateTime, 1000);
            
            function toggleSidebar() {
                document.getElementById('sidebar').classList.toggle('active');
            }
        </script>
    </body>
    </html>
    <?php
    exit();
}
?>