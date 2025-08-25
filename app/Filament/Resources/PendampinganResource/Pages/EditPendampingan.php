<?php

namespace App\Filament\Resources\PendampinganResource\Pages;

use App\Filament\Resources\PendampinganResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPendampingan extends EditRecord
{
    protected static string $resource = PendampinganResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
