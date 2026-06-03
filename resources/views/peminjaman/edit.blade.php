@extends('layouts.app')
@section('content')
    <h4>Edit Peminjaman</h4>
    <form action="{{ route('admin.peminjaman.update', $peminjaman) }}" method="POST">
        @csrf @method('PUT')

        <div class="mb-3">
            <label>Peminjam</label>
            <input type="text" class="form-control"
                value="{{ $peminjaman->peminjam->nama_peminjam }} - {{ $peminjaman->peminjam->kelas }}" disabled>
        </div>
        <div class="mb-3">
            <label>Barang</label>
            <input type="text" class="form-control" value="{{ $peminjaman->barang->nama_barang }}" disabled>
        </div>
        <div class="mb-3">
            <label>Jumlah Pinjam</label>
            <input type="text" class="form-control" value="{{ $peminjaman->jumlah_pinjam }}" disabled>
        </div>
        <div class="mb-3">
            <label>Tanggal Kembali</label>
            <input type="date" name="tanggal_kembali" class="form-control"
                value="{{ old('tanggal_kembali', $peminjaman->tanggal_kembali) }}">
        </div>
        <div class="mb-3">
            <label>Status Peminjaman</label>
            <select name="status_peminjaman" class="form-select">
                @foreach (['Dipinjam', 'Dikembalikan', 'Terlambat'] as $status)
                    <option value="{{ $status }}" {{ $peminjaman->status_peminjaman == $status ? 'selected' : '' }}>
                        {{ $status }}
                    </option>
                @endforeach
            </select>
        </div>
        <a href="{{ route('admin.peminjaman.index') }}" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-warning">Update</button>
    </form>
@endsection
