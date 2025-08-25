<?php

namespace App\Exports;

use App\Models\SuratMasuk;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;


class SuratMasukExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    /**
     * Ambil data dari database.
     */
    public function collection()
    {
        return SuratMasuk::select(
            'no_surat',
            'tanggal_surat',
            'tanggal_terima',
            'pengirim',
            'perihal'
        )->get();
    }

    /**
     * Buat heading kolom di Excel.
     */
    public function headings(): array
    {
        return [
            'Nomor Surat',
            'Tanggal Surat',
            'Tanggal Terima',
            'Pengirim',
            'Perihal',
        ];
    }
}
