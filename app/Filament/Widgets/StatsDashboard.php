<?php

namespace App\Filament\Widgets;

use App\Models\SuratMasuk;
use App\Models\SuratKeluar;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Carbon;
use App\Filament\Widgets\PersediaanAtkTable;

class StatsDashboard extends BaseWidget
{
    protected function getStats(): array
    {
        $suratMasukTotal = SuratMasuk::count();
        $suratKeluarTotal = SuratKeluar::count();

        $suratMasukBulanIni = SuratMasuk::whereMonth('created_at', Carbon::now()->month)->count();
        $suratMasukBulanLalu = SuratMasuk::whereMonth('created_at', Carbon::now()->subMonth()->month)->count();

        $suratKeluarBulanIni = SuratKeluar::whereMonth('created_at', Carbon::now()->month)->count();
        $suratKeluarBulanLalu = SuratKeluar::whereMonth('created_at', Carbon::now()->subMonth()->month)->count();

        return [
            Stat::make('Surat Masuk', number_format($suratMasukTotal))
                ->description("Bulan ini: {$suratMasukBulanIni}")
                ->descriptionIcon(
                    $suratMasukBulanIni >= $suratMasukBulanLalu
                        ? 'heroicon-m-arrow-trending-up'
                        : 'heroicon-m-arrow-trending-down'
                )
                ->color(
                    $suratMasukBulanIni >= $suratMasukBulanLalu
                        ? 'success'
                        : 'danger'
                )
                ->chart([2, 5, 8, 10, 12, $suratMasukBulanIni]),

            Stat::make('Surat Keluar', number_format($suratKeluarTotal))
                ->description("Bulan ini: {$suratKeluarBulanIni}")
                ->descriptionIcon(
                    $suratKeluarBulanIni >= $suratKeluarBulanLalu
                        ? 'heroicon-m-arrow-trending-up'
                        : 'heroicon-m-arrow-trending-down'
                )
                ->color(
                    $suratKeluarBulanIni >= $suratKeluarBulanLalu
                        ? 'info'
                        : 'warning'
                )
                ->chart([1, 3, 6, 9, 7, $suratKeluarBulanIni]),

            Stat::make('Total Surat', number_format($suratMasukTotal + $suratKeluarTotal))
                ->description('Akumulasi semua surat')
                ->descriptionIcon('heroicon-m-document-duplicate')
                ->color('primary')
                ->chart([$suratMasukBulanIni, $suratKeluarBulanIni]),
        ];
    }
}
