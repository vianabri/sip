<?php

namespace App\Filament\Resources;

use App\Models\LaporanKreditLalai;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\Resource;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Filament\Resources\LaporanKreditLalaiResource\Pages;

class LaporanKreditLalaiResource extends Resource
{
    protected static ?string $model = LaporanKreditLalai::class;
    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';
    protected static ?string $navigationGroup = 'Laporan';
    protected static ?string $navigationLabel = 'Laporan Kredit Lalai Harian';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('total_kl')
                ->label('Total KL')
                ->numeric()
                ->required(),

            Forms\Components\TextInput::make('total_kb')
                ->label('Total KB')
                ->numeric()
                ->required(),

            Forms\Components\DatePicker::make('tanggal')
                ->label('Tanggal')
                ->required()
                ->default(now()),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('id')->label('No')->rowIndex(),
            Tables\Columns\TextColumn::make('total_kl')->label('Total KL')->money('idr'),
            Tables\Columns\TextColumn::make('total_kb')->label('Total KB')->money('idr'),
            Tables\Columns\TextColumn::make('tanggal')->label('Tanggal')->date(),
            Tables\Columns\TextColumn::make('presentasi_kl')
                ->label('Presentasi KL (%)')
                ->state(fn ($record) => $record->presentasi_kl . ' %')
                ->sortable(),
        ])
        ->defaultSort('tanggal', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLaporanKreditLalais::route('/'),
            'create' => Pages\CreateLaporanKreditLalai::route('/create'),
            'edit' => Pages\EditLaporanKreditLalai::route('/{record}/edit'),
        ];
    }
}
