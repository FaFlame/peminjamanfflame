@extends('layouts.app')
@section('content')
    <h4>Edit Barang</h4>
    <form action="{{ route('admin.barang.update', $barang) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Nama Barang</label>
            <input type="text" name="nama_barang" class="form-control @error('nama_barang') is-invalid @enderror"
                value="{{ old('nama_barang', $barang->nama_barang) }}">
            @error('nama_barang')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label>Kategori Barang</label>
            <input type="text" name="kategori_barang" class="form-control @error('kategori_barang') is-invalid @enderror"
                value="{{ old('kategori_barang', $barang->kategori_barang) }}">
            @error('kategori_barang')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label>Stok</label>
            <input type="number" name="stok" class="form-control @error('stok') is-invalid @enderror"
                value="{{ old('stok', $barang->stok) }}" min="0">
            @error('stok')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label>Kondisi Barang</label>
            <input type="text" name="kondisi_barang" class="form-control @error('kondisi_barang') is-invalid @enderror"
                value="{{ old('kondisi_barang', $barang->kondisi_barang) }}">
            @error('kondisi_barang')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label>Foto Barang</label><br>
            @if ($barang->foto)
                <img src="{{ asset('storage/' . $barang->foto) }}" width="80" class="mb-2 rounded"><br>
            @endif
            <input type="file" name="foto" class="form-control" accept="image/*">
            <small class="text-muted">Kosongkan jika tidak ingin mengubah foto.</small>
        </div>
        <a href="{{ route('admin.barang.index') }}" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-warning">Update</button>
    </form>
@endsection
