<?php

namespace App\Filament\Resources\BudgetRequestResource\Pages;

use App\Filament\Resources\BudgetRequestResource;
use Filament\Resources\Pages\Page;

class LaporanBudgetKegiatan extends Page
{
    protected static string $resource = BudgetRequestResource::class;
    protected static string $view = 'filament.resources.budget-request-resource.pages.laporan-budget-kegiatan';
    protected static ?string $title = 'Laporan Budget Kegiatan';

    protected static ?string $navigationLabel = 'Laporan Budget Kegiatan';
    protected static ?string $navigationGroup = 'Keuangan';
    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';
    protected static bool $shouldRegisterNavigation = true;

    public $statusFilter;
    public $fromDate;
    public $untilDate;
    public $records;
    public $chartData;

    public function mount(): void
    {
        $this->loadData();
    }

    public function loadData(): void
    {
        $query = \App\Models\BudgetRequest::query()
            ->when($this->statusFilter, fn($q) => $q->where('status', $this->statusFilter))
            ->when($this->fromDate, fn($q) => $q->whereDate('tanggal_pengajuan', '>=', $this->fromDate))
            ->when($this->untilDate, fn($q) => $q->whereDate('tanggal_pengajuan', '<=', $this->untilDate))
            ->with('items');

        $this->records = $query->get();
        $this->chartData = $this->records->mapWithKeys(fn($r)=>[$r->judul_kegiatan => $r->items->sum('total')]);
    }

    public function updated($propertyName): void
    {
        $this->loadData();
    }
}
