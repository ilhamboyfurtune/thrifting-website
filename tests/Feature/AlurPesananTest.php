<?php
namespace Tests\Feature;

use App\Models\{Category, Order, Product, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AlurPesananTest extends TestCase
{
    use RefreshDatabase;

    public function test_alur_lengkap(): void
    {
        Storage::fake('local');
        $p = Product::create(['category_id' => Category::create(['nama' => 'Jaket'])->id, 'nama' => 'Jaket A', 'harga' => 50000, 'stok' => 2]);
        $user = User::factory()->create();
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();
        $beli = ['alamat' => 'Jl. A', 'telepon' => '0812'];

        $this->actingAs($user)->post("/keranjang/{$p->id}", ['qty' => 9])->assertSessionHas("cart.{$p->id}", 2);
        $this->patch("/keranjang/{$p->id}", ['qty' => 1])->assertSessionHas("cart.{$p->id}", 1);
        foreach (['/', '/produk', "/produk/{$p->id}", '/keranjang'] as $url) $this->get($url)->assertOk();
        $this->post('/checkout', $beli)->assertRedirect('/pesanan');
        $this->assertSame(1, (int) $p->fresh()->stok);
        $o = Order::first();
        $this->get('/pesanan')->assertOk();
        $this->patch("/admin/orders/{$o->id}", ['status' => 'batal'])->assertForbidden();

        $this->actingAs($admin)->patch("/admin/orders/{$o->id}", ['status' => 'diproses']);
        $this->assertSame('menunggu', $o->fresh()->status);

        $file = UploadedFile::fake()->create('b.jpg', 10, 'image/jpeg');
        $this->actingAs($user)->post("/pesanan/{$o->id}/bayar", ['bukti' => $file])->assertSessionHasNoErrors();
        $this->patch("/pesanan/{$o->id}/batal");
        $this->assertSame('menunggu', $o->fresh()->status);

        $this->actingAs($admin)->get('/admin/orders')->assertOk();
        $this->patch("/admin/orders/{$o->id}", ['status' => 'diproses']);
        $this->patch("/admin/orders/{$o->id}", ['status' => 'dikirim'])->assertSessionHasErrors('resi');
        $this->patch("/admin/orders/{$o->id}", ['status' => 'dikirim', 'resi' => 'R1']);
        $this->actingAs($user)->patch("/pesanan/{$o->id}/terima");
        $this->assertSame('selesai', $o->fresh()->status);

        $this->post("/keranjang/{$p->id}");
        $this->post('/checkout', $beli);
        $baru = Order::latest('id')->first();
        $this->patch("/pesanan/{$baru->id}/batal");
        $this->assertSame(1, (int) $p->fresh()->stok);
        $this->actingAs(User::factory()->create())->patch("/pesanan/{$o->id}/terima")->assertForbidden();
        $this->actingAs($user)->delete('/profile', ['password' => 'password']);
        $this->assertNotNull($user->fresh());
    }

    public function test_semua_menu_bisa_dibuka(): void
    {
        foreach (['/', '/produk?kategori=x', '/galeri?search=a', '/info', '/login', '/register', '/forgot-password'] as $u) $this->get($u)->assertOk();
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();
        $this->actingAs($admin);
        foreach (['/profile', '/keranjang', '/pesanan', '/admin/products', '/admin/products/create', '/admin/categories', '/admin/galleries', '/admin/orders?status=batal'] as $u) $this->get($u)->assertOk();
    }

    public function test_foto_galeri_terpasang_sekali(): void
    {
        Storage::fake('public');
        $this->seed(\Database\Seeders\GaleriSeeder::class);
        $this->seed(\Database\Seeders\GaleriSeeder::class);
        $this->assertSame(13, \App\Models\Gallery::count());
        $this->get('/galeri')->assertOk()->assertSee('Saya saat mengerjakan proyek');
    }
}
