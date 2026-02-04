<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjam extends Model
{
    protected $table = 'peminjams';
    protected $fillable = ['nama_peminjam', 'kode_peminjam', 'alamat'];

    public function peminjamans(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Peminjaman::class);
    }
}
