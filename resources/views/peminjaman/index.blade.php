@extends('layouts.app')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Data Peminjaman</h4>
        <a href="{{ route('admin.peminjaman.create') }}" class="btn btn-primary">+ Tambah Peminjaman</a>
    </div>

    <form method="GET" action="{{ route('admin.peminjaman.index') }}" class="mb-3">
        <div class="input-group" style="max-width:400px">
            <input type="text" name="search" class="form-control" placeholder="Cari peminjam, barang, status..."
                value="{{ $search ?? '' }}">
            <button class="btn btn-outline-primary" type="submit">Cari</button>
            @if (!empty($search))
                <a href="{{ route('admin.peminjaman.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </div>
    </form>

    <table class="table table-bordered table-hover">
        <thead class="table-primary">
            <tr>
                <th>#</th>
                <th>Foto</th>
                <th>Peminjam</th>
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
                            <img src="{{ asset('storage/' . $p->barang->foto) }}" width="50" class="rounded">
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>{{ $p->peminjam->nama_peminjam }}</td>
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
                        <a href="{{ route('admin.peminjaman.edit', $p) }}" class="btn btn-warning btn-sm">Edit</a>
                        <a href="{{ route('admin.peminjaman.show', $p) }}" class="btn btn-info btn-sm">Detail</a>
                        <form action="{{ route('admin.peminjaman.destroy', $p) }}" method="POST" class="d-inline"
                            onsubmit="return confirm('Hapus data ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center">Belum ada data peminjaman.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
