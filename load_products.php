<?php
include 'koneksi.php';

$page = isset($_GET['page']) ? intval($_GET['page']) : 2;
$category = isset($_GET['category']) ? clean_input($_GET['category']) : '';
$limit = 8;
$offset = ($page - 1) * $limit;

$query = "SELECT * FROM produk WHERE 1=1";
if(!empty($category)) {
    $query .= " AND kategori = '$category'";
}
$query .= " ORDER BY created_at DESC LIMIT $limit OFFSET $offset";

$result = mysqli_query($koneksi, $query);

if(mysqli_num_rows($result) > 0) {
    while($produk = mysqli_fetch_assoc($result)) {
        echo '
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="card product-card h-100">
                <div class="position-relative">
                    <img src="img/'.$produk['gambar'].'" 
                         class="card-img-top product-image" 
                         alt="'.$produk['nama'].'"
                         onerror="this.onerror=null; this.src=\'https://via.placeholder.com/400x400?text=Thrift+Product\'">
                    <span class="badge bg-'.($produk['kondisi'] == 'like new' ? 'success' : ($produk['kondisi'] == 'sangat baik' ? 'info' : 'secondary')).' position-absolute top-0 end-0 m-2">
                        '.ucfirst($produk['kondisi']).'
                    </span>
                </div>
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">'.$produk['nama'].'</h5>
                    <p class="card-text text-primary fw-bold h4 mb-3">
                        Rp '.number_format($produk['harga'], 0, ',', '.').'
                    </p>
                    <div class="mt-auto">
                        <div class="d-grid gap-2">
                            <a href="detail_produk.php?id='.$produk['id'].'" class="btn btn-outline-primary">Detail</a>
                            <a href="proses.php?aksi=tambah_keranjang&id='.$produk['id'].'" class="btn btn-primary">
                                <i class="fas fa-cart-plus me-1"></i>Keranjang
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>';
    }
} else {
    echo '<div class="col-12 text-center py-5 no-more-products">
            <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
            <p class="text-muted">Tidak ada produk lagi</p>
          </div>';
}
?>