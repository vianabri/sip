<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AtkItemResource\Pages;
use App\Filament\Resources\AtkItemResource\RelationManagers;
use App\Models\AtkItem;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class AtkItemResource extends Resource
{
    protected static ?string $model = AtkItem::class;
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';
    protected static ?string $navigationGroup = 'Inventaris';
    protected static ?string $recordTitleAttribute = 'nama_barang';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('nama_barang')
                ->label('Nama Barang')
                ->required(),

            Forms\Components\TextInput::make('kode_barang')
                ->label('Kode Barang')
                ->required()
                ->unique(ignoreRecord: true),

            Forms\Components\TextInput::make('satuan')
                ->label('Satuan')
                ->default('pcs'),

            Forms\Components\TextInput::make('stok_awal')
                ->numeric()
                ->default(0),

            Forms\Components\TextInput::make('stok_masuk')
                ->numeric()
                ->default(0),

            Forms\Components\TextInput::make('stok_keluar')
                ->numeric()
                ->default(0),

            Forms\Components\TextInput::make('stok_akhir')
                ->disabled()
                ->dehydrated(false)
                ->numeric(),

            Forms\Components\Textarea::make('keterangan')
                ->label('Keterangan')
                ->rows(3),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama_barang')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('kode_barang'),
                Tables\Columns\TextColumn::make('satuan'),
                Tables\Columns\TextColumn::make('stok_awal'),
                Tables\Columns\TextColumn::make('stok_masuk'),
                Tables\Columns\TextColumn::make('stok_keluar'),
                Tables\Columns\TextColumn::make('stok_akhir')->badge()->color('success'),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListAtkItems::route('/'),
            'create' => Pages\CreateAtkItem::route('/create'),
            'edit' => Pages\EditAtkItem::route('/{record}/edit'),
            //'view' => Pages\ViewAtkItem::route('/{record}'),
        ];
    }
}