@extends('admin.layout')
@section('content')
<h3>Kategori</h3>
<form class="input-group mb-3"><input class="form-control" name="search" value="{{ request('search') }}" placeholder="Cari kategori"><button class="btn btn-dark">Cari</button></form>
<form method="POST" action="{{ route('admin.categories.store') }}" class="input-group mb-4">@csrf<input class="form-control" name="nama" placeholder="Nama kategori baru" required><button class="btn btn-primary">Tambah</button></form>
@foreach ($categories as $c)
<div class="d-flex gap-2 mb-2">
    <form method="POST" action="{{ route('admin.categories.update', $c) }}" class="input-group">@csrf @method('PUT')
        <input class="form-control" name="nama" value="{{ $c->nama }}" required>
        <span class="input-group-text">{{ $c->products_count }} produk</span>
        <button class="btn btn-warning">Simpan</button>
    </form>
    <form method="POST" action="{{ route('admin.categories.destroy', $c) }}" onsubmit="return confirm('Hapus kategori ini?')">@csrf @method('DELETE')<button class="btn btn-danger">Hapus</button></form>
</div>
@endforeach
@endsection
