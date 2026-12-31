
<nav class="navbar navbar-expand-lg fixed-top" id="mainNavbar">
    <div class="container">
        <!-- Brand Logo -->
        <a class="navbar-brand" href="{{ route('home') }}">
            <div class="brand-wrapper">
                <div class="brand-icon">
                    <i class="fas fa-archive"></i>
                </div>
                <div class="brand-text">
                    <span class="brand-name">BoyFurtune</span>
                    <span class="brand-archive">Archive</span>
                </div>
            </div>
        </a>
        
        <!-- Mobile Toggle -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" 
                aria-controls="navbarMain" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <!-- Main Navigation -->
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                        <span class="nav-icon"><i class="fas fa-home"></i></span>
                        <span class="nav-text">Home</span>
                        <span class="nav-indicator"></span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('produk.*') ? 'active' : '' }}" href="{{ route('produk.index') }}">
                        <span class="nav-icon"><i class="fas fa-tshirt"></i></span>
                        <span class="nav-text">Products</span>
                        <span class="nav-indicator"></span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('galeri') ? 'active' : '' }}" href="{{ route('galeri') }}">
                        <span class="nav-icon"><i class="fas fa-images"></i></span>
                        <span class="nav-text">Galeri</span>
                        <span class="nav-indicator"></span>
                    </a>
                </li>
                <!-- Categories Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="kategoriDropdown" role="button" data-bs-toggle="dropdown">
                        <span class="nav-icon"><i class="fas fa-tags"></i></span>
                        <span class="nav-text">Categories</span>
                        <span class="nav-indicator"></span>
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="kategoriDropdown">
                        <li><h6 class="dropdown-header">Browse Collections</h6></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="{{ route('produk.index', ['kategori' => 'Kaos']) }}">
                            <img src="{{ asset('img/icons/kaos.png') }}" alt="T-Shirts" class="dropdown-icon-img" onerror="this.onerror=null; this.src='https://placehold.co/22x22?text=T'">
                            <span>T-Shirts</span>
                        </a></li>
                        <li><a class="dropdown-item" href="{{ route('produk.index', ['kategori' => 'Kemeja']) }}">
                            <img src="{{ asset('img/icons/kemeja.png') }}" alt="Shirts" class="dropdown-icon-img" onerror="this.onerror=null; this.src='https://placehold.co/22x22?text=S'">
                            <span>Shirts</span>
                        </a></li>
                        <li><a class="dropdown-item" href="{{ route('produk.index', ['kategori' => 'Jaket']) }}">
                            <img src="{{ asset('img/icons/jaket.png') }}" alt="Jackets" class="dropdown-icon-img" onerror="this.onerror=null; this.src='https://placehold.co/22x22?text=J'">
                            <span>Jackets</span>
                        </a></li>
                        <li><a class="dropdown-item" href="{{ route('produk.index', ['kategori' => 'Celana']) }}">
                            <img src="{{ asset('img/icons/celana.png') }}" alt="Pants" class="dropdown-icon-img" onerror="this.onerror=null; this.src='https://placehold.co/22x22?text=P'">
                            <span>Pants</span>
                        </a></li>
                        <li><a class="dropdown-item" href="{{ route('produk.index', ['kategori' => 'Dress']) }}">
                            <img src="{{ asset('img/icons/dress.png') }}" alt="Dresses" class="dropdown-icon-img" onerror="this.onerror=null; this.src='https://placehold.co/22x22?text=D'">
                            <span>Dresses</span>
                        </a></li>
                        <li><a class="dropdown-item" href="{{ route('produk.index', ['kategori' => 'Hoodie']) }}">
                            <img src="{{ asset('img/icons/hoodie.png') }}" alt="Hoodies" class="dropdown-icon-img" onerror="this.onerror=null; this.src='https://placehold.co/22x22?text=H'">
                            <span>Hoodies</span>
                        </a></li>
                        <li><a class="dropdown-item" href="{{ route('produk.index', ['kategori' => 'Sweater']) }}">
                            <img src="{{ asset('img/icons/sweater.png') }}" alt="Sweaters" class="dropdown-icon-img" onerror="this.onerror=null; this.src='https://placehold.co/22x22?text=SW'">
                            <span>Sweaters</span>
                        </a></li>
                        <li><a class="dropdown-item" href="{{ route('produk.index', ['kategori' => 'Aksesoris']) }}">
                            <img src="{{ asset('img/icons/aksesoris.png') }}" alt="Accessories" class="dropdown-icon-img" onerror="this.onerror=null; this.src='https://placehold.co/22x22?text=A'">
                            <span>Accessories</span>
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item all-categories" href="{{ route('produk.index') }}">
                            <i class="fas fa-layer-group"></i>
                            <span>All Categories</span>
                        </a></li>
                    </ul>
                </li>
                
                <!-- Cart -->
                <li class="nav-item">
                    <a class="nav-link " href="{{ route('cart') }}">
                        <span class="nav-icon cart-icon">
                            <i class="fas fa-shopping-cart"></i>
                            @if ($jumlah = array_sum(session('cart', [])))<span class="cart-count">{{ $jumlah }}</span>@endif
                        </span>
                        <span class="nav-text">Cart</span>
                        <span class="nav-indicator"></span>
                    </a>
                </li>
                
                <!-- Admin Panel -->
                @if(auth()->user()?->role === 'admin')
                <li class="nav-item">
                    <a class="nav-link admin-link" href="{{ route('dashboard') }}">
                        <span class="nav-icon"><i class="fas fa-cog"></i></span>
                        <span class="nav-text">Admin Panel</span>
                        <span class="nav-indicator"></span>
                    </a>
                </li>
                @endif
            </ul>
            
            <!-- Search Form -->
            <form class="search-form" action="{{ route('produk.index') }}" method="GET">
                <div class="search-wrapper">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" class="search-input" name="search" placeholder="Search products..." autocomplete="off">
                    <button type="submit" class="search-btn">
                        <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </form>
            
            <!-- Right Side Elements -->
            <div class="navbar-right">
                <!-- Theme Toggle Button -->
                <button class="theme-toggle-btn" id="themeToggleBtn" aria-label="Toggle theme">
                    <div class="theme-toggle-inner">
                        <i class="fas fa-sun theme-icon-light"></i>
                        <i class="fas fa-moon theme-icon-dark"></i>
                    </div>
                    <span class="theme-status">Dark</span>
                </button>
                
                <!-- User Menu -->
                <div class="user-menu">
                    @auth
                    <div class="dropdown">
                        <button class="user-dropdown-btn" type="button" data-bs-toggle="dropdown">
                            <div class="user-avatar">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                            <div class="user-info">
                                <div class="user-name">{{ auth()->user()->name }}</div>
                                <div class="user-role">{{ ucfirst(auth()->user()->role) }}</div>
                            </div>
                            <i class="fas fa-chevron-down dropdown-arrow"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><h6 class="dropdown-header">My Account</h6></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}">
                                <i class="fas fa-user"></i> Profile
                            </a></li>
                            <li><a class="dropdown-item" href="{{ route('orders') }}">
                                <i class="fas fa-history"></i> My Orders
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            @if(auth()->user()?->role === 'admin')
                            <li><a class="dropdown-item admin-item" href="{{ route('dashboard') }}">
                                <i class="fas fa-cog"></i> Admin Panel
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            @endif
                            <li><a class="dropdown-item logout-item" href="#" onclick="event.preventDefault();document.getElementById('keluar').submit()">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </a></li>
                        </ul>
                    </div>
                    @else
                    <div class="auth-buttons">
                        <a href="{{ route('login') }}" class="btn-login">Sign In</a>
                        <a href="{{ route('register') }}" class="btn-register">Sign Up</a>
                    </div>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</nav>

@verbatim
<style>
/* ==========================================================================
   NAVBAR ULTRA PREMIUM - DARK/LIGHT MODE SUPPORT
   ========================================================================== */

/* CSS Variables for Theme - Global Scope */
:root {
    --navbar-bg: rgba(10, 10, 15, 0.95);
    --navbar-border: rgba(0, 255, 157, 0.15);
    --navbar-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    --nav-link-color: #8a8a9e;
    --nav-link-hover-bg: rgba(0, 255, 157, 0.08);
    --nav-link-active-bg: rgba(0, 255, 157, 0.12);
    --accent-green: #00ff9d;
    --accent-blue: #00c6ff;
    --gradient-primary: linear-gradient(135deg, #00ff9d 0%, #00c6ff 100%);
    --text-light: #f0f0f5;
    --text-muted: #8a8a9e;
    --card-dark: #181820;
    --border-dark: #2a2a35;
    --dropdown-bg: #181820;
    --dropdown-border: #2a2a35;
    --input-bg: rgba(255, 255, 255, 0.05);
    --input-border: #2a2a35;
}

/* Light Mode Override */
.light-mode {
    --navbar-bg: rgba(255, 255, 255, 0.95);
    --navbar-border: rgba(0, 204, 125, 0.15);
    --navbar-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    --nav-link-color: #6c6c7a;
    --nav-link-hover-bg: rgba(0, 204, 125, 0.08);
    --nav-link-active-bg: rgba(0, 204, 125, 0.12);
    --accent-green: #00cc7d;
    --accent-blue: #0099cc;
    --gradient-primary: linear-gradient(135deg, #00cc7d 0%, #0099cc 100%);
    --text-light: #1a1a2e;
    --text-muted: #6c6c7a;
    --card-dark: #ffffff;
    --border-dark: rgba(0, 0, 0, 0.08);
    --dropdown-bg: #ffffff;
    --dropdown-border: rgba(0, 0, 0, 0.08);
    --input-bg: rgba(0, 0, 0, 0.03);
    --input-border: rgba(0, 0, 0, 0.08);
}

/* Navbar Container */
.navbar {
    background: var(--navbar-bg) !important;
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    padding: 1rem 0;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    border-bottom: 1px solid var(--navbar-border);
}

.navbar.scrolled {
    padding: 0.5rem 0;
    box-shadow: var(--navbar-shadow);
}

/* Brand Logo */
.navbar-brand {
    padding: 0;
    margin-right: 2rem;
}

.brand-wrapper {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.brand-icon {
    width: 44px;
    height: 44px;
    background: var(--gradient-primary);
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.3rem;
    color: #000;
    transition: all 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
}

.navbar-brand:hover .brand-icon {
    transform: rotate(10deg) scale(1.1);
}

.brand-text {
    display: flex;
    flex-direction: column;
    line-height: 1.2;
}

.brand-name {
    font-size: 1.35rem;
    font-weight: 800;
    background: var(--gradient-primary);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    letter-spacing: -0.5px;
}

.brand-archive {
    font-size: 0.7rem;
    color: var(--text-muted);
    letter-spacing: 1px;
}

/* Navigation Links */
.navbar-nav {
    gap: 0.25rem;
}

.nav-link {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.6rem 1.2rem !important;
    border-radius: 12px;
    color: var(--nav-link-color) !important;
    font-weight: 500;
    font-size: 0.9rem;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
}

.nav-link::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.05), transparent);
    transition: left 0.5s ease;
}

.nav-link:hover::before {
    left: 100%;
}

.nav-icon {
    font-size: 1rem;
    transition: transform 0.3s ease;
}

.nav-link:hover {
    color: var(--accent-green) !important;
    background: var(--nav-link-hover-bg);
    transform: translateY(-2px);
}

.nav-link:hover .nav-icon {
    transform: scale(1.15);
}

.nav-link.active {
    color: var(--accent-green) !important;
    background: var(--nav-link-active-bg);
}

.nav-indicator {
    position: absolute;
    bottom: -8px;
    left: 50%;
    transform: translateX(-50%) scaleX(0);
    width: 24px;
    height: 3px;
    background: var(--gradient-primary);
    border-radius: 3px;
    transition: transform 0.3s ease;
}

.nav-link.active .nav-indicator {
    transform: translateX(-50%) scaleX(1);
}

/* Admin Link */
.admin-link {
    background: rgba(255, 183, 77, 0.1) !important;
    color: #ffb74d !important;
}

.admin-link:hover {
    background: rgba(255, 183, 77, 0.2) !important;
    color: #ffb74d !important;
}

/* Cart Icon */
.cart-icon {
    position: relative;
    display: inline-flex;
}

.cart-count {
    position: absolute;
    top: -8px;
    right: -12px;
    background: linear-gradient(135deg, #ff4757, #cc2c4c);
    color: white;
    font-size: 0.65rem;
    font-weight: 700;
    min-width: 18px;
    height: 18px;
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0 5px;
    animation: cartPulse 2s infinite;
}

@keyframes cartPulse {
    0% { box-shadow: 0 0 0 0 rgba(255, 71, 87, 0.7); }
    70% { box-shadow: 0 0 0 6px rgba(255, 71, 87, 0); }
    100% { box-shadow: 0 0 0 0 rgba(255, 71, 87, 0); }
}

/* Dropdown Menu */
.dropdown-menu {
    background: var(--dropdown-bg);
    border: 1px solid var(--dropdown-border);
    border-radius: 20px;
    padding: 0.5rem;
    margin-top: 0.75rem !important;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
    backdrop-filter: blur(10px);
    min-width: 250px;
    animation: dropdownFadeIn 0.3s ease-out;
}

@keyframes dropdownFadeIn {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.dropdown-header {
    color: var(--accent-green);
    font-size: 0.7rem;
    font-weight: 700;
    letter-spacing: 1px;
    padding: 0.75rem 1rem 0.5rem;
    text-transform: uppercase;
}

.dropdown-divider {
    border-color: var(--border-dark);
    margin: 0.25rem 0;
}

.dropdown-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.7rem 1rem;
    border-radius: 14px;
    color: var(--text-muted);
    font-size: 0.85rem;
    transition: all 0.3s ease;
}

.dropdown-icon-img {
    width: 22px;
    height: 22px;
    object-fit: contain;
}

.dropdown-item:hover {
    background: rgba(0, 255, 157, 0.1);
    color: var(--accent-green);
    transform: translateX(5px);
}

.light-mode .dropdown-item:hover {
    background: rgba(0, 204, 125, 0.1);
}

.all-categories {
    color: var(--accent-green);
    font-weight: 600;
}

/* Search Form */
.search-form {
    margin: 0 1rem;
}

.search-wrapper {
    position: relative;
    display: flex;
    align-items: center;
}

.search-icon {
    position: absolute;
    left: 1rem;
    color: var(--text-muted);
    font-size: 0.9rem;
    pointer-events: none;
    transition: all 0.3s ease;
}

.search-input {
    background: var(--input-bg);
    border: 1px solid var(--input-border);
    border-radius: 40px;
    padding: 0.6rem 2.5rem 0.6rem 2.5rem;
    color: var(--text-light);
    font-size: 0.85rem;
    width: 260px;
    transition: all 0.3s ease;
}

.search-input:focus {
    outline: none;
    border-color: var(--accent-green);
    width: 300px;
    box-shadow: 0 0 0 3px rgba(0, 255, 157, 0.1);
}

.search-input:focus + .search-icon {
    color: var(--accent-green);
}

.search-btn {
    position: absolute;
    right: 0.5rem;
    background: var(--gradient-primary);
    border: none;
    border-radius: 40px;
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #000;
    cursor: pointer;
    transition: all 0.3s ease;
}

.search-btn:hover {
    transform: scale(1.05);
}

/* Navbar Right Section */
.navbar-right {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

/* Theme Toggle Button Premium */
.theme-toggle-btn {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid var(--border-dark);
    border-radius: 40px;
    padding: 0.4rem 1rem;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
    color: var(--text-muted);
}

.theme-toggle-btn:hover {
    background: rgba(0, 255, 157, 0.1);
    border-color: var(--accent-green);
    transform: translateY(-2px);
}

.theme-toggle-inner {
    position: relative;
    width: 20px;
    height: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.theme-icon-light,
.theme-icon-dark {
    position: absolute;
    transition: all 0.3s ease;
}

.theme-icon-light {
    opacity: 0;
    transform: scale(0);
}

.theme-icon-dark {
    opacity: 1;
    transform: scale(1);
}

.light-mode .theme-icon-light {
    opacity: 1;
    transform: scale(1);
}

.light-mode .theme-icon-dark {
    opacity: 0;
    transform: scale(0);
}

.theme-status {
    font-size: 0.7rem;
    font-weight: 600;
}

/* User Menu */
.user-menu {
    margin-left: 0.25rem;
}

.user-dropdown-btn {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    background: transparent;
    border: none;
    padding: 0.35rem 0.75rem;
    border-radius: 40px;
    transition: all 0.3s ease;
    cursor: pointer;
}

.user-dropdown-btn:hover {
    background: rgba(255, 255, 255, 0.05);
}

.user-avatar {
    width: 38px;
    height: 38px;
    background: var(--gradient-primary);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 1rem;
    color: #000;
    transition: all 0.3s ease;
}

.user-dropdown-btn:hover .user-avatar {
    transform: scale(1.05);
}

.user-info {
    text-align: left;
    line-height: 1.3;
}

.user-name {
    font-size: 0.85rem;
    font-weight: 600;
    color: var(--text-light);
}

.user-role {
    font-size: 0.7rem;
    color: var(--accent-green);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.dropdown-arrow {
    font-size: 0.7rem;
    color: var(--text-muted);
    transition: transform 0.3s ease;
}

.user-dropdown-btn[aria-expanded="true"] .dropdown-arrow {
    transform: rotate(180deg);
}

/* Auth Buttons */
.auth-buttons {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.btn-login {
    padding: 0.5rem 1.2rem;
    background: transparent;
    border: 1px solid var(--accent-green);
    border-radius: 40px;
    color: var(--accent-green);
    font-size: 0.85rem;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
}

.btn-login:hover {
    background: rgba(0, 255, 157, 0.1);
    transform: translateY(-2px);
}

.btn-register {
    padding: 0.5rem 1.2rem;
    background: var(--gradient-primary);
    border: none;
    border-radius: 40px;
    color: #000;
    font-size: 0.85rem;
    font-weight: 700;
    text-decoration: none;
    transition: all 0.3s ease;
}

.btn-register:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0, 255, 157, 0.3);
}

/* Dropdown Items Icons */
.dropdown-item i {
    width: 20px;
    font-size: 0.9rem;
}

.admin-item {
    color: #ffb74d !important;
}

.logout-item {
    color: #ff6b8b !important;
}

/* Mobile Toggle */
.navbar-toggler {
    border: 1px solid var(--border-dark);
    padding: 0.5rem;
    border-radius: 12px;
    transition: all 0.3s ease;
}

.navbar-toggler:hover {
    background: rgba(0, 255, 157, 0.1);
    border-color: var(--accent-green);
}

/* Responsive */
@media (max-width: 1200px) {
    .search-input {
        width: 200px;
    }
    .search-input:focus {
        width: 240px;
    }
}

@media (max-width: 992px) {
    .navbar-collapse {
        background: var(--dropdown-bg);
        border-radius: 24px;
        padding: 1.5rem;
        margin-top: 1rem;
        border: 1px solid var(--border-dark);
        max-height: 80vh;
        overflow-y: auto;
    }
    
    .navbar-nav {
        gap: 0.5rem;
        margin-bottom: 1rem;
    }
    
    .nav-link {
        padding: 0.8rem 1rem !important;
    }
    
    .nav-indicator {
        display: none;
    }
    
    .search-form {
        margin: 1rem 0;
        width: 100%;
    }
    
    .search-input {
        width: 100%;
    }
    
    .search-input:focus {
        width: 100%;
    }
    
    .navbar-right {
        flex-direction: column;
        width: 100%;
        margin-top: 1rem;
        padding-top: 1rem;
        border-top: 1px solid var(--border-dark);
    }
    
    .theme-toggle-btn {
        width: 100%;
        justify-content: center;
        margin-bottom: 0.5rem;
    }
    
    .user-menu {
        width: 100%;
        margin-left: 0;
    }
    
    .user-dropdown-btn {
        width: 100%;
        justify-content: space-between;
    }
    
    .auth-buttons {
        width: 100%;
        justify-content: center;
    }
    
    .dropdown-menu {
        background: var(--dropdown-bg);
        backdrop-filter: blur(20px);
    }
}

@media (max-width: 576px) {
    .brand-name {
        font-size: 1.1rem;
    }
    
    .brand-icon {
        width: 36px;
        height: 36px;
        font-size: 1rem;
    }
    
    .user-info {
        display: none;
    }
    
    .user-dropdown-btn {
        padding: 0.4rem;
        justify-content: center;
    }
    
    .theme-status {
        display: none;
    }
    
    .theme-toggle-btn {
        padding: 0.4rem 0.8rem;
    }
}
</style>
@endverbatim

@verbatim
<script>
document.addEventListener('DOMContentLoaded', function() {
    // ========== THEME TOGGLE FUNCTIONALITY ==========
    const themeBtn = document.getElementById('themeToggleBtn');
    const themeStatus = document.querySelector('.theme-status');
    
    // Load saved theme from localStorage
    const savedTheme = localStorage.getItem('theme');
    if (savedTheme === 'light') {
        document.documentElement.classList.add('light-mode');
        if (themeStatus) themeStatus.textContent = 'Light';
    } else if (savedTheme === 'dark') {
        document.documentElement.classList.remove('light-mode');
        if (themeStatus) themeStatus.textContent = 'Dark';
    } else {
        // Check system preference
        if (window.matchMedia && window.matchMedia('(prefers-color-scheme: light)').matches) {
            document.documentElement.classList.add('light-mode');
            if (themeStatus) themeStatus.textContent = 'Light';
        } else {
            localStorage.setItem('theme', 'dark');
        }
    }
    
    // Apply theme to all iframes and dynamically loaded content
    function applyThemeToAll() {
        const isLight = document.documentElement.classList.contains('light-mode');
        
        // Apply to all elements that might have hardcoded colors
        document.querySelectorAll('[style*="background"], [style*="color"]').forEach(el => {
            if (!el.style.background.includes('linear-gradient')) {
                // Let CSS variables handle
            }
        });
        
        // Dispatch custom event for other scripts to listen
        const event = new CustomEvent('themeChanged', { detail: { isLight } });
        document.dispatchEvent(event);
    }
    
    // Toggle theme on button click
    if (themeBtn) {
        themeBtn.addEventListener('click', function(e) {
            e.preventDefault();
            const isLight = document.documentElement.classList.contains('light-mode');
            
            if (isLight) {
                // Switch to DARK mode
                document.documentElement.classList.remove('light-mode');
                localStorage.setItem('theme', 'dark');
                if (themeStatus) themeStatus.textContent = 'Dark';
                showToast('🌙 Dark Mode Activated', 'success');
            } else {
                // Switch to LIGHT mode
                document.documentElement.classList.add('light-mode');
                localStorage.setItem('theme', 'light');
                if (themeStatus) themeStatus.textContent = 'Light';
                showToast('☀️ Light Mode Activated', 'success');
            }
            
            // Apply theme to all elements
            applyThemeToAll();
            
            // Add animation effect
            this.style.transform = 'scale(0.95)';
            setTimeout(() => {
                this.style.transform = '';
            }, 200);
        });
    }
    
    // Initial apply
    applyThemeToAll();
    
    // ========== NAVBAR SCROLL EFFECT ==========
    const navbar = document.getElementById('mainNavbar');
    window.addEventListener('scroll', function() {
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });
    
    // ========== CLOSE MOBILE MENU WHEN CLICKING OUTSIDE ==========
    const navbarToggler = document.querySelector('.navbar-toggler');
    const navbarCollapse = document.querySelector('.navbar-collapse');
    
    document.addEventListener('click', function(event) {
        if (navbarCollapse && navbarCollapse.classList.contains('show')) {
            if (!navbar.contains(event.target)) {
                navbarToggler.click();
            }
        }
    });
    
    // ========== SEARCH INPUT FOCUS EFFECT ==========
    const searchInput = document.querySelector('.search-input');
    const searchWrapper = document.querySelector('.search-wrapper');
    
    if (searchInput) {
        searchInput.addEventListener('focus', function() {
            if (searchWrapper) searchWrapper.style.transform = 'scale(1.02)';
        });
        
        searchInput.addEventListener('blur', function() {
            if (searchWrapper) searchWrapper.style.transform = 'scale(1)';
        });
    }
    
    // ========== ACTIVE LINK DETECTION ==========
    const currentPath = window.location.pathname;
    const navLinks = document.querySelectorAll('.nav-link');
    
    navLinks.forEach(link => {
        const href = link.getAttribute('href');
        if (href && href !== '#' && href !== 'javascript:void(0)') {
            if (href === 'index.php' && (currentPath === '/' || currentPath === '/index.php')) {
                link.classList.add('active');
            } else if (href !== 'index.php' && currentPath.includes(href)) {
                link.classList.add('active');
            }
        }
    });
    
    // ========== CART BADGE ANIMATION ==========
    const cartBadge = document.querySelector('.cart-count');
    if (cartBadge && parseInt(cartBadge.textContent) > 0) {
        setInterval(() => {
            cartBadge.style.animation = 'none';
            setTimeout(() => {
                cartBadge.style.animation = 'cartPulse 2s infinite';
            }, 10);
        }, 4000);
    }
    
    // ========== DROPDOWN ANIMATION ON HOVER (DESKTOP) ==========
    if (window.innerWidth > 992) {
        const dropdowns = document.querySelectorAll('.dropdown');
        dropdowns.forEach(dropdown => {
            dropdown.addEventListener('mouseenter', function() {
                const menu = this.querySelector('.dropdown-menu');
                if (menu) {
                    menu.style.animation = 'dropdownFadeIn 0.3s ease-out';
                }
            });
        });
    }
    
    // ========== TOAST NOTIFICATION FUNCTION ==========
    function showToast(message, type = 'info') {
        // Remove existing toast
        const existingToast = document.querySelector('.navbar-toast');
        if (existingToast) existingToast.remove();
        
        const toast = document.createElement('div');
        toast.className = 'navbar-toast';
        toast.innerHTML = `
            <div class="navbar-toast-content ${type}">
                <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-info-circle'}"></i>
                <span>${message}</span>
            </div>
        `;
        document.body.appendChild(toast);
        
        setTimeout(() => {
            toast.classList.add('show');
        }, 10);
        
        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    }
    
    // Add toast styles if not exists
    if (!document.querySelector('#navbar-toast-styles')) {
        const toastStyle = document.createElement('style');
        toastStyle.id = 'navbar-toast-styles';
        toastStyle.textContent = `
            .navbar-toast {
                position: fixed;
                bottom: 30px;
                right: 30px;
                z-index: 9999;
                transform: translateX(120%);
                transition: transform 0.3s ease;
            }
            .navbar-toast.show {
                transform: translateX(0);
            }
            .navbar-toast-content {
                display: flex;
                align-items: center;
                gap: 12px;
                padding: 12px 20px;
                background: var(--card-dark);
                border-radius: 12px;
                box-shadow: var(--shadow-lg);
                border-left: 4px solid;
                color: var(--text-light);
            }
            .navbar-toast-content.success {
                border-left-color: #00ff9d;
            }
            .navbar-toast-content.success i {
                color: #00ff9d;
            }
            .light-mode .navbar-toast-content {
                background: white;
            }
            @media (max-width: 576px) {
                .navbar-toast {
                    bottom: 20px;
                    right: 20px;
                    left: 20px;
                }
                .navbar-toast-content {
                    justify-content: center;
                }
            }
        `;
        document.head.appendChild(toastStyle);
    }
});
</script>
@endverbatim