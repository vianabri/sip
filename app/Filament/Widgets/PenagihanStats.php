<?php

namespace App\Filament\Widgets;

use App\Models\LaporanPenagihan;
use App\Models\Penagihan;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PenagihanStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Penagihan', LaporanPenagihan::count())
                ->description('Semua data penagihan')
                ->color('info')
                ->icon('heroicon-o-clipboard-document'),

            Stat::make('Sudah Dibayar', LaporanPenagihan::where('status', 'dibayar')->count())
                ->description('Jumlah penagihan lunas')
                ->color('success')
                ->icon('heroicon-o-check-circle'),

            Stat::make('Belum Dibayar', LaporanPenagihan::where('status', 'belum')->count())
                ->description('Tagihan aktif')
                ->color('danger')
                ->icon('heroicon-o-exclamation-circle'),
        ];
    }
}
