<?php

namespace App\Filament\Resources\LaporanKreditLalaiResource\Pages;

use App\Filament\Resources\LaporanKreditLalaiResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditLaporanKreditLalai extends EditRecord
{
    protected static string $resource = LaporanKreditLalaiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
