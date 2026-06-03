@extends('layouts.app')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Buat Peminjaman Baru</h4>
    </div>

    <div class="row">
        <div class="col-md-8">
            <form action="{{ route('user.peminjaman.store') }}" method="POST">
                @csrf
                <div class="card">
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Peminjam</label>
                            <input type="text" class="form-control" value="{{ Auth::user()->nama_peminjam }} - {{ Auth::user()->kelas }}" disabled>
                            <small class="text-muted">Data peminjam terisi otomatis</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Barang</label>
                            <select name="barang_id" class="form-select @error('barang_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Barang --</option>
                                @foreach ($barang as $b)
                                    <option value="{{ $b->id }}" {{ old('barang_id') == $b->id ? 'selected' : '' }}>
                                        {{ $b->nama_barang }} (Stok: {{ $b->stok }}) - {{ $b->kategori_barang }}
                                    </option>
                                @endforeach
                            </select>
                            @error('barang_id')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jumlah Pinjam</label>
                            <input type="number" name="jumlah_pinjam" class="form-control @error('jumlah_pinjam') is-invalid @enderror"
                                value="{{ old('jumlah_pinjam', 1) }}" min="1" required>
                            @error('jumlah_pinjam')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tanggal Pinjam</label>
                            <input type="date" name="tanggal_pinjam" class="form-control @error('tanggal_pinjam') is-invalid @enderror"
                                value="{{ old('tanggal_pinjam', date('Y-m-d')) }}" required>
                            @error('tanggal_pinjam')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tanggal Kembali <small class="text-muted">(opsional)</small></label>
                            <input type="date" name="tanggal_kembali" class="form-control @error('tanggal_kembali') is-invalid @enderror"
                                value="{{ old('tanggal_kembali') }}">
                            @error('tanggal_kembali')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <a href="{{ route('user.peminjaman.index') }}" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-primary">Buat Peminjaman</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <div class="col-md-4">
            <div class="card bg-light">
                <div class="card-body">
                    <h5 class="card-title">Informasi Penting</h5>
                    <ul class="small mb-0">
                        <li>Periksa stok barang sebelum meminjam</li>
                        <li>Tanggal kembali bersifat opsional</li>
                        <li>Stok barang akan berkurang saat peminjaman dibuat</li>
                        <li>Stok akan bertambah kembali saat status diubah menjadi "Dikembalikan"</li>
                        <li><a href="{{ route('user.barang.index') }}">Lihat katalog barang lengkap</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection
