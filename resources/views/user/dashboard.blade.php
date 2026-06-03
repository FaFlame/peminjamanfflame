@extends('layouts.app')
@section('content')

<h4 class="mb-4">Dashboard — {{ Auth::user()->nama_peminjam }}</h4>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card text-white bg-warning h-100">
            <div class="card-body text-center">
                <div class="fs-2 fw-bold text-dark">{{ $totalDipinjam }}</div>
                <div class="text-dark fw-semibold">Sedang Dipinjam</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-success h-100">
            <div class="card-body text-center">
                <div class="fs-2 fw-bold">{{ $totalDikembalikan }}</div>
                <div class="fw-semibold">Sudah Dikembalikan</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-danger h-100">
            <div class="card-body text-center">
                <div class="fs-2 fw-bold">{{ $totalTerlambat }}</div>
                <div class="fw-semibold">Terlambat</div>
            </div>
        </div>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Riwayat Peminjaman Saya</h5>
    <a href="{{ route('user.peminjaman.create') }}" class="btn btn-primary btn-sm">+ Buat Peminjaman</a>
</div>

<table class="table table-bordered table-hover">
    <thead class="table-primary">
        <tr>
            <th>#</th>
            <th>Foto</th>
            <th>Barang</th>
            <th>Jumlah</th>
            <th>Tgl Pinjam</th>
            <th>Tgl Kembali</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($peminjaman as $i => $p)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>
                @if($p->barang->foto)
                    <img src="{{ asset('storage/' . $p->barang->foto) }}" width="50" class="rounded">
                @else
                    <span class="text-muted">-</span>
                @endif
            </td>
            <td>{{ $p->barang->nama_barang }}</td>
            <td>{{ $p->jumlah_pinjam }}</td>
            <td>{{ $p->tanggal_pinjam }}</td>
            <td>{{ $p->tanggal_kembali ?? '-' }}</td>
            <td>
                @if($p->status_peminjaman == 'Dipinjam')
                    <span class="badge bg-warning text-dark">Dipinjam</span>
                @elseif($p->status_peminjaman == 'Dikembalikan')
                    <span class="badge bg-success">Dikembalikan</span>
                @else
                    <span class="badge bg-danger">Terlambat</span>
                @endif
            </td>
            <td>
                <a href="{{ route('user.peminjaman.show', $p) }}" class="btn btn-info btn-sm">Detail</a>
            </td>
        </tr>
        @empty
        <tr><td colspan="8" class="text-center">Belum ada peminjaman.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
