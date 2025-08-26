<?php

namespace App\Filament\Resources\LaporanPendidikanSosialisasiResource\Pages;

use App\Filament\Resources\LaporanPendidikanSosialisasiResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditLaporanPendidikanSosialisasi extends EditRecord
{
    protected static string $resource = LaporanPendidikanSosialisasiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
