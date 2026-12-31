@extends('shop.layout')
@section('title', 'Produk')
@section('content')
<div class="tk">
@if (session('ok'))<div class="alert alert-success">{{ session('ok') }}</div>@endif
@if ($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
<h1>Koleksi thrift</h1>
<p class="tk-sub">{{ $products->total() }} produk ditemukan</p>
<div class="tk-chips">
    <a href="{{ route('produk.index', request()->except('kategori', 'page')) }}" class="{{ request('kategori') ? '' : 'on' }}">Semua</a>
    @foreach ($categories as $c)<a href="{{ route('produk.index', array_merge(request()->except('page'), ['kategori' => $c->nama])) }}" class="{{ request('kategori') === $c->nama ? 'on' : '' }}">{{ $c->nama }}</a>@endforeach
</div>
<form class="tk-box row g-2 mx-0">
    <input type="hidden" name="kategori" value="{{ request('kategori') }}">
    <div class="col-md-5"><input name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nama produk" aria-label="Cari"></div>
    <div class="col-md-3"><input type="number" min="0" name="max_price" value="{{ request('max_price') }}" class="form-control" placeholder="Harga maksimal" aria-label="Harga maksimal"></div>
    <div class="col-md-2"><select name="sort" class="form-select" aria-label="Urutkan">
        <option value="">Terbaru</option>
        <option value="murah" @selected(request('sort') === 'murah')>Termurah</option>
        <option value="mahal" @selected(request('sort') === 'mahal')>Termahal</option>
    </select></div>
    <div class="col-md-2"><button class="tk-btn w-100">Cari</button></div>
</form>
<div class="row g-4">
    @php $delay = 0; @endphp
    @forelse ($products as $p) @include('asli.kartu') @empty <p>Tidak ada yang cocok. <a href="{{ route('produk.index') }}">Hapus filter</a></p> @endforelse
</div>
<div class="my-4">{{ $products->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
