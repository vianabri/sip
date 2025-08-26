<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LaporanPendidikanSosialisasiResource\Pages;
use App\Models\LaporanPendidikanSosialisasi;
use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;

class LaporanPendidikanSosialisasiResource extends Resource
{
    protected static ?string $model = LaporanPendidikanSosialisasi::class;
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';
    protected static ?string $navigationGroup = 'Laporan';
    protected static ?string $recordTitleAttribute = 'jenis_kegiatan';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('jenis_kegiatan')
                    ->options([
                        'Sosialisasi' => 'Sosialisasi',
                        'Pendidikan Dasar' => 'Pendidikan Dasar',
                    ])
                    ->required()
                    ->label('Jenis Kegiatan'),

                Forms\Components\TextInput::make('jumlah_peserta')
                    ->numeric()
                    ->required()
                    ->label('Jumlah Peserta'),

                Forms\Components\TextInput::make('fasilitator')
                    ->required(),

                Forms\Components\TextInput::make('co_fasilitator')
                    ->label('Co Fasilitator'),

                Forms\Components\DatePicker::make('tanggal_kegiatan')
                    ->required()
                    ->label('Tanggal Kegiatan'),

                Forms\Components\TextInput::make('jumlah_biaya')
                    ->numeric()
                    ->prefix('Rp')
                    ->required()
                    ->label('Jumlah Biaya'),

                Forms\Components\FileUpload::make('daftar_hadir')
                    ->directory('daftar-hadir')
                    ->label('Upload Daftar Hadir')
                    ->acceptedFileTypes(['application/pdf', 'image/*']),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('jenis_kegiatan')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('jumlah_peserta')
                    ->sortable(),
                Tables\Columns\TextColumn::make('fasilitator'),
                Tables\Columns\TextColumn::make('co_fasilitator'),
                Tables\Columns\TextColumn::make('tanggal_kegiatan')
                    ->date(),
                Tables\Columns\TextColumn::make('jumlah_biaya')
                    ->money('idr', true),
                Tables\Columns\IconColumn::make('daftar_hadir')
                    ->boolean(fn($record) => !empty($record->daftar_hadir)),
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
            'index' => Pages\ListLaporanPendidikanSosialisasis::route('/'),
            'create' => Pages\CreateLaporanPendidikanSosialisasi::route('/create'),
            'edit' => Pages\EditLaporanPendidikanSosialisasi::route('/{record}/edit'),
        ];
    }
}
