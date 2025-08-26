<?php

namespace App\Filament\Widgets;

use App\Models\LaporanKreditLalai;
use Filament\Widgets\ChartWidget;

class KreditLalaiChart extends ChartWidget
{
    protected static ?string $heading = 'Trend Kredit Lalai (%)';

    protected function getData(): array
    {
        $data = LaporanKreditLalai::orderBy('tanggal')
            ->get()
            ->groupBy(fn($item) => $item->tanggal->format('Y-m-d'));

        $labels = [];
        $values = [];

        foreach ($data as $tanggal => $records) {
            $avg = $records->avg(fn($r) => $r->presentasi_kl);
            $labels[] = $tanggal;
            $values[] = $avg;
        }

        return [
            'labels' => $labels,
            'datasets' => [
                [
                    'label' => 'Presentasi KL (%)',
                    'data' => $values,
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'line'; // line chart
    }
}
