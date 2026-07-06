<?php
include 'koneksi.php';

// CEK APAKAH ID ADA
if(!isset($_GET['id']) || empty($_GET['id'])) {
    echo '<div class="alert alert-danger m-3">Product ID is required!</div>';
    exit();
}

$id = intval($_GET['id']);

// CEK APAKAH ID VALID
if($id <= 0) {
    echo '<div class="alert alert-danger m-3">Invalid product ID!</div>';
    exit();
}

// AMBIL DATA PRODUK
$query = "SELECT * FROM produk WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// CEK APAKAH PRODUK DITEMUKAN
if(mysqli_num_rows($result) == 0) {
    echo '<div class="alert alert-danger m-3">Product not found!</div>';
    exit();
}

$produk = mysqli_fetch_assoc($result);

// Cek apakah produk baru (30 hari terakhir)
$is_new = (strtotime($produk['created_at']) >= strtotime('-30 days'));
?>
<div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content quick-view-modal">
        <!-- Modal Header -->
        <div class="modal-header quick-view-header">
            <div class="d-flex align-items-center gap-3">
                <div class="header-icon">
                    <i class="fas fa-eye"></i>
                </div>
                <div>
                    <h5 class="modal-title fw-bold mb-0">Quick View</h5>
                    <p class="header-subtitle mb-0">Instant product preview</p>
                </div>
            </div>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        
        <!-- Modal Body -->
        <div class="modal-body p-0">
            <div class="row g-0">
                <!-- Product Gallery Section -->
                <div class="col-lg-6">
                    <div class="gallery-section">
                        <div class="main-image-container">
                            <img src="img/<?php echo !empty($produk['gambar']) ? $produk['gambar'] : 'placeholder.jpg'; ?>" 
                                 id="quickViewMainImage"
                                 class="main-product-image" 
                                 alt="<?php echo htmlspecialchars($produk['nama'] ?? 'Product'); ?>"
                                 onerror="this.onerror=null; this.src='https://placehold.co/600x600?text=No+Image'">
                            
                            <div class="image-badges">
                                <?php if($is_new): ?>
                                <span class="badge-new"><i class="fas fa-fire"></i> NEW</span>
                                <?php endif; ?>
                                <span class="badge-condition <?php 
                                    $kondisi = $produk['kondisi'] ?? 'baik';
                                    if($kondisi == 'like new') echo 'like-new';
                                    elseif($kondisi == 'sangat baik') echo 'very-good';
                                    else echo 'good';
                                ?>"><?php echo ucfirst($kondisi); ?></span>
                                <?php if(($produk['stok'] ?? 0) < 3 && ($produk['stok'] ?? 0) > 0): ?>
                                <span class="badge-stock"><i class="fas fa-exclamation-circle"></i> Only <?php echo $produk['stok']; ?> left</span>
                                <?php endif; ?>
                            </div>
                            <div class="zoom-icon"><i class="fas fa-search-plus"></i></div>
                        </div>
                        
                        <div class="thumbnail-gallery">
                            <div class="thumbnail-item active" data-image="img/<?php echo !empty($produk['gambar']) ? $produk['gambar'] : 'placeholder.jpg'; ?>">
                                <img src="img/<?php echo !empty($produk['gambar']) ? $produk['gambar'] : 'placeholder.jpg'; ?>" alt="Thumbnail 1">
                            </div>
                            <div class="thumbnail-item" data-image="https://placehold.co/600x600?text=View+2">
                                <div class="thumbnail-placeholder"><i class="fas fa-camera"></i><span>View 2</span></div>
                            </div>
                            <div class="thumbnail-item" data-image="https://placehold.co/600x600?text=View+3">
                                <div class="thumbnail-placeholder"><i class="fas fa-camera"></i><span>View 3</span></div>
                            </div>
                            <div class="thumbnail-item" data-image="https://placehold.co/600x600?text=View+4">
                                <div class="thumbnail-placeholder"><i class="fas fa-camera"></i><span>View 4</span></div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Product Details Section -->
                <div class="col-lg-6">
                    <div class="details-section">
                        <div class="product-meta-info">
                            <span class="product-category-badge"><i class="fas fa-tag"></i> <?php echo htmlspecialchars($produk['kategori'] ?? 'Uncategorized'); ?></span>
                            <span class="product-sku"><i class="fas fa-barcode"></i> SKU: #<?php echo str_pad($produk['id'] ?? 0, 6, '0', STR_PAD_LEFT); ?></span>
                        </div>
                        
                        <h2 class="product-title"><?php echo htmlspecialchars($produk['nama'] ?? 'Product Name'); ?></h2>
                        
                        <div class="rating-section">
                            <div class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i></div>
                            <span class="rating-count">4.8 (127 reviews)</span>
                            <span class="separator">•</span>
                            <span class="sold-count"><i class="fas fa-shopping-bag"></i> 234 sold</span>
                        </div>
                        
                        <div class="price-section">
                            <div class="current-price">Rp <?php echo number_format($produk['harga'] ?? 0, 0, ',', '.'); ?></div>
                            <?php if(($produk['kondisi'] ?? '') == 'like new'): ?>
                            <div class="original-price">Rp <?php echo number_format(($produk['harga'] ?? 0) * 1.5, 0, ',', '.'); ?></div>
                            <div class="discount-badge">-33%</div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="stock-status <?php echo ($produk['stok'] ?? 0) < 3 ? 'low-stock' : 'in-stock'; ?>">
                            <div class="stock-icon"><i class="fas <?php echo ($produk['stok'] ?? 0) < 3 ? 'fa-exclamation-triangle' : 'fa-check-circle'; ?>"></i></div>
                            <div class="stock-info">
                                <span class="stock-label">Availability:</span>
                                <span class="stock-value">
                                    <?php if(($produk['stok'] ?? 0) > 0): ?>
                                        <?php if(($produk['stok'] ?? 0) < 3): ?>
                                            Only <?php echo $produk['stok']; ?> items left in stock
                                        <?php else: ?>
                                            In stock (<?php echo $produk['stok']; ?> items available)
                                        <?php endif; ?>
                                    <?php else: ?>
                                        Out of stock
                                    <?php endif; ?>
                                </span>
                            </div>
                        </div>
                        
                        <div class="specs-grid">
                            <div class="spec-item">
                                <div class="spec-icon"><i class="fas fa-ruler-combined"></i></div>
                                <div class="spec-detail"><span class="spec-label">Size</span><span class="spec-value"><?php echo htmlspecialchars($produk['ukuran'] ?? 'One Size'); ?></span></div>
                            </div>
                            <div class="spec-item">
                                <div class="spec-icon"><i class="fas fa-star"></i></div>
                                <div class="spec-detail"><span class="spec-label">Condition</span><span class="spec-value"><?php echo ucfirst($produk['kondisi'] ?? 'Good'); ?></span></div>
                            </div>
                            <div class="spec-item">
                                <div class="spec-icon"><i class="fas fa-box"></i></div>
                                <div class="spec-detail"><span class="spec-label">Category</span><span class="spec-value"><?php echo htmlspecialchars($produk['kategori'] ?? 'Uncategorized'); ?></span></div>
                            </div>
                            <div class="spec-item">
                                <div class="spec-icon"><i class="fas fa-calendar-alt"></i></div>
                                <div class="spec-detail"><span class="spec-label">Added</span><span class="spec-value"><?php echo date('d M Y', strtotime($produk['created_at'] ?? 'now')); ?></span></div>
                            </div>
                        </div>
                        
                        <div class="description-section">
                            <h6 class="description-title"><i class="fas fa-align-left"></i> Product Description</h6>
                            <p class="description-text">
                                <?php 
                                $desc = $produk['deskripsi'] ?? '';
                                $short_desc = strlen($desc) > 120 ? substr($desc, 0, 120) . '...' : ($desc ?: 'No description available for this product.');
                                echo nl2br(htmlspecialchars($short_desc));
                                ?>
                            </p>
                        </div>
                        
                        <div class="action-buttons">
                            <?php if(($produk['stok'] ?? 0) > 0): ?>
                                <?php if(isset($_SESSION['user_id'])): ?>
                                <div class="btn-group-custom">
                                    <button class="btn-add-to-cart" id="quickAddToCart" data-id="<?php echo $produk['id']; ?>">
                                        <i class="fas fa-cart-plus"></i>
                                        <span>Add to Cart</span>
                                    </button>
                                    <button class="btn-buy-now" id="quickBuyNow" data-id="<?php echo $produk['id']; ?>">
                                        <i class="fas fa-bolt"></i>
                                        <span>Buy Now</span>
                                    </button>
                                </div>
                                <?php else: ?>
                                <a href="login.php" class="btn-login-to-buy"><i class="fas fa-sign-in-alt"></i><span>Login to Purchase</span></a>
                                <?php endif; ?>
                            <?php else: ?>
                            <button class="btn-out-of-stock" disabled><i class="fas fa-times-circle"></i><span>Out of Stock</span></button>
                            <?php endif; ?>
                        </div>
                        
                        <div class="shipping-info">
                            <div class="shipping-item"><i class="fas fa-shipping-fast"></i><div><strong>Free Shipping</strong><small>On orders over Rp 200.000</small></div></div>
                            <div class="shipping-item"><i class="fas fa-undo-alt"></i><div><strong>7 Days Return</strong><small>Money back guarantee</small></div></div>
                            <div class="shipping-item"><i class="fas fa-shield-alt"></i><div><strong>Secure Payment</strong><small>100% safe checkout</small></div></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Modal Footer -->
        <div class="modal-footer quick-view-footer">
            <div class="footer-left"><i class="fas fa-info-circle"></i><span>Complete details available on product page</span></div>
            <div class="footer-right">
                <a href="detail_produk.php?id=<?php echo $produk['id']; ?>" class="btn-view-detail"><i class="fas fa-eye"></i> View Full Details <i class="fas fa-arrow-right ms-2"></i></a>
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal"><i class="fas fa-times"></i> Close</button>
            </div>
        </div>
    </div>
</div>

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
    --shadow-sm: 0 2px 8px rgba(0, 255, 157, 0.05);
    --shadow-md: 0 5px 20px rgba(0, 255, 157, 0.08);
    --shadow-lg: 0 10px 40px rgba(0, 255, 157, 0.12);
    --shadow-xl: 0 20px 60px rgba(0, 255, 157, 0.15);
}

.quick-view-modal {
    background: var(--card-dark);
    border: 1px solid var(--border-dark);
    border-radius: 28px;
    overflow: hidden;
    box-shadow: var(--shadow-xl);
}

.quick-view-header {
    background: linear-gradient(135deg, var(--secondary-dark), var(--card-dark));
    border-bottom: 1px solid var(--border-dark);
    padding: 1.25rem 1.75rem;
}

.header-icon {
    width: 45px;
    height: 45px;
    background: var(--gradient-primary);
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    color: #000;
}

.header-subtitle {
    font-size: 0.75rem;
    color: var(--muted-text);
}

.gallery-section {
    background: linear-gradient(135deg, var(--secondary-dark), var(--primary-dark));
    padding: 1.5rem;
    height: 100%;
}

.main-image-container {
    position: relative;
    border-radius: 20px;
    overflow: hidden;
    background: rgba(0, 0, 0, 0.3);
    cursor: zoom-in;
}

.main-product-image {
    width: 100%;
    height: 350px;
    object-fit: contain;
    transition: transform 0.3s ease;
}

.main-image-container:hover .main-product-image {
    transform: scale(1.05);
}

.image-badges {
    position: absolute;
    top: 1rem;
    left: 1rem;
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
}

.badge-new {
    background: linear-gradient(135deg, #ffd700, #ffaa00);
    color: #000;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.7rem;
    font-weight: 700;
}

.badge-condition {
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.7rem;
    font-weight: 700;
}

.badge-condition.like-new {
    background: linear-gradient(135deg, #00ff9d, #00cc7d);
    color: #000;
}

.badge-condition.very-good {
    background: linear-gradient(135deg, #00c6ff, #0099cc);
    color: #fff;
}

.badge-condition.good {
    background: linear-gradient(135deg, #6c757d, #495057);
    color: #fff;
}

.badge-stock {
    background: #ff4757;
    color: #fff;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.7rem;
    font-weight: 700;
}

.zoom-icon {
    position: absolute;
    bottom: 1rem;
    right: 1rem;
    width: 35px;
    height: 35px;
    background: rgba(0, 0, 0, 0.6);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    opacity: 0;
    transition: all 0.3s ease;
    backdrop-filter: blur(5px);
}

.main-image-container:hover .zoom-icon {
    opacity: 1;
}

.thumbnail-gallery {
    display: flex;
    gap: 0.75rem;
    margin-top: 1rem;
    justify-content: center;
}

.thumbnail-item {
    width: 80px;
    height: 80px;
    border-radius: 14px;
    overflow: hidden;
    cursor: pointer;
    border: 2px solid transparent;
    transition: all 0.3s ease;
}

.thumbnail-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.thumbnail-item.active {
    border-color: var(--accent-green);
    box-shadow: var(--shadow-sm);
}

.thumbnail-item:hover:not(.active) {
    border-color: rgba(0, 255, 157, 0.5);
    transform: translateY(-2px);
}

.thumbnail-placeholder {
    width: 100%;
    height: 100%;
    background: var(--secondary-dark);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 0.25rem;
    font-size: 0.7rem;
    color: var(--muted-text);
}

.thumbnail-placeholder i {
    font-size: 1.2rem;
}

.details-section {
    padding: 1.75rem;
    height: 100%;
    display: flex;
    flex-direction: column;
}

.product-meta-info {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 1rem;
    flex-wrap: wrap;
}

.product-category-badge {
    background: rgba(0, 255, 157, 0.1);
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.7rem;
    color: var(--accent-green);
    font-weight: 600;
}

.product-sku {
    font-size: 0.7rem;
    color: var(--muted-text);
}

.product-title {
    font-size: 1.5rem;
    font-weight: 800;
    margin-bottom: 0.75rem;
    line-height: 1.3;
    color: var(--light-text);
}

.rating-section {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    flex-wrap: wrap;
    margin-bottom: 1.25rem;
}

.stars {
    color: #ffd700;
    font-size: 0.85rem;
}

.rating-count, .sold-count {
    font-size: 0.8rem;
    color: var(--muted-text);
}

.separator {
    color: var(--border-dark);
}

.price-section {
    display: flex;
    align-items: baseline;
    gap: 0.75rem;
    margin-bottom: 1.25rem;
    flex-wrap: wrap;
}

.current-price {
    font-size: 2rem;
    font-weight: 800;
    color: var(--accent-green);
}

.original-price {
    font-size: 1rem;
    color: var(--muted-text);
    text-decoration: line-through;
}

.discount-badge {
    background: rgba(0, 255, 157, 0.15);
    color: var(--accent-green);
    padding: 0.2rem 0.6rem;
    border-radius: 20px;
    font-size: 0.7rem;
    font-weight: 700;
}

.stock-status {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem 1rem;
    border-radius: 14px;
    margin-bottom: 1.25rem;
}

.stock-status.in-stock {
    background: rgba(0, 255, 157, 0.08);
    border-left: 3px solid var(--accent-green);
}

.stock-status.low-stock {
    background: rgba(255, 71, 87, 0.08);
    border-left: 3px solid #ff4757;
}

.stock-icon {
    font-size: 1.2rem;
}

.stock-status.in-stock .stock-icon {
    color: var(--accent-green);
}

.stock-status.low-stock .stock-icon {
    color: #ff4757;
}

.stock-info {
    flex: 1;
}

.stock-label {
    font-size: 0.75rem;
    color: var(--muted-text);
}

.stock-value {
    font-size: 0.85rem;
    font-weight: 600;
    display: block;
}

.specs-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 0.75rem;
    margin-bottom: 1.25rem;
}

.spec-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.6rem;
    background: rgba(255, 255, 255, 0.02);
    border-radius: 12px;
    border: 1px solid var(--border-dark);
}

.spec-icon {
    width: 32px;
    height: 32px;
    background: rgba(0, 255, 157, 0.1);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--accent-green);
    font-size: 0.9rem;
}

.spec-detail {
    flex: 1;
}

.spec-label {
    display: block;
    font-size: 0.65rem;
    color: var(--muted-text);
}

.spec-value {
    font-size: 0.8rem;
    font-weight: 600;
}

.description-section {
    margin-bottom: 1.25rem;
}

.description-title {
    font-size: 0.85rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: var(--light-text);
}

.description-text {
    font-size: 0.85rem;
    color: var(--muted-text);
    line-height: 1.6;
}

.action-buttons {
    margin-bottom: 1.25rem;
}

.btn-group-custom {
    display: flex;
    gap: 0.75rem;
    margin-bottom: 0.75rem;
}

.btn-add-to-cart, .btn-buy-now {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    padding: 0.85rem;
    border-radius: 14px;
    font-weight: 700;
    font-size: 0.9rem;
    text-decoration: none;
    transition: all 0.3s ease;
    cursor: pointer;
    border: none;
}

.btn-add-to-cart {
    background: var(--gradient-primary);
    color: #000;
}

.btn-add-to-cart:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
}

.btn-add-to-cart:disabled {
    opacity: 0.7;
    cursor: not-allowed;
    transform: none;
}

.btn-buy-now {
    background: transparent;
    border: 2px solid var(--accent-green);
    color: var(--accent-green);
}

.btn-buy-now:hover {
    background: rgba(0, 255, 157, 0.1);
    transform: translateY(-2px);
}

.btn-buy-now:disabled {
    opacity: 0.7;
    cursor: not-allowed;
    transform: none;
}

.btn-login-to-buy {
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    padding: 0.85rem;
    border-radius: 14px;
    background: var(--gradient-primary);
    color: #000;
    font-weight: 700;
    text-decoration: none;
    transition: all 0.3s ease;
}

.btn-login-to-buy:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
}

.btn-out-of-stock {
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    padding: 0.85rem;
    border-radius: 14px;
    background: rgba(255, 71, 87, 0.1);
    border: 1px solid rgba(255, 71, 87, 0.3);
    color: #ff6b8b;
    font-weight: 700;
    cursor: not-allowed;
}

.shipping-info {
    display: flex;
    justify-content: space-between;
    gap: 0.75rem;
    padding-top: 1rem;
    border-top: 1px solid var(--border-dark);
}

.shipping-item {
    flex: 1;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.7rem;
}

.shipping-item i {
    font-size: 1rem;
    color: var(--accent-green);
}

.shipping-item small {
    display: block;
    color: var(--muted-text);
}

.quick-view-footer {
    background: var(--secondary-dark);
    border-top: 1px solid var(--border-dark);
    padding: 1rem 1.75rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.footer-left {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.75rem;
    color: var(--muted-text);
}

.footer-right {
    display: flex;
    gap: 1rem;
}

.btn-view-detail {
    display: inline-flex;
    align-items: center;
    padding: 0.5rem 1rem;
    background: transparent;
    border: 1px solid var(--border-dark);
    border-radius: 10px;
    color: var(--light-text);
    text-decoration: none;
    font-size: 0.8rem;
    transition: all 0.3s ease;
}

.btn-view-detail:hover {
    border-color: var(--accent-green);
    color: var(--accent-green);
}

.btn-close-modal {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    background: transparent;
    border: none;
    color: var(--muted-text);
    font-size: 0.8rem;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-close-modal:hover {
    color: var(--light-text);
}

.modal-backdrop {
    background-color: rgba(10, 10, 15, 0.95) !important;
    backdrop-filter: blur(8px);
}

@keyframes modalSlideIn {
    from { opacity: 0; transform: translateY(-30px) scale(0.95); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}

.modal-dialog {
    animation: modalSlideIn 0.3s ease-out;
}

.modal-body::-webkit-scrollbar {
    width: 6px;
}

.modal-body::-webkit-scrollbar-track {
    background: var(--secondary-dark);
    border-radius: 10px;
}

.modal-body::-webkit-scrollbar-thumb {
    background: var(--accent-green);
    border-radius: 10px;
}

@media (max-width: 992px) {
    .gallery-section { padding: 1rem; }
    .main-product-image { height: 280px; }
    .thumbnail-gallery { flex-wrap: wrap; }
    .shipping-info { flex-wrap: wrap; }
    .shipping-item { flex: auto; min-width: calc(33% - 0.5rem); }
}

@media (max-width: 768px) {
    .btn-group-custom { flex-direction: column; }
    .specs-grid { grid-template-columns: 1fr; }
    .quick-view-footer { flex-direction: column; gap: 0.75rem; }
    .footer-right { width: 100%; justify-content: center; }
    .price-section { flex-wrap: wrap; }
    .current-price { font-size: 1.5rem; }
}

.light-mode .quick-view-modal { background: white; }
.light-mode .quick-view-header { background: linear-gradient(135deg, #f8f9ff, #f0f2ff); }
.light-mode .product-title, .light-mode .spec-value { color: #2d3a5e; }
.light-mode .details-section { background: white; }
.light-mode .spec-item { background: #f8f9ff; }
.light-mode .btn-view-detail { color: #2d3a5e; }
.light-mode .btn-view-detail:hover { color: #667eea; border-color: #667eea; }
</style>