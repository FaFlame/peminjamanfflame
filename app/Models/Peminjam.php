<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Peminjam extends Authenticatable
{
    protected $table = 'peminjam'; // nama table di database
    protected $fillable = ['nama_peminjam', 'kelas', 'jurusan', 'no_hp', 'email', 'password', 'role']; //field yg bisa diisi
    protected $hidden = ['password', 'remember_token']; // field yang disembunyikan saat diambil datanya

    public function peminjaman() // relasi one-to-many dengan model Peminjaman (peminjam bisa punya bnyk peminjaman)
    {
        return $this->hasMany(Peminjaman::class);
    }
}
