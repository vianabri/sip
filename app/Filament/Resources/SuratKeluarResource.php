<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SuratKeluarResource\Pages;
use App\Models\SuratKeluar;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\Resource;
use Filament\Forms\Form;
use Filament\Tables\Table;

class SuratKeluarResource extends Resource
{
    protected static ?string $model = SuratKeluar::class;
    protected static ?string $navigationIcon = 'heroicon-o-paper-airplane';
    protected static ?string $navigationGroup = 'Manajemen Surat';
    protected static ?string $recordTitleAttribute = 'no_surat';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('no_surat')
                ->label('Nomor Surat')
                ->required()
                ->unique(ignoreRecord: true),

            Forms\Components\DatePicker::make('tanggal_surat')
                ->label('Tanggal Surat')
                ->required(),

            Forms\Components\DatePicker::make('tanggal_keluar')
                ->label('Tanggal Keluar'),

            Forms\Components\TextInput::make('penerima')
                ->label('Penerima')
                ->required(),

            Forms\Components\TextInput::make('perihal')
                ->label('Perihal')
                ->required(),

            Forms\Components\FileUpload::make('file_surat')
                ->label('File Surat')
                ->directory('surat-keluar')
                ->downloadable()
                ->previewable(false)
                ->acceptedFileTypes(['application/pdf', 'image/*']),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('no_surat')
                    ->label('Nomor Surat')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('tanggal_surat')
                    ->label('Tanggal Surat')
                    ->date()
                    ->sortable(),

                Tables\Columns\TextColumn::make('tanggal_keluar')
                    ->label('Tanggal Keluar')
                    ->date()
                    ->sortable(),

                Tables\Columns\TextColumn::make('penerima')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('perihal')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\IconColumn::make('file_surat')
                    ->label('Lampiran')
                    ->boolean(fn ($record) => !empty($record->file_surat)),
            ])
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
            'index' => Pages\ListSuratKeluars::route('/'),
            'create' => Pages\CreateSuratKeluar::route('/create'),
            'edit' => Pages\EditSuratKeluar::route('/{record}/edit'),
           // 'view' => Pages\ViewSuratKeluar::route('/{record}'),
        ];
    }
}
