<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventaris TEFA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">Inventaris TEFA</a>
            <div class="navbar-nav me-auto">
                @if (Auth::user()->role === 'admin')
                    <a class="nav-link text-white" href="{{ route('admin.dashboard') }}">Dashboard</a>
                    <a class="nav-link text-white" href="{{ route('admin.barang.index') }}">Barang</a>
                    <a class="nav-link text-white" href="{{ route('admin.peminjaman.index') }}">Peminjaman</a>
                    <a class="nav-link text-white" href="{{ route('admin.peminjam') }}">Data Peminjam</a>
                @else
                    <a class="nav-link text-white" href="{{ route('user.dashboard') }}">Dashboard</a>
                    <a class="nav-link text-white" href="{{ route('user.barang.index') }}">Katalog Barang</a>
                    <a class="nav-link text-white" href="{{ route('user.peminjaman.index') }}">Peminjaman Saya</a>
                @endif
            </div>
            <div class="navbar-nav">
                <span class="nav-link text-white">{{ Auth::user()->nama_peminjam }}</span>
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
