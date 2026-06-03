<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Peminjam;
use App\Models\Peminjaman;

class AdminDashboardController extends Controller
{
    public function index() //dashboard admin,  ngehitung statistik (total barang, peminjam, status peminjaman, stok habis) + 5 peminjaman terbaru
    {
        $totalBarang       = Barang::count();
        $totalPeminjam     = Peminjam::where('role', 'user')->count();
        $totalDipinjam     = Peminjaman::where('status_peminjaman', 'Dipinjam')->count();
        $totalDikembalikan = Peminjaman::where('status_peminjaman', 'Dikembalikan')->count();
        $totalTerlambat    = Peminjaman::where('status_peminjaman', 'Terlambat')->count();
        $stokHabis         = Barang::where('stok', 0)->count();
        $peminjamTerbaru   = Peminjaman::with(['peminjam', 'barang'])
            ->orderBy('created_at', 'desc')
            ->take(5)->get();

        return view('admin.dashboard', compact(
            'totalBarang',
            'totalPeminjam',
            'totalDipinjam',
            'totalDikembalikan',
            'totalTerlambat',
            'stokHabis',
            'peminjamTerbaru'
        ));
    }
}
