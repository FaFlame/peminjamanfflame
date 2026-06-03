<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Peminjaman;
use App\Models\Barang;
use Illuminate\Http\Request;

class UserDashboardController extends Controller
{
    public function index()
    {
        $peminjaman = Peminjaman::with('barang')
            ->where('peminjam_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();
        return view('user.peminjaman.index', compact('peminjaman'));
    }

    public function create()
    {
        $barang = Barang::where('stok', '>', 0)->orderBy('nama_barang')->get();
        return view('user.peminjaman.create', compact('barang'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'barang_id'       => 'required|exists:barang,id',
            'tanggal_pinjam'  => 'required|date',
            'tanggal_kembali' => 'nullable|date|after_or_equal:tanggal_pinjam',
            'jumlah_pinjam'   => 'required|integer|min:1',
        ]);

        // Cek stok cukup
        $barang = Barang::findOrFail($request->barang_id);
        if ($request->jumlah_pinjam > $barang->stok) {
            return back()->withErrors(['jumlah_pinjam' => 'Jumlah pinjam melebihi stok tersedia (' . $barang->stok . ')!'])->withInput();
        }

        // Kurangi stok
        $barang->decrement('stok', $request->jumlah_pinjam);

        Peminjaman::create([
            'peminjam_id'       => Auth::id(),
            'barang_id'         => $request->barang_id,
            'tanggal_pinjam'    => $request->tanggal_pinjam,
            'tanggal_kembali'   => $request->tanggal_kembali,
            'jumlah_pinjam'     => $request->jumlah_pinjam,
            'status_peminjaman' => 'Dipinjam',
        ]);

        return redirect()->route('user.peminjaman.index')->with('success', 'Peminjaman berhasil dibuat!');
    }

    public function show(Peminjaman $peminjaman)
    {
        // Cek bahwa peminjaman milik user ini
        if ($peminjaman->peminjam_id !== Auth::id()) {
            return redirect()->route('user.peminjaman.index')->with('error', 'Akses ditolak!');
        }
        return view('user.peminjaman.show', compact('peminjaman'));
    }
}
