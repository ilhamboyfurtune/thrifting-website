@extends('shop.layout')
@section('content')
<div class="container" style="padding-top:110px">
    <h2 class="section-title">Our Products</h2>
    <form class="row g-2 mb-4">
        <div class="col-md-4"><input name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari produk"></div>
        <div class="col-md-3"><select name="kategori" class="form-select">
            <option value="">Semua kategori</option>
            @foreach ($categories as $c)<option @selected(request('kategori') === $c->nama)>{{ $c->nama }}</option>@endforeach
        </select></div>
        <div class="col-md-2"><input type="number" name="max_price" value="{{ request('max_price') }}" class="form-control" placeholder="Harga maks"></div>
        <div class="col-md-2"><select name="sort" class="form-select">
            <option value="">Terbaru</option>
            <option value="murah" @selected(request('sort') === 'murah')>Termurah</option>
            <option value="mahal" @selected(request('sort') === 'mahal')>Termahal</option>
        </select></div>
        <div class="col-md-1"><button class="btn btn-primary w-100">Cari</button></div>
    </form>
    <div class="row g-4">
        @php($delay = 0)
        @forelse ($products as $p) @include('asli.kartu') @empty <p>Produk tidak ditemukan.</p> @endforelse
    </div>
    <div class="my-4">{{ $products->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
