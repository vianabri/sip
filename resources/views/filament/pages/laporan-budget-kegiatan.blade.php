<x-filament::page>
    <x-filament::card>
        <form class="flex gap-4 mb-4">
            <x-filament::input.wrapper label="Status">
                <select wire:model="statusFilter" class="w-full rounded border-gray-300">
                    <option value="">Semua</option>
                    <option value="pending">Pending</option>
                    <option value="disetujui">Disetujui</option>
                    <option value="ditolak">Ditolak</option>
                </select>
            </x-filament::input.wrapper>

            <x-filament::input.wrapper label="Dari Tanggal">
                <input type="date" wire:model="fromDate" class="w-full rounded border-gray-300"/>
            </x-filament::input.wrapper>

            <x-filament::input.wrapper label="Sampai Tanggal">
                <input type="date" wire:model="untilDate" class="w-full rounded border-gray-300"/>
            </x-filament::input.wrapper>
        </form>
    </x-filament::card>

    <x-filament::card>
        <h2 class="text-lg font-bold mb-2">Tabel Budget Kegiatan</h2>
        <table class="w-full table-auto border-collapse border border-gray-300">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border p-2">Judul Kegiatan</th>
                    <th class="border p-2">Tanggal</th>
                    <th class="border p-2">Frekuensi</th>
                    <th class="border p-2">Lama</th>
                    <th class="border p-2">Peserta</th>
                    <th class="border p-2">Grand Total (Rp)</th>
                    <th class="border p-2">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($records as $r)
                    <tr>
                        <td class="border p-2">{{ $r->judul_kegiatan }}</td>
                        <td class="border p-2">{{ \Carbon\Carbon::parse($r->tanggal_pengajuan)->format('d M Y') }}</td>
                        <td class="border p-2">{{ $r->frekuensi }}</td>
                        <td class="border p-2">{{ $r->lama_kegiatan }}</td>
                        <td class="border p-2">{{ $r->jumlah_peserta }}</td>
                        <td class="border p-2">{{ number_format($r->items->sum('total'),0,',','.') }}</td>
                        <td class="border p-2">{{ ucfirst($r->status) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </x-filament::card>

    <x-filament::card class="mt-4">
        <h2 class="text-lg font-bold mb-2">Grafik Budget Kegiatan</h2>
        @if($chartData->isNotEmpty())
        <canvas id="budgetChart"></canvas>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            const ctx = document.getElementById('budgetChart').getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: @json($chartData->keys()),
                    datasets: [{
                        label: 'Total Budget (Rp)',
                        data: @json($chartData->values()),
                        backgroundColor: 'rgba(59, 130, 246, 0.7)',
                    }]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true } }
                }
            });
        </script>
        @endif
    </x-filament::card>
</x-filament::page>
