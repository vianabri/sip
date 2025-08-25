<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LaporanPenagihanResource\Pages;
use App\Models\LaporanPenagihan;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;

class LaporanPenagihanResource extends Resource
{
    protected static ?string $model = LaporanPenagihan::class;
    protected static ?string $navigationGroup = 'Keuangan';
    protected static ?string $navigationIcon = 'heroicon-o-currency-dollar';
    protected static ?string $navigationLabel = 'Laporan Penagihan';

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('nama_nasabah')->required(),
            Forms\Components\DatePicker::make('tanggal_tagihan')->required(),
            Forms\Components\TextInput::make('jumlah_tagihan')
                ->numeric()
                ->required()
                ->prefix('Rp'),
            Forms\Components\Select::make('status')
                ->options([
                    'pending'=>'Pending',
                    'lunas'=>'Lunas',
                    'terlambat'=>'Terlambat',
                ])
                ->default('pending')
                ->required(),
            Forms\Components\Textarea::make('keterangan'),
            Forms\Components\FileUpload::make('foto_bukti')
                ->label('Upload Foto Bukti')
                ->image()
                ->disk('public')
                ->directory('penagihan'),
            Forms\Components\TextInput::make('penginput_id')
                ->label('ID Penginput')
                ->default(fn() => auth()->id())
                ->disabled(),
        ]);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama_nasabah')->searchable(),
                Tables\Columns\TextColumn::make('tanggal_tagihan')->date('d M Y')->sortable(),
                Tables\Columns\TextColumn::make('jumlah_tagihan')->money('idr', true),
                Tables\Columns\BadgeColumn::make('status')
                    ->colors([
                        'primary' => 'pending',
                        'success' => 'lunas',
                        'danger' => 'terlambat',
                    ]),
                Tables\Columns\ImageColumn::make('foto_bukti')
                    ->label('Foto Bukti')
                    ->disk('public')
                    ->circular(),
                Tables\Columns\TextColumn::make('penginput.name')
                    ->label('Penginput')
                    ->sortable()
                    ->searchable(),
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
            'index'=>Pages\ListLaporanPenagihans::route('/'),
            'create'=>Pages\CreateLaporanPenagihan::route('/create'),
            'edit'=>Pages\EditLaporanPenagihan::route('/{record}/edit'),
        ];
    }
}
