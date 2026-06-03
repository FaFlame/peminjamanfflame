<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'barang'; // nama table di database
    protected $fillable = ['nama_barang', 'kategori_barang', 'stok', 'kondisi_barang', 'foto']; // field yang bisa diisi

    public function peminjaman() // relasi one-to-many dengan model Peminjaman (barang bisa dipinjam banyak kali/berkali2)
    {
        return $this->hasMany(Peminjaman::class);
    }
}
