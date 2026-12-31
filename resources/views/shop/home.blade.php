@extends('shop.layout')
@section('content')

    
    <!-- Welcome Message -->
    @auth
    <div class="container mt-4">
        <div class="welcome-alert alert-dismissible fade show" role="alert">
            <div class="alert-content">
                <div class="alert-icon">
                    <i class="fas fa-user-circle"></i>
                </div>
                <div class="alert-text flex-grow-1">
                    <h6>Welcome back, <span class="text-gradient">{{ auth()->user()->name }}</span>!</h6>
                    @if(auth()->user()?->role === 'admin')
                    <p>You're logged in as <span class="badge bg-primary ms-1">Admin</span> | 
                    <a href="{{ route('dashboard') }}" class="text-decoration-underline" style="color: var(--accent-green);">Go to Dashboard</a></p>
                    @else
                    <p>Ready to explore our premium collection?</p>
                    @endif
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    </div>
    @endauth
    
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <div class="hero-content" data-aos="fade-right" data-aos-duration="1000">
                        <div class="hero-badge">
                            <i class="fas fa-leaf"></i>
                            <span>Premium Sustainable Fashion</span>
                        </div>
                        
                        <h1 class="display-title">
                            Redefine Style<br>
                            <span class="text-gradient">Reimagine Fashion</span>
                        </h1>
                        
                        <p class="display-subtitle">
                            Discover curated premium thrifted fashion where sustainability meets sophistication. 
                            Every piece tells a story, every purchase makes a difference.
                        </p>
                        
                        <div class="d-flex flex-wrap gap-3">
                            @guest
                            <a href="{{ route('register') }}" class="btn btn-primary btn-lg">
                                <i class="fas fa-user-plus me-2"></i>Join Now
                            </a>
                            <a href="{{ route('login') }}" class="btn btn-outline-primary btn-lg">
                                <i class="fas fa-sign-in-alt me-2"></i>Sign In
                            </a>
                            @else
                            <a href="{{ route('produk.index') }}" class="btn btn-primary btn-lg">
                                <i class="fas fa-shopping-bag me-2"></i>Shop Collection
                            </a>
                            <a href="{{ route('profile.edit') }}" class="btn btn-outline-primary btn-lg">
                                <i class="fas fa-user me-2"></i>My Profile
                            </a>
                            @endguest
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6" data-aos="fade-left" data-aos-duration="1000">
                    <div class="row g-4">
                        <div class="col-6">
                            <div class="category-card">
                                <div class="category-icon">
                                    <i class="fas fa-recycle"></i>
                                </div>
                                <h5 class="fw-bold mb-2">Eco-Friendly</h5>
                                <p class="text-muted small mb-0">Sustainable fashion choices</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="category-card">
                                <div class="category-icon">
                                    <i class="fas fa-gem"></i>
                                </div>
                                <h5 class="fw-bold mb-2">Premium</h5>
                                <p class="text-muted small mb-0">Curated quality selection</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="category-card">
                                <div class="category-icon">
                                    <i class="fas fa-tag"></i>
                                </div>
                                <h5 class="fw-bold mb-2">Affordable</h5>
                                <p class="text-muted small mb-0">Luxury at thrift prices</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="category-card">
                                <div class="category-icon">
                                    <i class="fas fa-shipping-fast"></i>
                                </div>
                                <h5 class="fw-bold mb-2">Fast Delivery</h5>
                                <p class="text-muted small mb-0">Nationwide shipping</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Stats Section -->
    <section class="py-5">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-card" data-aos="zoom-in" data-aos-duration="600">
                    <div class="stat-icon">
                        <i class="fas fa-tshirt"></i>
                    </div>
                    <h3 class="stat-number">{{ number_format($totalProduk) }}+</h3>
                    <p class="text-muted mb-0">Premium Items</p>
                </div>
                
                <div class="stat-card" data-aos="zoom-in" data-aos-duration="600" data-aos-delay="100">
                    <div class="stat-icon">
                        <i class="fas fa-shopping-bag"></i>
                    </div>
                    <h3 class="stat-number">500+</h3>
                    <p class="text-muted mb-0">Orders Completed</p>
                </div>
                
                <div class="stat-card" data-aos="zoom-in" data-aos-duration="600" data-aos-delay="200">
                    <div class="stat-icon">
                        <i class="fas fa-shipping-fast"></i>
                    </div>
                    <h3 class="stat-number">24/7</h3>
                    <p class="text-muted mb-0">Fast Delivery</p>
                </div>
                
                <div class="stat-card" data-aos="zoom-in" data-aos-duration="600" data-aos-delay="300">
                    <div class="stat-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3 class="stat-number">98%</h3>
                    <p class="text-muted mb-0">Satisfaction</p>
                </div>
            </div>
        </div>
    </section>
    
    <!-- New Arrivals Section -->
    <section class="py-5">
        <div class="container">
            <div class="section-header" data-aos="fade-up" data-aos-duration="800">
                <h2 class="section-title">New Arrivals</h2>
                <p class="section-subtitle">Freshly curated premium pieces just for you</p>
            </div>
            
            <div class="row g-4">
                @php($delay = 0)
@forelse ($produkBaru as $p)
@include('asli.kartu')
@php($delay += 100)
@empty
                <div class="col-12 text-center py-5">
                    <p class="text-muted">No products available at the moment.</p>
                </div>
                @endforelse
            </div>
            
            <div class="text-center mt-5" data-aos="fade-up" data-aos-duration="600" data-aos-delay="400">
                <a href="{{ route('produk.index') }}" class="btn btn-outline-primary btn-lg">
                    View All Products <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </section>
    
    <!-- Categories Section - Menggunakan Gambar dengan Fallback -->
    <section class="py-5" style="background: var(--secondary-dark);">
        <div class="container">
            <div class="section-header" data-aos="fade-up" data-aos-duration="800">
                <h2 class="section-title">Shop by Category</h2>
                <p class="section-subtitle">Find your perfect style in our curated collections</p>
            </div>
            
            <div class="category-grid">
                <!-- Kaos / T-Shirts -->
                <a href="{{ route('produk.index', ['kategori' => 'Kaos']) }}" class="category-card" data-aos="zoom-in" data-aos-duration="500" data-aos-delay="0">
                    <div class="category-icon">
                        <img src="{{ asset('img/icons/kaos.png') }}" 
                             alt="Kaos" 
                             class="category-img"
                             onerror="this.onerror=null; this.parentElement.innerHTML = '<i class=\'fas fa-tshirt\'></i>';">
                    </div>
                    <h5 class="fw-bold mb-2">Kaos</h5>
                    <p class="text-muted small mb-0">T-Shirts Collection</p>
                </a>
                
                <!-- Kemeja / Shirts -->
                <a href="{{ route('produk.index', ['kategori' => 'Kemeja']) }}" class="category-card" data-aos="zoom-in" data-aos-duration="500" data-aos-delay="50">
                    <div class="category-icon">
                        <img src="{{ asset('img/icons/kemeja.png') }}" 
                             alt="Kemeja" 
                             class="category-img"
                             onerror="this.onerror=null; this.parentElement.innerHTML = '<i class=\'fas fa-shirt\'></i>';">
                    </div>
                    <h5 class="fw-bold mb-2">Kemeja</h5>
                    <p class="text-muted small mb-0">Shirts Collection</p>
                </a>
                
                <!-- Jaket / Jackets -->
                <a href="{{ route('produk.index', ['kategori' => 'Jaket']) }}" class="category-card" data-aos="zoom-in" data-aos-duration="500" data-aos-delay="100">
                    <div class="category-icon">
                        <img src="{{ asset('img/icons/jaket.png') }}" 
                             alt="Jaket" 
                             class="category-img"
                             onerror="this.onerror=null; this.parentElement.innerHTML = '<i class=\'fas fa-vest\'></i>';">
                    </div>
                    <h5 class="fw-bold mb-2">Jaket</h5>
                    <p class="text-muted small mb-0">Jackets Collection</p>
                </a>
                
                <!-- Celana / Pants -->
                <a href="{{ route('produk.index', ['kategori' => 'Celana']) }}" class="category-card" data-aos="zoom-in" data-aos-duration="500" data-aos-delay="150">
                    <div class="category-icon">
                        <img src="{{ asset('img/icons/celana.png') }}" 
                             alt="Celana" 
                             class="category-img"
                             onerror="this.onerror=null; this.parentElement.innerHTML = '<i class=\'fas fa-shopping-bag\'></i>';">
                    </div>
                    <h5 class="fw-bold mb-2">Celana</h5>
                    <p class="text-muted small mb-0">Pants Collection</p>
                </a>
                
                <!-- Dress / Dresses -->
                <a href="{{ route('produk.index', ['kategori' => 'Dress']) }}" class="category-card" data-aos="zoom-in" data-aos-duration="500" data-aos-delay="200">
                    <div class="category-icon">
                        <img src="{{ asset('img/icons/dress.png') }}" 
                             alt="Dress" 
                             class="category-img"
                             onerror="this.onerror=null; this.parentElement.innerHTML = '<i class=\'fas fa-female\'></i>';">
                    </div>
                    <h5 class="fw-bold mb-2">Dress</h5>
                    <p class="text-muted small mb-0">Dresses Collection</p>
                </a>
                
                <!-- Hoodie / Hoodies -->
                <a href="{{ route('produk.index', ['kategori' => 'Hoodie']) }}" class="category-card" data-aos="zoom-in" data-aos-duration="500" data-aos-delay="250">
                    <div class="category-icon">
                        <img src="{{ asset('img/icons/hoodie.png') }}" 
                             alt="Hoodie" 
                             class="category-img"
                             onerror="this.onerror=null; this.parentElement.innerHTML = '<i class=\'fas fa-tshirt\'></i>';">
                    </div>
                    <h5 class="fw-bold mb-2">Hoodie</h5>
                    <p class="text-muted small mb-0">Hoodies Collection</p>
                </a>
                
                <!-- Sweater / Sweaters -->
                <a href="{{ route('produk.index', ['kategori' => 'Sweater']) }}" class="category-card" data-aos="zoom-in" data-aos-duration="500" data-aos-delay="300">
                    <div class="category-icon">
                        <img src="{{ asset('img/icons/sweater.png') }}" 
                             alt="Sweater" 
                             class="category-img"
                             onerror="this.onerror=null; this.parentElement.innerHTML = '<i class=\'fas fa-thermometer-half\'></i>';">
                    </div>
                    <h5 class="fw-bold mb-2">Sweater</h5>
                    <p class="text-muted small mb-0">Sweaters Collection</p>
                </a>
                
                <!-- Aksesoris / Accessories -->
                <a href="{{ route('produk.index', ['kategori' => 'Aksesoris']) }}" class="category-card" data-aos="zoom-in" data-aos-duration="500" data-aos-delay="350">
                    <div class="category-icon">
                        <img src="{{ asset('img/icons/aksesoris.png') }}" 
                             alt="Aksesoris" 
                             class="category-img"
                             onerror="this.onerror=null; this.parentElement.innerHTML = '<i class=\'fas fa-gem\'></i>';">
                    </div>
                    <h5 class="fw-bold mb-2">Aksesoris</h5>
                    <p class="text-muted small mb-0">Accessories Collection</p>
                </a>
            </div>
        </div>
    </section>
    
    <!-- Testimonials Section -->
    <section class="py-5">
        <div class="container">
            <div class="section-header" data-aos="fade-up" data-aos-duration="800">
                <h2 class="section-title">Client Stories</h2>
                <p class="section-subtitle">What our community says about us</p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4" data-aos="fade-up" data-aos-duration="600" data-aos-delay="0">
                    <div class="testimonial-card">
                        <div class="testimonial-header">
                            <div class="testimonial-avatar">
                                S
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1">Sarah M.</h5>
                                <div class="testimonial-rating">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                            </div>
                        </div>
                        <p class="text-muted mb-0">
                            "The quality of thrifted items here is exceptional! I've shopped multiple times 
                            and always received items in perfect condition. Sustainable fashion never looked so good."
                        </p>
                    </div>
                </div>
                
                <div class="col-md-4" data-aos="fade-up" data-aos-duration="600" data-aos-delay="100">
                    <div class="testimonial-card">
                        <div class="testimonial-header">
                            <div class="testimonial-avatar">
                                D
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1">David L.</h5>
                                <div class="testimonial-rating">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star-half-alt"></i>
                                </div>
                            </div>
                        </div>
                        <p class="text-muted mb-0">
                            "Amazing value for the quality. Fast shipping and perfect packaging. 
                            Highly recommended for anyone looking for unique, sustainable fashion!"
                        </p>
                    </div>
                </div>
                
                <div class="col-md-4" data-aos="fade-up" data-aos-duration="600" data-aos-delay="200">
                    <div class="testimonial-card">
                        <div class="testimonial-header">
                            <div class="testimonial-avatar">
                                E
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1">Emma R.</h5>
                                <div class="testimonial-rating">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                            </div>
                        </div>
                        <p class="text-muted mb-0">
                            "I love the vintage dress collection here. Unique pieces that you won't find elsewhere. 
                            Service is friendly and very helpful. Truly premium thrifting experience."
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- CTA Section -->
    <section class="cta-section">
        <div class="cta-content">
            <div class="row align-items-center">
                <div class="col-lg-8" data-aos="fade-right" data-aos-duration="800">
                    <h2 class="fw-bold mb-3 display-4">Ready to Join the Sustainable Fashion Movement?</h2>
                    <p class="lead text-secondary mb-4">
                        Start your journey with us and discover premium thrifted fashion that makes a difference.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end mt-3 mt-lg-0" data-aos="fade-left" data-aos-duration="800">
                    @guest
                    <a href="{{ route('register') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-user-plus me-2"></i>Join Now
                    </a>
                    @else
                    <a href="{{ route('produk.index') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-shopping-bag me-2"></i>Shop Now
                    </a>
                    @endguest
                </div>
            </div>
        </div>
    </section>
    
    <!-- Footer -->
    
@endsection
