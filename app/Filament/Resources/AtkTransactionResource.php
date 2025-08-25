<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AtkTransactionResource\Pages;
use App\Models\AtkTransaction;
use App\Models\AtkItem;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\Resource;
use Filament\Forms\Form;
use Filament\Tables\Table;

class AtkTransactionResource extends Resource
{
    protected static ?string $model = AtkTransaction::class;
    protected static ?string $navigationIcon = 'heroicon-o-arrows-right-left';
    protected static ?string $navigationGroup = 'Inventaris';
    protected static ?string $recordTitleAttribute = 'id';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('atk_item_id')
                ->label('Barang ATK')
                ->options(AtkItem::pluck('nama_barang', 'id'))
                ->searchable()
                ->required(),

            Forms\Components\Select::make('tipe')
                ->label('Tipe Transaksi')
                ->options([
                    'masuk' => 'Stok Masuk',
                    'keluar' => 'Stok Keluar',
                ])
                ->required(),

            Forms\Components\TextInput::make('jumlah')
                ->numeric()
                ->minValue(1)
                ->required(),

            Forms\Components\DatePicker::make('tanggal')
                ->default(now())
                ->required(),

            Forms\Components\Textarea::make('keterangan')
                ->rows(3),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('item.nama_barang')
                    ->label('Barang')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\BadgeColumn::make('tipe')
                    ->label('Tipe')
                    ->colors([
                        'success' => 'masuk',
                        'danger' => 'keluar',
                    ]),

                Tables\Columns\TextColumn::make('jumlah')
                    ->sortable(),

                Tables\Columns\TextColumn::make('tanggal')
                    ->date()
                    ->sortable(),

                Tables\Columns\TextColumn::make('keterangan')
                    ->limit(30),
            ])
            ->actions([
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAtkTransactions::route('/'),
            'create' => Pages\CreateAtkTransaction::route('/create'),
        ];
    }
}
