<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Peminjam extends Authenticatable
{
    protected $table = 'peminjam';
    protected $fillable = ['nama_peminjam', 'kelas', 'jurusan', 'no_hp', 'email', 'password', 'role'];
    protected $hidden = ['password', 'remember_token'];

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class);
    }
}
