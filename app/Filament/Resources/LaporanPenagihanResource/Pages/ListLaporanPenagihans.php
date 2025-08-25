<?php

namespace App\Filament\Resources\LaporanPenagihanResource\Pages;

use App\Filament\Resources\LaporanPenagihanResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListLaporanPenagihans extends ListRecords
{
    protected static string $resource = LaporanPenagihanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
