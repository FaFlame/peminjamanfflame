@extends('layouts.app')

@section('title', 'Data Peminjaman')
@section('page-title', 'Data Peminjaman')
@section('page-subtitle', 'Kelola transaksi peminjaman peralatan')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <span class="badge bg-primary">{{ $loans->total() }} Total Data</span>
        </div>
        <a href="{{ route('loans.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Tambah Peminjaman
        </a>
    </div>

    <div class="card">
        <div class="card-header d-flex align-items-center">
            <i class="bi bi-arrow-left-right me-2 text-primary"></i> Daftar Peminjaman
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th class="ps-3">No</th>
                            <th>Peminjam</th>
                            <th>Peralatan</th>
                            <th>Jumlah</th>
                            <th>Tgl Pinjam</th>
                            <th>Tgl Kembali</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($loans as $loan)
                            <tr>
                                <td class="ps-3">{{ $loop->iteration + ($loans->currentPage() - 1) * $loans->perPage() }}
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $loan->user->nama }}</div>
                                    <small class="text-muted">{{ $loan->user->email }}</small>
                                </td>
                                <td>
                                    <div>{{ $loan->equipment->nama_alat }}</div>
                                    <small class="text-muted">{{ $loan->equipment->kode_alat }}</small>
                                </td>
                                <td>{{ $loan->jumlah }}</td>
                                <td>{{ $loan->tanggal_pinjam->format('d/m/Y') }}</td>
                                <td>
                                    {{ $loan->tanggal_kembali ? $loan->tanggal_kembali->format('d/m/Y') : '-' }}
                                </td>
                                <td>
                                    @if ($loan->status === 'dipinjam')
                                        <span class="badge bg-warning text-dark">
                                            <i class="bi bi-clock me-1"></i>Dipinjam
                                        </span>
                                    @else
                                        <span class="badge bg-success">
                                            <i class="bi bi-check-lg me-1"></i>Dikembalikan
                                        </span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="d-flex gap-1 justify-content-center">
                                        {{-- Tombol Kembalikan --}}
                                        @if ($loan->status === 'dipinjam')
                                            <form action="{{ route('loans.kembalikan', $loan) }}" method="POST"
                                                onsubmit="return confirm('Tandai peralatan ini sebagai dikembalikan?')">
                                                @csrf @method('PATCH')
                                                <button class="btn btn-success btn-sm" title="Kembalikan">
                                                    <i class="bi bi-check-lg"></i>
                                                </button>
                                            </form>
                                        @endif

                                        <a href="{{ route('loans.show', $loan) }}" class="btn btn-info btn-sm text-white"
                                            title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('loans.edit', $loan) }}" class="btn btn-warning btn-sm"
                                            title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('loans.destroy', $loan) }}" method="POST"
                                            onsubmit="return confirm('Hapus data peminjaman ini?')">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-danger btn-sm" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">
                                    <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                    Belum ada data peminjaman.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if ($loans->hasPages())
            <div class="card-footer bg-white">
                {{ $loans->links() }}
            </div>
        @endif
    </div>
@endsection
