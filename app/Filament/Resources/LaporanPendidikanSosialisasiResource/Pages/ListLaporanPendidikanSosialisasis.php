<?php

namespace App\Filament\Resources\LaporanPendidikanSosialisasiResource\Pages;

use App\Filament\Resources\LaporanPendidikanSosialisasiResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListLaporanPendidikanSosialisasis extends ListRecords
{
    protected static string $resource = LaporanPendidikanSosialisasiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
