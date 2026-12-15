@extends('layouts.admin')

@section('title', 'Laporan Antrean')

@section('content')

    <div class="max-w-full">

        <div class="mb-6">
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">
                Laporan Antrean
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Ringkasan dan laporan aktivitas antrean rumah sakit.
            </p>
        </div>

        {{-- Filter laporan --}}
        <div class="sq-card p-5 mb-6">
            <form method="GET" action="{{ route('admin.laporan.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-2">
                        Tanggal Mulai
                    </label>
                    <input type="date" name="tanggal_mulai" value="{{ $tanggalMulai }}"
                        class="sq-input">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-2">
                        Tanggal Akhir
                    </label>
                    <input type="date" name="tanggal_akhir" value="{{ $tanggalAkhir }}"
                        class="sq-input">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-2">
                        Pilih Poli
                    </label>
                    <select name="poli_id" class="sq-input">
                        <option value="">Semua Poli</option>

                        @foreach ($polis as $poli)
                            <option value="{{ $poli->id }}"
                                {{ request('poli_id') == $poli->id ? 'selected' : '' }}>
                                {{ $poli->nama_poli }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-end gap-2">
                    <button type="submit"
                        class="sq-btn-primary">
                        Filter
                    </button>

                    <a href="{{ route('admin.laporan.index') }}"
                        class="sq-btn-secondary">
                        Reset
                    </a>

                    {{-- <a href="{{ route('admin.laporan.pdf', request()->query()) }}"
                        class="bg-rose-600 hover:bg-rose-700 text-white
          px-5 py-2.5 rounded-lg inline-flex items-center gap-2">

                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3
                     M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2
                     M4 4h16v8H4z" />
                        </svg>

                        Download PDF
                    </a> --}}
                </div>

            </form>
        </div>

        {{-- Statistik --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4 mb-6">

            <div class="sq-card p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Antrean</p>
                <h2 class="text-3xl font-bold text-slate-900 mt-2.5 tabular-nums">
                    {{ $totalAntrean }}
                </h2>
            </div>

            <div class="sq-card p-5 border-l-4 border-l-amber-500">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Menunggu</p>
                <h2 class="text-3xl font-bold text-amber-700 mt-2.5 tabular-nums">
                    {{ $menunggu }}
                </h2>
            </div>

            <div class="sq-card p-5 border-l-4 border-l-teal-600">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Dipanggil</p>
                <h2 class="text-3xl font-bold text-teal-700 mt-2.5 tabular-nums">
                    {{ $dipanggil }}
                </h2>
            </div>

            <div class="sq-card p-5 border-l-4 border-l-indigo-500">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Dilayani</p>
                <h2 class="text-3xl font-bold text-indigo-700 mt-2.5 tabular-nums">
                    {{ $dilayani }}
                </h2>
            </div>

            <div class="sq-card p-5 border-l-4 border-l-emerald-600">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Selesai</p>
                <h2 class="text-3xl font-bold text-emerald-700 mt-2.5 tabular-nums">
                    {{ $selesai }}
                </h2>
            </div>

            <div class="sq-card p-5 border-l-4 border-l-rose-500">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Dilewati</p>
                <h2 class="text-3xl font-bold text-rose-700 mt-2.5 tabular-nums">
                    {{ $dilewati }}
                </h2>
            </div>

        </div>

        {{-- Grafik --}}
        <div class="sq-card p-5 sm:p-6 mb-6">
            <h2 class="text-base font-bold text-slate-900 mb-4">
                Jumlah Antrean Berdasarkan Poli
            </h2>

            <div class="h-80">
                <canvas id="grafikPoli"></canvas>
            </div>
        </div>

        {{-- Tabel laporan --}}
        <div class="sq-card overflow-hidden">

            <div class="p-5 border-b border-stone-200/80">
                <h2 class="text-base font-bold text-slate-900">
                    Riwayat Antrean
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    Data antrean berdasarkan periode yang dipilih.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-slate-600">
                    <thead class="sq-table-head">
                        <tr>
                            <th class="px-6 py-3.5">No.</th>
                            <th class="px-6 py-3.5">Nomor Antrean</th>
                            <th class="px-6 py-3.5">Pasien</th>
                            <th class="px-6 py-3.5">Poli</th>
                            <th class="px-6 py-3.5">Tanggal</th>
                            <th class="px-6 py-3.5">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-stone-100">
                        @forelse($antrians as $antrian)
                            <tr class="bg-white hover:bg-stone-50/70 transition-colors">
                                <td class="px-6 py-4 text-slate-500 tabular-nums">
                                    {{ $loop->iteration + ($antrians->currentPage() - 1) * $antrians->perPage() }}
                                </td>

                                <td class="px-6 py-4 font-mono font-bold text-teal-700 tabular-nums">
                                    {{ $antrian->nomor_antrean }}
                                </td>

                                <td class="px-6 py-4 font-medium text-slate-900">
                                    {{ $antrian->user->name ?? '-' }}
                                </td>

                                <td class="px-6 py-4 text-slate-600">
                                    {{ $antrian->poli->nama_poli ?? '-' }}
                                </td>

                                <td class="px-6 py-4 text-slate-500 tabular-nums">
                                    {{ \Carbon\Carbon::parse($antrian->tanggal_antrean)->format('d-m-Y') }}
                                </td>

                                <td class="px-6 py-4">
                                    @php
                                        $warna = [
                                            'menunggu' => 'bg-amber-50 text-amber-800 ring-amber-600/20',
                                            'dipanggil' => 'bg-teal-50 text-teal-800 ring-teal-600/20',
                                            'dilayani' => 'bg-indigo-50 text-indigo-800 ring-indigo-600/20',
                                            'selesai' => 'bg-emerald-50 text-emerald-800 ring-emerald-600/20',
                                            'dilewati' => 'bg-rose-50 text-rose-800 ring-rose-600/20',
                                        ];

                                        $status = $antrian->status;
                                    @endphp

                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ring-1 ring-inset
                                    {{ $warna[$status] ?? 'bg-stone-100 text-slate-700 ring-stone-300' }}">
                                        {{ ucfirst($status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-10 text-sm text-slate-400">
                                    Tidak ada data antrean pada periode ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-stone-100">
                {{ $antrians->links() }}
            </div>

        </div>

    </div>

    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const namaPoli = @json($laporanPoli->map(fn($item) => $item->poli->nama_poli ?? 'Poli tidak ditemukan')->values());

        const jumlahAntrean = @json($laporanPoli->pluck('total')->values());

        new Chart(document.getElementById('grafikPoli'), {
            type: 'bar',
            data: {
                labels: namaPoli,
                datasets: [{
                    label: 'Jumlah Antrean',
                    data: jumlahAntrean,
                    backgroundColor: 'rgba(15, 118, 110, 0.85)',
                    borderColor: '#0F766E',
                    borderWidth: 1,
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });
    </script>

@endsection
