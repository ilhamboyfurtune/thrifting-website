<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['category_id', 'nama', 'harga', 'deskripsi', 'ukuran', 'kondisi', 'gambar', 'stok'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Pencarian dan filter: Product::filter($request->all())->paginate(12)
    public function scopeFilter(Builder $query, array $f): void
    {
        $query->when($f['search'] ?? null, fn ($q, $v) => $q->where('nama', 'like', "%{$v}%"))
            ->when($f['kategori'] ?? null, fn ($q, $v) => $q->where('category_id', $v))
            ->when($f['min_price'] ?? null, fn ($q, $v) => $q->where('harga', '>=', $v))
            ->when($f['max_price'] ?? null, fn ($q, $v) => $q->where('harga', '<=', $v));
    }
}
