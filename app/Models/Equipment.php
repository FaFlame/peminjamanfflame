<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Equipment extends Model
{
    use HasFactory;

    protected $table = 'equipments';

    protected $fillable = [
        'nama_alat',
        'kode_alat',
        'stok',
        'deskripsi',
        'gambar',
    ];

    // Relasi: 1 peralatan bisa dipinjam berkali-kali
    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    // Helper: cek apakah stok tersedia
    public function isStokTersedia(int $jumlah = 1): bool
    {
        return $this->stok >= $jumlah;
    }

    // Accessor: URL gambar (gunakan placeholder jika kosong)
    public function getGambarUrlAttribute(): string
    {
        return $this->gambar
            ? asset('storage/' . $this->gambar)
            : asset('images/no-image.png');
    }
}
