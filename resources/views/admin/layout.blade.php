<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin BoyFurtune Archive</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark px-3">
    <span class="navbar-brand">Admin</span>
    <div class="d-flex gap-2">
        <a class="btn btn-outline-light btn-sm" href="{{ route('admin.products.index') }}">Produk</a>
        <a class="btn btn-outline-light btn-sm" href="{{ route('admin.categories.index') }}">Kategori</a>
        <a class="btn btn-outline-light btn-sm" href="{{ route('admin.galleries.index') }}">Galeri</a>
        <a class="btn btn-outline-light btn-sm" href="{{ route('home') }}">Lihat toko</a>
        <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-danger btn-sm">Keluar</button></form>
    </div>
</nav>
<main class="container py-4">
    @if (session('ok'))<div class="alert alert-success">{{ session('ok') }}</div>@endif
    @foreach ($errors->all() as $e)<div class="alert alert-danger">{{ $e }}</div>@endforeach
    @yield('content')
</main>
</body>
</html>
