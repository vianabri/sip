<?php

namespace App\Filament\Resources\KegiatanInternalResource\Pages;

use App\Filament\Resources\KegiatanInternalResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListKegiatanInternals extends ListRecords
{
    protected static string $resource = KegiatanInternalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
