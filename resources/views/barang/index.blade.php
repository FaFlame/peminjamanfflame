@extends('layouts.app')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Data Barang</h4>
        <a href="{{ route('admin.barang.create') }}" class="btn btn-primary">+ Tambah Barang</a>
    </div>

    <form method="GET" action="{{ route('admin.barang.index') }}" class="mb-3">
        <div class="input-group" style="max-width:400px">
            <input type="text" name="search" class="form-control" placeholder="Cari nama, kategori, kondisi..."
                value="{{ $search ?? '' }}">
            <button class="btn btn-outline-primary" type="submit">Cari</button>
            @if (!empty($search))
                <a href="{{ route('admin.barang.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </div>
    </form>

    <table class="table table-bordered table-hover">
        <thead class="table-primary">
            <tr>
                <th>#</th>
                <th>Foto</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Kondisi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($barang as $i => $b)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>
                        @if ($b->foto)
                            <img src="{{ asset('storage/' . $b->foto) }}" width="60" class="rounded">
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>{{ $b->nama_barang }}</td>
                    <td>{{ $b->kategori_barang }}</td>
                    <td>{{ $b->stok }}</td>
                    <td>{{ $b->kondisi_barang }}</td>
                    <td>
                        <a href="{{ route('admin.barang.edit', $b) }}" class="btn btn-warning btn-sm">Edit</a>
                        <a href="{{ route('admin.barang.show', $b) }}" class="btn btn-info btn-sm">Detail</a>
                        <form action="{{ route('admin.barang.destroy', $b) }}" method="POST" class="d-inline"
                            onsubmit="return confirm('Hapus barang ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Belum ada data barang.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
