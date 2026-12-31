@extends('admin.layout')
@section('content')
<h3>Galeri</h3>
<form method="POST" enctype="multipart/form-data" action="{{ route('admin.galleries.store') }}" class="card card-body mb-3 gap-2">@csrf
    <input class="form-control" name="judul" placeholder="Judul foto" required>
    <textarea class="form-control" name="deskripsi" placeholder="Keterangan"></textarea>
    <input type="file" class="form-control" name="gambar" accept="image/*" required>
    <button class="btn btn-primary">Unggah foto</button>
</form>
<form class="input-group mb-3"><input class="form-control" name="search" value="{{ request('search') }}" placeholder="Cari judul"><button class="btn btn-dark">Cari</button></form>
<div class="row g-3">
@foreach ($galleries as $g)
    <div class="col-md-4"><div class="card card-body gap-2">
        <img src="{{ asset('storage/'.$g->gambar) }}" alt="{{ $g->judul }}" class="w-100">
        <form method="POST" enctype="multipart/form-data" action="{{ route('admin.galleries.update', $g) }}" class="d-grid gap-2">@csrf @method('PUT')
            <input class="form-control" name="judul" value="{{ $g->judul }}" required>
            <textarea class="form-control" name="deskripsi">{{ $g->deskripsi }}</textarea>
            <input type="file" class="form-control" name="gambar" accept="image/*">
            <button class="btn btn-warning">Simpan</button>
        </form>
        <form method="POST" action="{{ route('admin.galleries.destroy', $g) }}" onsubmit="return confirm('Hapus foto ini?')" class="d-grid">@csrf @method('DELETE')<button class="btn btn-danger">Hapus</button></form>
    </div></div>
@endforeach
</div>
@endsection
