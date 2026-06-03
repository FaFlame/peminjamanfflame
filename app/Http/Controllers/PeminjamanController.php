<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Peminjam;
use App\Models\Barang;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjaman = Peminjaman::with(['peminjam', 'barang'])->orderBy('created_at', 'desc')->get();
        return view('peminjaman.index', compact('peminjaman'));
    }

    public function create()
    {
        $peminjam  = Peminjam::orderBy('nama_peminjam')->get();
        $barang    = Barang::where('stok', '>', 0)->orderBy('nama_barang')->get();
        return view('peminjaman.create', compact('peminjam', 'barang'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'peminjam_id'   => 'required|exists:peminjam,id',
            'barang_id'     => 'required|exists:barang,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'nullable|date|after_or_equal:tanggal_pinjam',
            'jumlah_pinjam' => 'required|integer|min:1',
        ]);

        // Cek stok cukup
        $barang = Barang::findOrFail($request->barang_id);
        if ($request->jumlah_pinjam > $barang->stok) {
            return back()->withErrors(['jumlah_pinjam' => 'Jumlah pinjam melebihi stok tersedia (' . $barang->stok . ')!'])->withInput();
        }

        // Kurangi stok
        $barang->decrement('stok', $request->jumlah_pinjam);

        Peminjaman::create([
            'peminjam_id'      => $request->peminjam_id,
            'barang_id'        => $request->barang_id,
            'tanggal_pinjam'   => $request->tanggal_pinjam,
            'tanggal_kembali'  => $request->tanggal_kembali,
            'jumlah_pinjam'    => $request->jumlah_pinjam,
            'status_peminjaman' => 'Dipinjam',
        ]);

        return redirect()->route('admin.peminjaman.index')->with('success', 'Peminjaman berhasil ditambahkan!');
    }

    public function show(Peminjaman $peminjaman)
    {
        return view('peminjaman.show', compact('peminjaman'));
    }

    public function edit(Peminjaman $peminjaman)
    {
        $peminjam = Peminjam::orderBy('nama_peminjam')->get();
        $barang   = Barang::orderBy('nama_barang')->get();
        return view('peminjaman.edit', compact('peminjaman', 'peminjam', 'barang'));
    }

    public function update(Request $request, Peminjaman $peminjaman)
    {
        $request->validate([
            'tanggal_kembali'  => 'nullable|date',
            'status_peminjaman' => 'required|in:Dipinjam,Dikembalikan,Terlambat',
        ]);

        // Kalau status diubah jadi Dikembalikan, tambah stok kembali
        if ($request->status_peminjaman === 'Dikembalikan' && $peminjaman->status_peminjaman !== 'Dikembalikan') {
            $peminjaman->barang->increment('stok', $peminjaman->jumlah_pinjam);
        }

        $peminjaman->update([
            'tanggal_kembali'  => $request->tanggal_kembali,
            'status_peminjaman' => $request->status_peminjaman,
        ]);

        return redirect()->route('admin.peminjaman.index')->with('success', 'Status peminjaman berhasil diubah!');
    }

    public function destroy(Peminjaman $peminjaman)
    {
        // Kembalikan stok jika belum dikembalikan
        if ($peminjaman->status_peminjaman !== 'Dikembalikan') {
            $peminjaman->barang->increment('stok', $peminjaman->jumlah_pinjam);
        }

        $peminjaman->delete();
        return redirect()->route('admin.peminjaman.index')->with('success', 'Data peminjaman berhasil dihapus!');
    }
}
