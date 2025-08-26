<?php

namespace App\Filament\Widgets;

use App\Models\LaporanKreditLalai;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Carbon\Carbon;

class KreditLalaiStats extends BaseWidget
{
    protected ?string $heading = 'Statistik Kredit Lalai';

    protected function getStats(): array
    {
        $today = Carbon::today();

        // 🔹 Data hari ini
        $laporanHariIni = LaporanKreditLalai::whereDate('tanggal', $today)->first();
        $presentasiHariIni = $laporanHariIni && $laporanHariIni->total_kb > 0
            ? ($laporanHariIni->total_kl / $laporanHariIni->total_kb) * 100
            : 0;

        // 🔹 Data akhir bulan lalu
        $bulanLalu = $today->copy()->subMonth();
        $laporanBulanLalu = LaporanKreditLalai::whereMonth('tanggal', $bulanLalu->month)
            ->whereYear('tanggal', $bulanLalu->year)
            ->orderBy('tanggal', 'desc')
            ->first();

        $presentasiBulanLalu = $laporanBulanLalu && $laporanBulanLalu->total_kb > 0
            ? ($laporanBulanLalu->total_kl / $laporanBulanLalu->total_kb) * 100
            : 0;

        // 🔹 Hitung perubahan persentase
        $perubahan = $presentasiBulanLalu > 0
            ? (($presentasiHariIni - $presentasiBulanLalu) / $presentasiBulanLalu) * 100
            : 0;

        return [
            Stat::make('Presentasi KL Hari Ini', number_format($presentasiHariIni, 2) . ' %')
                ->description('Rasio KL/KB pada ' . $today->format('d M Y'))
                ->color('warning'),

            Stat::make('Presentasi KL Akhir Bulan Lalu', number_format($presentasiBulanLalu, 2) . ' %')
                ->description('Rasio KL/KB akhir bulan lalu')
                ->color('info'),

            Stat::make('Perubahan KL', number_format($perubahan, 2) . ' %')
                ->description($perubahan >= 0 ? 'Kenaikan dibanding bulan lalu' : 'Penurunan dibanding bulan lalu')
                ->color($perubahan >= 0 ? 'danger' : 'success'),
        ];
    }
}