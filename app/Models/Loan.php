<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Loan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'equipment_id',
        'tanggal_pinjam',
        'tanggal_kembali',
        'jumlah',
        'status',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pinjam'  => 'date',
            'tanggal_kembali' => 'date',
        ];
    }

    // Relasi: peminjaman milik 1 user
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: peminjaman merujuk ke 1 peralatan
    public function equipment(): BelongsTo
    {
        return $this->belongsTo(Equipment::class);
    }

    // Helper: cek apakah sedang dipinjam
    public function isDipinjam(): bool
    {
        return $this->status === 'dipinjam';
    }
}
