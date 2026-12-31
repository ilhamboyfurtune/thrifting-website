@extends('shop.layout')
@section('title', 'Keranjang')
@section('content')
<div class="tk">
@if (session('ok'))<div class="alert alert-success">{{ session('ok') }}</div>@endif
@if ($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
<h1>Keranjang</h1>
<p class="tk-sub">Periksa jumlah, lalu isi alamat pengiriman.</p>
@php $total = 0; @endphp
@forelse ($products as $p)
    @php $total += $p->harga * $cart[$p->id]; @endphp
    <div class="tk-box d-flex align-items-center gap-3 flex-wrap">
        <img class="tk-thumb" src="{{ asset('storage/'.$p->gambar) }}" alt="">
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
    <div class="tk-box mt-4"><p class="h4">Total: Rp {{ number_format($total, 0, ',', '.') }}</p>
    <form method="POST" action="{{ route('checkout') }}" >@csrf
        <label class="form-label" for="telepon">Nomor telepon</label>
        <input class="form-control mb-3" id="telepon" name="telepon" value="{{ old('telepon', auth()->user()->telepon) }}" required>
        <label class="form-label" for="alamat">Alamat pengiriman</label>
        <textarea class="form-control mb-3" id="alamat" name="alamat" required>{{ old('alamat', auth()->user()->alamat) }}</textarea>
        <button class="tk-btn w-100">Buat pesanan</button>
    </form>
    </div>
@endif
</div>
@endsection
