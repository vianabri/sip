<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BudgetRequestResource\Pages;
use App\Models\BudgetRequest;
use App\Models\BudgetRequestItem;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;

class BudgetRequestResource extends Resource
{
    protected static ?string $model = BudgetRequest::class;
    protected static ?string $navigationGroup = 'Keuangan';
    protected static ?string $navigationIcon = 'heroicon-o-currency-dollar';
    protected static ?string $navigationLabel = 'Permintaan Budget Kegiatan';

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form->schema([
            Forms\Components\Section::make('Informasi Kegiatan')
                ->schema([
                    Forms\Components\TextInput::make('judul_kegiatan')->required()->maxLength(150),
                    Forms\Components\DatePicker::make('tanggal_pengajuan')->required(),
                    Forms\Components\Textarea::make('deskripsi')->columnSpanFull(),
                    Forms\Components\TextInput::make('frekuensi')->numeric()->default(1)->required()->label('Frekuensi'),
                    Forms\Components\TextInput::make('lama_kegiatan')->required()->label('Lama Kegiatan'),
                    Forms\Components\TextInput::make('jumlah_peserta')->numeric()->default(0)->required()->label('Jumlah Peserta'),
                ])->columns(2),

                /** @var \Illuminate\Database\Eloquent\Collection<\App\Models\BudgetRequestItem> $items */

            Forms\Components\Section::make('Detail Kebutuhan')
                ->schema([
                    Forms\Components\Repeater::make('items')
                        ->relationship('items') // <--- pastikan nama relasi sesuai method di model BudgetRequest
                        ->schema([
                            Forms\Components\TextInput::make('nama_item')->required()->label('Nama Item')->placeholder('Insentif peserta, Transportasi, Konsumsi'),
                            Forms\Components\TextInput::make('jumlah')->numeric()->default(1)->required(),
                            Forms\Components\TextInput::make('satuan')->placeholder('pcs, paket, orang'),
                            Forms\Components\TextInput::make('harga_satuan')->numeric()->prefix('Rp')->required(),
                            Forms\Components\TextInput::make('total')->numeric()->prefix('Rp')->disabled()
                                ->reactive()
                                ->afterStateUpdated(function ($state, callable $set, $get){
                                    $set('total', ($get('jumlah')??1) * ($get('harga_satuan')??0));
                                }),
                        ])->columns(5)->defaultItems(3)
                ])->collapsible(),

            Forms\Components\Section::make('Budget & Status')
                ->schema([
                    Forms\Components\Select::make('status')->options([
                        'pending'=>'Pending',
                        'disetujui'=>'Disetujui',
                        'ditolak'=>'Ditolak',
                    ])->default('pending')->required(),
                ])->columns(1),

      Forms\Components\TextInput::make('pengaju_id')
    ->label('ID Pengaju')
    ->default(fn() => auth()->id())
    ->disabled(),
        ]);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('judul_kegiatan')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('tanggal_pengajuan')->date('d M Y')->sortable(),
                Tables\Columns\TextColumn::make('frekuensi')->label('Frekuensi'),
                Tables\Columns\TextColumn::make('lama_kegiatan')->label('Lama'),
                Tables\Columns\TextColumn::make('jumlah_peserta')->label('Peserta'),
                Tables\Columns\TextColumn::make('grand_total')
                    ->label('Grand Total')
                    ->getStateUsing(fn($record)=>$record->items->sum('total'))
                    ->money('idr', true),
                Tables\Columns\BadgeColumn::make('status')->sortable(),
                Tables\Columns\TextColumn::make('pengaju.name')->label('Pengaju')->sortable()->searchable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')->options([
                    'pending'=>'Pending',
                    'disetujui'=>'Disetujui',
                    'ditolak'=>'Ditolak',
                ])
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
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
            'index'=>Pages\ListBudgetRequests::route('/'),
            'create'=>Pages\CreateBudgetRequest::route('/create'),
            'edit'=>Pages\EditBudgetRequest::route('/{record}/edit'),
            'laporan'=>Pages\LaporanBudgetKegiatan::route('/laporan'),
        ];
    }
}
