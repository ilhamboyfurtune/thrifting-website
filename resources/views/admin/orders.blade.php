@extends('admin.layout')
@section('content')
<h1 class="h3 mb-4">Pesanan</h1>
<div class="row g-3 mb-4">
@foreach ($stat as $label => $nilai)<div class="col-6 col-lg-3"><div class="card h-100"><div class="card-body">{{ $label }}<div class="h4 mb-0">{{ $nilai }}</div></div></div></div>@endforeach
</div>
<div class="tk-chips">
<a href="{{ route('admin.orders.index') }}" class="{{ request('status') ? '' : 'on' }}">Semua</a>
@foreach (\App\Models\Order::STATUS as $s)<a href="{{ route('admin.orders.index', ['status' => $s]) }}" class="{{ request('status') === $s ? 'on' : '' }}">{{ ucfirst($s) }}</a>@endforeach
</div>
@forelse ($orders as $o)
    <div class="card mb-3"><div class="card-body">
        <strong>Pesanan #{{ $o->id }}</strong> · {{ $o->created_at->format('d/m/Y H:i') }}
        @include('shop._status')
        @foreach ($o->items as $i)<div>{{ $i->nama }} × {{ $i->qty }}</div>@endforeach
        <div>Total: Rp {{ number_format($o->total, 0, ',', '.') }}</div>
        <div>Kirim ke: {{ $o->alamat }} ({{ $o->telepon }})</div>
        <div>Pembeli: {{ $o->user->name }}</div>
        @if ($o->bukti)<a href="{{ route('orders.proof', $o) }}" target="_blank">Lihat bukti transfer</a>@else<div>Belum ada bukti transfer</div>@endif
        @if ($o->status === 'menunggu' && $o->bukti)
        <form method="POST" action="{{ route('admin.orders.reject', $o) }}" class="mt-2">@csrf @method('PATCH')<button class="btn btn-sm btn-outline-danger">Tolak bukti</button></form>
        @endif
        @if (\App\Models\Order::ALUR[$o->status])
        <form method="POST" action="{{ route('admin.orders.update', $o) }}" class="d-flex gap-2 mt-2 flex-wrap">@csrf @method('PATCH')
            @if ($o->status === 'diproses')<input name="resi" class="form-control w-auto" placeholder="No. resi (wajib jika dikirim)" aria-label="Nomor resi">@endif
            @foreach (\App\Models\Order::ALUR[$o->status] as $s)
                <button name="status" value="{{ $s }}" class="btn {{ $s === 'batal' ? 'btn-outline-danger' : 'btn-primary' }}" @disabled($s === 'diproses' && ! $o->bukti)>{{ ['diproses' => 'Terima pembayaran', 'dikirim' => 'Kirim', 'selesai' => 'Selesaikan', 'batal' => 'Batalkan'][$s] }}</button>
            @endforeach
        </form>
        @endif
    </div></div>
@empty
    <p>Belum ada pesanan.</p>
@endforelse
<h2 class="h4 mt-5">Pelanggan</h2>
<div class="table-responsive"><table class="table">
<tr><th>Nama</th><th>Email</th><th>Telepon</th><th>Pesanan</th></tr>
@foreach ($pelanggan as $u)<tr><td>{{ $u->name }}</td><td>{{ $u->email }}</td><td>{{ $u->telepon }}</td><td>{{ $u->orders_count }}</td></tr>@endforeach
</table></div>
@endsection
