<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(GaleriSeeder::class);

        $password = env('ADMIN_PASSWORD');
        if (! $password) {
            throw new \RuntimeException('Isi ADMIN_PASSWORD di file .env dulu.');
        }

        User::firstOrNew(['email' => 'admin@thrift.test'])->forceFill([
            'name' => 'Ilham Boy Furtune',
            'password' => Hash::make($password),
            'role' => 'admin',
        ])->save();

        foreach (require __DIR__.'/data/products.php' as [$nama, $harga, $deskripsi, $kategori, $ukuran, $kondisi, $gambar, $stok]) {
            $category = Category::firstOrCreate(['nama' => $kategori]);

            Product::updateOrCreate(['nama' => $nama], [
                'category_id' => $category->id,
                'harga' => $harga,
                'deskripsi' => $deskripsi,
                'ukuran' => $ukuran,
                'kondisi' => $kondisi,
                'gambar' => $gambar,
                'stok' => $stok,
            ]);
        }
    }
}
