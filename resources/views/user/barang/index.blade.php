@extends('layouts.app')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Katalog Barang</h4>
        <a href="{{ route('user.peminjaman.index') }}" class="btn btn-primary">Peminjaman Saya</a>
    </div>

    <form method="GET" action="{{ route('user.barang.index') }}" class="mb-3">
        <div class="input-group" style="max-width:400px">
            <input type="text" name="search" class="form-control" placeholder="Cari barang..."
                value="{{ $search ?? '' }}">
            <button class="btn btn-outline-primary" type="submit">Cari</button>
            @if (!empty($search))
                <a href="{{ route('user.barang.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </div>
    </form>

    <div class="row">
        @forelse($barang as $b)
            <div class="col-md-3 mb-4">
                <div class="card h-100">
                    @if ($b->foto)
                        <img src="{{ asset('storage/' . $b->foto) }}" class="card-img-top" alt="{{ $b->nama_barang }}"
                            style="height: 200px; object-fit: cover;">
                    @else
                        <div class="card-img-top bg-light d-flex align-items-center justify-content-center"
                            style="height: 200px;">
                            <span class="text-muted">Tidak ada foto</span>
                        </div>
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $b->nama_barang }}</h5>
                        <p class="card-text">
                            <small>
                                <strong>Kategori:</strong> {{ $b->kategori_barang }}<br>
                                <strong>Stok:</strong> {{ $b->stok }}<br>
                                <strong>Kondisi:</strong> {{ $b->kondisi_barang }}
                            </small>
                        </p>
                        <a href="{{ route('user.barang.show', $b) }}" class="btn btn-sm btn-info">Lihat Detail</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center">
                    Tidak ada barang yang tersedia untuk dipinjam saat ini.
                </div>
            </div>
        @endforelse
    </div>
@endsection
