<?php

namespace App\Filament\Resources\AtkItemResource\Pages;

use App\Filament\Resources\AtkItemResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAtkItems extends ListRecords
{
    protected static string $resource = AtkItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
