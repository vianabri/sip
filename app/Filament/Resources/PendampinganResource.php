<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PendampinganResource\Pages;
use App\Models\PendampinganKomunitas;
use App\Models\User;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;

class PendampinganResource extends Resource
{
    protected static ?string $model = PendampinganKomunitas::class;
    protected static ?string $navigationGroup = 'Kegiatan';
    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $navigationLabel = 'Pendampingan Komunitas';

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('nama_komunitas')->required(),
            Forms\Components\TextInput::make('tempat_pendampingan')->required(),
            Forms\Components\MultiSelect::make('staf_pendamping')
                ->relationship('staf', 'name') // relasi dengan User
                ->preload()
                ->required(),
            Forms\Components\Textarea::make('deskripsi')->required(),
            Forms\Components\TextInput::make('jumlah_peserta')->numeric()->required(),
            Forms\Components\Textarea::make('catatan'),
            Forms\Components\TextInput::make('komter'),
            Forms\Components\TextInput::make('fasilitator'),
            Forms\Components\FileUpload::make('notulis')->disk('public')->directory('notulis'),
            Forms\Components\FileUpload::make('dokumentasi')->disk('public')->directory('dokumentasi'),
            Forms\Components\DatePicker::make('tanggal_kegiatan')->required(),
            Forms\Components\Hidden::make('pengaju_id')->default(fn() => auth()->id()),
        ]);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama_komunitas')->searchable(),
                Tables\Columns\TextColumn::make('tempat_pendampingan'),
                Tables\Columns\TextColumn::make('jumlah_peserta'),
                Tables\Columns\TextColumn::make('tanggal_kegiatan')->date('d M Y'),
                Tables\Columns\TextColumn::make('pengaju.name')->label('Penginput'),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPendampingans::route('/'),
            'create' => Pages\CreatePendampingan::route('/create'),
            'edit' => Pages\EditPendampingan::route('/{record}/edit'),
        ];
    }
}
