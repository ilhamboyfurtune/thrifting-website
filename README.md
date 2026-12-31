# BoyFurtune Archive

Toko pakaian thrift berbasis Laravel (MVC), MySQL, dan Bootstrap.

## Fitur
- Pelanggan: registrasi, login, cari dan filter produk, keranjang, checkout, bukti transfer, riwayat pesanan, galeri, profil.
- Admin: kelola produk, kategori, galeri, pesanan, dan ringkasan penjualan.

## Pemasangan
1. `composer install` lalu `npm install && npm run build`
2. Salin `.env.example` ke `.env`, isi database, `ADMIN_PASSWORD`, dan `TOKO_REKENING`.
3. `php artisan key:generate`
4. `php artisan migrate --seed` lalu `php artisan storage:link`
5. `php artisan serve`

Login admin: `admin@thrift.test` dengan password `ADMIN_PASSWORD`.
