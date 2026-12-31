@extends('shop.layout')
@section('title', $product->nama)
@section('content')
<div class="container" style="padding-top:110px;padding-bottom:40px">
    <div class="row g-4">
        <div class="col-md-6"><img src="{{ asset('storage/'.$product->gambar) }}" alt="{{ $product->nama }}" class="img-fluid rounded"></div>
        <div class="col-md-6">
            <h1>{{ $product->nama }}</h1>
            <h3>Rp {{ number_format($product->harga, 0, ',', '.') }}</h3>
            <p>Kategori: {{ $product->category->nama }}<br>Ukuran: {{ $product->ukuran }}<br>Kondisi: {{ $product->kondisi }}<br>Stok: {{ $product->stok }}</p>
            <p>{{ $product->deskripsi }}</p>
            <a href="{{ route('produk.index') }}" class="btn btn-outline-primary">Kembali</a>
        </div>
    </div>
</div>
@endsection
