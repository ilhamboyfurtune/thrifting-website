<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::withCount('products')
            ->when($request->search, fn ($q, $v) => $q->where('nama', 'like', "%{$v}%"))
            ->orderBy('nama')->get();

        return view('admin.categories', ['categories' => $categories]);
    }

    public function store(Request $request)
    {
        Category::create($request->validate(['nama' => 'required|string|max:50|unique:categories,nama']));

        return back()->with('ok', 'Kategori ditambahkan.');
    }

    public function update(Request $request, Category $category)
    {
        $category->update($request->validate(['nama' => 'required|string|max:50|unique:categories,nama,'.$category->id]));

        return back()->with('ok', 'Kategori diperbarui.');
    }

    public function destroy(Category $category)
    {
        if ($category->products()->exists()) {
            return back()->withErrors('Kategori masih dipakai produk.');
        }
        $category->delete();

        return back()->with('ok', 'Kategori dihapus.');
    }
}
