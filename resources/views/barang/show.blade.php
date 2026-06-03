@extends('layouts.app')
@section('content')
    <h4>Detail Barang</h4>
    <div class="card" style="max-width:500px">
        <div class="card-body">
            @if ($barang->foto)
                <img src="{{ asset('storage/' . $barang->foto) }}" class="img-fluid rounded mb-3">
            @endif
            <table class="table table-bordered">
                <tr>
                    <th>Nama Barang</th>
                    <td>{{ $barang->nama_barang }}</td>
                </tr>
                <tr>
                    <th>Kategori</th>
                    <td>{{ $barang->kategori_barang }}</td>
                </tr>
                <tr>
                    <th>Stok</th>
                    <td>{{ $barang->stok }}</td>
                </tr>
                <tr>
                    <th>Kondisi</th>
                    <td>{{ $barang->kondisi_barang }}</td>
                </tr>
            </table>
            @if (Auth::user()->role === 'admin')
                <a href="{{ route('admin.barang.index') }}" class="btn btn-secondary">Kembali</a>
            @else
                <a href="{{ route('user.barang.index') }}" class="btn btn-secondary">Kembali</a>
            @endif
        </div>
    </div>
@endsection
