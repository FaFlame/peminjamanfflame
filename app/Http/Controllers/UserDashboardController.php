<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Peminjaman;
use App\Models\Barang;
use Illuminate\Http\Request;

class UserDashboardController extends Controller
{
    public function index(Request $request) // menampilkan dashboard user, dengan daftar peminjaman user tersebut, dan statistik jumlah peminjaman berdasarkan status (Dipinjam, Dikembalikan, Terlambat)
    {
        $search = $request->get('search');
        $peminjaman = Peminjaman::with('barang')
            ->where('peminjam_id', Auth::id())
            ->when(
                $search,
                fn($q) =>
                $q->whereHas('barang', fn($q) => $q->where('nama_barang', 'like', "%$search%"))
                    ->orWhere('status_peminjaman', 'like', "%$search%")
            )
            ->orderBy('created_at', 'desc')
            ->get();

        $totalDipinjam     = Peminjaman::where('peminjam_id', Auth::id())->where('status_peminjaman', 'Dipinjam')->count();
        $totalDikembalikan = Peminjaman::where('peminjam_id', Auth::id())->where('status_peminjaman', 'Dikembalikan')->count();
        $totalTerlambat    = Peminjaman::where('peminjam_id', Auth::id())->where('status_peminjaman', 'Terlambat')->count();

        return view('user.dashboard', compact(
            'peminjaman',
            'totalDipinjam',
            'totalDikembalikan',
            'totalTerlambat',
            'search'
        ));
    }

    public function create() // menampilkan form tambah peminjaman untuk user, dengan dropdown untuk pilih barang (barang yang stoknya > 0)
    {
        $barang = Barang::where('stok', '>', 0)->orderBy('nama_barang')->get();
        return view('user.peminjaman.create', compact('barang'));
    }

    public function store(Request $request) // proses simpan peminjaman baru untuk user, validasi input, cek stok cukup, kurangi stok barang, dan redirect ke daftar peminjaman user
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

    public function show(Peminjaman $peminjaman) // menampilkan detail 1 peminjaman untuk user, termasuk nama barang, tanggal pinjam, tanggal kembali, jumlah pinjam, dan status peminjaman
    {
        // Cek bahwa peminjaman milik user ini
        if ($peminjaman->peminjam_id !== Auth::id()) {
            return redirect()->route('user.peminjaman.index')->with('error', 'Akses ditolak!');
        }
        return view('user.peminjaman.show', compact('peminjaman'));
    }
}
