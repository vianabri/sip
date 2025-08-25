<?php

namespace App\Filament\Resources\BudgetRequestResource\Pages;

use App\Filament\Resources\BudgetRequestResource;
use Filament\Resources\Pages\ListRecords;
use Filament\Tables;
use Filament\Actions;

class ListBudgetRequests extends ListRecords
{
    protected static string $resource = BudgetRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Tambah Budget Kegiatan')
                ->icon('heroicon-o-plus'),
        ];
    }

    protected function getTableColumns(): array
    {
        return [
            Tables\Columns\TextColumn::make('judul_kegiatan')->searchable()->sortable(),
            Tables\Columns\TextColumn::make('tanggal_pengajuan')->date('d M Y')->sortable(),
            Tables\Columns\TextColumn::make('frekuensi')->label('Frekuensi'),
            Tables\Columns\TextColumn::make('lama_kegiatan')->label('Lama'),
            Tables\Columns\TextColumn::make('jumlah_peserta')->label('Peserta'),

            // Grand Total dari item
            Tables\Columns\TextColumn::make('items_sum_total')
                ->label('Grand Total')
                ->money('idr', true)
                ->getStateUsing(function ($record) {
                    return $record->items->sum('total');
                }),

            Tables\Columns\BadgeColumn::make('status')
                ->colors([
                    'warning'=>'pending',
                    'success'=>'disetujui',
                    'danger'=>'ditolak',
                ])
                ->label('Status'),

            Tables\Columns\TextColumn::make('pengaju.name')->label('Pengaju')->sortable()->searchable(),
        ];
    }

    protected function getTableFilters(): array
    {
        return [
            Tables\Filters\SelectFilter::make('status')->options([
                'pending'=>'Pending',
                'disetujui'=>'Disetujui',
                'ditolak'=>'Ditolak',
            ]),
        ];
    }

    protected function getTableActions(): array
    {
        return [
            Tables\Actions\ViewAction::make(),
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ];
    }

    protected function getTableBulkActions(): array
    {
        return [
            Tables\Actions\DeleteBulkAction::make(),
        ];
    }
}
