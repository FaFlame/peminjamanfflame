@extends('layouts.app')
@section('content')
    <h4>Tambah Peminjaman</h4>
    <form action="{{ route('admin.peminjaman.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Peminjam</label>
            <select name="peminjam_id" class="form-select @error('peminjam_id') is-invalid @enderror">
                <option value="">-- Pilih Peminjam --</option>
                @foreach ($peminjam as $p)
                    <option value="{{ $p->id }}" {{ old('peminjam_id') == $p->id ? 'selected' : '' }}>
                        {{ $p->nama_peminjam }} - {{ $p->kelas }}
                    </option>
                @endforeach
            </select>
            @error('peminjam_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label>Barang</label>
            <select name="barang_id" class="form-select @error('barang_id') is-invalid @enderror">
                <option value="">-- Pilih Barang --</option>
                @foreach ($barang as $b)
                    <option value="{{ $b->id }}" {{ old('barang_id') == $b->id ? 'selected' : '' }}>
                        {{ $b->nama_barang }} (Stok: {{ $b->stok }})
                    </option>
                @endforeach
            </select>
            @error('barang_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label>Jumlah Pinjam</label>
            <input type="number" name="jumlah_pinjam" class="form-control @error('jumlah_pinjam') is-invalid @enderror"
                value="{{ old('jumlah_pinjam', 1) }}" min="1">
            @error('jumlah_pinjam')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label>Tanggal Pinjam</label>
            <input type="date" name="tanggal_pinjam" class="form-control @error('tanggal_pinjam') is-invalid @enderror"
                value="{{ old('tanggal_pinjam', date('Y-m-d')) }}">
            @error('tanggal_pinjam')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label>Tanggal Kembali <small class="text-muted">(opsional)</small></label>
            <input type="date" name="tanggal_kembali" class="form-control" value="{{ old('tanggal_kembali') }}">
        </div>
        <a href="{{ route('admin.peminjaman.index') }}" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
@endsection
