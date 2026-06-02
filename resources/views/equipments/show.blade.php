@extends('layouts.app')

@section('title', 'Detail Peralatan')
@section('page-title', 'Detail Peralatan')
@section('page-subtitle', 'Informasi lengkap peralatan')

@section('content')
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body text-center p-4">
                    @if ($equipment->gambar)
                        <img src="{{ asset('storage/' . $equipment->gambar) }}" class="rounded mb-3"
                            style="max-width:100%; max-height:200px; object-fit:cover">
                    @else
                        <div class="bg-light rounded d-flex align-items-center justify-content-center mb-3"
                            style="height:150px">
                            <i class="bi bi-tools fs-1 text-muted"></i>
                        </div>
                    @endif
                    <h5 class="fw-bold">{{ $equipment->nama_alat }}</h5>
                    <span class="badge bg-secondary mb-2">{{ $equipment->kode_alat }}</span>
                    <div>
                        <span class="badge {{ $equipment->stok > 0 ? 'bg-success' : 'bg-danger' }} fs-6">
                            Stok: {{ $equipment->stok }} unit
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header"><i class="bi bi-info-circle me-2 text-info"></i> Informasi Peralatan</div>
                <div class="card-body p-4">
                    <p class="text-muted">{{ $equipment->deskripsi ?? 'Tidak ada deskripsi.' }}</p>
                    <div class="d-flex gap-2 mt-3">
                        <a href="{{ route('equipments.edit', $equipment) }}" class="btn btn-warning">
                            <i class="bi bi-pencil me-1"></i> Edit
                        </a>
                        <a href="{{ route('equipments.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><i class="bi bi-clock-history me-2"></i> Riwayat Peminjaman</div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th class="ps-3">Peminjam</th>
                                <th>Tgl Pinjam</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($loans as $loan)
                                <tr>
                                    <td class="ps-3">{{ $loan->user->nama }}</td>
                                    <td>{{ $loan->tanggal_pinjam->format('d/m/Y') }}</td>
                                    <td>
                                        <span
                                            class="badge {{ $loan->status === 'dipinjam' ? 'bg-warning text-dark' : 'bg-success' }}">
                                            {{ ucfirst($loan->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-3 text-muted">Belum ada riwayat peminjaman.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
