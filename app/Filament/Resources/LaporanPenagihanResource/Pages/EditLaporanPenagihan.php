<?php

namespace App\Filament\Resources\LaporanPenagihanResource\Pages;

use App\Filament\Resources\LaporanPenagihanResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditLaporanPenagihan extends EditRecord
{
    protected static string $resource = LaporanPenagihanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
