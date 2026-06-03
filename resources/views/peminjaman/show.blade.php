@extends('layouts.app')
@section('content')
    <h4>Detail Peminjaman</h4>
    <div class="card" style="max-width:600px">
        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th>Peminjam</th>
                    <td>{{ $peminjaman->peminjam->nama_peminjam }}</td>
                </tr>
                <tr>
                    <th>Kelas</th>
                    <td>{{ $peminjaman->peminjam->kelas }}</td>
                </tr>
                <tr>
                    <th>Barang</th>
                    <td>{{ $peminjaman->barang->nama_barang }}</td>
                </tr>
                <tr>
                    <th>Foto Barang</th>
                    <td>
                        @if ($peminjaman->barang->foto)
                            <img src="{{ asset('storage/' . $peminjaman->barang->foto) }}" width="100" class="rounded">
                        @else
                            <span class="text-muted">Tidak ada foto</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Jumlah Pinjam</th>
                    <td>{{ $peminjaman->jumlah_pinjam }}</td>
                </tr>
                <tr>
                    <th>Tanggal Pinjam</th>
                    <td>{{ $peminjaman->tanggal_pinjam }}</td>
                </tr>
                <tr>
                    <th>Tanggal Kembali</th>
                    <td>{{ $peminjaman->tanggal_kembali ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>
                        @if ($peminjaman->status_peminjaman == 'Dipinjam')
                            <span class="badge bg-warning text-dark">Dipinjam</span>
                        @elseif($peminjaman->status_peminjaman == 'Dikembalikan')
                            <span class="badge bg-success">Dikembalikan</span>
                        @else
                            <span class="badge bg-danger">Terlambat</span>
                        @endif
                    </td>
                </tr>
            </table>
            <a href="{{ route('admin.peminjaman.index') }}" class="btn btn-secondary">Kembali</a>
            <a href="{{ route('admin.peminjaman.edit', $peminjaman) }}" class="btn btn-warning">Edit</a>
        </div>
    </div>
@endsection
