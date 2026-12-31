@extends('shop.layout')
@section('title', 'Profil')
@section('content')
<div class="tk">
<h1>Profil</h1>
<p class="tk-sub">Data ini dipakai untuk mengisi alamat saat checkout.</p>
@if (session('status'))<div class="alert alert-success">Perubahan disimpan.</div>@endif
@foreach (['default', 'updatePassword', 'userDeletion'] as $bag)@if ($errors->getBag($bag)->any())<div class="alert alert-danger">{{ $errors->getBag($bag)->first() }}</div>@endif @endforeach
<div class="row g-3">
<div class="col-lg-6"><form class="tk-box" method="POST" action="{{ route('profile.update') }}">@csrf @method('PATCH')
<h2 class="h5">Data diri</h2>
<label class="form-label mt-2" for="name">Nama</label><input class="form-control" id="name" name="name" type="text" value="{{ old('name', $user->name) }}">
<label class="form-label mt-2" for="email">Email</label><input class="form-control" id="email" name="email" type="email" value="{{ old('email', $user->email) }}">
<label class="form-label mt-2" for="telepon">Telepon</label><input class="form-control" id="telepon" name="telepon" type="text" value="{{ old('telepon', $user->telepon) }}">
<label class="form-label mt-2" for="alamat">Alamat</label><input class="form-control" id="alamat" name="alamat" type="text" value="{{ old('alamat', $user->alamat) }}">
<button class="tk-btn mt-3">Simpan</button></form></div>
<div class="col-lg-6"><form class="tk-box" method="POST" action="{{ route('password.update') }}">@csrf @method('PUT')
<h2 class="h5">Ganti password</h2>
<label class="form-label mt-2" for="current_password">Password sekarang</label><input class="form-control" id="current_password" name="current_password" type="password">
<label class="form-label mt-2" for="password">Password baru</label><input class="form-control" id="password" name="password" type="password">
<label class="form-label mt-2" for="password_confirmation">Ulangi password baru</label><input class="form-control" id="password_confirmation" name="password_confirmation" type="password">
<button class="tk-btn mt-3">Ganti password</button></form>
<details class="tk-box"><summary>Hapus akun</summary>
<form method="POST" action="{{ route('profile.destroy') }}">@csrf @method('DELETE')
<input class="form-control my-2" type="password" name="password" placeholder="Password" aria-label="Password" required>
<button class="btn btn-danger">Hapus akun permanen</button></form></details></div>
</div>
</div>
@endsection
