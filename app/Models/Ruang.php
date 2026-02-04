<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ruang extends Model
{
    protected $table = 'ruangs';
    protected $fillable = ['nama_ruang', 'kode_ruang', 'keterangan'];

    public function barangs(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Barang::class);
    }
}
