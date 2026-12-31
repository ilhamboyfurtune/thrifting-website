@extends('shop.layout')
@section('title', 'Galeri')
@section('content')
<div class="container" style="padding-top:110px;padding-bottom:40px">
    <h2 class="section-title">Galeri</h2>
    <div class="row g-4">
        @forelse ($galleries as $g)
            <div class="col-md-4">
                <img src="{{ asset('storage/'.$g->gambar) }}" alt="{{ $g->judul }}" class="w-100 rounded" style="aspect-ratio:4/3;object-fit:cover">
                <h5 class="mt-2">{{ $g->judul }}</h5>
                <p>{{ $g->deskripsi }}</p>
            </div>
        @empty
            <p>Belum ada foto.</p>
        @endforelse
    </div>
</div>
@endsection
