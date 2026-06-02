<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\User;
use App\Models\Equipment;
use App\Http\Requests\StoreLoanRequest;
use App\Http\Requests\UpdateLoanRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LoanController extends Controller
{
    /**
     * Tampilkan daftar semua peminjaman.
     */
    public function index(): View
    {
        $loans = Loan::with(['user', 'equipment'])
            ->latest()
            ->paginate(10);

        return view('loans.index', compact('loans'));
    }

    /**
     * Tampilkan form tambah peminjaman.
     */
    public function create(): View
    {
        // Hanya tampilkan peralatan yang masih ada stok
        $users      = User::where('role', 'user')->orderBy('nama')->get();
        $equipments = Equipment::where('stok', '>', 0)->orderBy('nama_alat')->get();

        return view('loans.create', compact('users', 'equipments'));
    }

    /**
     * Simpan transaksi peminjaman baru.
     * Logic: kurangi stok peralatan sesuai jumlah yang dipinjam.
     */
    public function store(StoreLoanRequest $request): RedirectResponse
    {
        $equipment = Equipment::findOrFail($request->equipment_id);

        // Validasi stok mencukupi
        if (!$equipment->isStokTersedia($request->jumlah)) {
            return redirect()->back()
                ->withInput()
                ->with('error', "Stok peralatan tidak mencukupi. Stok tersedia: {$equipment->stok}");
        }

        // Buat record peminjaman
        Loan::create([
            'user_id'         => $request->user_id,
            'equipment_id'    => $request->equipment_id,
            'tanggal_pinjam'  => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'jumlah'          => $request->jumlah,
            'status'          => 'dipinjam',
            'keterangan'      => $request->keterangan,
        ]);

        // Kurangi stok peralatan
        $equipment->decrement('stok', $request->jumlah);

        return redirect()->route('loans.index')
            ->with('success', 'Peminjaman berhasil dicatat. Stok peralatan telah dikurangi.');
    }

    /**
     * Tampilkan detail peminjaman.
     */
    public function show(Loan $loan): View
    {
        $loan->load(['user', 'equipment']);
        return view('loans.show', compact('loan'));
    }

    /**
     * Tampilkan form edit peminjaman.
     */
    public function edit(Loan $loan): View
    {
        $users      = User::where('role', 'user')->orderBy('nama')->get();
        $equipments = Equipment::orderBy('nama_alat')->get();

        return view('loans.edit', compact('loan', 'users', 'equipments'));
    }

    /**
     * Update data peminjaman.
     * Logic: kembalikan stok jika status berubah jadi 'dikembalikan'.
     */
    public function update(UpdateLoanRequest $request, Loan $loan): RedirectResponse
    {
        $statusLama = $loan->status;
        $statusBaru = $request->status;

        // Jika status berubah dari 'dipinjam' → 'dikembalikan': kembalikan stok
        if ($statusLama === 'dipinjam' && $statusBaru === 'dikembalikan') {
            $loan->equipment->increment('stok', $loan->jumlah);
        }

        // Jika status berubah dari 'dikembalikan' → 'dipinjam': kurangi stok lagi
        if ($statusLama === 'dikembalikan' && $statusBaru === 'dipinjam') {
            $equipment = $loan->equipment;

            if (!$equipment->isStokTersedia($loan->jumlah)) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', "Stok tidak mencukupi untuk mengaktifkan kembali peminjaman ini.");
            }

            $equipment->decrement('stok', $loan->jumlah);
        }

        // Update data peminjaman
        $loan->update([
            'user_id'         => $request->user_id,
            'equipment_id'    => $request->equipment_id,
            'tanggal_pinjam'  => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'jumlah'          => $request->jumlah,
            'status'          => $statusBaru,
            'keterangan'      => $request->keterangan,
        ]);

        return redirect()->route('loans.index')
            ->with('success', 'Data peminjaman berhasil diperbarui.');
    }

    /**
     * Hapus data peminjaman.
     * Logic: kembalikan stok jika barang belum dikembalikan.
     */
    public function destroy(Loan $loan): RedirectResponse
    {
        // Jika masih berstatus dipinjam, kembalikan stok dulu
        if ($loan->isDipinjam()) {
            $loan->equipment->increment('stok', $loan->jumlah);
        }

        $loan->delete();

        return redirect()->route('loans.index')
            ->with('success', 'Data peminjaman berhasil dihapus.');
    }

    /**
     * Shortcut: tandai peminjaman sebagai "dikembalikan" langsung dari daftar.
     */
    public function kembalikan(Loan $loan): RedirectResponse
    {
        if (!$loan->isDipinjam()) {
            return redirect()->route('loans.index')
                ->with('error', 'Peralatan sudah berstatus dikembalikan.');
        }

        // Kembalikan stok
        $loan->equipment->increment('stok', $loan->jumlah);

        // Update status dan tanggal kembali
        $loan->update([
            'status'          => 'dikembalikan',
            'tanggal_kembali' => now()->toDateString(),
        ]);

        return redirect()->route('loans.index')
            ->with('success', 'Peralatan berhasil ditandai sebagai dikembalikan. Stok telah bertambah.');
    }
}
