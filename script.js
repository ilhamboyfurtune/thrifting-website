/**
 * ============================================================================
 * BOYFURTUNE ARCHIVE - ULTRA PREMIUM JAVASCRIPT
 * Version: 4.0.0
 * Author: Ilham Boy Furtune
 * Description: Complete JavaScript with Dark/Light Mode Support
 * ============================================================================
 */

// ============================================================================
// GLOBAL VARIABLES & CONFIGURATION
// ============================================================================

const AppConfig = {
  cartUpdateUrl: 'get_cart_count.php',
  wishlistUrl: 'wishlist.php',
  notificationDuration: 4000,
  debounceDelay: 300,
  throttleDelay: 100,
  animationDuration: 300,
  maxCompareProducts: 3,
  lazyLoadThreshold: 0.1,
  autoSaveInterval: 30000,
  sessionTimeout: 3600000,
};

// Global state
let AppState = {
  cartCount: 0,
  wishlistItems: [],
  compareList: [],
  isOnline: navigator.onLine,
  lastActivity: Date.now(),
  notifications: [],
  currentTheme: 'dark',
};

// ============================================================================
// THEME MANAGER (DARK/LIGHT MODE)
// ============================================================================

const ThemeManager = {
  currentTheme: 'dark',

  init() {
    this.loadSavedTheme();
    this.createToggleButton();
    this.setupSystemPreferenceListener();
    this.setupBodyClass();
    this.dispatchThemeEvent();
  },

  loadSavedTheme() {
    const savedTheme = localStorage.getItem('theme');
    if (savedTheme && (savedTheme === 'light' || savedTheme === 'dark')) {
      this.setTheme(savedTheme);
    } else {
      this.checkSystemPreference();
    }
  },

  checkSystemPreference() {
    if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
      this.setTheme('dark');
    } else {
      this.setTheme('light');
    }
  },

  setTheme(theme) {
    this.currentTheme = theme;
    AppState.currentTheme = theme;

    if (theme === 'light') {
      document.documentElement.classList.add('light-mode');
      document.body.classList.add('light-mode');
    } else {
      document.documentElement.classList.remove('light-mode');
      document.body.classList.remove('light-mode');
    }

    localStorage.setItem('theme', theme);
    this.updateToggleButton();
    this.updateMetaThemeColor();
    this.dispatchThemeEvent();
  },

  toggleTheme() {
    const newTheme = this.currentTheme === 'dark' ? 'light' : 'dark';
    this.setTheme(newTheme);
    showToast(`${newTheme === 'dark' ? '🌙 Dark Mode' : '☀️ Light Mode'} Activated`, 'success');
  },

  createToggleButton() {
    // Find navbar nav container
    const navbarNav = document.querySelector('.navbar-nav');
    if (!navbarNav) return;

    // Check if toggle button already exists
    if (document.querySelector('.theme-toggle-item')) return;

    const toggleLi = document.createElement('li');
    toggleLi.className = 'nav-item theme-toggle-item';
    toggleLi.innerHTML = `
            <button class="theme-toggle-btn" id="themeToggleBtn" aria-label="Toggle theme">
                <div class="theme-toggle-inner">
                    <i class="fas fa-sun theme-icon-light"></i>
                    <i class="fas fa-moon theme-icon-dark"></i>
                </div>
                <span class="theme-status">${this.currentTheme === 'dark' ? 'Dark' : 'Light'}</span>
            </button>
        `;

    // Insert before user menu or at the end
    navbarNav.appendChild(toggleLi);

    this.toggleBtn = document.getElementById('themeToggleBtn');
    if (this.toggleBtn) {
      this.toggleBtn.addEventListener('click', () => this.toggleTheme());
    }

    this.updateToggleButton();
  },

  updateToggleButton() {
    if (!this.toggleBtn) return;

    const isDark = this.currentTheme === 'dark';
    const statusSpan = this.toggleBtn.querySelector('.theme-status');

    if (isDark) {
      this.toggleBtn.classList.add('dark');
      this.toggleBtn.classList.remove('light');
      if (statusSpan) statusSpan.textContent = 'Dark';
    } else {
      this.toggleBtn.classList.add('light');
      this.toggleBtn.classList.remove('dark');
      if (statusSpan) statusSpan.textContent = 'Light';
    }
  },

  updateMetaThemeColor() {
    let metaThemeColor = document.querySelector('meta[name="theme-color"]');
    if (!metaThemeColor) {
      metaThemeColor = document.createElement('meta');
      metaThemeColor.name = 'theme-color';
      document.head.appendChild(metaThemeColor);
    }

    if (this.currentTheme === 'dark') {
      metaThemeColor.content = '#0a0a0f';
    } else {
      metaThemeColor.content = '#f5f5f7';
    }
  },

  setupSystemPreferenceListener() {
    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
      if (!localStorage.getItem('theme')) {
        this.setTheme(e.matches ? 'dark' : 'light');
      }
    });
  },

  setupBodyClass() {
    if (this.currentTheme === 'light') {
      document.body.classList.add('light-mode');
    }
  },

  dispatchThemeEvent() {
    const event = new CustomEvent('themeChanged', { detail: { theme: this.currentTheme } });
    document.dispatchEvent(event);
  },
};

// ============================================================================
// CORE UTILITIES
// ============================================================================

function debounce(func, wait = AppConfig.debounceDelay) {
  let timeout;
  return function executedFunction(...args) {
    const later = () => {
      clearTimeout(timeout);
      func(...args);
    };
    clearTimeout(timeout);
    timeout = setTimeout(later, wait);
  };
}

function throttle(func, limit = AppConfig.throttleDelay) {
  let inThrottle;
  return function (...args) {
    if (!inThrottle) {
      func.apply(this, args);
      inThrottle = true;
      setTimeout(() => (inThrottle = false), limit);
    }
  };
}

function formatCurrency(amount) {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0,
    maximumFractionDigits: 0,
  })
    .format(amount)
    .replace('IDR', 'Rp');
}

function formatDate(date, format = 'long') {
  const d = new Date(date);
  const options = format === 'long' ? { year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit' } : { year: 'numeric', month: 'short', day: 'numeric' };
  return d.toLocaleDateString('id-ID', options);
}

function validateEmail(email) {
  const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  return re.test(email);
}

function validatePhone(phone) {
  const re = /^(\+62|62|0)[8][1-9][0-9]{6,11}$/;
  return re.test(phone);
}

function generateUniqueId(prefix = 'id') {
  return `${prefix}_${Date.now()}_${Math.random().toString(36).substr(2, 9)}`;
}

function getUrlParams() {
  const params = {};
  new URLSearchParams(window.location.search).forEach((value, key) => {
    params[key] = value;
  });
  return params;
}

async function copyToClipboard(text) {
  try {
    await navigator.clipboard.writeText(text);
    showToast('Berhasil disalin ke clipboard!', 'success');
    return true;
  } catch (err) {
    console.error('Failed to copy:', err);
    showToast('Gagal menyalin teks', 'error');
    return false;
  }
}

function isInViewport(element, offset = 0) {
  const rect = element.getBoundingClientRect();
  return rect.top >= -offset && rect.left >= -offset && rect.bottom <= (window.innerHeight || document.documentElement.clientHeight) + offset && rect.right <= (window.innerWidth || document.documentElement.clientWidth) + offset;
}

function smoothScrollTo(element, offset = 80) {
  const target = typeof element === 'string' ? document.querySelector(element) : element;
  if (target) {
    const targetPosition = target.getBoundingClientRect().top + window.pageYOffset - offset;
    window.scrollTo({ top: targetPosition, behavior: 'smooth' });
  }
}

// ============================================================================
// NOTIFICATION SYSTEM
// ============================================================================

function showToast(message, type = 'info', duration = AppConfig.notificationDuration) {
  const toastContainer = document.getElementById('toastContainer') || createToastContainer();

  const toast = document.createElement('div');
  toast.className = `toast-notification toast-${type}`;
  toast.innerHTML = `
        <div class="toast-content">
            <div class="toast-icon">
                <i class="fas ${getToastIcon(type)}"></i>
            </div>
            <div class="toast-message">${message}</div>
            <button class="toast-close">&times;</button>
        </div>
        <div class="toast-progress"></div>
    `;

  toastContainer.appendChild(toast);
  setTimeout(() => toast.classList.add('show'), 10);

  const timeout = setTimeout(() => removeToast(toast), duration);
  const closeBtn = toast.querySelector('.toast-close');
  closeBtn.addEventListener('click', () => {
    clearTimeout(timeout);
    removeToast(toast);
  });

  const progressBar = toast.querySelector('.toast-progress');
  progressBar.style.transition = `width ${duration}ms linear`;
  setTimeout(() => (progressBar.style.width = '100%'), 10);

  return toast;
}

function createToastContainer() {
  const container = document.createElement('div');
  container.id = 'toastContainer';
  container.className = 'toast-container';
  document.body.appendChild(container);
  return container;
}

function getToastIcon(type) {
  const icons = {
    success: 'fa-check-circle',
    error: 'fa-times-circle',
    warning: 'fa-exclamation-triangle',
    info: 'fa-info-circle',
  };
  return icons[type] || icons.info;
}

function removeToast(toast) {
  toast.classList.remove('show');
  setTimeout(() => toast.remove(), 300);
}

// ============================================================================
// LOADING SPINNER
// ============================================================================

function showLoading(container = null, message = 'Loading...') {
  if (container) {
    const loader = document.createElement('div');
    loader.className = 'loading-overlay';
    loader.innerHTML = `
            <div class="loading-spinner"></div>
            <p class="loading-text">${message}</p>
        `;
    container.style.position = 'relative';
    container.appendChild(loader);
    return loader;
  }

  const loader = document.getElementById('globalLoader') || createGlobalLoader();
  const textEl = loader.querySelector('.loading-text');
  if (textEl) textEl.textContent = message;
  loader.classList.add('active');
  return loader;
}

function hideLoading(loader) {
  if (loader) {
    loader.remove();
  } else {
    const globalLoader = document.getElementById('globalLoader');
    if (globalLoader) globalLoader.classList.remove('active');
  }
}

function createGlobalLoader() {
  const loader = document.createElement('div');
  loader.id = 'globalLoader';
  loader.className = 'global-loader';
  loader.innerHTML = `
        <div class="loader-content">
            <div class="spinner"></div>
            <p class="loading-text">Loading...</p>
        </div>
    `;
  document.body.appendChild(loader);
  return loader;
}

// ============================================================================
// CART FUNCTIONALITY
// ============================================================================

async function updateCartCount() {
  try {
    const response = await fetch(AppConfig.cartUpdateUrl);
    const data = await response.json();
    AppState.cartCount = data.count;

    document.querySelectorAll('.cart-count, .cart-badge').forEach((el) => {
      if (data.count > 0) {
        el.textContent = data.count;
        el.style.display = 'flex';
      } else {
        el.style.display = 'none';
      }
    });

    return data.count;
  } catch (error) {
    console.error('Error updating cart count:', error);
    return AppState.cartCount;
  }
}

async function addToCart(productId, quantity = 1) {
  try {
    showLoading();
    const response = await fetch(`proses.php?aksi=tambah_keranjang&id=${productId}&qty=${quantity}`);

    if (response.ok) {
      await updateCartCount();
      showToast('Produk berhasil ditambahkan ke keranjang!', 'success');

      const cartIcon = document.querySelector('.cart-icon, .fa-shopping-cart');
      if (cartIcon) {
        cartIcon.classList.add('cart-animate');
        setTimeout(() => cartIcon.classList.remove('cart-animate'), 500);
      }
      return true;
    } else {
      throw new Error('Failed to add to cart');
    }
  } catch (error) {
    console.error('Error adding to cart:', error);
    showToast('Gagal menambahkan ke keranjang', 'error');
    return false;
  } finally {
    hideLoading();
  }
}

// ============================================================================
// WISHLIST FUNCTIONALITY
// ============================================================================

async function toggleWishlist(productId) {
  const isInWishlist = AppState.wishlistItems.includes(productId);
  const action = isInWishlist ? 'remove' : 'add';

  try {
    const response = await fetch(AppConfig.wishlistUrl, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ product_id: productId, action: action }),
    });
    const data = await response.json();

    if (data.success) {
      if (action === 'add') {
        AppState.wishlistItems.push(productId);
        showToast('Ditambahkan ke wishlist!', 'success');
      } else {
        AppState.wishlistItems = AppState.wishlistItems.filter((id) => id != productId);
        showToast('Dihapus dari wishlist', 'info');
      }

      const wishlistBtn = document.querySelector(`.wishlist-btn[data-product-id="${productId}"]`);
      if (wishlistBtn) {
        wishlistBtn.classList.toggle('active');
        wishlistBtn.innerHTML = action === 'add' ? '<i class="fas fa-heart"></i> Wishlist' : '<i class="far fa-heart"></i> Wishlist';
      }
      return true;
    }
  } catch (error) {
    console.error('Error toggling wishlist:', error);
    showToast('Gagal memproses wishlist', 'error');
    return false;
  }
}

// ============================================================================
// PRODUCT QUICK VIEW
// ============================================================================

async function quickView(productId) {
  try {
    showLoading();
    const response = await fetch(`quick_view.php?id=${productId}`);
    const html = await response.text();

    const modal = document.createElement('div');
    modal.className = 'modal fade quick-view-modal';
    modal.id = 'quickViewModal';
    modal.innerHTML = html;
    document.body.appendChild(modal);

    const modalInstance = new bootstrap.Modal(modal);
    modalInstance.show();

    modal.addEventListener('hidden.bs.modal', () => modal.remove());
  } catch (error) {
    console.error('Error loading quick view:', error);
    showToast('Gagal memuat preview produk', 'error');
  } finally {
    hideLoading();
  }
}

// ============================================================================
// PRODUCT FILTERS
// ============================================================================

function initProductFilters() {
  const filterForm = document.getElementById('filterForm');
  if (!filterForm) return;

  const autoSubmitElements = document.querySelectorAll('.filter-auto-submit');
  autoSubmitElements.forEach((el) => {
    el.addEventListener('change', () => filterForm.submit());
  });

  const priceSlider = document.getElementById('priceSlider');
  if (priceSlider && typeof noUiSlider !== 'undefined') {
    noUiSlider.create(priceSlider, {
      start: [0, 500000],
      connect: true,
      range: { min: 0, max: 500000 },
      step: 10000,
      format: {
        to: (value) => Math.round(value),
        from: (value) => value,
      },
    });

    priceSlider.noUiSlider.on(
      'update',
      debounce((values) => {
        const minPrice = document.getElementById('minPrice');
        const maxPrice = document.getElementById('maxPrice');
        const minPriceVal = document.getElementById('minPriceValue');
        const maxPriceVal = document.getElementById('maxPriceValue');

        if (minPrice) minPrice.value = values[0];
        if (maxPrice) maxPrice.value = values[1];
        if (minPriceVal) minPriceVal.textContent = formatCurrency(values[0]);
        if (maxPriceVal) maxPriceVal.textContent = formatCurrency(values[1]);
      }, 100),
    );
  }

  const searchInput = document.querySelector('input[name="search"]');
  if (searchInput) {
    searchInput.addEventListener(
      'input',
      debounce(() => {
        if (searchInput.value.length >= 3 || searchInput.value.length === 0) {
          filterForm.submit();
        }
      }, 500),
    );
  }
}

// ============================================================================
// FORM VALIDATION
// ============================================================================

function initFormValidation() {
  const forms = document.querySelectorAll('.needs-validation, form[data-validate]');

  forms.forEach((form) => {
    form.addEventListener('submit', function (e) {
      if (!this.checkValidity()) {
        e.preventDefault();
        e.stopPropagation();

        const firstError = this.querySelector(':invalid');
        if (firstError) {
          smoothScrollTo(firstError, 100);
          firstError.focus();
        }
      }
      this.classList.add('was-validated');
    });

    const inputs = form.querySelectorAll('input, select, textarea');
    inputs.forEach((input) => {
      input.addEventListener('input', () => validateField(input));
      input.addEventListener('blur', () => validateField(input));
    });
  });
}

function validateField(field) {
  const isValid = field.checkValidity();

  if (isValid) {
    field.classList.remove('is-invalid');
    field.classList.add('is-valid');
  } else {
    field.classList.remove('is-valid');
    field.classList.add('is-invalid');
  }

  return isValid;
}

function checkPasswordStrength(password) {
  let strength = 0;
  const checks = {
    length: password.length >= 8,
    uppercase: /[A-Z]/.test(password),
    lowercase: /[a-z]/.test(password),
    number: /[0-9]/.test(password),
    special: /[^A-Za-z0-9]/.test(password),
  };

  strength += checks.length ? 20 : 0;
  strength += checks.uppercase ? 20 : 0;
  strength += checks.lowercase ? 20 : 0;
  strength += checks.number ? 20 : 0;
  strength += checks.special ? 20 : 0;

  let level = 'weak';
  let color = '#ff4757';
  if (strength >= 80) {
    level = 'strong';
    color = '#00ff9d';
  } else if (strength >= 60) {
    level = 'medium';
    color = '#ffcc00';
  }

  return { strength, level, color, checks };
}

// ============================================================================
// IMAGE LAZY LOADING
// ============================================================================

function initLazyLoading() {
  const images = document.querySelectorAll('img[data-src], img.lazy');

  const imageObserver = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          const img = entry.target;
          const src = img.dataset.src;
          if (src) {
            img.src = src;
            img.removeAttribute('data-src');
            img.classList.add('loaded');
          }
          imageObserver.unobserve(img);
        }
      });
    },
    { threshold: AppConfig.lazyLoadThreshold, rootMargin: '50px' },
  );

  images.forEach((img) => imageObserver.observe(img));
}

// ============================================================================
// SCROLL ANIMATIONS
// ============================================================================

function initScrollAnimations() {
  const animatedElements = document.querySelectorAll('[data-aos], .fade-in, .fade-in-up');

  const animationObserver = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('animated', 'visible');
          animationObserver.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.1, rootMargin: '0px 0px -50px 0px' },
  );

  animatedElements.forEach((el) => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(20px)';
    el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
    animationObserver.observe(el);
  });
}

// ============================================================================
// BACK TO TOP BUTTON
// ============================================================================

function initBackToTop() {
  const backToTopBtn = document.getElementById('backToTop') || createBackToTopButton();

  window.addEventListener(
    'scroll',
    throttle(() => {
      if (window.pageYOffset > 300) {
        backToTopBtn.classList.add('show');
      } else {
        backToTopBtn.classList.remove('show');
      }
    }, 100),
  );

  backToTopBtn.addEventListener('click', (e) => {
    e.preventDefault();
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });
}

function createBackToTopButton() {
  const btn = document.createElement('button');
  btn.id = 'backToTop';
  btn.className = 'back-to-top';
  btn.innerHTML = '<i class="fas fa-chevron-up"></i>';
  document.body.appendChild(btn);
  return btn;
}

// ============================================================================
// NAVBAR SCROLL EFFECT
// ============================================================================

function initNavbarScroll() {
  const navbar = document.querySelector('.navbar');
  if (!navbar) return;

  window.addEventListener(
    'scroll',
    throttle(() => {
      if (window.pageYOffset > 50) {
        navbar.classList.add('scrolled');
      } else {
        navbar.classList.remove('scrolled');
      }
    }, 50),
  );
}

// ============================================================================
// PRODUCT QUANTITY SELECTOR
// ============================================================================

function initQuantitySelector() {
  document.querySelectorAll('.quantity-selector').forEach((container) => {
    const input = container.querySelector('.quantity-input');
    const minusBtn = container.querySelector('.quantity-minus');
    const plusBtn = container.querySelector('.quantity-plus');
    const maxStock = parseInt(container.dataset.maxStock) || 999;

    if (minusBtn) {
      minusBtn.addEventListener('click', () => {
        let value = parseInt(input.value) || 1;
        if (value > 1) {
          input.value = value - 1;
          input.dispatchEvent(new Event('change'));
        }
      });
    }

    if (plusBtn) {
      plusBtn.addEventListener('click', () => {
        let value = parseInt(input.value) || 1;
        if (value < maxStock) {
          input.value = value + 1;
          input.dispatchEvent(new Event('change'));
        } else {
          showToast(`Stok maksimal ${maxStock} unit`, 'warning');
        }
      });
    }

    input.addEventListener('change', () => {
      let value = parseInt(input.value) || 1;
      value = Math.min(Math.max(value, 1), maxStock);
      input.value = value;
    });
  });
}

// ============================================================================
// PRODUCT GALLERY
// ============================================================================

function initProductGallery() {
  const mainImage = document.getElementById('mainImage');
  const thumbnails = document.querySelectorAll('.thumbnail');

  if (!mainImage || thumbnails.length === 0) return;

  thumbnails.forEach((thumb) => {
    thumb.addEventListener('click', function () {
      mainImage.src = this.src;
      thumbnails.forEach((t) => t.classList.remove('active'));
      this.classList.add('active');
    });
  });
}

// ============================================================================
// NETWORK STATUS
// ============================================================================

function initNetworkStatus() {
  window.addEventListener('online', () => {
    AppState.isOnline = true;
    showToast('Koneksi kembali online!', 'success');
    updateCartCount();
  });

  window.addEventListener('offline', () => {
    AppState.isOnline = false;
    showToast('Koneksi terputus. Beberapa fitur mungkin tidak tersedia.', 'warning');
  });
}

// ============================================================================
// INITIALIZE ALL
// ============================================================================

function init() {
  console.log('BoyFurtune Archive - Initialized');

  // Theme Manager (harus pertama)
  ThemeManager.init();

  // Core features
  initLazyLoading();
  initScrollAnimations();
  initBackToTop();
  initNavbarScroll();
  initFormValidation();
  initProductFilters();
  initQuantitySelector();
  initProductGallery();
  initNetworkStatus();

  // Update cart on load
  updateCartCount();

  // Initialize AOS if available
  if (typeof AOS !== 'undefined') {
    AOS.init({
      duration: 800,
      once: true,
      offset: 50,
      easing: 'ease-in-out',
    });
  }

  // Add device class
  const deviceType = /Mobile|Android|iPhone|iPad|iPod/i.test(navigator.userAgent) ? 'mobile' : 'desktop';
  document.body.classList.add(`device-${deviceType}`);

  // Add loaded class
  document.body.classList.add('loaded');

  // Remove loading screen
  const loadingScreen = document.getElementById('loadingScreen');
  if (loadingScreen) {
    loadingScreen.style.opacity = '0';
    setTimeout(() => loadingScreen.remove(), 500);
  }
}

// ============================================================================
// EXPORT MODULES
// ============================================================================

if (typeof module !== 'undefined' && module.exports) {
  module.exports = {
    formatCurrency,
    formatDate,
    validateEmail,
    validatePhone,
    showToast,
    addToCart,
    toggleWishlist,
    quickView,
    copyToClipboard,
    smoothScrollTo,
    ThemeManager,
  };
}

// ============================================================================
// DOM CONTENT LOADED
// ============================================================================

document.addEventListener('DOMContentLoaded', init);

// ============================================================================
// DYNAMIC STYLES
// ============================================================================

const dynamicStyles = document.createElement('style');
dynamicStyles.textContent = `
    /* Toast Container */
    .toast-container {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 1080;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    
    /* Toast Notification */
    .toast-notification {
        min-width: 300px;
        background: var(--bg-card);
        border-radius: 12px;
        box-shadow: var(--shadow-lg);
        overflow: hidden;
        transform: translateX(120%);
        transition: transform 0.3s ease;
        border-left: 4px solid;
    }
    
    .toast-notification.show { transform: translateX(0); }
    .toast-notification.toast-success { border-left-color: #00ff9d; }
    .toast-notification.toast-error { border-left-color: #ff4757; }
    .toast-notification.toast-warning { border-left-color: #ffcc00; }
    
    .toast-content {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 15px 20px;
    }
    
    .toast-message { flex: 1; font-size: 0.9rem; color: var(--text-primary); }
    .toast-close {
        background: none;
        border: none;
        color: var(--text-muted);
        font-size: 1.2rem;
        cursor: pointer;
    }
    
    .toast-progress {
        height: 3px;
        width: 0%;
        background: var(--primary-green);
    }
    
    /* Global Loader */
    .global-loader {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: var(--bg-overlay);
        backdrop-filter: blur(5px);
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
    }
    
    .global-loader.active {
        opacity: 1;
        visibility: visible;
    }
    
    .spinner {
        width: 50px;
        height: 50px;
        border: 3px solid rgba(0, 255, 157, 0.1);
        border-top-color: var(--primary-green);
        border-radius: 50%;
        animation: spin 1s linear infinite;
        margin-bottom: 15px;
    }
    
    /* Back to Top */
    .back-to-top {
        position: fixed;
        bottom: 30px;
        right: 30px;
        width: 45px;
        height: 45px;
        background: var(--gradient-primary);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #000;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
        cursor: pointer;
        z-index: 999;
        border: none;
    }
    
    .back-to-top.show {
        opacity: 1;
        visibility: visible;
    }
    
    .back-to-top:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-lg);
    }
    
    /* Cart Animation */
    .cart-animate {
        animation: cartShake 0.5s ease-in-out;
    }
    
    @keyframes cartShake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-3px); }
        75% { transform: translateX(3px); }
    }
    
    @keyframes spin {
        to { transform: rotate(360deg); }
    }
    
    /* Theme Toggle Button */
    .theme-toggle-item {
        margin-left: 0.25rem;
    }
    
    .theme-toggle-btn {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid var(--border-color);
        border-radius: 40px;
        padding: 0.4rem 1rem;
        cursor: pointer;
        transition: all 0.3s ease;
        color: var(--text-secondary);
    }
    
    .theme-toggle-btn:hover {
        background: rgba(0, 255, 157, 0.1);
        border-color: var(--primary-green);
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
    
    @media (max-width: 992px) {
        .theme-status { display: none; }
        .theme-toggle-btn { padding: 0.4rem 0.8rem; }
    }
    
    @media (max-width: 768px) {
        .toast-notification { min-width: 280px; }
        .back-to-top { bottom: 20px; right: 20px; width: 40px; height: 40px; }
        .theme-toggle-item { margin: 0.5rem 0; }
        .theme-toggle-btn { width: 100%; justify-content: center; }
    }
`;

document.head.appendChild(dynamicStyles);
