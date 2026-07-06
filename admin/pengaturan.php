<?php
session_start();

include dirname(__DIR__) . '/koneksi.php';

// Cek login dan role admin
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// Update profile admin
if(isset($_POST['update_profile'])) {
    $nama_lengkap = clean_input($_POST['nama_lengkap']);
    $email = clean_input($_POST['email']);
    $telepon = clean_input($_POST['telepon']);
    
    $query = "UPDATE users SET nama_lengkap = ?, email = ?, telepon = ? WHERE id = ?";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "sssi", $nama_lengkap, $email, $telepon, $_SESSION['user_id']);
    
    if(mysqli_stmt_execute($stmt)) {
        $_SESSION['nama_lengkap'] = $nama_lengkap;
        $_SESSION['email'] = $email;
        $_SESSION['success'] = "Profile updated successfully!";
    } else {
        $_SESSION['error'] = "Failed to update profile!";
    }
    mysqli_stmt_close($stmt);
    
    header("Location: pengaturan.php");
    exit();
}

// Update password
if(isset($_POST['update_password'])) {
    $current_password = clean_input($_POST['current_password']);
    $new_password = clean_input($_POST['new_password']);
    $confirm_password = clean_input($_POST['confirm_password']);
    
    $check_query = "SELECT password FROM users WHERE id = ?";
    $check_stmt = mysqli_prepare($koneksi, $check_query);
    mysqli_stmt_bind_param($check_stmt, "i", $_SESSION['user_id']);
    mysqli_stmt_execute($check_stmt);
    $check_result = mysqli_stmt_get_result($check_stmt);
    $user_data = mysqli_fetch_assoc($check_result);
    mysqli_stmt_close($check_stmt);
    
    $password_valid = false;
    
    if($user_data) {
        if(md5($current_password) == $user_data['password']) {
            $password_valid = true;
        }
        elseif(password_verify($current_password, $user_data['password'])) {
            $password_valid = true;
        }
    }
    
    if(!$password_valid) {
        $_SESSION['error'] = "Current password is incorrect!";
    } elseif($new_password != $confirm_password) {
        $_SESSION['error'] = "New password does not match!";
    } elseif(strlen($new_password) < 6) {
        $_SESSION['error'] = "Password must be at least 6 characters!";
    } else {
        $new_password_hash = password_hash($new_password, PASSWORD_DEFAULT);
        $update_query = "UPDATE users SET password = ? WHERE id = ?";
        $update_stmt = mysqli_prepare($koneksi, $update_query);
        mysqli_stmt_bind_param($update_stmt, "si", $new_password_hash, $_SESSION['user_id']);
        
        if(mysqli_stmt_execute($update_stmt)) {
            $_SESSION['success'] = "Password changed successfully!";
        } else {
            $_SESSION['error'] = "Failed to change password!";
        }
        mysqli_stmt_close($update_stmt);
    }
    
    header("Location: pengaturan.php");
    exit();
}

// Ambil data admin
$query = "SELECT * FROM users WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "i", $_SESSION['user_id']);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$admin = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings | Ilham Boy Furtune Admin</title>
    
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
        
        /* Settings Cards */
        .settings-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 30px; margin-bottom: 30px; }
        .settings-card {
            background: white;
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.03);
            border: 1px solid rgba(0, 0, 0, 0.03);
            transition: all 0.3s ease;
        }
        .settings-card:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1); }
        .card-header {
            background: linear-gradient(135deg, #f8f9ff, #f0f2ff);
            padding: 20px 25px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .card-header i {
            width: 40px;
            height: 40px;
            background: rgba(102, 126, 234, 0.1);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            color: #667eea;
        }
        .card-header h3 { font-size: 1.1rem; font-weight: 800; margin: 0; color: #2d3a5e; }
        .card-body { padding: 25px; }
        
        /* Profile Avatar */
        .profile-avatar {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 3rem;
            font-weight: 800;
            color: white;
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }
        .profile-name { text-align: center; font-weight: 800; color: #2d3a5e; margin-bottom: 5px; }
        .profile-username { text-align: center; font-size: 0.8rem; color: #888; margin-bottom: 20px; }
        
        /* Form Styles */
        .form-group { margin-bottom: 20px; }
        .form-label {
            font-weight: 600;
            color: #2d3a5e;
            margin-bottom: 8px;
            font-size: 0.8rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .form-label i { color: #667eea; }
        .form-control {
            width: 100%;
            padding: 12px 16px;
            background: #f8f9ff;
            border: 1px solid rgba(0, 0, 0, 0.05);
            border-radius: 14px;
            color: #2d3a5e;
            transition: all 0.3s ease;
        }
        .form-control:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
            background: white;
        }
        .form-control[readonly] { background: #f0f0f0; cursor: not-allowed; }
        
        /* Password Strength */
        .password-strength { margin-top: 12px; }
        .strength-bar { height: 6px; background: #f0f0f0; border-radius: 3px; overflow: hidden; margin-bottom: 8px; }
        .strength-fill { height: 100%; width: 0%; border-radius: 3px; transition: width 0.3s ease; }
        .strength-text { font-size: 0.7rem; }
        
        /* Buttons */
        .btn-save {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border: none;
            border-radius: 14px;
            color: white;
            font-weight: 700;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .btn-save:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4); }
        
        /* Info Grid */
        .info-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; margin-top: 20px; }
        .info-item {
            background: #f8f9ff;
            padding: 15px;
            border-radius: 16px;
            text-align: center;
        }
        .info-item small { display: block; font-size: 0.7rem; color: #888; margin-bottom: 5px; }
        .info-item strong { font-size: 1rem; color: #2d3a5e; }
        
        /* Backup Grid */
        .backup-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; margin-top: 20px; }
        .backup-card {
            background: #f8f9ff;
            border: 1px solid rgba(0, 0, 0, 0.05);
            border-radius: 16px;
            padding: 20px;
            text-align: center;
            text-decoration: none;
            transition: all 0.3s ease;
            display: block;
        }
        .backup-card:hover { transform: translateY(-5px); border-color: #667eea; background: white; box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05); }
        .backup-card i { font-size: 2rem; color: #667eea; margin-bottom: 10px; }
        .backup-card h6 { font-weight: 800; color: #2d3a5e; margin-bottom: 5px; }
        .backup-card p { font-size: 0.7rem; color: #888; margin: 0; }
        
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
        .warning-box {
            background: #fff3e0;
            border-radius: 16px;
            padding: 15px 20px;
            margin-top: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .warning-box i { color: #ff9800; font-size: 1.2rem; }
        .warning-box small { color: #888; flex: 1; }
        .backup-button-large {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 12px 20px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            margin-top: 15px;
        }
        .backup-button-large:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4); color: white; }
        
        /* Responsive */
        @media (max-width: 1200px) {
            .sidebar { width: 80px; padding: 20px 10px; }
            .sidebar .logo-text, .sidebar .logo-sub, .sidebar .nav-text, .sidebar .user-info { display: none; }
            .main-content { margin-left: 80px; }
            .settings-grid { grid-template-columns: 1fr; }
            .backup-grid { grid-template-columns: repeat(3, 1fr); }
        }
        @media (max-width: 992px) { .backup-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.active { transform: translateX(0); width: 280px; }
            .main-content { margin-left: 0; }
            .top-bar { flex-direction: column; gap: 15px; text-align: center; }
            .backup-grid { grid-template-columns: 1fr; }
            .info-grid { grid-template-columns: 1fr; }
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
            <h1>System Settings</h1>
            <p>Manage your account and system preferences</p>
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
    <?php if(isset($_SESSION['success'])): ?>
    <div class="alert-custom alert-success fade-in">
        <i class="fas fa-check-circle fa-lg"></i>
        <div><?php echo $_SESSION['success']; ?></div>
    </div>
    <?php unset($_SESSION['success']); endif; ?>
    
    <?php if(isset($_SESSION['error'])): ?>
    <div class="alert-custom alert-danger fade-in">
        <i class="fas fa-exclamation-circle fa-lg"></i>
        <div><?php echo $_SESSION['error']; ?></div>
    </div>
    <?php unset($_SESSION['error']); endif; ?>
    
    <!-- Settings Grid -->
    <div class="settings-grid">
        <!-- Profile Settings -->
        <div class="settings-card fade-in">
            <div class="card-header">
                <i class="fas fa-user"></i>
                <h3>Profile Settings</h3>
            </div>
            <div class="card-body">
                <div class="profile-avatar">
                    <?php echo strtoupper(substr($admin['nama_lengkap'], 0, 1)); ?>
                </div>
                <div class="profile-name"><?php echo htmlspecialchars($admin['nama_lengkap']); ?></div>
                <div class="profile-username">@<?php echo htmlspecialchars($admin['username']); ?></div>
                
                <form method="POST" action="">
                    <div class="form-group">
                        <label class="form-label"><i class="fas fa-user"></i> Full Name</label>
                        <input type="text" name="nama_lengkap" class="form-control" value="<?php echo htmlspecialchars($admin['nama_lengkap']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label"><i class="fas fa-envelope"></i> Email Address</label>
                        <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($admin['email']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label"><i class="fas fa-phone"></i> Phone Number</label>
                        <input type="text" name="telepon" class="form-control" value="<?php echo htmlspecialchars($admin['telepon']); ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label"><i class="fas fa-at"></i> Username</label>
                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($admin['username']); ?>" readonly>
                        <small class="text-muted">Username cannot be changed</small>
                    </div>
                    <button type="submit" name="update_profile" class="btn-save">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Security Settings -->
        <div class="settings-card fade-in">
            <div class="card-header">
                <i class="fas fa-lock"></i>
                <h3>Security Settings</h3>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <div class="form-group">
                        <label class="form-label"><i class="fas fa-key"></i> Current Password</label>
                        <input type="password" name="current_password" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label"><i class="fas fa-lock"></i> New Password</label>
                        <input type="password" name="new_password" id="newPassword" class="form-control" required>
                        <small class="text-muted">Minimum 6 characters</small>
                    </div>
                    <div class="form-group">
                        <label class="form-label"><i class="fas fa-check-circle"></i> Confirm New Password</label>
                        <input type="password" name="confirm_password" id="confirmPassword" class="form-control" required>
                    </div>
                    
                    <div class="password-strength">
                        <div class="strength-bar"><div class="strength-fill" id="strengthFill"></div></div>
                        <div class="strength-text" id="strengthText">Password strength</div>
                    </div>
                    
                    <button type="submit" name="update_password" class="btn-save mt-3">
                        <i class="fas fa-key"></i> Change Password
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <!-- System Info -->
    <div class="settings-card fade-in">
        <div class="card-header">
            <i class="fas fa-info-circle"></i>
            <h3>System Information</h3>
        </div>
        <div class="card-body">
            <div class="info-grid">
                <div class="info-item"><small>System Version</small><strong>v3.0.0</strong></div>
                <div class="info-item"><small>PHP Version</small><strong><?php echo phpversion(); ?></strong></div>
                <div class="info-item"><small>Database</small><strong>MySQL 8.0</strong></div>
                <div class="info-item"><small>Server Status</small><strong style="color: #4caf50;">Online</strong></div>
            </div>
        </div>
    </div>
    
    <!-- Database Backup -->
    <div class="settings-card fade-in">
        <div class="card-header">
            <i class="fas fa-database"></i>
            <h3>Database Backup</h3>
        </div>
        <div class="card-body">
            <p class="text-muted mb-4">Regular backups are recommended to keep your data safe. Download your database in various formats.</p>
            
            <div class="backup-grid">
                <a href="backup_database.php" class="backup-card"><i class="fas fa-database"></i><h6>Full Backup</h6><p>Complete database export</p></a>
                <a href="backup_database.php?type=sql" class="backup-card"><i class="fas fa-file-code"></i><h6>SQL Export</h6><p>Migration ready .sql file</p></a>
                <a href="backup_database.php?type=csv&export=orders" class="backup-card"><i class="fas fa-file-csv"></i><h6>Orders CSV</h6><p>Export orders data</p></a>
                <a href="backup_database.php?type=csv&export=products" class="backup-card"><i class="fas fa-file-csv"></i><h6>Products CSV</h6><p>Export products data</p></a>
                <a href="backup_database.php?type=csv&export=users" class="backup-card"><i class="fas fa-file-csv"></i><h6>Users CSV</h6><p>Export users data</p></a>
                <a href="backup_database.php" class="backup-card"><i class="fas fa-download"></i><h6>Quick Backup</h6><p>One-click backup</p></a>
            </div>
            
            <div class="text-center mt-4">
                <a href="backup_database.php" class="backup-button-large">
                    <i class="fas fa-database"></i> Go to Backup Center
                    <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
            
            <div class="warning-box">
                <i class="fas fa-exclamation-triangle"></i>
                <small>Regular backups are recommended to keep your data secure. Store backup files in a safe location.</small>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ duration: 800, once: true });
    
    function toggleSidebar() { document.getElementById('sidebar').classList.toggle('active'); }
    
    const newPassword = document.getElementById('newPassword');
    const confirmPassword = document.getElementById('confirmPassword');
    const strengthFill = document.getElementById('strengthFill');
    const strengthText = document.getElementById('strengthText');
    
    if (newPassword) {
        newPassword.addEventListener('input', function() {
            let strength = 0;
            let color = '#f44336';
            let text = 'Weak';
            
            if (this.value.length >= 8) strength += 25;
            else if (this.value.length >= 6) strength += 15;
            if (/\d/.test(this.value)) strength += 25;
            if (/[a-z]/.test(this.value) && /[A-Z]/.test(this.value)) strength += 25;
            if (/[^A-Za-z0-9]/.test(this.value)) strength += 25;
            
            if (strength >= 75) { color = '#4caf50'; text = 'Strong'; }
            else if (strength >= 50) { color = '#ff9800'; text = 'Medium'; }
            else if (strength >= 25) { color = '#f44336'; text = 'Weak'; }
            
            strengthFill.style.width = strength + '%';
            strengthFill.style.backgroundColor = color;
            strengthText.textContent = 'Password strength: ' + text;
            strengthText.style.color = color;
        });
    }
    
    if (confirmPassword) {
        confirmPassword.addEventListener('input', function() {
            if (newPassword.value !== this.value) { this.style.borderColor = '#f44336'; }
            else { this.style.borderColor = '#4caf50'; }
        });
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