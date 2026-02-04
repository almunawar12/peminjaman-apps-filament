<?php

namespace App\Observers;

use App\Models\DetailPeminjaman;

class DetailPeminjamanObserver
{
    /**
     * Handle the DetailPeminjaman "created" event.
     */
    public function created(DetailPeminjaman $detailPeminjaman): void
    {
        $detailPeminjaman->barang->decrement('jumlah', $detailPeminjaman->jumlah);
    }

    /**
     * Handle the DetailPeminjaman "updated" event.
     */
    public function updated(DetailPeminjaman $detailPeminjaman): void
    {
        //
    }

    /**
     * Handle the DetailPeminjaman "deleted" event.
     */
    public function deleted(DetailPeminjaman $detailPeminjaman): void
    {
        //
    }

    /**
     * Handle the DetailPeminjaman "restored" event.
     */
    public function restored(DetailPeminjaman $detailPeminjaman): void
    {
        //
    }

    /**
     * Handle the DetailPeminjaman "force deleted" event.
     */
    public function forceDeleted(DetailPeminjaman $detailPeminjaman): void
    {
        //
    }
}
