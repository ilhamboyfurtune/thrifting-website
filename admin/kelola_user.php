<?php
session_start();

include dirname(__DIR__) . '/koneksi.php';

// Cek login dan role admin
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// Hapus user
if(isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    $check_query = "SELECT COUNT(*) as count FROM pesanan WHERE user_id = $id";
    $check_result = mysqli_query($koneksi, $check_query);
    $check = mysqli_fetch_assoc($check_result);
    
    if($check['count'] > 0) {
        $_SESSION['error'] = "Cannot delete user with order history!";
    } else {
        mysqli_query($koneksi, "DELETE FROM users WHERE id = $id AND role != 'admin'");
        $_SESSION['success'] = "User deleted successfully!";
    }
    
    header("Location: kelola_user.php");
    exit();
}

// Update role user
if(isset($_POST['update_role'])) {
    $user_id = intval($_POST['user_id']);
    $role = clean_input($_POST['role']);
    
    mysqli_query($koneksi, "UPDATE users SET role = '$role' WHERE id = $user_id");
    $_SESSION['success'] = "User role updated successfully!";
    header("Location: kelola_user.php");
    exit();
}

// Ambil filter
$search = isset($_GET['search']) ? clean_input($_GET['search']) : '';
$role_filter = isset($_GET['role']) ? clean_input($_GET['role']) : 'all';
$sort = isset($_GET['sort']) ? clean_input($_GET['sort']) : 'newest';

// Build query
$query = "SELECT u.*, 
          COUNT(p.id) as total_pesanan,
          COALESCE(SUM(p.total), 0) as total_belanja,
          MAX(p.created_at) as last_order
          FROM users u
          LEFT JOIN pesanan p ON u.id = p.user_id
          WHERE u.id != {$_SESSION['user_id']}";

if(!empty($search)) {
    $query .= " AND (u.username LIKE '%$search%' OR u.email LIKE '%$search%' OR u.nama_lengkap LIKE '%$search%')";
}
if($role_filter != 'all') {
    $query .= " AND u.role = '$role_filter'";
}

$query .= " GROUP BY u.id";

// Sorting
if($sort == 'name') {
    $query .= " ORDER BY u.nama_lengkap ASC";
} elseif($sort == 'orders_high') {
    $query .= " ORDER BY total_pesanan DESC";
} elseif($sort == 'spent_high') {
    $query .= " ORDER BY total_belanja DESC";
} else {
    $query .= " ORDER BY u.created_at DESC";
}

$result = mysqli_query($koneksi, $query);

// Hitung statistik
$stats = [
    'total' => mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM users WHERE role = 'customer'"))['total'],
    'admin' => mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM users WHERE role = 'admin'"))['total'],
    'active_today' => mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(DISTINCT user_id) as total FROM pesanan WHERE DATE(created_at) = CURDATE()"))['total'],
    'new_today' => mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM users WHERE DATE(created_at) = CURDATE()"))['total']
];

function formatRupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management | Ilham Boy Furtune Admin</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        /* [STYLE SAMA SEPERTI SEBELUMNYA - Copy dari kelola_produk.php untuk konsistensi] */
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
        
        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 20px;
            text-align: center;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.03);
            border: 1px solid rgba(0, 0, 0, 0.03);
        }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1); }
        .stat-number { font-size: 2rem; font-weight: 800; color: #667eea; line-height: 1; }
        .stat-label { font-size: 0.7rem; color: #888; margin-top: 8px; text-transform: uppercase; letter-spacing: 0.5px; }
        
        /* Filter Card */
        .filter-card {
            background: white;
            border-radius: 24px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.03);
            border: 1px solid rgba(0, 0, 0, 0.03);
        }
        .form-control, .form-select {
            background: #f8f9ff;
            border: 1px solid rgba(0, 0, 0, 0.05);
            border-radius: 12px;
            padding: 10px 15px;
            color: #2d3a5e;
            transition: all 0.3s ease;
        }
        .form-control:focus, .form-select:focus {
            background: white;
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
            outline: none;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4); }
        
        /* Users Table */
        .users-table {
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.03);
            border: 1px solid rgba(0, 0, 0, 0.03);
        }
        .table-header {
            padding: 20px 25px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .table-header h3 { font-size: 1rem; font-weight: 800; margin: 0; color: #2d3a5e; }
        .table { margin: 0; color: #2d3a5e; }
        .table thead { background: #fafafa; }
        .table th {
            border: none;
            padding: 15px 20px;
            font-weight: 700;
            color: #888;
            text-transform: uppercase;
            font-size: 0.7rem;
            letter-spacing: 0.5px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }
        .table td {
            border: none;
            padding: 15px 20px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            vertical-align: middle;
        }
        .table tbody tr:hover td { background: #f8f9ff; }
        
        .user-avatar-cell {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.2rem;
            color: white;
            margin-right: 15px;
        }
        .user-info-cell h6 { font-weight: 700; color: #2d3a5e; margin-bottom: 4px; }
        .user-info-cell small { color: #888; }
        .contact-info { font-size: 0.85rem; color: #2d3a5e; }
        .contact-info small { color: #888; }
        .role-select {
            background: #f8f9ff;
            border: 1px solid rgba(0, 0, 0, 0.05);
            border-radius: 10px;
            padding: 6px 12px;
            font-size: 0.8rem;
            cursor: pointer;
            transition: all 0.3s ease;
            min-width: 120px;
        }
        .role-select:focus { outline: none; border-color: #667eea; }
        .user-stats { font-size: 0.8rem; }
        .user-stats strong { color: #667eea; font-weight: 800; }
        
        /* Action Buttons */
        .action-buttons { display: flex; gap: 8px; }
        .btn-icon {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        .btn-view { background: rgba(102, 126, 234, 0.1); color: #667eea; }
        .btn-view:hover { background: #667eea; color: white; transform: translateY(-2px); }
        .btn-delete { background: rgba(244, 67, 54, 0.1); color: #f44336; }
        .btn-delete:hover { background: #f44336; color: white; transform: translateY(-2px); }
        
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
        .empty-state { text-align: center; padding: 60px 20px; }
        .empty-state i { font-size: 3rem; color: #ccc; margin-bottom: 15px; }
        
        /* Responsive */
        @media (max-width: 1200px) {
            .sidebar { width: 80px; padding: 20px 10px; }
            .sidebar .logo-text, .sidebar .logo-sub, .sidebar .nav-text, .sidebar .user-info { display: none; }
            .main-content { margin-left: 80px; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 992px) {
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.active { transform: translateX(0); width: 280px; }
            .main-content { margin-left: 0; }
            .top-bar { flex-direction: column; gap: 15px; text-align: center; }
            .stats-grid { grid-template-columns: 1fr; }
            .table-header { flex-direction: column; gap: 15px; align-items: flex-start; }
            .action-buttons { justify-content: center; }
        }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .fade-in { animation: fadeInUp 0.5s ease-out; }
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
        <li class="nav-item"><a href="kelola_user.php" class="nav-link active"><i class="fas fa-users"></i><span>Customers</span></a></li>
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
            <h1>User Management</h1>
            <p>Manage and monitor user accounts</p>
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
    
    <!-- Notifications -->
    <?php if(isset($_SESSION['success'])): ?>
    <div class="alert-custom alert-success">
        <i class="fas fa-check-circle fa-lg"></i>
        <div><?php echo $_SESSION['success']; ?></div>
    </div>
    <?php unset($_SESSION['success']); endif; ?>
    
    <?php if(isset($_SESSION['error'])): ?>
    <div class="alert-custom alert-danger">
        <i class="fas fa-exclamation-circle fa-lg"></i>
        <div><?php echo $_SESSION['error']; ?></div>
    </div>
    <?php unset($_SESSION['error']); endif; ?>
    
    <!-- Stats Grid -->
    <div class="stats-grid fade-in">
        <div class="stat-card">
            <div class="stat-number"><?php echo $stats['total']; ?></div>
            <div class="stat-label">Total Customers</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?php echo $stats['admin']; ?></div>
            <div class="stat-label">Total Admins</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?php echo $stats['active_today']; ?></div>
            <div class="stat-label">Active Today</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?php echo $stats['new_today']; ?></div>
            <div class="stat-label">New Today</div>
        </div>
    </div>
    
    <!-- Filter Card -->
    <div class="filter-card fade-in">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Search username/email/name..." value="<?php echo htmlspecialchars($search); ?>">
            </div>
            <div class="col-md-3">
                <select name="role" class="form-select">
                    <option value="all" <?php echo $role_filter == 'all' ? 'selected' : ''; ?>>All Roles</option>
                    <option value="admin" <?php echo $role_filter == 'admin' ? 'selected' : ''; ?>>Admin</option>
                    <option value="customer" <?php echo $role_filter == 'customer' ? 'selected' : ''; ?>>Customer</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="sort" class="form-select">
                    <option value="newest" <?php echo $sort == 'newest' ? 'selected' : ''; ?>>Newest</option>
                    <option value="name" <?php echo $sort == 'name' ? 'selected' : ''; ?>>Name (A-Z)</option>
                    <option value="orders_high" <?php echo $sort == 'orders_high' ? 'selected' : ''; ?>>Most Orders</option>
                    <option value="spent_high" <?php echo $sort == 'spent_high' ? 'selected' : ''; ?>>Most Spent</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn-primary w-100"><i class="fas fa-search me-2"></i>Search</button>
            </div>
        </form>
    </div>
    
    <!-- Users Table -->
    <div class="users-table fade-in">
        <div class="table-header">
            <h3><i class="fas fa-users me-2" style="color: #667eea;"></i>User List</h3>
            <div><small class="text-muted">Showing <?php echo mysqli_num_rows($result); ?> users</small></div>
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr><th>User</th><th>Contact</th><th>Joined</th><th>Role</th><th>Statistics</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($result) > 0): ?>
                        <?php while($user = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="user-avatar-cell"><?php echo strtoupper(substr($user['nama_lengkap'], 0, 1)); ?></div>
                                    <div class="user-info-cell">
                                        <h6><?php echo htmlspecialchars($user['nama_lengkap']); ?></h6>
                                        <small>@<?php echo htmlspecialchars($user['username']); ?></small>
                                    </div>
                                </div>
                             </div>
                            <td>
                                <div class="contact-info">
                                    <?php echo htmlspecialchars($user['email']); ?><br>
                                    <small><?php echo $user['telepon'] ? htmlspecialchars($user['telepon']) : '-'; ?></small>
                                </div>
                             </div>
                            <td>
                                <div class="contact-info">
                                    <?php echo date('d/m/Y', strtotime($user['created_at'])); ?>
                                    <?php if($user['last_order']): ?>
                                    <br><small>Last order: <?php echo date('d/m/Y', strtotime($user['last_order'])); ?></small>
                                    <?php endif; ?>
                                </div>
                             </div>
                            <td>
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                    <select name="role" class="role-select" onchange="this.form.submit()">
                                        <option value="customer" <?php echo $user['role'] == 'customer' ? 'selected' : ''; ?>>Customer</option>
                                        <option value="admin" <?php echo $user['role'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
                                    </select>
                                    <input type="hidden" name="update_role" value="1">
                                </form>
                             </div>
                            <td>
                                <div class="user-stats">
                                    <div><strong><?php echo $user['total_pesanan']; ?></strong> orders</div>
                                    <div><strong><?php echo formatRupiah($user['total_belanja']); ?></strong> spent</div>
                                </div>
                             </div>
                            <td>
                                <div class="action-buttons">
                                    <a href="../profile.php?user_id=<?php echo $user['id']; ?>" target="_blank" class="btn-icon btn-view" title="View Profile">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="?action=delete&id=<?php echo $user['id']; ?>" class="btn-icon btn-delete" onclick="return confirm('Are you sure you want to delete this user?')" title="Delete User">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                </div>
                             </div>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <i class="fas fa-users"></i>
                                    <h5>No users found</h5>
                                    <p class="text-muted">No users match your search criteria</p>
                                </div>
                             </div>
                         </div>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ duration: 800, once: true });
    
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('active');
    }
    
    document.querySelectorAll('.role-select').forEach(select => {
        const colors = { 'admin': '#ff9800', 'customer': '#4caf50' };
        function updateStyle() {
            select.style.borderColor = colors[select.value] || '#ccc';
            select.style.color = colors[select.value] || '#2d3a5e';
            select.style.fontWeight = '600';
            select.style.backgroundColor = select.value == 'admin' ? '#fff3e0' : '#e8f5e9';
        }
        updateStyle();
        select.addEventListener('change', updateStyle);
    });
    
    document.querySelectorAll('select[name="role"], select[name="sort"]').forEach(select => {
        select.addEventListener('change', function() { this.form.submit(); });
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