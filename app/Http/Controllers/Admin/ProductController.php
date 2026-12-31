<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::with('category')->filter($request->only('search', 'kategori'))
            ->latest('id')->paginate(10)->withQueryString();

        return view('admin.products', ['products' => $products, 'categories' => Category::orderBy('nama')->get()]);
    }

    public function create()
    {
        return $this->form(new Product);
    }

    public function store(Request $request)
    {
        Product::create($this->data($request));

        return redirect()->route('admin.products.index')->with('ok', 'Produk ditambahkan.');
    }

    public function edit(Product $product)
    {
        return $this->form($product);
    }

    public function update(Request $request, Product $product)
    {
        $lama = $product->gambar;
        $product->update($this->data($request));
        if ($lama && $lama !== $product->gambar) {
            Storage::disk('public')->delete($lama);
        }

        return redirect()->route('admin.products.index')->with('ok', 'Produk diperbarui.');
    }

    public function destroy(Product $product)
    {
        if ($product->gambar) {
            Storage::disk('public')->delete($product->gambar);
        }
        $product->delete();

        return back()->with('ok', 'Produk dihapus.');
    }

    private function form(Product $product)
    {
        return view('admin.product-form', ['product' => $product, 'categories' => Category::orderBy('nama')->get()]);
    }

    private function data(Request $request): array
    {
        $data = $request->validate([
            'nama' => 'required|string|max:150',
            'category_id' => 'required|exists:categories,id',
            'harga' => 'required|integer|min:0',
            'stok' => 'required|integer|min:0',
            'ukuran' => 'nullable|string|max:10',
            'kondisi' => 'required|string|max:50',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|max:8192',
        ]);
        unset($data['gambar']);
        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('produk', 'public');
        }

        return $data;
    }
}
