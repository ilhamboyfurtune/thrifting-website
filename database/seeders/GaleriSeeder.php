<?php
namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class GaleriSeeder extends Seeder
{
    public function run(): void
    {
        $foto = [
            'foto-01.jpg' => 'Admin: kelola kategori',
            'foto-02.jpg' => 'Admin: kelola produk',
            'foto-03.jpg' => 'Halaman registrasi',
            'foto-04.jpg' => 'Halaman login',
            'foto-05.jpg' => 'Halaman produk',
            'foto-06.jpg' => 'Halaman beranda',
            'foto-07.jpg' => 'Riwayat commit di GitHub',
            'foto-08.jpg' => 'Migrasi database dan menjalankan server',
            'foto-09.jpg' => 'Commit dan push kode',
            'foto-10.jpg' => 'Menulis kode di VS Code',
            'foto-11.jpg' => 'Menguji halaman produk',
            'foto-12.jpg' => 'Menguji halaman beranda',
            'foto-13.jpg' => 'Saya saat mengerjakan proyek',
        ];

        foreach ($foto as $file => $judul) {
            Storage::disk('public')->put("galeri/$file", file_get_contents(__DIR__."/data/galeri/$file"));
            Gallery::updateOrCreate(['gambar' => "galeri/$file"], ['judul' => $judul]);
        }
    }
}
