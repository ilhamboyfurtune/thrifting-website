-- ============================================================================
-- DATABASE: thrifting_db
-- Author: Ilham Boy Furtune
-- Description: Complete database for Thrifting E-Commerce Application
-- Version: 4.0.0
-- ============================================================================

-- ============================================================================
-- 1. CREATE DATABASE
-- ============================================================================

CREATE DATABASE IF NOT EXISTS thrifting_db;
USE thrifting_db;

-- ============================================================================
-- 2. TABLES
-- ============================================================================

-- --------------------------------------------
-- Table: users
-- Menyimpan data pengguna (admin & customer)
-- --------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    nama_lengkap VARCHAR(100),
    alamat TEXT,
    telepon VARCHAR(15),
    role ENUM('admin','customer') DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_username (username),
    INDEX idx_email (email),
    INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- --------------------------------------------
-- Table: produk
-- Menyimpan data produk thrifting
-- --------------------------------------------
CREATE TABLE IF NOT EXISTS produk (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    harga DECIMAL(10,2) NOT NULL,
    deskripsi TEXT,
    kategori ENUM('Kaos','Kemeja','Jaket','Celana','Dress','Hoodie','Sweater','Blazer','Rok','Aksesoris','Lainnya') DEFAULT 'Lainnya',
    ukuran VARCHAR(10),
    kondisi ENUM('baik','sangat baik','like new','baru') DEFAULT 'baik',
    gambar VARCHAR(255),
    stok INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_kategori (kategori),
    INDEX idx_harga (harga),
    INDEX idx_stok (stok),
    INDEX idx_kondisi (kondisi),
    FULLTEXT INDEX idx_search (nama, deskripsi)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- --------------------------------------------
-- Table: pesanan
-- Menyimpan data pesanan/order
-- --------------------------------------------
CREATE TABLE IF NOT EXISTS pesanan (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    nama_penerima VARCHAR(100) NOT NULL,
    telepon VARCHAR(15) NOT NULL,
    alamat TEXT NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    status ENUM('pending','diproses','dikirim','selesai','dibatalkan') DEFAULT 'pending',
    catatan TEXT,
    payment_method VARCHAR(50) DEFAULT NULL,
    payment_status ENUM('pending','pending_verification','verified','failed') DEFAULT 'pending',
    payment_code VARCHAR(100) DEFAULT NULL,
    payment_date DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_status (status),
    INDEX idx_payment_status (payment_status),
    INDEX idx_created_at (created_at),
    INDEX idx_payment_method (payment_method)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- --------------------------------------------
-- Table: detail_pesanan
-- Menyimpan detail item dalam pesanan
-- --------------------------------------------
CREATE TABLE IF NOT EXISTS detail_pesanan (
    id INT PRIMARY KEY AUTO_INCREMENT,
    pesanan_id INT NOT NULL,
    produk_id INT NOT NULL,
    jumlah INT NOT NULL,
    harga_satuan DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (pesanan_id) REFERENCES pesanan(id) ON DELETE CASCADE,
    FOREIGN KEY (produk_id) REFERENCES produk(id) ON DELETE CASCADE,
    INDEX idx_pesanan_id (pesanan_id),
    INDEX idx_produk_id (produk_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- --------------------------------------------
-- Table: wishlist
-- Menyimpan produk favorit pengguna
-- --------------------------------------------
CREATE TABLE IF NOT EXISTS wishlist (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    produk_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (produk_id) REFERENCES produk(id) ON DELETE CASCADE,
    UNIQUE KEY unique_wishlist (user_id, produk_id),
    INDEX idx_user_id (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- --------------------------------------------
-- Table: payment_confirmation
-- Menyimpan konfirmasi pembayaran dari customer
-- --------------------------------------------
CREATE TABLE IF NOT EXISTS payment_confirmation (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    payment_method VARCHAR(50) NOT NULL,
    payment_code VARCHAR(100) NOT NULL,
    payment_note TEXT,
    status ENUM('pending','verified','rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES pesanan(id) ON DELETE CASCADE,
    INDEX idx_order_id (order_id),
    INDEX idx_status (status),
    INDEX idx_payment_code (payment_code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- --------------------------------------------
-- Table: payment_logs
-- Menyimpan log aktivitas pembayaran
-- --------------------------------------------
CREATE TABLE IF NOT EXISTS payment_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    user_id INT NOT NULL,
    action VARCHAR(100) NOT NULL,
    details TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES pesanan(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_order_id (order_id),
    INDEX idx_user_id (user_id),
    INDEX idx_action (action),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- --------------------------------------------
-- Table: admin_notifications
-- Menyimpan notifikasi untuk admin
-- --------------------------------------------
CREATE TABLE IF NOT EXISTS admin_notifications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    type ENUM('payment','order','user','system','product') DEFAULT 'system',
    related_id INT DEFAULT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_type (type),
    INDEX idx_is_read (is_read),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- --------------------------------------------
-- Table: cart (Opsional - Database Cart)
-- Jika ingin pindah dari session ke database
-- --------------------------------------------
CREATE TABLE IF NOT EXISTS cart (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    produk_id INT NOT NULL,
    quantity INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (produk_id) REFERENCES produk(id) ON DELETE CASCADE,
    UNIQUE KEY unique_cart (user_id, produk_id),
    INDEX idx_user_id (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- --------------------------------------------
-- Table: voucher (Opsional - Untuk kode promo)
-- --------------------------------------------
CREATE TABLE IF NOT EXISTS voucher (
    id INT PRIMARY KEY AUTO_INCREMENT,
    code VARCHAR(50) UNIQUE NOT NULL,
    discount_type ENUM('percentage','fixed') DEFAULT 'percentage',
    discount_value DECIMAL(10,2) NOT NULL,
    min_purchase DECIMAL(10,2) DEFAULT 0,
    max_discount DECIMAL(10,2) DEFAULT NULL,
    usage_limit INT DEFAULT NULL,
    used_count INT DEFAULT 0,
    valid_from DATE NOT NULL,
    valid_until DATE NOT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_code (code),
    INDEX idx_is_active (is_active),
    INDEX idx_valid_until (valid_until)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- --------------------------------------------
-- Table: user_activity_log (Opsional - Log aktivitas user)
-- --------------------------------------------
CREATE TABLE IF NOT EXISTS user_activity_log (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    action VARCHAR(100) NOT NULL,
    ip_address VARCHAR(45),
    user_agent TEXT,
    details TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_action (action),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ============================================================================
-- 3. INSERT DATA DEFAULT
-- ============================================================================

-- --------------------------------------------
-- Insert Admin Default
-- Password: admin123 (MD5 hash)
-- --------------------------------------------
INSERT INTO users (username, password, email, nama_lengkap, role) 
VALUES ('ilhamboyfurtune', MD5('DIHAPUS'), 'Ilhamboyfurtune@gmail.com', 'Ilham Boy Furtune', 'admin')
ON DUPLICATE KEY UPDATE id=id;

-- --------------------------------------------
-- Insert Sample Customer (Optional)
-- --------------------------------------------
INSERT INTO users (username, password, email, nama_lengkap, telepon, alamat, role) 
VALUES ('customer1', MD5('customer123'), 'customer@example.com', 'John Doe', '081234567890', 'Jl. Contoh No. 123, Jakarta', 'customer')
ON DUPLICATE KEY UPDATE id=id;


-- --------------------------------------------
-- Insert 50 Sample Products
-- --------------------------------------------
INSERT INTO produk (nama, harga, deskripsi, kategori, ukuran, kondisi, gambar, stok) VALUES
('Kaos Vintage Band 90s', 85000, 'Kaos band rock tahun 90an original, bahan katun premium', 'Kaos', 'L', 'baik', 'produk1.jpg', 10),
('Jaket Denim Levis 501', 275000, 'Jaket denim Levis model klasik, kondisi sangat baik', 'Jaket', 'M', 'sangat baik', 'produk2.jpg', 5),
('Kemeja Flanel Kotak', 125000, 'Kemeja flanel kotak-kotak warna earth tone, bahan tebal', 'Kemeja', 'XL', 'like new', 'produk3.jpg', 8),
('Celana Chino Beige', 155000, 'Celana chino warna beige slim fit, cocok untuk casual', 'Celana', '32', 'sangat baik', 'produk4.jpg', 6),
('Dress Vintage Floral', 185000, 'Dress vintage motif bunga tahun 70an, bahan flowy', 'Dress', 'S', 'baik', 'produk5.jpg', 3),
('Hoodie Oversize Grey', 195000, 'Hoodie oversize grey washed, bahan fleece nyaman', 'Hoodie', 'XL', 'baik', 'produk6.jpg', 7),
('Jeans Bootcut Levis', 225000, 'Jeans bootcut levis denim asli, model klasik', 'Celana', '30', 'sangat baik', 'produk7.jpg', 4),
('Blazer Navy Vintage', 285000, 'Blazer navy vintage style klasik, bahan wool', 'Blazer', 'M', 'like new', 'produk8.jpg', 2),
('Kemeja Denim Shirt', 135000, 'Kemeja denim light blue, bisa dipakai sebagai outer', 'Kemeja', 'L', 'baik', 'produk9.jpg', 9),
('Kaos Polo Ralph', 175000, 'Kaos polo ralph lauren original, logo asli', 'Kaos', 'M', 'sangat baik', 'produk10.jpg', 5),
('Jaket Bomber Hitam', 245000, 'Jaket bomber kulit sintetis, model trendy', 'Jaket', 'L', 'baik', 'produk11.jpg', 6),
('Celana Jeans Ripped', 165000, 'Celana jeans ripped style, distressed look', 'Celana', '31', 'baik', 'produk12.jpg', 8),
('Sweater Cable Knit', 195000, 'Sweater cable knit wool, hangat dan nyaman', 'Sweater', 'M', 'sangat baik', 'produk13.jpg', 4),
('Kaos Graphic Vintage', 95000, 'Kaos graphic vintage tahun 80an, print masih bagus', 'Kaos', 'XL', 'baik', 'produk14.jpg', 12),
('Kemeja Linen Putih', 145000, 'Kemeja linen putih summer, bahan sejuk', 'Kemeja', 'L', 'like new', 'produk15.jpg', 5),
('Jaket Parka Army', 265000, 'Jaket parka army green, banyak kantong', 'Jaket', 'XL', 'baik', 'produk16.jpg', 3),
('Celana Cargo Hitam', 175000, 'Celana cargo hitam tactical, bahan kuat', 'Celana', '33', 'sangat baik', 'produk17.jpg', 7),
('Kaos Striped Breton', 105000, 'Kaos striped breton navy, gaya mariner', 'Kaos', 'M', 'baik', 'produk18.jpg', 9),
('Blazer Tweed Brown', 295000, 'Blazer tweed brown vintage, elegan', 'Blazer', 'L', 'like new', 'produk19.jpg', 2),
('Jaket Kulit Motor', 375000, 'Jaket kulit motor vintage, asli tahun 80an', 'Jaket', 'XL', 'baik', 'produk20.jpg', 1),
('Kemeja Safari Khaki', 155000, 'Kemeja safari khaki adventure style', 'Kemeja', 'M', 'sangat baik', 'produk21.jpg', 6),
('Celana Jogger Grey', 125000, 'Celana jogger grey sweatpants, nyaman dipakai', 'Celana', '30', 'baik', 'produk22.jpg', 10),
('Kaos Band Metal', 115000, 'Kaos band heavy metal, koleksi langka', 'Kaos', 'XL', 'baik', 'produk23.jpg', 4),
('Sweater Fair Isle', 225000, 'Sweater fair isle nordic, motif tradisional', 'Sweater', 'L', 'sangat baik', 'produk24.jpg', 3),
('Jaket Varsity College', 285000, 'Jaket varsity college style, warna bold', 'Jaket', 'M', 'like new', 'produk25.jpg', 2),
('Celana Formal Hitam', 185000, 'Celana formal hitam office, bahan wool', 'Celana', '32', 'sangat baik', 'produk26.jpg', 5),
('Kaos Pocket Tee', 75000, 'Kaos pocket tee basic, warna solid', 'Kaos', 'L', 'baik', 'produk27.jpg', 15),
('Kemeja Oxford Blue', 165000, 'Kemeja oxford blue formal, bisa untuk kerja', 'Kemeja', 'M', 'sangat baik', 'produk28.jpg', 7),
('Jaket Windbreaker', 195000, 'Jaket windbreaker waterproof, anti angin', 'Jaket', 'XL', 'baik', 'produk29.jpg', 4),
('Celana Denim Short', 95000, 'Celana denim shorts summer, pendek', 'Celana', '31', 'baik', 'produk30.jpg', 8),
('Sweater Hoodie Zip', 205000, 'Sweater hoodie zip up, praktis', 'Sweater', 'L', 'sangat baik', 'produk31.jpg', 6),
('Kaos Vintage Disney', 125000, 'Kaos vintage disney 90s, karakter klasik', 'Kaos', 'M', 'baik', 'produk32.jpg', 9),
('Blazer Checkered', 275000, 'Blazer checkered pattern, gaya preppy', 'Blazer', 'L', 'like new', 'produk33.jpg', 3),
('Jaket Corduroy Brown', 195000, 'Jaket corduroy brown vintage, bahan rib', 'Jaket', 'M', 'baik', 'produk34.jpg', 5),
('Celana Palazzo', 145000, 'Celana palazzo wanita flowy, bahan rayon', 'Celana', '29', 'sangat baik', 'produk35.jpg', 4),
('Kaos Musisi Legend', 135000, 'Kaos musisi legend vintage, print exclusive', 'Kaos', 'XL', 'baik', 'produk36.jpg', 6),
('Kemeja Hawaiian', 115000, 'Kemeja hawaiian tropical, motif cerah', 'Kemeja', 'L', 'sangat baik', 'produk37.jpg', 7),
('Jaket Sherpa Denim', 255000, 'Jaket sherpa denim warm, bagian dalam berbulu', 'Jaket', 'XL', 'baik', 'produk38.jpg', 3),
('Celana Wide Leg', 165000, 'Celana wide leg trendy, model kekinian', 'Celana', '30', 'sangat baik', 'produk39.jpg', 5),
('Sweater Turtleneck', 185000, 'Sweater turtleneck winter, hangat', 'Sweater', 'M', 'like new', 'produk40.jpg', 4),
('Kaos Anime Vintage', 155000, 'Kaos anime vintage 90s, karakter klasik', 'Kaos', 'L', 'baik', 'produk41.jpg', 8),
('Blazer Velvet Black', 325000, 'Blazer velvet black elegant, bahan mewah', 'Blazer', 'M', 'sangat baik', 'produk42.jpg', 2),
('Jaket Field Green', 215000, 'Jaket field green military, banyak detail', 'Jaket', 'L', 'baik', 'produk43.jpg', 4),
('Celana Corduroy', 135000, 'Celana corduroy brown, bahan tebal', 'Celana', '32', 'sangat baik', 'produk44.jpg', 6),
('Kaos Band Punk', 145000, 'Kaos band punk rock, attitude', 'Kaos', 'XL', 'baik', 'produk45.jpg', 5),
('Kemeja Work Shirt', 125000, 'Kemeja work shirt denim, gaya pekerja', 'Kemeja', 'L', 'sangat baik', 'produk46.jpg', 7),
('Jaket Puffer Silver', 295000, 'Jaket puffer silver winter, anti dingin', 'Jaket', 'XL', 'baik', 'produk47.jpg', 3),
('Celana Slacks Grey', 175000, 'Celana slacks grey office, formal', 'Celana', '31', 'like new', 'produk48.jpg', 4),
('Sweater Cardigan', 195000, 'Sweater cardigan knitted, kancing depan', 'Sweater', 'M', 'sangat baik', 'produk49.jpg', 5),
('Kaos Vintage Movie', 165000, 'Kaos vintage movie poster, film klasik', 'Kaos', 'L', 'baik', 'produk50.jpg', 6);


-- --------------------------------------------
-- Insert Sample Voucher (Optional)
-- --------------------------------------------
INSERT INTO voucher (code, discount_type, discount_value, min_purchase, max_discount, usage_limit, valid_from, valid_until) VALUES
('I1HAMG4NT3NG', 'percentage', 10, 300000, 50000, 100, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 30 DAY)),
('WELCOME10', 'percentage', 10, 100000, 25000, 50, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 90 DAY)),
('GRATISONGKIR', 'fixed', 20000, 200000, NULL, 200, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 14 DAY));


-- ============================================================================
-- 4. INDEXES & OPTIMIZATION (Additional Indexes for Performance)
-- ============================================================================

-- Additional indexes for better query performance
CREATE INDEX idx_pesanan_user_status ON pesanan(user_id, status);
CREATE INDEX idx_pesanan_created_status ON pesanan(created_at, status);
CREATE INDEX idx_produk_kategori_harga ON produk(kategori, harga);
CREATE INDEX idx_detail_pesanan_produk ON detail_pesanan(produk_id);
CREATE INDEX idx_users_role_created ON users(role, created_at);
CREATE INDEX idx_payment_confirmation_status ON payment_confirmation(status, created_at);
CREATE INDEX idx_admin_notifications_read_type ON admin_notifications(is_read, type, created_at);


-- ============================================================================
-- 5. STORED PROCEDURES (Optional - For common operations)
-- ============================================================================

DELIMITER //

-- Get sales summary for a date range
CREATE PROCEDURE GetSalesSummary(IN start_date DATE, IN end_date DATE)
BEGIN
    SELECT 
        DATE(created_at) as tanggal,
        COUNT(*) as jumlah_pesanan,
        COALESCE(SUM(total), 0) as total_penjualan
    FROM pesanan 
    WHERE DATE(created_at) BETWEEN start_date AND end_date 
        AND status = 'selesai'
    GROUP BY DATE(created_at)
    ORDER BY tanggal ASC;
END //

-- Get top selling products
CREATE PROCEDURE GetTopProducts(IN limit_count INT)
BEGIN
    SELECT 
        p.id,
        p.nama,
        p.kategori,
        COALESCE(SUM(dp.jumlah), 0) as total_terjual,
        COALESCE(SUM(dp.subtotal), 0) as total_pendapatan
    FROM produk p
    LEFT JOIN detail_pesanan dp ON p.id = dp.produk_id
    LEFT JOIN pesanan ps ON dp.pesanan_id = ps.id AND ps.status = 'selesai'
    GROUP BY p.id
    ORDER BY total_terjual DESC
    LIMIT limit_count;
END //

-- Update product stock after order
CREATE PROCEDURE UpdateProductStock(IN order_id INT)
BEGIN
    DECLARE done INT DEFAULT FALSE;
    DECLARE prod_id INT;
    DECLARE qty INT;
    DECLARE cur CURSOR FOR SELECT produk_id, jumlah FROM detail_pesanan WHERE pesanan_id = order_id;
    DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = TRUE;
    
    OPEN cur;
    read_loop: LOOP
        FETCH cur INTO prod_id, qty;
        IF done THEN
            LEAVE read_loop;
        END IF;
        UPDATE produk SET stok = stok - qty WHERE id = prod_id;
    END LOOP;
    CLOSE cur;
END //

DELIMITER ;


-- ============================================================================
-- 6. TRIGGERS (Optional - For automatic updates)
-- ============================================================================

DELIMITER //

-- Trigger: Auto update product stock after order status changes to 'selesai'
CREATE TRIGGER after_order_status_update
AFTER UPDATE ON pesanan
FOR EACH ROW
BEGIN
    IF NEW.status = 'selesai' AND OLD.status != 'selesai' THEN
        UPDATE produk p
        JOIN detail_pesanan dp ON p.id = dp.produk_id
        SET p.stok = p.stok - dp.jumlah
        WHERE dp.pesanan_id = NEW.id;
    END IF;
END //

-- Trigger: Auto log user registration
CREATE TRIGGER after_user_register
AFTER INSERT ON users
FOR EACH ROW
BEGIN
    INSERT INTO user_activity_log (user_id, action, ip_address, details)
    VALUES (NEW.id, 'register', USER(), CONCAT('User registered: ', NEW.username));
END //

DELIMITER ;


-- ============================================================================
-- 7. VIEWS (Optional - For easier reporting)
-- ============================================================================

-- View: Order summary with customer details
CREATE OR REPLACE VIEW view_order_summary AS
SELECT 
    p.id as order_id,
    p.created_at as order_date,
    u.nama_lengkap as customer_name,
    u.email as customer_email,
    u.telepon as customer_phone,
    p.total as order_total,
    p.status as order_status,
    p.payment_method,
    p.payment_status,
    COUNT(dp.id) as total_items,
    SUM(dp.jumlah) as total_quantity
FROM pesanan p
JOIN users u ON p.user_id = u.id
LEFT JOIN detail_pesanan dp ON p.id = dp.pesanan_id
GROUP BY p.id;

-- View: Monthly sales report
CREATE OR REPLACE VIEW view_monthly_sales AS
SELECT 
    YEAR(created_at) as year,
    MONTH(created_at) as month,
    DATE_FORMAT(created_at, '%Y-%m') as period,
    COUNT(*) as total_orders,
    COALESCE(SUM(total), 0) as total_revenue,
    AVG(total) as average_order_value
FROM pesanan
WHERE status = 'selesai'
GROUP BY YEAR(created_at), MONTH(created_at)
ORDER BY year DESC, month DESC;

-- View: Product performance
CREATE OR REPLACE VIEW view_product_performance AS
SELECT 
    pr.id,
    pr.nama,
    pr.kategori,
    pr.harga,
    pr.stok,
    COALESCE(SUM(dp.jumlah), 0) as total_sold,
    COALESCE(SUM(dp.subtotal), 0) as total_revenue,
    CASE 
        WHEN pr.stok = 0 THEN 'Out of Stock'
        WHEN pr.stok < 5 THEN 'Low Stock'
        ELSE 'In Stock'
    END as stock_status
FROM produk pr
LEFT JOIN detail_pesanan dp ON pr.id = dp.produk_id
LEFT JOIN pesanan ps ON dp.pesanan_id = ps.id AND ps.status = 'selesai'
GROUP BY pr.id;


-- ============================================================================
-- 8. FINAL VERIFICATION QUERIES
-- ============================================================================

-- Check all tables created
SELECT table_name, table_rows 
FROM information_schema.tables 
WHERE table_schema = 'thrifting_db' 
ORDER BY table_name;

-- Check admin user exists
SELECT id, username, email, role FROM users WHERE role = 'admin';

-- Check product count
SELECT COUNT(*) as total_products FROM produk;

-- ============================================================================
-- END OF SQL SCRIPT
-- ============================================================================