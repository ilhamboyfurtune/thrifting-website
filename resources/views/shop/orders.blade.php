@extends('shop.layout')
@section('title', 'Pesanan saya')
@section('content')
<div class="tk">
@if (session('ok'))<div class="alert alert-success">{{ session('ok') }}</div>@endif
@if ($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
<h1>Pesanan saya</h1>
<p class="tk-sub">Pantau status pesananmu di sini.</p>
@forelse ($orders as $o)
    <div class="tk-box"><div>
        <strong>Pesanan #{{ $o->id }}</strong> · {{ $o->created_at->format('d/m/Y H:i') }}
        @include('shop._status')
        @foreach ($o->items as $i)<div>{{ $i->nama }} × {{ $i->qty }}</div>@endforeach
        <div>Total: Rp {{ number_format($o->total, 0, ',', '.') }}</div>
        <div>Kirim ke: {{ $o->alamat }} ({{ $o->telepon }})</div>
        @if ($o->resi)<div>No. resi: {{ $o->resi }}</div>@endif
        @if ($o->status === 'menunggu')
            <p class="mt-2 mb-2">Transfer ke: {{ config('toko.rekening') ?: 'hubungi admin untuk nomor rekening' }}</p>
            @if ($o->bukti)<p><a href="{{ route('orders.proof', $o) }}" target="_blank">Lihat bukti terkirim</a> (menunggu verifikasi)</p>@endif
            <form method="POST" action="{{ route('orders.pay', $o) }}" enctype="multipart/form-data" class="d-flex gap-2 flex-wrap">@csrf
                <input type="file" name="bukti" accept="image/*" class="form-control w-auto" aria-label="Bukti transfer" required>
                <button class="tk-btn">Kirim bukti</button>
            </form>
            @unless ($o->bukti)
            <form method="POST" action="{{ route('orders.cancel', $o) }}" class="mt-2">@csrf @method('PATCH')<button class="btn btn-sm btn-outline-danger">Batalkan pesanan</button></form>
            @endunless
        @endif
        @if ($o->status === 'dikirim')
            <form method="POST" action="{{ route('orders.receive', $o) }}" class="mt-2">@csrf @method('PATCH')<button class="btn btn-success">Pesanan diterima</button></form>
        @endif
    </div></div>
@empty
    <p>Belum ada pesanan. <a href="{{ route('produk.index') }}">Mulai belanja</a></p>
@endforelse
</div>
@endsection
