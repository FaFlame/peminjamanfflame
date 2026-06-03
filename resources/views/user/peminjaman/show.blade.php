@extends('layouts.app')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Detail Peminjaman</h4>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <th style="width: 200px;">Peminjam</th>
                            <td>{{ $peminjaman->peminjam->nama_peminjam }} - {{ $peminjaman->peminjam->kelas }}</td>
                        </tr>
                        <tr>
                            <th>Barang</th>
                            <td>{{ $peminjaman->barang->nama_barang }}</td>
                        </tr>
                        <tr>
                            <th>Kategori</th>
                            <td>{{ $peminjaman->barang->kategori_barang }}</td>
                        </tr>
                        <tr>
                            <th>Kondisi Barang</th>
                            <td>{{ $peminjaman->barang->kondisi_barang }}</td>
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
                </div>
            </div>
        </div>
        <div class="col-md-4">
            @if ($peminjaman->barang->foto)
                <div class="card">
                    <img src="{{ asset('storage/' . $peminjaman->barang->foto) }}" class="card-img-top" alt="{{ $peminjaman->barang->nama_barang }}">
                    <div class="card-body">
                        <p class="card-text text-muted small">Foto {{ $peminjaman->barang->nama_barang }}</p>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <div class="mt-3">
        <a href="{{ route('user.peminjaman.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
@endsection
