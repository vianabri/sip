<?php

namespace App\Filament\Resources\AtkTransactionResource\Pages;

use App\Filament\Resources\AtkTransactionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAtkTransaction extends EditRecord
{
    protected static string $resource = AtkTransactionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
