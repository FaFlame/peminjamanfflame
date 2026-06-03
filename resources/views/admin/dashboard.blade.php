@extends('layouts.app')
@section('content')
    <h4 class="mb-4">Dashboard Admin</h4>

    {{-- Statistik Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-md-2">
            <div class="card text-white bg-primary h-100">
                <div class="card-body text-center">
                    <div class="fs-2 fw-bold">{{ $totalBarang }}</div>
                    <div>Total Barang</div>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card text-white bg-secondary h-100">
                <div class="card-body text-center">
                    <div class="fs-2 fw-bold">{{ $totalPeminjam }}</div>
                    <div>Total Peminjam</div>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card text-white bg-warning h-100">
                <div class="card-body text-center">
                    <div class="fs-2 fw-bold text-dark">{{ $totalDipinjam }}</div>
                    <div class="text-dark">Dipinjam</div>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card text-white bg-success h-100">
                <div class="card-body text-center">
                    <div class="fs-2 fw-bold">{{ $totalDikembalikan }}</div>
                    <div>Dikembalikan</div>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card text-white bg-danger h-100">
                <div class="card-body text-center">
                    <div class="fs-2 fw-bold">{{ $totalTerlambat }}</div>
                    <div>Terlambat</div>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card text-white bg-dark h-100">
                <div class="card-body text-center">
                    <div class="fs-2 fw-bold">{{ $stokHabis }}</div>
                    <div>Stok Habis</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Peminjaman Terbaru --}}
    <h5>Peminjaman Terbaru</h5>
    <table class="table table-bordered table-hover">
        <thead class="table-primary">
            <tr>
                <th>#</th>
                <th>Peminjam</th>
                <th>Barang</th>
                <th>Jumlah</th>
                <th>Tgl Pinjam</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($peminjamTerbaru as $i => $p)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $p->peminjam->nama_peminjam }}</td>
                    <td>{{ $p->barang->nama_barang }}</td>
                    <td>{{ $p->jumlah_pinjam }}</td>
                    <td>{{ $p->tanggal_pinjam }}</td>
                    <td>
                        @if ($p->status_peminjaman == 'Dipinjam')
                            <span class="badge bg-warning text-dark">Dipinjam</span>
                        @elseif($p->status_peminjaman == 'Dikembalikan')
                            <span class="badge bg-success">Dikembalikan</span>
                        @else
                            <span class="badge bg-danger">Terlambat</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Belum ada data.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
