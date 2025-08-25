<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InventarisResource\Pages;
use App\Models\Inventaris;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\Resource;
use Filament\Forms\Form;
use Filament\Tables\Table;

class InventarisResource extends Resource
{
    protected static ?string $model = Inventaris::class;
    protected static ?string $navigationIcon = 'heroicon-o-archive-box';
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

            Forms\Components\TextInput::make('kategori')
                ->label('Kategori')
                ->required(),

            Forms\Components\TextInput::make('jumlah')
                ->numeric()
                ->minValue(0)
                ->default(0)
                ->required(),

            Forms\Components\Select::make('kondisi')
                ->options([
                    'Baik' => 'Baik',
                    'Rusak' => 'Rusak',
                    'Hilang' => 'Hilang',
                ])
                ->default('Baik'),

            Forms\Components\TextInput::make('lokasi')
                ->label('Lokasi'),

            Forms\Components\Textarea::make('keterangan')
                ->label('Keterangan')
                ->rows(3),

            Forms\Components\FileUpload::make('gambar')
                ->label('Foto Barang')
                ->directory('inventaris')
                ->image()
                ->imageEditor()
                ->downloadable()
                ->previewable(true)
                ->nullable(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('gambar')
                    ->label('Foto')
                    ->circular()
                    ->size(40),

                Tables\Columns\TextColumn::make('nama_barang')
                    ->label('Nama Barang')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('kode_barang')
                    ->label('Kode Barang')
                    ->sortable(),

                Tables\Columns\TextColumn::make('kategori')
                    ->label('Kategori')
                    ->sortable(),

                Tables\Columns\TextColumn::make('jumlah')
                    ->label('Jumlah')
                    ->sortable(),

                Tables\Columns\BadgeColumn::make('kondisi')
                    ->label('Kondisi')
                    ->colors([
                        'success' => 'Baik',
                        'warning' => 'Rusak',
                        'danger'  => 'Hilang',
                    ]),

                Tables\Columns\TextColumn::make('lokasi')
                    ->label('Lokasi')
                    ->limit(20),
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
            'index' => Pages\ListInventaris::route('/'),
            'create' => Pages\CreateInventaris::route('/create'),
            'edit' => Pages\EditInventaris::route('/{record}/edit'),
          //  'view' => Pages\ViewInventaris::route('/{record}'),
        ];
    }
}
