<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SuratMasukResource\Pages;
use App\Filament\Resources\SuratMasukResource\RelationManagers;
use App\Models\SuratMasuk;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Exports\SuratMasukExport;
use Maatwebsite\Excel\Facades\Excel;
use Filament\Tables\Actions\Action;

class SuratMasukResource extends Resource
{
     protected static ?string $model = SuratMasuk::class;
    protected static ?string $navigationIcon = 'heroicon-o-inbox';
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

            Forms\Components\DatePicker::make('tanggal_terima')
                ->label('Tanggal Terima'),

            Forms\Components\TextInput::make('pengirim')
                ->label('Pengirim')
                ->required(),

            Forms\Components\TextInput::make('perihal')
                ->label('Perihal')
                ->required(),

            Forms\Components\FileUpload::make('file_surat')
                ->label('File Surat')
                ->directory('surat-masuk')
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
                    ->searchable()
                    ->sortable(),
Tables\Columns\TextColumn::make('tanggal_surat')
                    ->label('Tanggal Surat')
                    ->date()
                    ->sortable(),

                Tables\Columns\TextColumn::make('tanggal_terima')
                    ->label('Tanggal Terima')
                    ->date()
                    ->sortable(),

                Tables\Columns\TextColumn::make('pengirim')
                    ->searchable(),

                Tables\Columns\TextColumn::make('perihal')
                    ->searchable(),

                Tables\Columns\IconColumn::make('file_surat')
                    ->label('Lampiran')
                    ->boolean(fn ($record) => !empty($record->file_surat)),
            ])
            ->filters([
                //
            ])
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
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSuratMasuks::route('/'),
            'create' => Pages\CreateSuratMasuk::route('/create'),
            'edit' => Pages\EditSuratMasuk::route('/{record}/edit'),
        ];
    }
}
