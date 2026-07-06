<?php
session_start();

// ✅ PERBAIKI PATH INCLUDE
include dirname(__DIR__) . '/koneksi.php';

// Cek login dan role admin
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// ✅ CEK KONEKSI
if (!isset($koneksi) || !$koneksi) {
    die("Koneksi database gagal");
}

// Fungsi clean input
function clean_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Ambil parameter dengan validasi
$start_date = isset($_GET['start_date']) ? clean_input($_GET['start_date']) : date('Y-m-01');
$end_date = isset($_GET['end_date']) ? clean_input($_GET['end_date']) : date('Y-m-t');
$export_type = isset($_GET['export_type']) ? clean_input($_GET['export_type']) : 'sales';

// Validasi tanggal
if (!strtotime($start_date)) $start_date = date('Y-m-01');
if (!strtotime($end_date)) $end_date = date('Y-m-t');

// Set header untuk Excel
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment; filename="laporan_thrifting_' . date('Y-m-d') . '.xls"');
header('Cache-Control: max-age=0');

// Buat output buffer
ob_start();

echo "<html>";
echo "<head>";
echo "<meta charset='UTF-8'>";
echo "<title>Laporan Thrifting Store</title>";
echo "<style>";
echo "body { font-family: Arial, sans-serif; }";
echo "th { background-color: #00ff88; color: #0a1929; padding: 10px; }";
echo "td { padding: 8px; border-bottom: 1px solid #ddd; }";
echo ".total-row { background-color: #f0f0f0; font-weight: bold; }";
echo ".title { font-size: 18px; font-weight: bold; margin-bottom: 10px; }";
echo ".subtitle { font-size: 12px; color: #666; margin-bottom: 20px; }";
echo "</style>";
echo "</head>";
echo "<body>";

// Judul Laporan
echo "<div class='title'>THRIFTING STORE - LAPORAN PENJUALAN</div>";
echo "<div class='subtitle'>";
echo "Periode: " . date('d F Y', strtotime($start_date)) . " - " . date('d F Y', strtotime($end_date)) . "<br>";
echo "Dicetak: " . date('d F Y H:i:s') . "<br>";
echo "Dicetak oleh: " . htmlspecialchars($_SESSION['nama_lengkap']);
echo "</div>";

if ($export_type == 'sales') {
    // ==================== LAPORAN PENJUALAN ====================
    
    // Query data penjualan per hari
    $query = "SELECT 
                DATE(created_at) as tanggal,
                COUNT(*) as jumlah_pesanan,
                COALESCE(SUM(total), 0) as total_penjualan
              FROM pesanan 
              WHERE DATE(created_at) BETWEEN '$start_date' AND '$end_date' 
                AND status = 'selesai'
              GROUP BY DATE(created_at)
              ORDER BY tanggal ASC";
    $result = mysqli_query($koneksi, $query);
    
    // Query total keseluruhan
    $total_query = "SELECT 
                      COUNT(*) as total_orders,
                      COALESCE(SUM(total), 0) as grand_total,
                      SUM(dp.jumlah) as total_products_sold
                    FROM pesanan p
                    LEFT JOIN detail_pesanan dp ON p.id = dp.pesanan_id
                    WHERE DATE(p.created_at) BETWEEN '$start_date' AND '$end_date' 
                      AND p.status = 'selesai'";
    $total_result = mysqli_query($koneksi, $total_query);
    $totals = mysqli_fetch_assoc($total_result);
    
    echo "<table border='1' cellpadding='8' cellspacing='0' style='border-collapse: collapse; width: 100%;'>";
    
    // Header Laporan Penjualan Harian
    echo "<tr style='background-color: #00ff88;'>";
    echo "<th colspan='4' style='text-align: center; font-size: 14px;'>LAPORAN PENJUALAN HARIAN</th>";
    echo "</tr>";
    echo "<tr style='background-color: #e0e0e0;'>";
    echo "<th>No</th>";
    echo "<th>Tanggal</th>";
    echo "<th>Jumlah Pesanan</th>";
    echo "<th>Total Penjualan</th>";
    echo "</tr>";
    
    $no = 1;
    $total_pesanan = 0;
    $total_penjualan = 0;
    
    if(mysqli_num_rows($result) > 0) {
        while($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td align='center'>" . $no++ . "</td>";
            echo "<td>" . date('d/m/Y', strtotime($row['tanggal'])) . "</td>";
            echo "<td align='center'>" . number_format($row['jumlah_pesanan'], 0, ',', '.') . "</td>";
            echo "<td align='right'>Rp " . number_format($row['total_penjualan'], 0, ',', '.') . "</td>";
            echo "</tr>";
            $total_pesanan += $row['jumlah_pesanan'];
            $total_penjualan += $row['total_penjualan'];
        }
    } else {
        echo "<tr><td colspan='4' align='center'>Tidak ada data penjualan pada periode ini</td></tr>";
    }
    
    // Total Row
    echo "<tr class='total-row' style='background-color: #e0e0e0; font-weight: bold;'>";
    echo "<td colspan='2' align='right'><strong>TOTAL</strong></td>";
    echo "<td align='center'><strong>" . number_format($total_pesanan, 0, ',', '.') . "</strong></td>";
    echo "<td align='right'><strong>Rp " . number_format($total_penjualan, 0, ',', '.') . "</strong></td>";
    echo "</tr>";
    echo "</table>";
    
    echo "<br><br>";
    
    // Ringkasan Penjualan
    echo "<table border='1' cellpadding='8' cellspacing='0' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr style='background-color: #00ff88;'>";
    echo "<th colspan='2' style='text-align: center; font-size: 14px;'>RINGKASAN PENJUALAN</th>";
    echo "</tr>";
    echo "<tr><td style='width: 60%;'><strong>Total Pesanan Selesai</strong></td><td align='right'><strong>" . number_format($totals['total_orders'] ?? 0, 0, ',', '.') . "</strong></td></tr>";
    echo "<tr><td><strong>Total Produk Terjual</strong></td><td align='right'><strong>" . number_format($totals['total_products_sold'] ?? 0, 0, ',', '.') . "</strong></td></tr>";
    echo "<tr><td><strong>Total Pendapatan</strong></td><td align='right'><strong>Rp " . number_format($totals['grand_total'] ?? 0, 0, ',', '.') . "</strong></td></tr>";
    echo "<tr><td><strong>Rata-rata per Pesanan</strong></td><td align='right'><strong>Rp " . number_format(($totals['total_orders'] > 0 ? $totals['grand_total'] / $totals['total_orders'] : 0), 0, ',', '.') . "</strong></td></tr>";
    echo "</table>";
    
} elseif ($export_type == 'products') {
    // ==================== LAPORAN PRODUK TERLARIS ====================
    
    $query = "SELECT 
                p.id,
                p.nama,
                p.kategori,
                p.harga,
                p.stok,
                COALESCE(SUM(dp.jumlah), 0) as total_terjual,
                COALESCE(SUM(dp.subtotal), 0) as total_pendapatan
              FROM produk p
              LEFT JOIN detail_pesanan dp ON p.id = dp.produk_id
              LEFT JOIN pesanan ps ON dp.pesanan_id = ps.id AND ps.status = 'selesai'
              WHERE DATE(ps.created_at) BETWEEN '$start_date' AND '$end_date' OR ps.created_at IS NULL
              GROUP BY p.id
              ORDER BY total_terjual DESC";
    $result = mysqli_query($koneksi, $query);
    
    echo "<table border='1' cellpadding='8' cellspacing='0' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr style='background-color: #00ff88;'>";
    echo "<th colspan='7' style='text-align: center; font-size: 14px;'>LAPORAN PRODUK TERLARIS</th>";
    echo "</tr>";
    echo "<tr style='background-color: #e0e0e0;'>";
    echo "<th>No</th>";
    echo "<th>ID</th>";
    echo "<th>Nama Produk</th>";
    echo "<th>Kategori</th>";
    echo "<th>Harga</th>";
    echo "<th>Stok</th>";
    echo "<th>Terjual</th>";
    echo "<th>Pendapatan</th>";
    echo "</tr>";
    
    $no = 1;
    $total_terjual_all = 0;
    $total_pendapatan_all = 0;
    
    if(mysqli_num_rows($result) > 0) {
        while($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td align='center'>" . $no++ . "</td>";
            echo "<td align='center'>#" . str_pad($row['id'], 6, '0', STR_PAD_LEFT) . "</td>";
            echo "<td>" . htmlspecialchars($row['nama']) . "</td>";
            echo "<td>" . htmlspecialchars($row['kategori']) . "</td>";
            echo "<td align='right'>Rp " . number_format($row['harga'], 0, ',', '.') . "</td>";
            echo "<td align='center'>" . number_format($row['stok'], 0, ',', '.') . "</td>";
            echo "<td align='center'>" . number_format($row['total_terjual'], 0, ',', '.') . "</td>";
            echo "<td align='right'>Rp " . number_format($row['total_pendapatan'], 0, ',', '.') . "</td>";
            echo "</tr>";
            $total_terjual_all += $row['total_terjual'];
            $total_pendapatan_all += $row['total_pendapatan'];
        }
    } else {
        echo "<tr><td colspan='8' align='center'>Tidak ada data produk</td></tr>";
    }
    
    // Total Row
    echo "<tr class='total-row' style='background-color: #e0e0e0; font-weight: bold;'>";
    echo "<td colspan='6' align='right'><strong>TOTAL</strong></td>";
    echo "<td align='center'><strong>" . number_format($total_terjual_all, 0, ',', '.') . "</strong></td>";
    echo "<td align='right'><strong>Rp " . number_format($total_pendapatan_all, 0, ',', '.') . "</strong></td>";
    echo "</tr>";
    echo "</table>";
    
} elseif ($export_type == 'orders') {
    // ==================== LAPORAN DETAIL PESANAN ====================
    
    $query = "SELECT 
                p.id,
                p.created_at,
                u.nama_lengkap,
                u.email,
                p.total,
                p.status,
                COUNT(dp.id) as jumlah_produk
              FROM pesanan p
              JOIN users u ON p.user_id = u.id
              LEFT JOIN detail_pesanan dp ON p.id = dp.pesanan_id
              WHERE DATE(p.created_at) BETWEEN '$start_date' AND '$end_date'
              GROUP BY p.id
              ORDER BY p.created_at DESC";
    $result = mysqli_query($koneksi, $query);
    
    // Query total pesanan per status
    $status_query = "SELECT 
                      status,
                      COUNT(*) as jumlah
                    FROM pesanan
                    WHERE DATE(created_at) BETWEEN '$start_date' AND '$end_date'
                    GROUP BY status";
    $status_result = mysqli_query($koneksi, $status_query);
    
    echo "<table border='1' cellpadding='8' cellspacing='0' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr style='background-color: #00ff88;'>";
    echo "<th colspan='7' style='text-align: center; font-size: 14px;'>LAPORAN DETAIL PESANAN</th>";
    echo "</tr>";
    echo "<tr style='background-color: #e0e0e0;'>";
    echo "<th>No</th>";
    echo "<th>ID Pesanan</th>";
    echo "<th>Tanggal</th>";
    echo "<th>Customer</th>";
    echo "<th>Email</th>";
    echo "<th>Jumlah Produk</th>";
    echo "<th>Total</th>";
    echo "<th>Status</th>";
    echo "</tr>";
    
    $no = 1;
    $total_sales = 0;
    
    if(mysqli_num_rows($result) > 0) {
        while($row = mysqli_fetch_assoc($result)) {
            $status_badge = '';
            switch($row['status']) {
                case 'pending': $status_badge = 'Pending'; break;
                case 'diproses': $status_badge = 'Diproses'; break;
                case 'dikirim': $status_badge = 'Dikirim'; break;
                case 'selesai': $status_badge = 'Selesai'; break;
                case 'dibatalkan': $status_badge = 'Dibatalkan'; break;
                default: $status_badge = $row['status'];
            }
            
            echo "<tr>";
            echo "<td align='center'>" . $no++ . "</td>";
            echo "<td align='center'>#" . str_pad($row['id'], 6, '0', STR_PAD_LEFT) . "</td>";
            echo "<td>" . date('d/m/Y H:i', strtotime($row['created_at'])) . "</td>";
            echo "<td>" . htmlspecialchars($row['nama_lengkap']) . "</td>";
            echo "<td>" . htmlspecialchars($row['email']) . "</td>";
            echo "<td align='center'>" . $row['jumlah_produk'] . "</td>";
            echo "<td align='right'>Rp " . number_format($row['total'], 0, ',', '.') . "</td>";
            echo "<td>" . $status_badge . "</td>";
            echo "</tr>";
            
            if($row['status'] == 'selesai') {
                $total_sales += $row['total'];
            }
        }
    } else {
        echo "<tr><td colspan='8' align='center'>Tidak ada data pesanan pada periode ini</td></tr>";
    }
    
    // Total Row
    echo "<tr class='total-row' style='background-color: #e0e0e0; font-weight: bold;'>";
    echo "<td colspan='6' align='right'><strong>TOTAL PENDAPATAN (Pesanan Selesai)</strong></td>";
    echo "<td colspan='2' align='right'><strong>Rp " . number_format($total_sales, 0, ',', '.') . "</strong></td>";
    echo "</tr>";
    echo "</table>";
    
    echo "<br><br>";
    
    // Statistik Status Pesanan
    echo "<table border='1' cellpadding='8' cellspacing='0' style='border-collapse: collapse; width: 50%;'>";
    echo "<tr style='background-color: #00ff88;'>";
    echo "<th colspan='2' style='text-align: center; font-size: 14px;'>STATUS PESANAN</th>";
    echo "</tr>";
    echo "<tr style='background-color: #e0e0e0;'>";
    echo "<th>Status</th>";
    echo "<th>Jumlah</th>";
    echo "</tr>";
    
    $status_data = ['pending' => 0, 'diproses' => 0, 'dikirim' => 0, 'selesai' => 0, 'dibatalkan' => 0];
    while($status_row = mysqli_fetch_assoc($status_result)) {
        $status_data[$status_row['status']] = $status_row['jumlah'];
    }
    
    $status_labels = ['pending' => 'Pending', 'diproses' => 'Diproses', 'dikirim' => 'Dikirim', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan'];
    foreach($status_data as $key => $value) {
        echo "<tr>";
        echo "<td>" . $status_labels[$key] . "</td>";
        echo "<td align='center'>" . number_format($value, 0, ',', '.') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}

// Footer
echo "<br><br>";
echo "<div style='font-size: 10px; color: #999; text-align: center;'>";
echo "Laporan ini digenerate secara otomatis oleh sistem Thrifting Store<br>";
echo "Terima kasih telah menggunakan sistem kami.";
echo "</div>";

echo "</body>";
echo "</html>";

// Output buffer
ob_end_flush();
?>