@if ($o->status === 'batal')
<p class="text-danger fw-bold my-2">Pesanan dibatalkan</p>
@else
@php $ke = array_search($o->status, ['menunggu', 'diproses', 'dikirim', 'selesai']); @endphp
<ol class="tk-steps">@foreach (['Menunggu', 'Diproses', 'Dikirim', 'Selesai'] as $n => $label)<li class="{{ $n <= $ke ? 'on' : '' }}">{{ $label }}</li>@endforeach</ol>
@endif
