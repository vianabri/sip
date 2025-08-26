<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KegiatanInternalResource\Pages;
use App\Models\KegiatanInternal;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Section;

class KegiatanInternalResource extends Resource
{
    protected static ?string $model = KegiatanInternal::class;
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document';
    protected static ?string $navigationGroup = 'Laporan Kantor';
    protected static ?string $recordTitleAttribute = 'nama_kegiatan';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Section::make('Informasi Kegiatan')
                ->description('Isi detail kegiatan internal kantor')
                ->schema([
                    Forms\Components\TextInput::make('nama_kegiatan')
                        ->required()
                        ->label('Nama Kegiatan')
                        ->placeholder('Contoh: Rapat Evaluasi Bulanan'),

                    Forms\Components\DatePicker::make('tanggal_kegiatan')
                        ->required()
                        ->label('Tanggal Kegiatan'),

                    Forms\Components\TextInput::make('tempat_kegiatan')
                        ->label('Tempat Kegiatan')
                        ->placeholder('Contoh: Ruang Rapat Utama'),

                    Forms\Components\TextInput::make('penanggung_jawab')
                        ->label('Penanggung Jawab')
                        ->placeholder('Contoh: Bapak Ahmad, HRD'),

                    Forms\Components\TextInput::make('jumlah_peserta')
                        ->numeric()
                        ->label('Jumlah Peserta'),

                    Forms\Components\Textarea::make('deskripsi')
                        ->label('Deskripsi Kegiatan')
                        ->placeholder('Tuliskan ringkasan kegiatan...')
                        ->columnSpanFull(),
                ])->columns(2),

            Section::make('Anggaran & Dokumen')
                ->schema([
                    Forms\Components\TextInput::make('biaya')
                        ->numeric()
                        ->prefix('Rp')
                        ->label('Jumlah Biaya'),

                    Forms\Components\FileUpload::make('daftar_hadir')
                        ->label('Upload Daftar Hadir')
                        ->directory('daftar-hadir-kegiatan')
                        ->downloadable()
                        ->previewable(true)
                        ->acceptedFileTypes(['application/pdf', 'image/*']),
                ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama_kegiatan')
                    ->label('Nama Kegiatan')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('tanggal_kegiatan')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('tempat_kegiatan')
                    ->label('Tempat'),

                Tables\Columns\TextColumn::make('penanggung_jawab')
                    ->label('PJ Kegiatan'),

                Tables\Columns\TextColumn::make('jumlah_peserta')
                    ->label('Peserta')
                    ->sortable(),

                Tables\Columns\TextColumn::make('biaya')
                    ->label('Biaya')
                    ->money('idr', true),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListKegiatanInternals::route('/'),
            'create' => Pages\CreateKegiatanInternal::route('/create'),
            'edit' => Pages\EditKegiatanInternal::route('/{record}/edit'),
        ];
    }
}
