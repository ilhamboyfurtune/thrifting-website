<?php
// Error reporting untuk debugging (hapus saat production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'koneksi.php';

// Pastikan session sudah dimulai
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if(isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = clean_input($_POST['username']);
    $password = clean_input($_POST['password']);
    $confirm_password = clean_input($_POST['confirm_password']);
    $email = clean_input($_POST['email']);
    $nama_lengkap = clean_input($_POST['nama_lengkap']);
    $telepon = clean_input($_POST['telepon']);
    $alamat = clean_input($_POST['alamat']);

    // Validasi
    if (empty($username) || empty($password) || empty($email) || empty($nama_lengkap)) {
        $error = "Semua field wajib diisi!";
    } elseif ($password != $confirm_password) {
        $error = "Password tidak cocok!";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid!";
    } else {
        // ========== MENGGUNAKAN PREPARED STATEMENT ==========
        // Cek username dan email sudah ada
        $check_query = "SELECT * FROM users WHERE username = ? OR email = ?";
        $check_stmt = mysqli_prepare($koneksi, $check_query);
        
        if ($check_stmt) {
            mysqli_stmt_bind_param($check_stmt, "ss", $username, $email);
            mysqli_stmt_execute($check_stmt);
            $check_result = mysqli_stmt_get_result($check_stmt);
            
            if (mysqli_num_rows($check_result) > 0) {
                $error = "Username atau email sudah terdaftar!";
            } else {
                // ========== MENGGUNAKAN PASSWORD_HASH (MODERN) ==========
                // Enkripsi password dengan password_hash (bukan MD5)
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                // Insert user baru dengan prepared statement
                $query = "INSERT INTO users (username, password, email, nama_lengkap, telepon, alamat, role, created_at) 
                         VALUES (?, ?, ?, ?, ?, ?, 'customer', NOW())";
                $stmt = mysqli_prepare($koneksi, $query);
                
                if ($stmt) {
                    mysqli_stmt_bind_param($stmt, "ssssss", $username, $hashed_password, $email, $nama_lengkap, $telepon, $alamat);
                    
                    if (mysqli_stmt_execute($stmt)) {
                        $user_id = mysqli_insert_id($koneksi);
                        
                        // Auto login setelah registrasi
                        $_SESSION['user_id'] = $user_id;
                        $_SESSION['username'] = $username;
                        $_SESSION['nama_lengkap'] = $nama_lengkap;
                        $_SESSION['role'] = 'customer';
                        $_SESSION['email'] = $email;
                        $_SESSION['last_activity'] = time();
                        
                        $success = "Registrasi berhasil! Selamat datang, $nama_lengkap!";
                        
                        // Redirect setelah 2 detik
                        echo '<script>
                            setTimeout(function() {
                                window.location.href = "index.php?registered=true";
                            }, 2000);
                        </script>';
                    } else {
                        $error = "Registrasi gagal: " . mysqli_error($koneksi);
                    }
                    mysqli_stmt_close($stmt);
                } else {
                    $error = "Error preparing statement: " . mysqli_error($koneksi);
                }
            }
            mysqli_stmt_close($check_stmt);
        } else {
            $error = "Error preparing check statement: " . mysqli_error($koneksi);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - BoyFurtune Archive</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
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
            --shadow-lg: 0 10px 40px rgba(0, 255, 157, 0.12);
            --shadow-xl: 0 20px 60px rgba(0, 255, 157, 0.15);
        }
        
        body {
            background: var(--primary-dark);
            color: var(--light-text);
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            position: relative;
        }
        
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 20% 30%, rgba(0, 255, 157, 0.05) 0%, transparent 50%),
                        radial-gradient(circle at 80% 70%, rgba(0, 198, 255, 0.05) 0%, transparent 50%);
            pointer-events: none;
            z-index: -1;
        }
        
        .register-container {
            max-width: 900px;
            width: 100%;
            margin: 0 auto;
        }
        
        .register-card {
            background: var(--card-dark);
            border: 1px solid var(--border-dark);
            border-radius: 32px;
            overflow: hidden;
            box-shadow: var(--shadow-xl);
            transition: all 0.3s ease;
        }
        
        .register-card:hover {
            border-color: rgba(0, 255, 157, 0.2);
        }
        
        .register-header {
            background: linear-gradient(135deg, rgba(0, 255, 157, 0.1), rgba(0, 198, 255, 0.05));
            padding: 2.5rem 2rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .register-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(0, 255, 157, 0.15) 0%, transparent 70%);
            border-radius: 50%;
        }
        
        .register-header::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -10%;
            width: 250px;
            height: 250px;
            background: radial-gradient(circle, rgba(0, 198, 255, 0.1) 0%, transparent 70%);
            border-radius: 50%;
        }
        
        .logo-circle {
            width: 85px;
            height: 85px;
            background: var(--gradient-primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.25rem;
            font-size: 2.5rem;
            color: #000;
            box-shadow: var(--shadow-lg);
            position: relative;
            z-index: 2;
            transition: all 0.3s ease;
        }
        
        .logo-circle:hover {
            transform: scale(1.05) rotate(5deg);
        }
        
        .register-header h2 {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            background: linear-gradient(135deg, var(--light-text) 0%, var(--accent-green) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            position: relative;
            z-index: 2;
        }
        
        .register-header p {
            position: relative;
            z-index: 2;
        }
        
        .register-body {
            padding: 2rem;
        }
        
        .progress-steps {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2rem;
            position: relative;
        }
        
        .progress-steps::before {
            content: '';
            position: absolute;
            top: 20px;
            left: 50px;
            right: 50px;
            height: 2px;
            background: var(--border-dark);
            z-index: 1;
        }
        
        .step {
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
            z-index: 2;
            flex: 1;
        }
        
        .step-number {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: var(--secondary-dark);
            border: 2px solid var(--border-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: var(--muted-text);
            margin-bottom: 0.5rem;
            transition: all 0.3s ease;
        }
        
        .step.active .step-number {
            background: var(--gradient-primary);
            border-color: transparent;
            color: #000;
            transform: scale(1.1);
            box-shadow: var(--shadow-lg);
        }
        
        .step.completed .step-number {
            background: var(--accent-green);
            border-color: transparent;
            color: #000;
        }
        
        .step.completed .step-number::before {
            content: '✓';
            font-size: 1.2rem;
        }
        
        .step.completed .step-number span {
            display: none;
        }
        
        .step-label {
            font-size: 0.75rem;
            color: var(--muted-text);
            text-align: center;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .step.active .step-label {
            color: var(--accent-green);
        }
        
        .form-group {
            margin-bottom: 1.25rem;
        }
        
        .form-label {
            font-weight: 600;
            font-size: 0.85rem;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--light-text);
        }
        
        .form-label i {
            color: var(--accent-green);
            font-size: 0.8rem;
        }
        
        .required::after {
            content: '*';
            color: #ff4757;
            margin-left: 4px;
        }
        
        .input-group-custom {
            background: var(--secondary-dark);
            border: 2px solid var(--border-dark);
            border-radius: 14px;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .input-group-custom:focus-within {
            border-color: var(--accent-green);
            box-shadow: 0 0 0 4px rgba(0, 255, 157, 0.1);
        }
        
        .input-group-text-custom {
            background: transparent;
            border: none;
            color: var(--muted-text);
            padding: 0.85rem 1rem;
            min-width: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .form-control-custom {
            background: transparent;
            border: none;
            color: var(--light-text);
            padding: 0.85rem 1rem;
            flex: 1;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }
        
        .form-control-custom:focus {
            outline: none;
            box-shadow: none;
        }
        
        .form-control-custom::placeholder {
            color: var(--muted-text);
        }
        
        textarea.form-control-custom {
            resize: vertical;
            min-height: 80px;
        }
        
        .password-toggle {
            background: transparent;
            border: none;
            color: var(--muted-text);
            padding: 0.85rem 1rem;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        
        .password-toggle:hover {
            color: var(--accent-green);
        }
        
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
        
        .strength-text {
            font-size: 0.75rem;
        }
        
        .terms-container {
            background: rgba(0, 255, 157, 0.05);
            border: 1px solid var(--border-dark);
            border-radius: 16px;
            padding: 1rem;
            margin: 1.5rem 0;
        }
        
        .terms-checkbox {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
        }
        
        .terms-checkbox input {
            width: 18px;
            height: 18px;
            margin-top: 0.2rem;
            cursor: pointer;
            accent-color: var(--accent-green);
        }
        
        .terms-checkbox label {
            color: var(--muted-text);
            font-size: 0.85rem;
            line-height: 1.5;
            cursor: pointer;
        }
        
        .terms-checkbox a {
            color: var(--accent-green);
            text-decoration: none;
            transition: all 0.2s ease;
        }
        
        .terms-checkbox a:hover {
            text-decoration: underline;
        }
        
        .register-btn {
            background: var(--gradient-primary);
            color: #000;
            border: none;
            padding: 1rem 2rem;
            font-size: 1rem;
            font-weight: 700;
            border-radius: 16px;
            width: 100%;
            transition: all 0.3s ease;
            cursor: pointer;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
        }
        
        .register-btn:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-lg);
        }
        
        .register-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }
        
        .login-link {
            text-align: center;
            color: var(--muted-text);
            margin-bottom: 1rem;
        }
        
        .login-link a {
            color: var(--accent-green);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.2s ease;
        }
        
        .login-link a:hover {
            text-decoration: underline;
        }
        
        .back-home {
            text-align: center;
        }
        
        .back-home a {
            color: var(--muted-text);
            text-decoration: none;
            font-size: 0.85rem;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .back-home a:hover {
            color: var(--accent-green);
        }
        
        .alert-custom {
            border-radius: 16px;
            padding: 1rem 1.25rem;
            margin-bottom: 1.5rem;
            animation: fadeInUp 0.3s ease-out;
        }
        
        .alert-danger-custom {
            background: rgba(255, 71, 87, 0.1);
            border-left: 4px solid #ff4757;
            color: #ff6b8b;
        }
        
        .alert-success-custom {
            background: rgba(0, 255, 157, 0.1);
            border-left: 4px solid var(--accent-green);
            color: var(--accent-green);
        }
        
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
        
        .particle {
            position: fixed;
            width: 4px;
            height: 4px;
            background: rgba(0, 255, 157, 0.4);
            border-radius: 50%;
            pointer-events: none;
            z-index: -1;
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0) translateX(0); }
            25% { transform: translateY(-20px) translateX(10px); }
            50% { transform: translateY(-10px) translateX(-10px); }
            75% { transform: translateY(-30px) translateX(5px); }
        }
        
        @media (max-width: 768px) {
            body { padding: 1rem; }
            .register-header { padding: 1.5rem; }
            .register-body { padding: 1.5rem; }
            .logo-circle { width: 70px; height: 70px; font-size: 2rem; }
            .register-header h2 { font-size: 1.5rem; }
            .progress-steps::before { left: 30px; right: 30px; }
            .step-label { font-size: 0.65rem; }
            .step-number { width: 35px; height: 35px; font-size: 0.9rem; }
        }
        
        @media (max-width: 576px) {
            .progress-steps { flex-wrap: wrap; gap: 0.5rem; }
            .progress-steps::before { display: none; }
            .step { flex: auto; min-width: 60px; }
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
    <div class="particle" style="top: 10%; left: 5%; animation-delay: 0s;"></div>
    <div class="particle" style="top: 20%; right: 8%; animation-delay: 1s;"></div>
    <div class="particle" style="bottom: 15%; left: 10%; animation-delay: 2s;"></div>
    <div class="particle" style="bottom: 25%; right: 15%; animation-delay: 3s;"></div>
    <div class="particle" style="top: 50%; left: 20%; animation-delay: 1.5s;"></div>
    
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="register-container" data-aos="fade-up" data-aos-duration="800">
                    <div class="register-card">
                        <div class="register-header">
                            <div class="logo-circle">
                                <i class="fas fa-user-plus"></i>
                            </div>
                            <h2>Create Account</h2>
                            <p class="text-muted mb-0">Join our premium sustainable fashion community</p>
                        </div>
                        
                        <div class="register-body">
                            <div class="progress-steps">
                                <div class="step completed">
                                    <div class="step-number"><span>1</span></div>
                                    <div class="step-label">Start</div>
                                </div>
                                <div class="step active">
                                    <div class="step-number"><span>2</span></div>
                                    <div class="step-label">Account</div>
                                </div>
                                <div class="step">
                                    <div class="step-number"><span>3</span></div>
                                    <div class="step-label">Contact</div>
                                </div>
                                <div class="step">
                                    <div class="step-number"><span>4</span></div>
                                    <div class="step-label">Complete</div>
                                </div>
                            </div>
                            
                            <?php if($error): ?>
                            <div class="alert-custom alert-danger-custom">
                                <div class="d-flex align-items-center gap-3">
                                    <i class="fas fa-exclamation-circle fa-lg"></i>
                                    <div><?php echo htmlspecialchars($error); ?></div>
                                </div>
                            </div>
                            <?php endif; ?>
                            
                            <?php if($success): ?>
                            <div class="alert-custom alert-success-custom">
                                <div class="d-flex align-items-center gap-3">
                                    <i class="fas fa-check-circle fa-lg"></i>
                                    <div><?php echo htmlspecialchars($success); ?></div>
                                </div>
                            </div>
                            <?php endif; ?>
                            
                            <form method="POST" action="" id="registerForm">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label required" for="username">
                                                <i class="fas fa-user"></i> Username
                                            </label>
                                            <div class="input-group-custom">
                                                <span class="input-group-text-custom">
                                                    <i class="fas fa-at"></i>
                                                </span>
                                                <input type="text" 
                                                       name="username" 
                                                       id="username"
                                                       class="form-control-custom" 
                                                       placeholder="Choose a username" 
                                                       required
                                                       minlength="3"
                                                       value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                                            </div>
                                            <small class="text-muted">Min. 3 characters, letters & numbers only</small>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label required" for="nama_lengkap">
                                                <i class="fas fa-id-card"></i> Full Name
                                            </label>
                                            <div class="input-group-custom">
                                                <span class="input-group-text-custom">
                                                    <i class="fas fa-user"></i>
                                                </span>
                                                <input type="text" 
                                                       name="nama_lengkap" 
                                                       id="nama_lengkap"
                                                       class="form-control-custom" 
                                                       placeholder="Your full name" 
                                                       required
                                                       value="<?php echo isset($_POST['nama_lengkap']) ? htmlspecialchars($_POST['nama_lengkap']) : ''; ?>">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label required" for="email">
                                                <i class="fas fa-envelope"></i> Email Address
                                            </label>
                                            <div class="input-group-custom">
                                                <span class="input-group-text-custom">
                                                    <i class="fas fa-envelope"></i>
                                                </span>
                                                <input type="email" 
                                                       name="email" 
                                                       id="email"
                                                       class="form-control-custom" 
                                                       placeholder="your@email.com" 
                                                       required
                                                       value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                                            </div>
                                            <small class="text-muted">We'll send verification to this email</small>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label" for="telepon">
                                                <i class="fas fa-phone"></i> Phone Number
                                            </label>
                                            <div class="input-group-custom">
                                                <span class="input-group-text-custom">
                                                    <i class="fas fa-phone"></i>
                                                </span>
                                                <input type="text" 
                                                       name="telepon" 
                                                       id="telepon"
                                                       class="form-control-custom" 
                                                       placeholder="081234567890"
                                                       value="<?php echo isset($_POST['telepon']) ? htmlspecialchars($_POST['telepon']) : ''; ?>">
                                            </div>
                                            <small class="text-muted">Optional, for order notifications</small>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label" for="alamat">
                                        <i class="fas fa-map-marker-alt"></i> Address
                                    </label>
                                    <div class="input-group-custom">
                                        <span class="input-group-text-custom">
                                            <i class="fas fa-location-dot"></i>
                                        </span>
                                        <textarea name="alamat" 
                                                  id="alamat"
                                                  class="form-control-custom" 
                                                  rows="3" 
                                                  placeholder="Your complete address (optional, can be updated later)"><?php echo isset($_POST['alamat']) ? htmlspecialchars($_POST['alamat']) : ''; ?></textarea>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label required" for="password">
                                                <i class="fas fa-lock"></i> Password
                                            </label>
                                            <div class="input-group-custom">
                                                <span class="input-group-text-custom">
                                                    <i class="fas fa-key"></i>
                                                </span>
                                                <input type="password" 
                                                       name="password" 
                                                       id="password"
                                                       class="form-control-custom" 
                                                       placeholder="Create a password" 
                                                       required
                                                       minlength="6">
                                                <button type="button" class="password-toggle" id="togglePassword1">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </div>
                                            <div class="password-strength">
                                                <div class="strength-bar">
                                                    <div class="strength-fill" id="passwordStrengthBar"></div>
                                                </div>
                                                <div class="strength-text" id="passwordStrengthText">
                                                    Min. 6 characters
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label required" for="confirm_password">
                                                <i class="fas fa-check-circle"></i> Confirm Password
                                            </label>
                                            <div class="input-group-custom">
                                                <span class="input-group-text-custom">
                                                    <i class="fas fa-lock"></i>
                                                </span>
                                                <input type="password" 
                                                       name="confirm_password" 
                                                       id="confirm_password"
                                                       class="form-control-custom" 
                                                       placeholder="Confirm your password" 
                                                       required>
                                                <button type="button" class="password-toggle" id="togglePassword2">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </div>
                                            <div class="password-strength">
                                                <div class="strength-text" id="passwordMatchText"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="terms-container">
                                    <div class="terms-checkbox">
                                        <input type="checkbox" id="terms" name="terms" required>
                                        <label for="terms">
                                            I agree to the 
                                            <a href="#" onclick="showTerms(event)">Terms & Conditions</a> 
                                            and 
                                            <a href="#" onclick="showPrivacy(event)">Privacy Policy</a>
                                        </label>
                                    </div>
                                </div>
                                
                                <button type="submit" class="register-btn" id="submitBtn">
                                    <i class="fas fa-user-plus"></i> Create Account
                                    <i class="fas fa-arrow-right"></i>
                                </button>
                                
                                <div class="login-link">
                                    <p class="mb-0">Already have an account? 
                                        <a href="login.php">
                                            <i class="fas fa-sign-in-alt me-1"></i>Sign In
                                        </a>
                                    </p>
                                </div>
                                
                                <div class="back-home">
                                    <a href="index.php">
                                        <i class="fas fa-arrow-left me-1"></i>Back to Home
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <script>
    AOS.init({
        duration: 800,
        once: true,
        offset: 50,
        easing: 'ease-in-out'
    });
    
    const togglePassword1 = document.getElementById('togglePassword1');
    const password1 = document.getElementById('password');
    const togglePassword2 = document.getElementById('togglePassword2');
    const password2 = document.getElementById('confirm_password');
    
    if (togglePassword1) {
        togglePassword1.addEventListener('click', function() {
            const type = password1.getAttribute('type') === 'password' ? 'text' : 'password';
            password1.setAttribute('type', type);
            this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
        });
    }
    
    if (togglePassword2) {
        togglePassword2.addEventListener('click', function() {
            const type = password2.getAttribute('type') === 'password' ? 'text' : 'password';
            password2.setAttribute('type', type);
            this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
        });
    }
    
    if (password1) {
        password1.addEventListener('input', function() {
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
            
            if (strengthBar) {
                strengthBar.style.width = score + '%';
                strengthBar.className = 'strength-fill ' + strengthClass;
            }
            if (strengthText) {
                strengthText.textContent = text;
                strengthText.className = 'strength-text ' + strengthClass;
            }
            
            checkPasswordMatch();
        });
    }
    
    function checkPasswordMatch() {
        if (!password1 || !password2) return;
        
        const password = password1.value;
        const confirmPassword = password2.value;
        const matchText = document.getElementById('passwordMatchText');
        
        if (matchText) {
            if (confirmPassword === '') {
                matchText.textContent = '';
                matchText.className = 'strength-text';
            } else if (password === confirmPassword) {
                matchText.textContent = '✓ Passwords match';
                matchText.className = 'strength-text text-success';
            } else {
                matchText.textContent = '✗ Passwords do not match';
                matchText.className = 'strength-text text-danger';
            }
        }
    }
    
    if (password2) {
        password2.addEventListener('input', checkPasswordMatch);
    }
    
    const phoneInput = document.getElementById('telepon');
    if (phoneInput) {
        phoneInput.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 0) {
                if (value.length <= 4) {
                    value = value;
                } else if (value.length <= 8) {
                    value = value.replace(/(\d{4})(\d+)/, '$1-$2');
                } else if (value.length <= 12) {
                    value = value.replace(/(\d{4})(\d{4})(\d+)/, '$1-$2-$3');
                } else {
                    value = value.replace(/(\d{4})(\d{4})(\d{4})(\d+)/, '$1-$2-$3-$4');
                }
            }
            e.target.value = value;
        });
    }
    
    const usernameInput = document.getElementById('username');
    if (usernameInput) {
        usernameInput.addEventListener('input', function() {
            this.value = this.value.replace(/[^a-zA-Z0-9_]/g, '');
        });
    }
    
    const registerForm = document.getElementById('registerForm');
    const submitBtn = document.getElementById('submitBtn');
    
    if (registerForm) {
        registerForm.addEventListener('submit', function(e) {
            if (!password1 || !password2) return;
            
            const password = password1.value;
            const confirmPassword = password2.value;
            const termsChecked = document.getElementById('terms')?.checked;
            
            if (password !== confirmPassword) {
                e.preventDefault();
                showToast('Passwords do not match!', 'warning');
                password2.focus();
                return false;
            }
            
            if (password.length < 6) {
                e.preventDefault();
                showToast('Password must be at least 6 characters!', 'warning');
                password1.focus();
                return false;
            }
            
            if (!termsChecked) {
                e.preventDefault();
                showToast('You must agree to the Terms & Conditions', 'warning');
                return false;
            }
            
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Creating account...';
            }
            return true;
        });
    }
    
    function showToast(message, type = 'info') {
        const toast = document.createElement('div');
        toast.className = 'position-fixed bottom-0 end-0 p-3';
        toast.style.zIndex = '9999';
        toast.style.animation = 'fadeInUp 0.3s ease-out';
        
        const bgColor = type === 'success' ? 'linear-gradient(135deg, #00ff9d, #00cc7d)' :
                        type === 'warning' ? 'linear-gradient(135deg, #ffcc00, #ffaa00)' :
                        'linear-gradient(135deg, #00c6ff, #0099cc)';
        
        const textColor = type === 'warning' ? '#000' : '#fff';
        
        toast.innerHTML = `
            <div class="d-flex align-items-center gap-3 p-3 rounded-3 shadow-lg" style="background: ${bgColor}; color: ${textColor}; min-width: 280px;">
                <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'warning' ? 'exclamation-triangle' : 'info-circle'} fa-lg"></i>
                <span>${message}</span>
                <button class="btn-close btn-close-${textColor === '#fff' ? 'white' : ''}" onclick="this.parentElement.parentElement.remove()"></button>
            </div>
        `;
        
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 4000);
    }
    
    function showTerms(e) {
        e.preventDefault();
        showToast('Terms & Conditions will be available soon', 'info');
    }
    
    function showPrivacy(e) {
        e.preventDefault();
        showToast('Privacy Policy will be available soon', 'info');
    }
    
    setTimeout(() => {
        document.querySelectorAll('.alert-custom').forEach(alert => {
            alert.style.opacity = '0';
            alert.style.transition = 'opacity 0.5s ease';
            setTimeout(() => alert.remove(), 500);
        });
    }, 5000);
    
    if (usernameInput) {
        usernameInput.focus();
    }
    </script>
</body>
</html>