<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Http\Requests\StoreEquipmentRequest;
use App\Http\Requests\UpdateEquipmentRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class EquipmentController extends Controller
{
    /**
     * Tampilkan daftar semua peralatan.
     */
    public function index(): View
    {
        $equipments = Equipment::latest()->paginate(10);
        return view('equipments.index', compact('equipments'));
    }

    /**
     * Tampilkan form tambah peralatan.
     */
    public function create(): View
    {
        return view('equipments.create');
    }

    /**
     * Simpan peralatan baru ke database.
     */
    public function store(StoreEquipmentRequest $request): RedirectResponse
    {
        $data = $request->validated();

        // Handle upload gambar
        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')
                ->store('equipments', 'public');
        }

        Equipment::create($data);

        return redirect()->route('equipments.index')
            ->with('success', 'Peralatan berhasil ditambahkan.');
    }

    /**
     * Tampilkan detail peralatan beserta riwayat peminjaman.
     */
    public function show(Equipment $equipment): View
    {
        $loans = $equipment->loans()->with('user')->latest()->paginate(5);
        return view('equipments.show', compact('equipment', 'loans'));
    }

    /**
     * Tampilkan form edit peralatan.
     */
    public function edit(Equipment $equipment): View
    {
        return view('equipments.edit', compact('equipment'));
    }

    /**
     * Update data peralatan.
     */
    public function update(UpdateEquipmentRequest $request, Equipment $equipment): RedirectResponse
    {
        $data = $request->validated();

        // Handle upload gambar baru
        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($equipment->gambar) {
                Storage::disk('public')->delete($equipment->gambar);
            }
            $data['gambar'] = $request->file('gambar')
                ->store('equipments', 'public');
        } else {
            // Pertahankan gambar lama
            unset($data['gambar']);
        }

        $equipment->update($data);

        return redirect()->route('equipments.index')
            ->with('success', 'Data peralatan berhasil diperbarui.');
    }

    /**
     * Hapus peralatan dari database.
     */
    public function destroy(Equipment $equipment): RedirectResponse
    {
        // Cegah hapus jika masih ada yang dipinjam
        if ($equipment->loans()->where('status', 'dipinjam')->exists()) {
            return redirect()->route('equipments.index')
                ->with('error', 'Peralatan tidak dapat dihapus karena masih dalam status dipinjam.');
        }

        // Hapus file gambar dari storage
        if ($equipment->gambar) {
            Storage::disk('public')->delete($equipment->gambar);
        }

        $equipment->delete();

        return redirect()->route('equipments.index')
            ->with('success', 'Peralatan berhasil dihapus.');
    }
}
