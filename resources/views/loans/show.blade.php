@extends('layouts.app')

@section('title', 'Detail Peminjaman')
@section('page-title', 'Detail Peminjaman')
@section('page-subtitle', 'Informasi lengkap transaksi peminjaman')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-info-circle me-2 text-info"></i> Detail Peminjaman #{{ $loan->id }}</span>
                    @if ($loan->status === 'dipinjam')
                        <span class="badge bg-warning text-dark">Dipinjam</span>
                    @else
                        <span class="badge bg-success">Dikembalikan</span>
                    @endif
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="text-muted small">Peminjam</label>
                            <div class="fw-semibold">{{ $loan->user->nama }}</div>
                            <small class="text-muted">{{ $loan->user->email }}</small>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">Peralatan</label>
                            <div class="fw-semibold">{{ $loan->equipment->nama_alat }}</div>
                            <small class="text-muted">{{ $loan->equipment->kode_alat }}</small>
                        </div>
                        <div class="col-md-4">
                            <label class="text-muted small">Jumlah</label>
                            <div class="fw-semibold">{{ $loan->jumlah }} unit</div>
                        </div>
                        <div class="col-md-4">
                            <label class="text-muted small">Tanggal Pinjam</label>
                            <div class="fw-semibold">{{ $loan->tanggal_pinjam->format('d F Y') }}</div>
                        </div>
                        <div class="col-md-4">
                            <label class="text-muted small">Tanggal Kembali</label>
                            <div class="fw-semibold">
                                {{ $loan->tanggal_kembali ? $loan->tanggal_kembali->format('d F Y') : '-' }}
                            </div>
                        </div>
                        @if ($loan->keterangan)
                            <div class="col-12">
                                <label class="text-muted small">Keterangan</label>
                                <div>{{ $loan->keterangan }}</div>
                            </div>
                        @endif
                    </div>

                    <hr>

                    <div class="d-flex gap-2">
                        @if ($loan->status === 'dipinjam')
                            <form action="{{ route('loans.kembalikan', $loan) }}" method="POST"
                                onsubmit="return confirm('Tandai sebagai dikembalikan?')">
                                @csrf @method('PATCH')
                                <button class="btn btn-success">
                                    <i class="bi bi-check-lg me-1"></i> Tandai Dikembalikan
                                </button>
                            </form>
                        @endif
                        <a href="{{ route('loans.edit', $loan) }}" class="btn btn-warning">
                            <i class="bi bi-pencil me-1"></i> Edit
                        </a>
                        <a href="{{ route('loans.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
