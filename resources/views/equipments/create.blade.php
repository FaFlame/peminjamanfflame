@extends('layouts.app')

@section('title', 'Tambah Peralatan')
@section('page-title', 'Tambah Peralatan')
@section('page-subtitle', 'Tambah data peralatan baru ke inventaris')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header d-flex align-items-center">
                    <i class="bi bi-plus-circle me-2 text-primary"></i> Form Tambah Peralatan
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('equipments.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Alat <span class="text-danger">*</span></label>
                            <input type="text" name="nama_alat"
                                class="form-control @error('nama_alat') is-invalid @enderror" value="{{ old('nama_alat') }}"
                                placeholder="Contoh: Laptop Asus VivoBook">
                            @error('nama_alat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Kode Alat <span class="text-danger">*</span></label>
                            <input type="text" name="kode_alat"
                                class="form-control @error('kode_alat') is-invalid @enderror" value="{{ old('kode_alat') }}"
                                placeholder="Contoh: LPT-001">
                            @error('kode_alat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Stok <span class="text-danger">*</span></label>
                            <input type="number" name="stok" min="0"
                                class="form-control @error('stok') is-invalid @enderror" value="{{ old('stok', 0) }}">
                            @error('stok')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Deskripsi</label>
                            <textarea name="deskripsi" rows="3" class="form-control @error('deskripsi') is-invalid @enderror"
                                placeholder="Deskripsi peralatan (opsional)">{{ old('deskripsi') }}</textarea>
                            @error('deskripsi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Gambar</label>
                            <input type="file" name="gambar" accept="image/*"
                                class="form-control @error('gambar') is-invalid @enderror" onchange="previewImage(this)">
                            @error('gambar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <img id="preview" src="#" class="mt-2 rounded d-none"
                                style="max-height:150px; object-fit:cover">
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-1"></i> Simpan
                            </button>
                            <a href="{{ route('equipments.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-1"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function previewImage(input) {
                const preview = document.getElementById('preview');
                if (input.files && input.files[0]) {
                    const reader = new FileReader();
                    reader.onload = e => {
                        preview.src = e.target.result;
                        preview.classList.remove('d-none');
                    };
                    reader.readAsDataURL(input.files[0]);
                }
            }
        </script>
    @endpush
@endsection
