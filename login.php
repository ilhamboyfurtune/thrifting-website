<?php
// Hapus session_start() karena sudah ada di koneksi.php
// Tapi pastikan koneksi.php sudah memulai session

// Include koneksi - pastikan path benar
require_once 'koneksi.php';

// Jika session belum dimulai, mulai sekarang
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Cek jika sudah login
if(isset($_SESSION['user_id'])) {
    if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {
        header("Location: admin/dashboard.php");
    } else {
        header("Location: index.php");
    }
    exit();
}

$error = '';
$success = '';

// Proses login
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = isset($_POST['username']) ? clean_input($_POST['username']) : '';
    $password = isset($_POST['password']) ? clean_input($_POST['password']) : '';
    
    if(empty($username) || empty($password)) {
        $error = "Username dan password harus diisi!";
    } else {
        // Gunakan prepared statement untuk keamanan
        $query = "SELECT * FROM users WHERE (username = ? OR email = ?)";
        $stmt = mysqli_prepare($koneksi, $query);
        
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "ss", $username, $username);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            
            if(mysqli_num_rows($result) == 1) {
                $user = mysqli_fetch_assoc($result);
                $password_valid = false;
                
                // Cek dengan password_hash (metode baru)
                if(password_verify($password, $user['password'])) {
                    $password_valid = true;
                } 
                // Cek dengan MD5 (untuk kompatibilitas password lama)
                elseif(md5($password) == $user['password']) {
                    $password_valid = true;
                    
                    // Upgrade ke password_hash
                    $new_hash = password_hash($password, PASSWORD_DEFAULT);
                    $update_stmt = mysqli_prepare($koneksi, "UPDATE users SET password = ? WHERE id = ?");
                    if ($update_stmt) {
                        mysqli_stmt_bind_param($update_stmt, "si", $new_hash, $user['id']);
                        mysqli_stmt_execute($update_stmt);
                        mysqli_stmt_close($update_stmt);
                    }
                }
                
                if($password_valid) {
                    session_regenerate_id(true);
                    
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
                    $_SESSION['role'] = $user['role'];
                    $_SESSION['email'] = $user['email'];
                    $_SESSION['last_activity'] = time();
                    
                    if($user['role'] == 'admin') {
                        header("Location: admin/dashboard.php");
                    } else {
                        $redirect_url = isset($_SESSION['redirect_url']) ? $_SESSION['redirect_url'] : 'index.php';
                        unset($_SESSION['redirect_url']);
                        header("Location: $redirect_url");
                    }
                    exit();
                } else {
                    $error = "Username/email atau password salah!";
                }
            } else {
                $error = "Username/email atau password salah!";
            }
            mysqli_stmt_close($stmt);
        } else {
            $error = "Error database: " . mysqli_error($koneksi);
        }
    }
}

// Jika ada error dari session (misalnya dari file lain)
if(isset($_SESSION['error'])) {
    $error = $_SESSION['error'];
    unset($_SESSION['error']);
}
if(isset($_SESSION['success'])) {
    $success = $_SESSION['success'];
    unset($_SESSION['success']);
}
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - BoyFurtune Archive</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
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
        
        .login-container {
            max-width: 480px;
            width: 100%;
            margin: 0 auto;
        }
        
        .login-card {
            background: var(--card-dark);
            border: 1px solid var(--border-dark);
            border-radius: 32px;
            overflow: hidden;
            box-shadow: var(--shadow-xl);
            transition: all 0.3s ease;
        }
        
        .login-card:hover {
            border-color: rgba(0, 255, 157, 0.2);
        }
        
        .login-header {
            background: linear-gradient(135deg, rgba(0, 255, 157, 0.1), rgba(0, 198, 255, 0.05));
            padding: 2.5rem 2rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .login-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 250px;
            height: 250px;
            background: radial-gradient(circle, rgba(0, 255, 157, 0.15) 0%, transparent 70%);
            border-radius: 50%;
        }
        
        .login-header::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -10%;
            width: 200px;
            height: 200px;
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
        
        .login-header h2 {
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
        
        .login-header p {
            position: relative;
            z-index: 2;
        }
        
        .login-body {
            padding: 2rem;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-label {
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--light-text);
        }
        
        .form-label i {
            color: var(--accent-green);
            font-size: 0.85rem;
        }
        
        .required::after {
            content: '*';
            color: #ff4757;
            margin-left: 4px;
        }
        
        .input-group-custom {
            background: var(--secondary-dark);
            border: 2px solid var(--border-dark);
            border-radius: 16px;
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
        
        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.75rem;
        }
        
        .remember-me {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .remember-me input {
            width: 18px;
            height: 18px;
            cursor: pointer;
            accent-color: var(--accent-green);
        }
        
        .remember-me label {
            color: var(--muted-text);
            cursor: pointer;
            font-size: 0.85rem;
        }
        
        .forgot-password {
            color: var(--accent-green);
            text-decoration: none;
            font-size: 0.85rem;
            transition: all 0.2s ease;
        }
        
        .forgot-password:hover {
            text-decoration: underline;
        }
        
        .login-btn {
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
        
        .login-btn:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-lg);
        }
        
        .login-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }
        
        .register-link {
            text-align: center;
            color: var(--muted-text);
            margin-bottom: 1rem;
        }
        
        .register-link a {
            color: var(--accent-green);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.2s ease;
        }
        
        .register-link a:hover {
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
        
        .error-message {
            background: rgba(255, 71, 87, 0.1);
            border-left: 4px solid #ff4757;
            border-radius: 16px;
            padding: 1rem 1.25rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            animation: fadeInUp 0.3s ease-out;
        }
        
        .success-message {
            background: rgba(0, 255, 157, 0.1);
            border-left: 4px solid var(--accent-green);
            border-radius: 16px;
            padding: 1rem 1.25rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            animation: fadeInUp 0.3s ease-out;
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
            background: rgba(0, 255, 157, 0.5);
            border-radius: 50%;
            pointer-events: none;
            z-index: -1;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0); opacity: 0.5; }
            50% { transform: translateY(-20px); opacity: 1; }
        }
        
        @media (max-width: 576px) {
            body { padding: 1rem; }
            .login-header { padding: 1.5rem; }
            .login-body { padding: 1.5rem; }
            .logo-circle { width: 70px; height: 70px; font-size: 2rem; }
            .login-header h2 { font-size: 1.5rem; }
            .form-options { flex-direction: column; align-items: flex-start; gap: 0.75rem; }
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
    <div class="particle" style="top: 10%; left: 5%; animation: float 4s ease-in-out infinite;"></div>
    <div class="particle" style="top: 20%; right: 8%; animation: float 5s ease-in-out infinite 1s;"></div>
    <div class="particle" style="bottom: 15%; left: 10%; animation: float 6s ease-in-out infinite 2s;"></div>
    <div class="particle" style="bottom: 25%; right: 15%; animation: float 3.5s ease-in-out infinite 1.5s;"></div>
    
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="login-container" data-aos="fade-up" data-aos-duration="800">
                    <div class="login-card">
                        <div class="login-header">
                            <div class="logo-circle">
                                <i class="fas fa-leaf"></i>
                            </div>
                            <h2>Welcome Back</h2>
                            <p class="text-muted mb-0">Sign in to continue to BoyFurtune Archive</p>
                        </div>
                        
                        <div class="login-body">
                            <?php if($error): ?>
                            <div class="error-message">
                                <i class="fas fa-exclamation-circle fa-lg"></i>
                                <div><?php echo htmlspecialchars($error); ?></div>
                            </div>
                            <?php endif; ?>
                            
                            <?php if($success): ?>
                            <div class="success-message">
                                <i class="fas fa-check-circle fa-lg"></i>
                                <div><?php echo htmlspecialchars($success); ?></div>
                            </div>
                            <?php endif; ?>
                            
                            <form method="POST" action="" id="loginForm">
                                <div class="form-group">
                                    <label class="form-label required" for="username">
                                        <i class="fas fa-user"></i> Username or Email
                                    </label>
                                    <div class="input-group-custom">
                                        <span class="input-group-text-custom">
                                            <i class="fas fa-envelope"></i>
                                        </span>
                                        <input type="text" 
                                               name="username" 
                                               id="username"
                                               class="form-control-custom" 
                                               placeholder="Enter your username or email" 
                                               required
                                               value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                                    </div>
                                </div>
                                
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
                                               placeholder="Enter your password" 
                                               required>
                                        <button type="button" class="password-toggle" id="togglePassword">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                </div>
                                
                                <div class="form-options">
                                    <div class="remember-me">
                                        <input type="checkbox" id="rememberMe" name="rememberMe">
                                        <label for="rememberMe">Remember me</label>
                                    </div>
                                    <a href="#" class="forgot-password" onclick="showForgotPassword(event)">
                                        <i class="fas fa-key me-1"></i>Forgot password?
                                    </a>
                                </div>
                                
                                <button type="submit" class="login-btn" id="submitBtn">
                                    <i class="fas fa-sign-in-alt"></i> Sign In
                                    <i class="fas fa-arrow-right"></i>
                                </button>
                                
                                <div class="register-link">
                                    <p class="mb-0">Don't have an account? 
                                        <a href="register.php">
                                            <i class="fas fa-user-plus me-1"></i>Create Account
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
    
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    
    if (togglePassword) {
        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
        });
    }
    
    function showForgotPassword(e) {
        e.preventDefault();
        showToast('Password reset feature is under development', 'info');
    }
    
    const loginForm = document.getElementById('loginForm');
    const submitBtn = document.getElementById('submitBtn');
    
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            const username = document.getElementById('username').value.trim();
            const password = document.getElementById('password').value.trim();
            
            if (!username) {
                e.preventDefault();
                showToast('Username or email is required', 'warning');
                document.getElementById('username').focus();
                return false;
            }
            
            if (!password) {
                e.preventDefault();
                showToast('Password is required', 'warning');
                document.getElementById('password').focus();
                return false;
            }
            
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Signing in...';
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
    
    const rememberMe = document.getElementById('rememberMe');
    
    document.addEventListener('DOMContentLoaded', function() {
        const savedUsername = localStorage.getItem('rememberedUsername');
        const savedPassword = localStorage.getItem('rememberedPassword');
        
        if (savedUsername && savedPassword) {
            document.getElementById('username').value = savedUsername;
            document.getElementById('password').value = savedPassword;
            if (rememberMe) rememberMe.checked = true;
        }
        
        document.getElementById('username').focus();
    });
    
    if (loginForm) {
        loginForm.addEventListener('submit', function() {
            if (rememberMe && rememberMe.checked) {
                const username = document.getElementById('username').value;
                const password = document.getElementById('password').value;
                
                localStorage.setItem('rememberedUsername', username);
                localStorage.setItem('rememberedPassword', password);
            } else if (rememberMe) {
                localStorage.removeItem('rememberedUsername');
                localStorage.removeItem('rememberedPassword');
            }
        });
    }
    
    document.addEventListener('keypress', function(e) {
        if (e.key === 'Enter' && submitBtn && !submitBtn.disabled) {
            const activeElement = document.activeElement;
            if (activeElement && activeElement.tagName === 'INPUT' && activeElement.type !== 'checkbox') {
                if (loginForm) loginForm.requestSubmit();
            }
        }
    });
    </script>
</body>
</html>