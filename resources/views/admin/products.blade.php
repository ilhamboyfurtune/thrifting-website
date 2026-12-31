@extends('admin.layout')
@section('content')
<div class="d-flex justify-content-between mb-3"><h3>Produk</h3><a class="btn btn-primary" href="{{ route('admin.products.create') }}">Tambah produk</a></div>
<form class="row g-2 mb-3">
    <div class="col-md-5"><input class="form-control" name="search" value="{{ request('search') }}" placeholder="Cari nama produk"></div>
    <div class="col-md-4"><select class="form-select" name="kategori">
        <option value="">Semua kategori</option>
        @foreach ($categories as $c)<option value="{{ $c->id }}" @selected(request('kategori') == $c->id)>{{ $c->nama }}</option>@endforeach
    </select></div>
    <div class="col-md-3"><button class="btn btn-dark w-100">Cari</button></div>
</form>
<div class="table-responsive"><table class="table table-bordered bg-white align-middle">
    <tr><th>Gambar</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr>
    @forelse ($products as $p)
    <tr>
        <td>@if ($p->gambar)<img src="{{ asset('storage/'.$p->gambar) }}" width="60" alt="{{ $p->nama }}">@endif</td>
        <td>{{ $p->nama }}</td><td>{{ $p->category->nama }}</td>
        <td>Rp {{ number_format($p->harga, 0, ',', '.') }}</td><td>{{ $p->stok }}</td>
        <td class="text-nowrap">
            <a class="btn btn-warning btn-sm" href="{{ route('admin.products.edit', $p) }}">Ubah</a>
            <form class="d-inline" method="POST" action="{{ route('admin.products.destroy', $p) }}" onsubmit="return confirm('Hapus produk ini?')">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Hapus</button></form>
        </td>
    </tr>
    @empty
    <tr><td colspan="6">Produk tidak ditemukan.</td></tr>
    @endforelse
</table></div>
{{ $products->links('pagination::bootstrap-5') }}
@endsection
