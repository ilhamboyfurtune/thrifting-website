<?php
// FILE: payment_methods.php
// KONFIGURASI METODE PEMBAYARAN DENGAN LOGO GAMBAR

class PaymentMethods {
    
    // Data semua metode pembayaran dengan icon gambar
    public static function getAllMethods() {
        return [
            // ==================== QRIS ====================
            'qris' => [
                'id' => 'qris',
                'name' => 'QRIS',
                'icon' => '<img src="img/icons/qris.png" class="payment-icon-img" alt="QRIS" onerror="this.src=\'https://placehold.co/48x48?text=QRIS\'">',
                'icon_class' => 'qris-icon',
                'color' => '#4e73df',
                'description' => 'Scan QR - Semua e-wallet & bank',
                'instructions' => 'Scan QR Code di bawah untuk pembayaran',
                'account_name' => 'ILHAM BOY FURTUNE, ELEKTRONIK',
                'account_number' => 'ID1026476094507',
                'note' => 'SATU QRIS UNTUK SEMUA. Cek aplikasi penyelenggara di: www.aspi-qris.id',
                'minimum' => 10000,
                'maximum' => 10000000,
                'fee' => 0,
                'processing_time' => 'Instant',
                'is_ewallet' => false,
                'category' => 'digital',
                'qr_image' => 'qris.jpeg'
            ],
            
            // ==================== E-WALLET ====================
            // DANA
            'dana' => [
                'id' => 'dana',
                'name' => 'DANA',
                'icon' => '<img src="img/icons/dana.png" class="payment-icon-img" alt="DANA" onerror="this.src=\'https://placehold.co/48x48?text=DANA\'">',
                'icon_class' => 'dana-icon',
                'color' => '#00b894',
                'description' => '081385727874',
                'instructions' => 'Transfer ke nomor DANA berikut',
                'account_name' => 'ILHAM BOY FURTUNE',
                'account_number' => '081385727874',
                'note' => 'Pastikan nama penerima: ILHAM BOY FURTUNE',
                'minimum' => 10000,
                'maximum' => 5000000,
                'fee' => 0,
                'processing_time' => 'Instant',
                'is_ewallet' => true,
                'category' => 'ewallet'
            ],
            
            // GoPay
            'gopay' => [
                'id' => 'gopay',
                'name' => 'GoPay',
                'icon' => '<img src="img/icons/gopay.png" class="payment-icon-img" alt="GoPay" onerror="this.src=\'https://placehold.co/48x48?text=GoPay\'">',
                'icon_class' => 'gopay-icon',
                'color' => '#00a859',
                'description' => '081385727874',
                'instructions' => 'Transfer ke nomor GoPay berikut',
                'account_name' => 'ILHAM BOY FURTUNE',
                'account_number' => '081385727874',
                'note' => 'Gunakan fitur "Kirim Uang" di aplikasi Gojek',
                'minimum' => 10000,
                'maximum' => 5000000,
                'fee' => 0,
                'processing_time' => 'Instant',
                'is_ewallet' => true,
                'category' => 'ewallet'
            ],
            
            // ShopeePay
            'shopeepay' => [
                'id' => 'shopeepay',
                'name' => 'ShopeePay',
                'icon' => '<img src="img/icons/shopeepay.png" class="payment-icon-img" alt="ShopeePay" onerror="this.src=\'https://placehold.co/48x48?text=ShopeePay\'">',
                'icon_class' => 'shopeepay-icon',
                'color' => '#ff3e30',
                'description' => '081385727874',
                'instructions' => 'Transfer ke nomor ShopeePay berikut',
                'account_name' => 'ILHAM BOY FURTUNE',
                'account_number' => '081385727874',
                'note' => 'Gunakan fitur "Transfer ke Teman" di aplikasi Shopee',
                'minimum' => 10000,
                'maximum' => 5000000,
                'fee' => 0,
                'processing_time' => 'Instant',
                'is_ewallet' => true,
                'category' => 'ewallet'
            ],
            
            // OVO
            'ovo' => [
                'id' => 'ovo',
                'name' => 'OVO',
                'icon' => '<img src="img/icons/ovo.png" class="payment-icon-img" alt="OVO" onerror="this.src=\'https://placehold.co/48x48?text=OVO\'">',
                'icon_class' => 'ovo-icon',
                'color' => '#4a90e2',
                'description' => '081385727874',
                'instructions' => 'Transfer ke nomor OVO berikut',
                'account_name' => 'ILHAM BOY FURTUNE',
                'account_number' => '081385727874',
                'note' => 'Gunakan fitur "Transfer" di aplikasi OVO',
                'minimum' => 10000,
                'maximum' => 5000000,
                'fee' => 0,
                'processing_time' => 'Instant',
                'is_ewallet' => true,
                'category' => 'ewallet'
            ],
            
            // ==================== BANK TRANSFER ====================
            // SeaBank
            'seabank' => [
                'id' => 'seabank',
                'name' => 'SeaBank',
                'icon' => '<img src="img/icons/seabank.png" class="payment-icon-img bank-icon" alt="SeaBank" onerror="this.src=\'https://placehold.co/48x48?text=SeaBank\'">',
                'icon_class' => 'seabank-icon',
                'color' => '#0066cc',
                'description' => '901466765036',
                'instructions' => 'Transfer ke rekening SeaBank berikut',
                'account_name' => 'ILHAM BOY FURTUNE',
                'account_number' => '901466765036',
                'note' => 'Gunakan aplikasi SeaBank untuk transfer',
                'minimum' => 10000,
                'maximum' => 100000000,
                'fee' => 0,
                'processing_time' => 'Instant',
                'is_ewallet' => false,
                'category' => 'bank'
            ],
            
            // BRI
            'bri' => [
                'id' => 'bri',
                'name' => 'BRI',
                'icon' => '<img src="img/icons/bri.png" class="payment-icon-img bank-icon" alt="BRI" onerror="this.src=\'https://placehold.co/48x48?text=BRI\'">',
                'icon_class' => 'bri-icon',
                'color' => '#0066b3',
                'description' => '378201012360506',
                'instructions' => 'Transfer ke rekening BRI',
                'account_name' => 'ILHAM BOY FURTUNE',
                'account_number' => '378201012360506',
                'note' => 'Melalui ATM, Mobile Banking, atau Internet Banking BRI',
                'minimum' => 10000,
                'maximum' => 100000000,
                'fee' => 0,
                'processing_time' => '1-5 menit',
                'is_ewallet' => false,
                'category' => 'bank'
            ],
            
            // Bank Bjb
            'bjb' => [
                'id' => 'bjb',
                'name' => 'Bank Bjb',
                'icon' => '<img src="img/icons/bjb.png" class="payment-icon-img bank-icon" alt="Bank Bjb" onerror="this.src=\'https://placehold.co/48x48?text=BJB\'">',
                'icon_class' => 'bjb-icon',
                'color' => '#0033a0',
                'description' => '0153337901100',
                'instructions' => 'Transfer ke rekening Bank Bjb',
                'account_name' => 'ILHAM BOY FURTUNE',
                'account_number' => '0153337901100',
                'note' => 'Transfer via ATM, Mobile Banking, atau Internet Banking Bjb',
                'minimum' => 10000,
                'maximum' => 100000000,
                'fee' => 0,
                'processing_time' => '1-5 menit',
                'is_ewallet' => false,
                'category' => 'bank'
            ],
            
            // ==================== COD ====================
            'cod' => [
                'id' => 'cod',
                'name' => 'COD',
                'icon' => '<img src="img/icons/cod.png" class="payment-icon-img" alt="COD" onerror="this.src=\'https://placehold.co/48x48?text=COD\'">',
                'icon_class' => 'cod-icon',
                'color' => '#28a745',
                'description' => 'Bayar saat barang diterima',
                'instructions' => 'Bayar saat barang diterima',
                'account_name' => 'ILHAM BOY FURTUNE',
                'account_number' => 'COD',
                'note' => 'Tersedia untuk area tertentu. Biaya tambahan Rp 5.000',
                'minimum' => 10000,
                'maximum' => 500000,
                'fee' => 5000,
                'processing_time' => 'N/A',
                'is_ewallet' => false,
                'category' => 'cod'
            ]
        ];
    }
    
    // Get QR Code image path
    public static function getQRImage() {
        return 'img/qris.jpeg';
    }
    
    // Get metode pembayaran by ID
    public static function getMethod($methodId) {
        $methods = self::getAllMethods();
        return $methods[$methodId] ?? null;
    }
    
    // Get metode berdasarkan kategori
    public static function getMethodsByCategory($category) {
        $methods = self::getAllMethods();
        $filtered = [];
        
        foreach ($methods as $method) {
            if ($method['category'] === $category) {
                $filtered[] = $method;
            }
        }
        
        return $filtered;
    }
    
    // Generate instruksi pembayaran detail
    public static function getPaymentInstructions($methodId, $orderId, $amount) {
        $method = self::getMethod($methodId);
        if (!$method) return '';
        
        $instructions = [];
        $instructions[] = "<div class='alert alert-info'>";
        $instructions[] = "<h5 class='fw-bold mb-3'>{$method['icon']} Instruksi Pembayaran via {$method['name']}</h5>";
        
        if ($methodId === 'qris') {
            $instructions[] = "<ol class='mb-3'>";
            $instructions[] = "<li>Buka aplikasi e-wallet atau mobile banking Anda</li>";
            $instructions[] = "<li>Pilih fitur <strong>Scan QRIS / QR Code</strong></li>";
            $instructions[] = "<li>Scan QR Code yang muncul di halaman pembayaran</li>";
            $instructions[] = "<li>Periksa jumlah dan nama merchant: <strong>{$method['account_name']}</strong></li>";
            $instructions[] = "<li>Konfirmasi pembayaran</li>";
            $instructions[] = "</ol>";
            $instructions[] = "<div class='bg-light p-3 rounded mt-2'>";
            $instructions[] = "<strong>Merchant:</strong> {$method['account_name']}<br>";
            $instructions[] = "<strong>NMID:</strong> {$method['account_number']}<br>";
            $instructions[] = "<strong>Note:</strong> {$method['note']}";
            $instructions[] = "</div>";
            
        } elseif (in_array($methodId, ['dana', 'gopay', 'shopeepay', 'ovo'])) {
            $instructions[] = "<ol class='mb-3'>";
            $instructions[] = "<li>Buka aplikasi <strong>{$method['name']}</strong></li>";
            $instructions[] = "<li>Pilih menu <strong>Kirim Uang / Transfer</strong></li>";
            $instructions[] = "<li>Masukkan nomor: <strong>{$method['account_number']}</strong></li>";
            $instructions[] = "<li>Pastikan nama: <strong>{$method['account_name']}</strong></li>";
            $instructions[] = "<li>Masukkan jumlah: <strong>Rp " . number_format($amount, 0, ',', '.') . "</strong></li>";
            $instructions[] = "<li>Tambahkan keterangan: <strong>Order #" . str_pad($orderId, 6, '0', STR_PAD_LEFT) . "</strong></li>";
            $instructions[] = "<li>Konfirmasi transfer</li>";
            $instructions[] = "</ol>";
            
        } elseif (in_array($methodId, ['seabank', 'bri', 'bjb'])) {
            $bankNames = [
                'seabank' => 'SeaBank',
                'bri' => 'BRI',
                'bjb' => 'Bank Bjb'
            ];
            $bankName = $bankNames[$methodId] ?? $method['name'];
            
            $instructions[] = "<ol class='mb-3'>";
            $instructions[] = "<li>Buka aplikasi <strong>{$bankName}</strong> atau ATM terdekat</li>";
            $instructions[] = "<li>Pilih menu <strong>Transfer</strong></li>";
            $instructions[] = "<li>Masukkan nomor rekening: <strong>{$method['account_number']}</strong></li>";
            $instructions[] = "<li>Pastikan nama: <strong>{$method['account_name']}</strong></li>";
            $instructions[] = "<li>Masukkan jumlah: <strong>Rp " . number_format($amount, 0, ',', '.') . "</strong></li>";
            $instructions[] = "<li>Tambahkan berita transfer: <strong>Order #" . str_pad($orderId, 6, '0', STR_PAD_LEFT) . "</strong></li>";
            $instructions[] = "<li>Konfirmasi transfer</li>";
            $instructions[] = "</ol>";
            
        } elseif ($methodId === 'cod') {
            $instructions[] = "<ol class='mb-3'>";
            $instructions[] = "<li>Tidak perlu melakukan pembayaran sekarang</li>";
            $instructions[] = "<li>Siapkan uang tunai sebesar: <strong>Rp " . number_format($amount + $method['fee'], 0, ',', '.') . "</strong></li>";
            $instructions[] = "<li>Bayar ke kurir saat barang diterima</li>";
            $instructions[] = "<li>Pastikan cek barang terlebih dahulu sebelum membayar</li>";
            $instructions[] = "</ol>";
            $instructions[] = "<div class='alert alert-info small'>";
            $instructions[] = "Termasuk biaya layanan COD Rp " . number_format($method['fee'], 0, ',', '.');
            $instructions[] = "</div>";
        }
        
        $instructions[] = "</div>";
        $instructions[] = "<div class='text-center mt-3'>";
        $instructions[] = "<small class='text-muted'>Jika ada kendala, hubungi WhatsApp: 081385727874</small>";
        $instructions[] = "</div>";
        
        return implode('', $instructions);
    }
    
    // Generate QR code using local image
    public static function generateQRCode($orderId, $amount, $methodId = 'qris') {
        return "img/qris.jpeg";
    }
    
    // Validasi metode untuk jumlah tertentu
    public static function validateAmount($methodId, $amount) {
        $method = self::getMethod($methodId);
        if (!$method) return ['valid' => false, 'message' => 'Metode tidak valid'];
        
        if ($amount < $method['minimum']) {
            return [
                'valid' => false,
                'message' => 'Minimum pembayaran Rp ' . number_format($method['minimum'], 0, ',', '.')
            ];
        }
        
        if ($amount > $method['maximum']) {
            return [
                'valid' => false,
                'message' => 'Maksimum pembayaran Rp ' . number_format($method['maximum'], 0, ',', '.')
            ];
        }
        
        return ['valid' => true, 'message' => 'OK'];
    }
    
    // Hitung total termasuk biaya
    public static function calculateTotal($methodId, $amount) {
        $method = self::getMethod($methodId);
        if (!$method) return $amount;
        
        return $amount + $method['fee'];
    }
    
    // Format info metode untuk display
    public static function formatMethodInfo($methodId) {
        $method = self::getMethod($methodId);
        if (!$method) return '';
        
        $info = [];
        $info[] = "<div class='method-info d-flex align-items-center gap-3'>";
        $info[] = "<div class='method-icon'>{$method['icon']}</div>";
        $info[] = "<div>";
        $info[] = "<h6 class='mb-0'>{$method['name']}</h6>";
        $info[] = "<small class='text-muted'>{$method['description']}</small>";
        if ($method['fee'] > 0) {
            $info[] = "<div class='mt-1'><small class='text-warning'>";
            $info[] = "<i class='fas fa-info-circle'></i> Biaya: Rp " . number_format($method['fee'], 0, ',', '.');
            $info[] = "</small></div>";
        }
        $info[] = "</div></div>";
        
        return implode('', $info);
    }
    
    // Buat payment code unik
    public static function generatePaymentCode($orderId, $methodId) {
        $prefix = strtoupper(substr($methodId, 0, 3));
        $timestamp = date('YmdHis');
        $random = rand(1000, 9999);
        return $prefix . '-' . $timestamp . '-' . $orderId . '-' . $random;
    }
    
    // Get icon untuk kategori
    public static function getCategoryIcon($category) {
        $icons = [
            'digital' => 'fas fa-qrcode',
            'ewallet' => 'fas fa-wallet',
            'bank' => 'fas fa-university',
            'cod' => 'fas fa-truck'
        ];
        return $icons[$category] ?? 'fas fa-money-bill-wave';
    }
}
?>