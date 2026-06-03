<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjaman'; // nama table di database
    protected $fillable = [
        'peminjam_id', 'barang_id', 'tanggal_pinjam',
        'tanggal_kembali', 'jumlah_pinjam', 'status_peminjaman'
    ]; // field yg bisa diisi

    public function peminjam() // relasi many-to-one dengan model Peminjam (banyak peminjaman dimiliki oleh satu peminjam)
    {
        return $this->belongsTo(Peminjam::class);
    }

    public function barang() // relasi many-to-one dengan model Barang (banyak peminjaman dimiliki oleh satu barang)
    {
        return $this->belongsTo(Barang::class);
    }
}
