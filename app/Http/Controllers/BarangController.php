<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index()
    {
        $barang = Barang::orderBy('nama_barang')->get();
        return view('barang.index', compact('barang'));
    }

    public function userIndex()
    {
        $barang = Barang::where('stok', '>', 0)->orderBy('nama_barang')->get();
        return view('user.barang.index', compact('barang'));
    }

    public function create()
    {
        return view('barang.create');
    }

    public function store(Request $request)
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

    public function show(Barang $barang)
    {
        return view('barang.show', compact('barang'));
    }

    public function edit(Barang $barang)
    {
        return view('barang.edit', compact('barang'));
    }

    public function update(Request $request, Barang $barang)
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

    public function destroy(Barang $barang)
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
