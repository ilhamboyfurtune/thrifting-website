@extends('shop.layout')
@section('title', 'Galeri')
@section('content')
<div class="tk">
<h1>Galeri</h1>
<p class="tk-sub">Klik foto untuk melihat ukuran penuh.</p>
<div class="row g-4 tk-gal">
@forelse ($galleries as $g)
    <figure class="col-sm-6 col-lg-4"><a href="{{ asset('storage/'.$g->gambar) }}" target="_blank"><img src="{{ asset('storage/'.$g->gambar) }}" alt="{{ $g->judul }}"></a><figcaption class="mt-2"><strong>{{ $g->judul }}</strong><br>{{ $g->deskripsi }}</figcaption></figure>
@empty <p>Belum ada foto.</p>
@endforelse
</div>
</div>
@endsection
