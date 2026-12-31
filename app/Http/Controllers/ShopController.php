<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Gallery;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function home()
    {
        return view('shop.home', [
            'produkBaru' => Product::with('category')->latest('id')->take(8)->get(),
            'pesananSelesai' => Order::where('status', 'selesai')->count(),
            'totalProduk' => Product::count(),
        ]);
    }

    public function index(Request $request)
    {
        $f = $request->validate([
            'search' => 'nullable|string|max:100',
            'kategori' => 'nullable|string|max:50',
            'max_price' => 'nullable|integer|min:0',
            'sort' => 'nullable|in:murah,mahal',
        ]);

        [$kolom, $arah] = match ($f['sort'] ?? null) {
            'murah' => ['harga', 'asc'],
            'mahal' => ['harga', 'desc'],
            default => ['id', 'desc'],
        };

        $products = Product::with('category')
            ->filter(['search' => $f['search'] ?? null, 'max_price' => $f['max_price'] ?? null])
            ->when($f['kategori'] ?? null, fn ($q, $nama) => $q->whereHas('category', fn ($c) => $c->where('nama', $nama)))
            ->orderBy($kolom, $arah)
            ->paginate(12)
            ->withQueryString();

        return view('shop.index', ['products' => $products, 'categories' => Category::orderBy('nama')->get()]);
    }

    public function galeri(Request $request)
    {
        $galleries = Gallery::when($request->string('search')->toString(), fn ($q, $v) => $q->where('judul', 'like', "%{$v}%"))
            ->latest('id')->get();

        return view('shop.galeri', compact('galleries'));
    }

    public function show(Product $product)
    {
        return view('shop.show', ['product' => $product]);
    }
}
