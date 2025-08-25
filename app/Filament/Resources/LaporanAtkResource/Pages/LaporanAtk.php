<?php

namespace App\Filament\Pages;

use App\Models\AtkItem;
use App\Models\AtkTransaction;
use Filament\Forms;
use Filament\Pages\Page;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class LaporanAtk extends Page implements Tables\Contracts\HasTable, Forms\Contracts\HasForms
{
    use Tables\Concerns\InteractsWithTable;
    use Forms\Concerns\InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-document-chart-bar';
    protected static ?string $navigationGroup = 'Laporan';
    protected static string $view = 'filament.pages.laporan-atk';
    protected static ?string $title = 'Laporan ATK';

    public ?string $tanggal_awal = null;
    public ?string $tanggal_akhir = null;

    public function mount(): void
    {
        $this->tanggal_awal = now()->startOfMonth()->toDateString();
        $this->tanggal_akhir = now()->endOfMonth()->toDateString();
    }

    protected function getFormSchema(): array
    {
        return [
            Forms\Components\DatePicker::make('tanggal_awal')
                ->label('Tanggal Awal')
                ->reactive(),

            Forms\Components\DatePicker::make('tanggal_akhir')
                ->label('Tanggal Akhir')
                ->reactive(),
        ];
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(
                AtkItem::query()
            )
            ->columns([
                Tables\Columns\TextColumn::make('nama_barang')
                    ->label('Barang'),

                Tables\Columns\TextColumn::make('satuan'),

                Tables\Columns\TextColumn::make('stok_awal'),

                Tables\Columns\TextColumn::make('stok_masuk_custom')
                    ->label('Masuk')
                    ->getStateUsing(fn ($record) => 
                        AtkTransaction::where('atk_item_id', $record->id)
                            ->where('tipe', 'masuk')
                            ->whereBetween('tanggal', [$this->tanggal_awal, $this->tanggal_akhir])
                            ->sum('jumlah')
                    ),

                Tables\Columns\TextColumn::make('stok_keluar_custom')
                    ->label('Keluar')
                    ->getStateUsing(fn ($record) => 
                        AtkTransaction::where('atk_item_id', $record->id)
                            ->where('tipe', 'keluar')
                            ->whereBetween('tanggal', [$this->tanggal_awal, $this->tanggal_akhir])
                            ->sum('jumlah')
                    ),

                Tables\Columns\TextColumn::make('saldo_akhir')
                    ->label('Saldo Akhir')
                    ->getStateUsing(fn ($record) => $record->stok_akhir),
            ]);
    }
}
