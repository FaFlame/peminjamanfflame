@extends('layouts.app')

@section('title', 'Detail Pengguna')
@section('page-title', 'Detail Pengguna')
@section('page-subtitle', 'Informasi lengkap pengguna')

@section('content')
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body text-center p-4">
                    <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                        style="width:80px;height:80px">
                        <i class="bi bi-person-fill text-white fs-2"></i>
                    </div>
                    <h5 class="fw-bold">{{ $user->nama }}</h5>
                    <p class="text-muted small">{{ $user->email }}</p>
                    <span class="badge {{ $user->role === 'admin' ? 'bg-danger' : 'bg-primary' }} mb-3">
                        {{ ucfirst($user->role) }}
                    </span>
                    <div class="d-flex gap-2 justify-content-center">
                        <a href="{{ route('users.edit', $user) }}" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil me-1"></i> Edit
                        </a>
                        <a href="{{ route('users.index') }}" class="btn btn-secondary btn-sm">
                            <i class="bi bi-arrow-left me-1"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header"><i class="bi bi-clock-history me-2"></i> Riwayat Peminjaman</div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th class="ps-3">Peralatan</th>
                                <th>Jumlah</th>
                                <th>Tgl Pinjam</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($loans as $loan)
                                <tr>
                                    <td class="ps-3">{{ $loan->equipment->nama_alat }}</td>
                                    <td>{{ $loan->jumlah }} unit</td>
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
                                    <td colspan="4" class="text-center py-3 text-muted">Belum ada riwayat peminjaman.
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
