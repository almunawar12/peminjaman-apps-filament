<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjamans';

    protected $fillable = [
        'tanggal_pinjam',
        'tanggal_kembali',
        'status_peminjaman',
        'peminjam_id',
    ];

    public function peminjam(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Peminjam::class);
    }

    public function detailPeminjamans(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(DetailPeminjaman::class);
    }
}
