<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index(Request $request) // untuk admin, bisa lihat semua barang
    {
        $search = $request->get('search');
        $barang = Barang::when(
            $search,
            fn($q) =>
            $q->where('nama_barang', 'like', "%$search%")
                ->orWhere('kategori_barang', 'like', "%$search%")
                ->orWhere('kondisi_barang', 'like', "%$search%")
        )->orderBy('nama_barang')->get();

        return view('barang.index', compact('barang', 'search'));
    }

    public function userIndex(Request $request) // untuk user, cuma bisa lihat barang yang stoknya > 0
    {
        $search = $request->get('search');
        $barang = Barang::where('stok', '>', 0)
            ->when(
                $search,
                fn($q) =>
                $q->where('nama_barang', 'like', "%$search%")
                    ->orWhere('kategori_barang', 'like', "%$search%")
            )->orderBy('nama_barang')->get();

        return view('user.barang.index', compact('barang', 'search'));
    }

    public function create() // untuk admin, menampilkan form tambah barang
    {
        return view('barang.create');
    }

    public function store(Request $request) // untuk admin, proses simpan barang baru, validasi input, upload foto, dan redirect ke daftar barang
    {
        $request->validate([
            'nama_barang'    => 'required|string|max:255',
            'kategori_barang' => 'required|string|max:255',
            'stok'           => 'required|integer|min:0',
            'kondisi_barang' => 'required|string|max:255',
            'foto'           => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('barang', 'public');
        }
        Barang::create($data);
        return redirect()->route('admin.barang.index')->with('success', 'Barang berhasil ditambahkan!');
    }

    public function show(Barang $barang) // menampilkan detail 1 barang
    {
        return view('barang.show', compact('barang'));
    }

    public function edit(Barang $barang) // menampilkan form edit barang
    {
        return view('barang.edit', compact('barang'));
    }

    public function update(Request $request, Barang $barang) // proses update barang, validasi input, upload foto baru (hapus foto lama), dan redirect ke daftar barang
    {
        $request->validate([
            'nama_barang'    => 'required|string|max:255',
            'kategori_barang' => 'required|string|max:255',
            'stok'           => 'required|integer|min:0',
            'kondisi_barang' => 'required|string|max:255',
            'foto'           => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($barang->foto) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($barang->foto);
            }
            $data['foto'] = $request->file('foto')->store('barang', 'public');
        }
        $barang->update($data);
        return redirect()->route('admin.barang.index')->with('success', 'Barang berhasil diubah!');
    }

    public function destroy(Barang $barang) // proses hapus barang, cek apakah barang sedang dipinjam, kalau iya, jangan hapus dan kasih pesan error, kalau tidak, hapus dan redirect ke daftar barang
    {
        // Cek apakah barang sedang dipinjam
        $sedangDipinjam = $barang->peminjaman()->where('status_peminjaman', 'Dipinjam')->exists();
        if ($sedangDipinjam) {
            return redirect()->route('admin.barang.index')->with('error', 'Barang tidak bisa dihapus karena masih sedang dipinjam!');
        }
        $barang->delete();
        return redirect()->route('admin.barang.index')->with('success', 'Barang berhasil dihapus!');
    }
}
