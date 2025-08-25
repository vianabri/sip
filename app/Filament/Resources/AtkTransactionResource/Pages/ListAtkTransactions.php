<?php

namespace App\Filament\Resources\AtkTransactionResource\Pages;

use App\Filament\Resources\AtkTransactionResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAtkTransactions extends ListRecords
{
    protected static string $resource = AtkTransactionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
