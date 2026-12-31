@extends('admin.layout')
@section('content')
<h3>{{ $product->exists ? 'Ubah' : 'Tambah' }} produk</h3>
<form method="POST" enctype="multipart/form-data" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" class="row g-3">
    @csrf
    @if ($product->exists) @method('PUT') @endif
    <div class="col-md-6"><label class="form-label">Nama</label><input class="form-control" name="nama" value="{{ old('nama', $product->nama) }}" required></div>
    <div class="col-md-6"><label class="form-label">Kategori</label><select class="form-select" name="category_id">
        @foreach ($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id', $product->category_id) == $c->id)>{{ $c->nama }}</option>@endforeach
    </select></div>
    <div class="col-md-3"><label class="form-label">Harga</label><input type="number" class="form-control" name="harga" value="{{ old('harga', $product->harga) }}" required></div>
    <div class="col-md-3"><label class="form-label">Stok</label><input type="number" class="form-control" name="stok" value="{{ old('stok', $product->stok ?? 1) }}" required></div>
    <div class="col-md-3"><label class="form-label">Ukuran</label><input class="form-control" name="ukuran" value="{{ old('ukuran', $product->ukuran) }}"></div>
    <div class="col-md-3"><label class="form-label">Kondisi</label><input class="form-control" name="kondisi" value="{{ old('kondisi', $product->kondisi ?? 'baik') }}" required></div>
    <div class="col-12"><label class="form-label">Deskripsi</label><textarea class="form-control" name="deskripsi">{{ old('deskripsi', $product->deskripsi) }}</textarea></div>
    <div class="col-12"><label class="form-label">Gambar</label><input type="file" class="form-control" name="gambar" accept="image/*"></div>
    <div class="col-12"><button class="btn btn-primary">Simpan</button> <a class="btn btn-secondary" href="{{ route('admin.products.index') }}">Batal</a></div>
</form>
@endsection
