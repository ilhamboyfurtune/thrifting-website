<footer class="footer-premium">
    <div class="container">
        <!-- Main Footer Content -->
        <div class="row g-5 py-5">
            <!-- Brand & Mission -->
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="600">
                <div class="footer-brand mb-4">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="brand-icon">
                            <i class="fas fa-archive"></i>
                        </div>
                        <div>
                            <h3 class="brand-name">BoyFurtune<span class="fw-light">Archive</span></h3>
                            <p class="brand-tagline">Premium Sustainable Fashion</p>
                        </div>
                    </div>
                    <p class="footer-description">
                        Where sustainability meets sophistication. We curate premium thrifted fashion 
                        for the conscious consumer, offering unique pieces that tell a story while 
                        making a positive environmental impact.
                    </p>
                </div>
                
                <!-- Social Links Premium -->
                <div class="social-section mb-4">
                    <h6 class="social-title">Follow Us</h6>
                    <div class="social-links">
                        <a href="https://www.instagram.com/ilhmboyfrtne" class="social-link instagram" target="_blank">
                            <i class="fab fa-instagram"></i>
                            <span class="social-tooltip">Instagram</span>
                        </a>
                        <a href="https://www.facebook.com/share/1BS1AAexBu/" class="social-link facebook" target="_blank">
                            <i class="fab fa-facebook-f"></i>
                            <span class="social-tooltip">Facebook</span>
                        </a>
                        <a href="https://x.com/Ibyyzzzz" class="social-link twitter" target="_blank">
                            <i class="fab fa-twitter"></i>
                            <span class="social-tooltip">Twitter</span>
                        </a>
                        <a href="https://www.youtube.com/@ilhmboyfrtne" class="social-link youtube" target="_blank">
                            <i class="fab fa-youtube"></i>
                            <span class="social-tooltip">YouTube</span>
                        </a>
                        <a href="https://github.com/ilhamboyfurtune" class="social-link github" target="_blank">
                            <i class="fab fa-github"></i>
                            <span class="social-tooltip">GitHub</span>
                        </a>
                        <a href="https://www.tiktok.com/@ilhmboyfrtne" class="social-link tiktok" target="_blank">
                            <i class="fab fa-tiktok"></i>
                            <span class="social-tooltip">TikTok</span>
                        </a>
                    </div>
                </div>
                
                <a href="{{ route('produk.index') }}" class="btn-footer-primary">
                    <i class="fas fa-shopping-bag me-2"></i>Start Shopping
                    <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
            
            <!-- Quick Links -->
            <div class="col-lg-2 col-md-6" data-aos="fade-up" data-aos-duration="600" data-aos-delay="100">
                <h5 class="footer-heading">Shop</h5>
                <ul class="footer-links">
                    <li><a href="{{ route('produk.index') }}"><i class="fas fa-chevron-right"></i> All Products</a></li>
                    <li><a href="{{ route('produk.index', ['kategori' => 'Kaos']) }}"><i class="fas fa-chevron-right"></i> T-Shirts</a></li>
                    <li><a href="{{ route('produk.index', ['kategori' => 'Kemeja']) }}"><i class="fas fa-chevron-right"></i> Shirts</a></li>
                    <li><a href="{{ route('produk.index', ['kategori' => 'Jaket']) }}"><i class="fas fa-chevron-right"></i> Jackets</a></li>
                    <li><a href="{{ route('produk.index', ['kategori' => 'Celana']) }}"><i class="fas fa-chevron-right"></i> Pants</a></li>
                    <li><a href="{{ route('produk.index', ['kategori' => 'Dress']) }}"><i class="fas fa-chevron-right"></i> Dresses</a></li>
                    <li><a href="{{ route('produk.index', ['kategori' => 'Hoodie']) }}"><i class="fas fa-chevron-right"></i> Hoodies</a></li>
                    <li><a href="{{ route('produk.index', ['kategori' => 'Aksesoris']) }}"><i class="fas fa-chevron-right"></i> Accessories</a></li>
                </ul>
            </div>
            
            <!-- Company -->
            <div class="col-lg-2 col-md-6" data-aos="fade-up" data-aos-duration="600" data-aos-delay="200">
                <h5 class="footer-heading">Company</h5>
                <ul class="footer-links">
                    <li><a href="#"><i class="fas fa-chevron-right"></i> About Us</a></li>
                    <li><a href="#"><i class="fas fa-chevron-right"></i> Sustainability</a></li>
                    <li><a href="#"><i class="fas fa-chevron-right"></i> Careers</a></li>
                    <li><a href="#"><i class="fas fa-chevron-right"></i> Blog</a></li>
                    <li><a href="#"><i class="fas fa-chevron-right"></i> Contact Us</a></li>
                    <li><a href="#"><i class="fas fa-chevron-right"></i> Privacy Policy</a></li>
                    <li><a href="#"><i class="fas fa-chevron-right"></i> Terms of Service</a></li>
                </ul>
            </div>
            
            <!-- Contact & Newsletter -->
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="600" data-aos-delay="300">
                <h5 class="footer-heading">Get in Touch</h5>
                
                <!-- Contact Info -->
                <div class="contact-info">
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="contact-detail">
                            <span class="contact-label">Email</span>
                            <a href="mailto:Ilhamboyfurtune@gmail.com" class="contact-value">Ilhamboyfurtune@gmail.com</a>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <div class="contact-detail">
                            <span class="contact-label">Phone / WhatsApp</span>
                            <a href="tel:+6281385727874" class="contact-value">+62 813-8572-7874</a>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="contact-detail">
                            <span class="contact-label">Location</span>
                            <span class="contact-value">Jakarta, Indonesia</span>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="contact-detail">
                            <span class="contact-label">Business Hours</span>
                            <span class="contact-value">Mon - Sun: 8:00 AM - 8:00 PM WIB</span>
                        </div>
                    </div>
                </div>
                
                <!-- Newsletter Premium -->
                <div class="newsletter-section mt-4">
                    <h6 class="newsletter-title">
                        <i class="fas fa-paper-plane"></i> Newsletter
                    </h6>
                    <p class="newsletter-desc">Get updates on new arrivals and exclusive offers</p>
                    <div class="newsletter-form">
                        <div class="input-group">
                            <input type="email" class="newsletter-input" placeholder="Your email address">
                            <button class="newsletter-btn" type="button">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </div>
                    </div>
                    <div class="newsletter-note">
                        <i class="fas fa-lock"></i> We respect your privacy. Unsubscribe anytime.
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Payment Methods Section -->
        <div class="payment-methods-section py-4 border-top border-bottom border-color">
            <div class="row align-items-center">
                <div class="col-md-6 mb-3 mb-md-0">
                    <div class="payment-methods-title">
                        <i class="fas fa-credit-card me-2"></i> Secure Payment Methods
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="payment-icons">
                        <img src="https://img.shields.io/badge/QRIS-00AA13?style=flat&logo=qris&logoColor=white" alt="QRIS" height="30">
                        <img src="https://img.shields.io/badge/DANA-00B894?style=flat&logo=dana&logoColor=white" alt="DANA" height="30">
                        <img src="https://img.shields.io/badge/GoPay-00A859?style=flat&logo=gopay&logoColor=white" alt="GoPay" height="30">
                        <img src="https://img.shields.io/badge/ShopeePay-FF3E30?style=flat&logo=shopeepay&logoColor=white" alt="ShopeePay" height="30">
                        <img src="https://img.shields.io/badge/OVO-4A90E2?style=flat&logo=ovo&logoColor=white" alt="OVO" height="30">
                        <img src="https://img.shields.io/badge/SeaBank-0066CC?style=flat&logo=seabank&logoColor=white" alt="SeaBank" height="30">
                        <img src="https://img.shields.io/badge/BRI-0066B3?style=flat&logo=bri&logoColor=white" alt="BRI" height="30">
                        <img src="https://img.shields.io/badge/COD-28A745?style=flat&logo=cod&logoColor=white" alt="COD" height="30">
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Bottom Footer -->
        <div class="bottom-footer py-4">
            <div class="row align-items-center">
                <div class="col-md-6 mb-3 mb-md-0">
                    <p class="copyright mb-0">
                        &copy; {{ date('Y') }} <strong>BoyFurtune Archive</strong>. All rights reserved.
                    </p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="credit mb-0">
                        Crafted with <i class="fas fa-heart text-danger"></i> by 
                        <a href="https://www.linkedin.com/in/ilham-boy-furtune-b2a53a387" target="_blank" class="developer-link">
                            <strong>Ilham Boy Furtune</strong>
                        </a>
                    </p>
                </div>
            </div>
        </div>
        
        <!-- Tech Stack -->
        <div class="tech-stack text-center pb-4">
            <div class="tech-badges">
                <span class="tech-badge"><i class="fab fa-php"></i> PHP 8.x</span>
                <span class="tech-badge"><i class="fas fa-database"></i> MySQL 8.0</span>
                <span class="tech-badge"><i class="fab fa-bootstrap"></i> Bootstrap 5.3</span>
                <span class="tech-badge"><i class="fab fa-js"></i> JavaScript ES6</span>
                <span class="tech-badge"><i class="fab fa-css3-alt"></i> CSS3</span>
                <span class="tech-badge"><i class="fab fa-html5"></i> HTML5</span>
            </div>
        </div>
        
        <!-- Back to Top Button -->
        <button class="back-to-top" id="backToTop">
            <i class="fas fa-chevron-up"></i>
            <span class="back-text">Top</span>
        </button>
    </div>
</footer>

@verbatim
<style>
    /* Footer Premium Styles */
    .footer-premium {
        background: linear-gradient(180deg, #0a0a0f 0%, #050507 100%);
        border-top: 1px solid rgba(0, 255, 157, 0.1);
        position: relative;
        overflow: hidden;
    }
    
    .footer-premium::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 1px;
        background: linear-gradient(90deg, transparent, #00ff9d, transparent);
    }
    
    /* Brand Section */
    .brand-icon {
        width: 55px;
        height: 55px;
        background: linear-gradient(135deg, #00ff9d, #00c6ff);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        color: #000;
        transition: all 0.3s ease;
    }
    
    .brand-icon:hover {
        transform: rotate(15deg) scale(1.05);
    }
    
    .brand-name {
        font-size: 1.6rem;
        font-weight: 800;
        margin: 0;
        background: linear-gradient(135deg, #fff, #00ff9d);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .brand-tagline {
        font-size: 0.8rem;
        color: var(--muted-text);
        margin: 0;
        letter-spacing: 1px;
    }
    
    .footer-description {
        color: var(--muted-text);
        line-height: 1.7;
        font-size: 0.9rem;
    }
    
    /* Social Links Premium */
    .social-title {
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--accent-green);
        margin-bottom: 1rem;
        letter-spacing: 1px;
    }
    
    .social-links {
        display: flex;
        gap: 0.75rem;
        flex-wrap: wrap;
    }
    
    .social-link {
        position: relative;
        width: 42px;
        height: 42px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--muted-text);
        font-size: 1.2rem;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        text-decoration: none;
    }
    
    .social-tooltip {
        position: absolute;
        bottom: -30px;
        left: 50%;
        transform: translateX(-50%);
        background: var(--card-dark);
        color: var(--light-text);
        padding: 4px 8px;
        border-radius: 6px;
        font-size: 0.7rem;
        white-space: nowrap;
        opacity: 0;
        visibility: hidden;
        transition: all 0.2s ease;
        pointer-events: none;
    }
    
    .social-link:hover .social-tooltip {
        opacity: 1;
        visibility: visible;
        bottom: -35px;
    }
    
    .social-link:hover {
        transform: translateY(-5px);
        border-color: transparent;
    }
    
    .social-link.instagram:hover {
        background: linear-gradient(45deg, #405DE6, #5851DB, #833AB4, #C13584, #E1306C, #FD1D1D);
        color: white;
    }
    
    .social-link.facebook:hover {
        background: #1877F2;
        color: white;
    }
    
    .social-link.twitter:hover {
        background: #1DA1F2;
        color: white;
    }
    
    .social-link.youtube:hover {
        background: #FF0000;
        color: white;
    }
    
    .social-link.github:hover {
        background: #333;
        color: white;
    }
    
    .social-link.tiktok:hover {
        background: linear-gradient(45deg, #000000, #25F4EE, #FE2C55);
        color: white;
    }
    
    /* Footer Headings */
    .footer-heading {
        font-size: 1.1rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
        position: relative;
        display: inline-block;
    }
    
    .footer-heading::after {
        content: '';
        position: absolute;
        bottom: -8px;
        left: 0;
        width: 40px;
        height: 3px;
        background: linear-gradient(90deg, #00ff9d, #00c6ff);
        border-radius: 2px;
    }
    
    /* Footer Links */
    .footer-links {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    .footer-links li {
        margin-bottom: 0.75rem;
    }
    
    .footer-links a {
        color: var(--muted-text);
        text-decoration: none;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .footer-links a i {
        font-size: 0.7rem;
        transition: transform 0.2s ease;
    }
    
    .footer-links a:hover {
        color: #00ff9d;
        transform: translateX(5px);
    }
    
    .footer-links a:hover i {
        transform: translateX(3px);
    }
    
    /* Contact Info */
    .contact-info {
        margin-bottom: 1.5rem;
    }
    
    .contact-item {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        margin-bottom: 1rem;
        padding: 0.75rem;
        background: rgba(255, 255, 255, 0.02);
        border-radius: 12px;
        transition: all 0.3s ease;
    }
    
    .contact-item:hover {
        background: rgba(0, 255, 157, 0.05);
        transform: translateX(5px);
    }
    
    .contact-icon {
        width: 40px;
        height: 40px;
        background: rgba(0, 255, 157, 0.1);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        color: #00ff9d;
    }
    
    .contact-detail {
        flex: 1;
    }
    
    .contact-label {
        display: block;
        font-size: 0.7rem;
        color: var(--muted-text);
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    
    .contact-value {
        font-size: 0.9rem;
        color: var(--light-text);
        text-decoration: none;
        transition: color 0.2s ease;
    }
    
    .contact-value:hover {
        color: #00ff9d;
    }
    
    /* Newsletter */
    .newsletter-section {
        background: rgba(0, 255, 157, 0.03);
        border-radius: 20px;
        padding: 1.25rem;
    }
    
    .newsletter-title {
        font-size: 0.9rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        color: #00ff9d;
    }
    
    .newsletter-desc {
        font-size: 0.8rem;
        color: var(--muted-text);
        margin-bottom: 1rem;
    }
    
    .newsletter-form .input-group {
        display: flex;
        gap: 0.5rem;
    }
    
    .newsletter-input {
        flex: 1;
        background: var(--secondary-dark);
        border: 1px solid var(--border-dark);
        border-radius: 12px;
        padding: 0.75rem 1rem;
        color: var(--light-text);
        font-size: 0.9rem;
        transition: all 0.3s ease;
    }
    
    .newsletter-input:focus {
        outline: none;
        border-color: #00ff9d;
        box-shadow: 0 0 0 3px rgba(0, 255, 157, 0.1);
    }
    
    .newsletter-btn {
        background: linear-gradient(135deg, #00ff9d, #00c6ff);
        border: none;
        border-radius: 12px;
        padding: 0.75rem 1.25rem;
        color: #000;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .newsletter-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 255, 157, 0.3);
    }
    
    .newsletter-note {
        margin-top: 0.75rem;
        font-size: 0.7rem;
        color: var(--muted-text);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    /* Button Footer Primary */
    .btn-footer-primary {
        display: inline-flex;
        align-items: center;
        padding: 0.75rem 1.5rem;
        background: transparent;
        border: 2px solid #00ff9d;
        border-radius: 40px;
        color: #00ff9d;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
    }
    
    .btn-footer-primary:hover {
        background: #00ff9d;
        color: #000;
        transform: translateY(-3px);
        box-shadow: 0 5px 20px rgba(0, 255, 157, 0.3);
    }
    
    /* Payment Methods */
    .payment-methods-section {
        border-color: rgba(255, 255, 255, 0.05) !important;
    }
    
    .payment-methods-title {
        font-size: 0.9rem;
        font-weight: 600;
        color: var(--muted-text);
    }
    
    .payment-icons {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
        justify-content: flex-end;
    }
    
    .payment-icons img {
        transition: transform 0.3s ease;
    }
    
    .payment-icons img:hover {
        transform: translateY(-2px);
    }
    
    /* Bottom Footer */
    .bottom-footer {
        border-top: 1px solid rgba(255, 255, 255, 0.05);
    }
    
    .copyright, .credit {
        font-size: 0.85rem;
        color: var(--muted-text);
    }
    
    .developer-link {
        color: #00ff9d;
        text-decoration: none;
        transition: all 0.2s ease;
    }
    
    .developer-link:hover {
        text-decoration: underline;
    }
    
    /* Tech Stack Badges */
    .tech-stack {
        border-top: 1px solid rgba(255, 255, 255, 0.03);
    }
    
    .tech-badges {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 0.75rem;
    }
    
    .tech-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.35rem 0.75rem;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 30px;
        font-size: 0.7rem;
        color: var(--muted-text);
        transition: all 0.3s ease;
    }
    
    .tech-badge:hover {
        background: rgba(0, 255, 157, 0.1);
        color: #00ff9d;
        transform: translateY(-2px);
    }
    
    /* Back to Top Button */
    .back-to-top {
        position: fixed;
        bottom: 30px;
        right: 30px;
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #00ff9d, #00c6ff);
        border: none;
        border-radius: 50%;
        color: #000;
        cursor: pointer;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 2px;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
        z-index: 1000;
        box-shadow: 0 5px 20px rgba(0, 255, 157, 0.3);
    }
    
    .back-to-top.show {
        opacity: 1;
        visibility: visible;
    }
    
    .back-to-top:hover {
        transform: translateY(-5px) scale(1.05);
        box-shadow: 0 10px 30px rgba(0, 255, 157, 0.4);
    }
    
    .back-to-top i {
        font-size: 1.2rem;
    }
    
    .back-text {
        font-size: 0.6rem;
        font-weight: 600;
    }
    
    /* Responsive Adjustments */
    @media (max-width: 992px) {
        .payment-icons {
            justify-content: flex-start;
            margin-top: 1rem;
        }
    }
    
    @media (max-width: 768px) {
        .social-links {
            justify-content: center;
        }
        
        .footer-heading::after {
            left: 50%;
            transform: translateX(-50%);
        }
        
        .footer-heading {
            text-align: center;
            display: block;
        }
        
        .footer-links {
            text-align: center;
        }
        
        .footer-links a {
            justify-content: center;
        }
        
        .contact-item {
            justify-content: center;
        }
        
        .payment-icons {
            justify-content: center;
        }
        
        .payment-methods-title {
            text-align: center;
        }
        
        .copyright, .credit {
            text-align: center;
        }
        
        .back-to-top {
            bottom: 20px;
            right: 20px;
            width: 45px;
            height: 45px;
        }
    }
    
    @media (max-width: 576px) {
        .tech-badges {
            gap: 0.5rem;
        }
        
        .tech-badge {
            font-size: 0.6rem;
            padding: 0.25rem 0.6rem;
        }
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
@endverbatim

@verbatim
<script>
    // Back to top functionality
    document.addEventListener('DOMContentLoaded', function() {
        const backToTopBtn = document.getElementById('backToTop');
        
        // Show/hide back to top button
        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 300) {
                backToTopBtn.classList.add('show');
            } else {
                backToTopBtn.classList.remove('show');
            }
        });
        
        // Scroll to top on click
        backToTopBtn.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
        
        // Newsletter subscription
        const newsletterBtn = document.querySelector('.newsletter-btn');
        const newsletterInput = document.querySelector('.newsletter-input');
        
        if (newsletterBtn) {
            newsletterBtn.addEventListener('click', function() {
                const email = newsletterInput.value.trim();
                
                if (!email) {
                    showFooterNotification('Please enter your email address', 'warning');
                    return;
                }
                
                if (!isValidEmail(email)) {
                    showFooterNotification('Please enter a valid email address', 'warning');
                    return;
                }
                
                // Simulate subscription
                this.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                this.disabled = true;
                
                setTimeout(() => {
                    this.innerHTML = '<i class="fas fa-paper-plane"></i>';
                    this.disabled = false;
                    newsletterInput.value = '';
                    showFooterNotification('Successfully subscribed to newsletter!', 'success');
                }, 1500);
            });
            
            newsletterInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    newsletterBtn.click();
                }
            });
        }
        
        // Email validation helper
        function isValidEmail(email) {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(email);
        }
        
        // Toast notification for footer
        function showFooterNotification(message, type = 'info') {
            const notification = document.createElement('div');
            notification.className = 'footer-notification';
            notification.innerHTML = `
                <div class="footer-notification-content ${type}">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'warning' ? 'exclamation-triangle' : 'info-circle'}"></i>
                    <span>${message}</span>
                    <button class="close-noti">&times;</button>
                </div>
            `;
            
            document.body.appendChild(notification);
            
            // Style the notification
            notification.style.position = 'fixed';
            notification.style.bottom = '100px';
            notification.style.right = '30px';
            notification.style.zIndex = '9999';
            notification.style.animation = 'slideInRight 0.3s ease-out';
            
            const style = document.createElement('style');
            style.textContent = `
                .footer-notification-content {
                    display: flex;
                    align-items: center;
                    gap: 12px;
                    padding: 12px 20px;
                    background: var(--card-dark);
                    border-radius: 12px;
                    border-left: 4px solid;
                    box-shadow: 0 5px 20px rgba(0,0,0,0.2);
                }
                .footer-notification-content.success {
                    border-left-color: #00ff9d;
                }
                .footer-notification-content.success i {
                    color: #00ff9d;
                }
                .footer-notification-content.warning {
                    border-left-color: #ffcc00;
                }
                .footer-notification-content.warning i {
                    color: #ffcc00;
                }
                .close-noti {
                    background: none;
                    border: none;
                    color: var(--muted-text);
                    font-size: 1.2rem;
                    cursor: pointer;
                    margin-left: 10px;
                }
                .close-noti:hover {
                    color: var(--light-text);
                }
                @keyframes slideInRight {
                    from {
                        transform: translateX(100%);
                        opacity: 0;
                    }
                    to {
                        transform: translateX(0);
                        opacity: 1;
                    }
                }
            `;
            document.head.appendChild(style);
            
            const closeBtn = notification.querySelector('.close-noti');
            closeBtn.addEventListener('click', () => notification.remove());
            
            setTimeout(() => {
                if (notification.parentNode) notification.remove();
            }, 4000);
        }
        
        // Animate footer elements on scroll
        const footerElements = document.querySelectorAll('.footer-premium .row > div');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });
        
        footerElements.forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(20px)';
            el.style.transition = 'all 0.5s ease-out';
            observer.observe(el);
        });
    });
</script>
@endverbatim