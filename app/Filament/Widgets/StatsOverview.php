<?php

namespace App\Filament\Widgets;

use App\Models\Barang;
use App\Models\Peminjam;
use App\Models\Peminjaman;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Barang', Barang::count())
                ->description('Jumlah seluruh barang inventaris')
                ->descriptionIcon('heroicon-m-archive-box')
                ->color('primary'),
            Stat::make('Peminjaman Aktif', Peminjaman::where('status_peminjaman', 'dipinjam')->count())
                ->description('Barang yang belum dikembalikan')
                ->descriptionIcon('heroicon-m-clipboard-document-list')
                ->color('warning'),
            Stat::make('Total Peminjam', Peminjam::count())
                ->description('Siswa/Guru yang terdaftar')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('success'),
        ];
    }
}
