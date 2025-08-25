<?php

namespace App\Filament\Widgets;

use App\Models\SuratMasuk;
use App\Models\SuratKeluar;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Card;

class SuratStats extends BaseWidget
{
    protected static ?int $sort = 1; // urutan tampil di dashboard

    protected function getCards(): array
    {
        return [
            Card::make('Surat Masuk', SuratMasuk::count())
                ->description('Total surat masuk yang tercatat')
                ->descriptionIcon('heroicon-o-inbox')
                ->color('success'),

            Card::make('Surat Keluar', SuratKeluar::count())
                ->description('Total surat keluar yang tercatat')
                ->descriptionIcon('heroicon-o-paper-airplane')
                ->color('primary'),
        ];
    }
}
