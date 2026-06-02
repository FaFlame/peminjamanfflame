@extends('layouts.app')

@section('title', 'Data Peralatan')
@section('page-title', 'Data Peralatan')
@section('page-subtitle', 'Kelola inventaris peralatan lab')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <span class="badge bg-primary">{{ $equipments->total() }} Total Peralatan</span>
        <a href="{{ route('equipments.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Tambah Peralatan
        </a>
    </div>

    <div class="card">
        <div class="card-header d-flex align-items-center">
            <i class="bi bi-tools me-2 text-primary"></i> Daftar Peralatan
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th class="ps-3">No</th>
                            <th>Gambar</th>
                            <th>Nama Alat</th>
                            <th>Kode</th>
                            <th>Stok</th>
                            <th>Deskripsi</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($equipments as $equipment)
                            <tr>
                                <td class="ps-3">
                                    {{ $loop->iteration + ($equipments->currentPage() - 1) * $equipments->perPage() }}</td>
                                <td>
                                    @if ($equipment->gambar)
                                        <img src="{{ asset('storage/' . $equipment->gambar) }}" class="rounded"
                                            width="50" height="50" style="object-fit:cover">
                                    @else
                                        <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                            style="width:50px;height:50px">
                                            <i class="bi bi-image text-muted"></i>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $equipment->nama_alat }}</div>
                                </td>
                                <td><span class="badge bg-secondary">{{ $equipment->kode_alat }}</span></td>
                                <td>
                                    <span class="badge {{ $equipment->stok > 0 ? 'bg-success' : 'bg-danger' }}">
                                        {{ $equipment->stok }} unit
                                    </span>
                                </td>
                                <td>
                                    <small class="text-muted">
                                        {{ Str::limit($equipment->deskripsi, 50) ?? '-' }}
                                    </small>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex gap-1 justify-content-center">
                                        <a href="{{ route('equipments.show', $equipment) }}"
                                            class="btn btn-info btn-sm text-white" title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('equipments.edit', $equipment) }}" class="btn btn-warning btn-sm"
                                            title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('equipments.destroy', $equipment) }}" method="POST"
                                            onsubmit="return confirm('Hapus peralatan ini?')">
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
                                <td colspan="7" class="text-center py-4 text-muted">
                                    <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                    Belum ada data peralatan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if ($equipments->hasPages())
            <div class="card-footer bg-white">
                {{ $equipments->links() }}
            </div>
        @endif
    </div>
@endsection
