@extends('shop.layout')
@section('title', 'Keranjang')
@section('content')
<div class="container py-5">
<h1 class="h3 mb-4">Keranjang</h1>
@if (session('ok'))<div class="alert alert-success">{{ session('ok') }}</div>@endif
@if ($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
@php $total = 0; @endphp
@forelse ($products as $p)
    @php $total += $p->harga * $cart[$p->id]; @endphp
    <div class="d-flex justify-content-between align-items-center border-bottom py-3 gap-3">
        <div><strong>{{ $p->nama }}</strong><br>{{ $cart[$p->id] }} × Rp {{ number_format($p->harga, 0, ',', '.') }}</div>
        <form method="POST" action="{{ route('cart.quantity', $p) }}" class="d-flex gap-2 ms-auto">@csrf @method('PATCH')
            <input type="number" name="qty" value="{{ $cart[$p->id] }}" min="1" max="{{ $p->stok }}" class="form-control" style="width:5rem" aria-label="Jumlah">
            <button class="btn btn-sm btn-outline-secondary">Ubah</button>
        </form>
        <form method="POST" action="{{ route('cart.remove', $p) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form>
    </div>
@empty
    <p>Keranjang masih kosong. <a href="{{ route('produk.index') }}">Lihat produk</a></p>
@endforelse
@if ($total)
    <p class="h5 my-4">Total: Rp {{ number_format($total, 0, ',', '.') }}</p>
    <form method="POST" action="{{ route('checkout') }}" style="max-width:32rem">@csrf
        <label class="form-label" for="telepon">Nomor telepon</label>
        <input class="form-control mb-3" id="telepon" name="telepon" value="{{ old('telepon', auth()->user()->telepon) }}" required>
        <label class="form-label" for="alamat">Alamat pengiriman</label>
        <textarea class="form-control mb-3" id="alamat" name="alamat" required>{{ old('alamat', auth()->user()->alamat) }}</textarea>
        <button class="btn btn-dark">Buat pesanan</button>
    </form>
@endif
</div>
@endsection
