@extends('layouts.app')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Peminjaman Saya</h4>
        <a href="{{ route('user.peminjaman.create') }}" class="btn btn-primary">+ Buat Peminjaman Baru</a>
    </div>

    <form method="GET" action="{{ route('user.peminjaman.index') }}" class="mb-3">
        <div class="input-group" style="max-width:400px">
            <input type="text" name="search" class="form-control" placeholder="Cari barang atau status..."
                value="{{ $search ?? '' }}">
            <button class="btn btn-outline-primary" type="submit">Cari</button>
            @if (!empty($search))
                <a href="{{ route('user.peminjaman.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </div>
    </form>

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
                        @if ($p->barang->foto)
                            <img src="{{ asset('storage/' . $p->barang->foto) }}" width="60" class="rounded">
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>{{ $p->barang->nama_barang }}</td>
                    <td>{{ $p->jumlah_pinjam }}</td>
                    <td>{{ $p->tanggal_pinjam }}</td>
                    <td>{{ $p->tanggal_kembali ?? '-' }}</td>
                    <td>
                        @if ($p->status_peminjaman == 'Dipinjam')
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
                <tr>
                    <td colspan="8" class="text-center">
                        <div class="py-3">
                            <p class="mb-2">Belum ada peminjaman.</p>
                            <a href="{{ route('user.barang.index') }}" class="btn btn-primary btn-sm">Lihat Katalog
                                Barang</a>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
