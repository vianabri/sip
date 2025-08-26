<?php

namespace App\Filament\Resources\KegiatanInternalResource\Pages;

use App\Filament\Resources\KegiatanInternalResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditKegiatanInternal extends EditRecord
{
    protected static string $resource = KegiatanInternalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
