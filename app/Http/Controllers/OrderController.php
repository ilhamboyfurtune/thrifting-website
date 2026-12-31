<?php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function cart()
    {
        $products = Product::findMany(array_keys(session('cart', [])));
        // buang produk yang sudah dihapus admin
        $cart = array_intersect_key(session('cart', []), $products->keyBy('id')->all());
        session(['cart' => $cart]);
        return view('shop.cart', compact('cart', 'products'));
    }

    public function add(Request $request, Product $product)
    {
        if ($product->stok < 1) return back()->withErrors(['cart' => 'Stok habis.']);
        $qty = session("cart.{$product->id}", 0) + max(1, $request->integer('qty', 1));
        session()->put("cart.{$product->id}", min($qty, $product->stok));
        return redirect()->route('cart')->with('ok', 'Produk ada di keranjang.');
    }

    public function remove(Product $product)
    {
        session()->forget("cart.{$product->id}");
        return back();
    }

    public function checkout(Request $request)
    {
        $data = $request->validate(['alamat' => 'required|string|max:500', 'telepon' => 'required|string|max:20']);
        $cart = session('cart', []);
        if (! $cart) return back()->withErrors(['cart' => 'Keranjang kosong.']);

        DB::transaction(function () use ($cart, $data, $request) {
            $order = Order::create($data + ['user_id' => $request->user()->id]);
            $total = 0;
            foreach ($cart as $id => $qty) {
                $p = Product::lockForUpdate()->find($id);
                if (! $p || $p->stok < $qty) {
                    throw ValidationException::withMessages(['cart' => 'Stok '.($p->nama ?? 'produk').' tidak cukup. Hapus dari keranjang lalu coba lagi.']);
                }
                $p->decrement('stok', $qty);
                $order->items()->create(['product_id' => $p->id, 'nama' => $p->nama, 'harga' => $p->harga, 'qty' => $qty]);
                $total += $p->harga * $qty;
            }
            $order->update(['total' => $total]);
        });

        session()->forget('cart');
        return redirect()->route('orders')->with('ok', 'Pesanan dibuat.');
    }

    public function index(Request $request)
    {
        $orders = Order::with('items')->where('user_id', $request->user()->id)->latest('id')->get();
        return view('shop.orders', compact('orders'));
    }

    public function pay(Request $request, Order $order)
    {
        abort_unless($order->user_id == $request->user()->id && $order->status === 'menunggu', 403);
        $request->validate(['bukti' => 'required|image|mimes:jpg,jpeg,png|max:2048']);
        if ($order->bukti) Storage::disk('local')->delete($order->bukti);
        $order->update(['bukti' => $request->file('bukti')->store('bukti', 'local')]);
        return back()->with('ok', 'Bukti terkirim, menunggu verifikasi admin.');
    }

    // disk privat: hanya pemilik pesanan dan admin yang boleh melihat
    public function proof(Request $request, Order $order)
    {
        abort_unless($order->user_id == $request->user()->id || $request->user()->role === 'admin', 403);
        abort_unless($order->bukti, 404);
        return Storage::disk('local')->response($order->bukti);
    }

    public function cancel(Request $request, Order $order)
    {
        abort_unless($order->user_id == $request->user()->id, 403);
        $ok = $this->setStatus($order, 'batal', fn ($o) => $o->status === 'menunggu' && ! $o->bukti);
        return $ok ? back()->with('ok', 'Pesanan dibatalkan.') : back()->withErrors(['cart' => 'Pesanan tidak bisa dibatalkan.']);
    }

    public function manage()
    {
        $rupiah = 'Rp '.number_format(Order::whereIn('status', ['diproses', 'dikirim', 'selesai'])->sum('total'), 0, ',', '.');
        return view('admin.orders', [
            'orders' => Order::with('items', 'user')->when(request('status'), fn ($q, $s) => $q->where('status', $s))->latest('id')->get(),
            'stat' => [
                'Pendapatan' => $rupiah,
                'Total pesanan' => Order::count(),
                'Menunggu' => Order::where('status', 'menunggu')->count(),
                'Produk stok habis' => Product::where('stok', 0)->count(),
            ],
            'pelanggan' => User::where('role', '!=', 'admin')->withCount('orders')->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(Order::STATUS)],
            'resi' => 'required_if:status,dikirim|nullable|string|max:50',
        ]);
        $status = $data['status'];
        $ok = $this->setStatus($order, $status,
            fn ($o) => in_array($status, Order::ALUR[$o->status]) && ($status !== 'diproses' || $o->bukti),
            $status === 'dikirim' ? ['resi' => $data['resi']] : []);
        return $ok ? back()->with('ok', 'Pesanan diperbarui.') : back()->withErrors(['status' => 'Perubahan status tidak sesuai alur.']);
    }

    public function reject(Order $order)
    {
        abort_unless($order->status === 'menunggu' && $order->bukti, 403);
        Storage::disk('local')->delete($order->bukti);
        $order->update(['bukti' => null]);
        return back()->with('ok', 'Bukti ditolak, pelanggan bisa mengunggah ulang.');
    }

    public function receive(Request $request, Order $order)
    {
        abort_unless($order->user_id == $request->user()->id, 403);
        $ok = $this->setStatus($order, 'selesai', fn ($o) => $o->status === 'dikirim');
        return $ok ? back()->with('ok', 'Pesanan selesai.') : back()->withErrors(['status' => 'Pesanan belum dikirim.']);
    }

    public function quantity(Request $request, Product $product)
    {
        $qty = $request->validate(['qty' => 'required|integer|min:1'])['qty'];
        if (session()->has("cart.{$product->id}")) session()->put("cart.{$product->id}", min($qty, $product->stok));
        return back();
    }

    private function setStatus(Order $order, string $status, callable $boleh, array $extra = []): bool
    {
        return DB::transaction(function () use ($order, $status, $boleh, $extra) {
            $order = Order::lockForUpdate()->findOrFail($order->id);
            if (! $boleh($order)) return false;
            if ($status === 'batal') {
                foreach ($order->items as $item) {
                    Product::whereKey($item->product_id)->increment('stok', $item->qty);
                }
            }
            return $order->update($extra + ['status' => $status]);
        });
    }
}
