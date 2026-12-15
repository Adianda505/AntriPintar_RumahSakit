@extends('layouts.admin')

@section('title', 'Laporan Antrean')

@section('content')

    <div class="p-4 sm:p-6">

        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">
                Laporan Antrean
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Ringkasan dan laporan aktivitas antrean rumah sakit.
            </p>
        </div>

        {{-- Filter laporan --}}
        <div class="bg-white rounded-xl shadow-sm border p-5 mb-6">
            <form method="GET" action="{{ route('admin.laporan.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">

                <div>
                    <label class="block text-sm font-medium mb-2">
                        Tanggal Mulai
                    </label>
                    <input type="date" name="tanggal_mulai" value="{{ $tanggalMulai }}"
                        class="w-full rounded-lg border-gray-300">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">
                        Tanggal Akhir
                    </label>
                    <input type="date" name="tanggal_akhir" value="{{ $tanggalAkhir }}"
                        class="w-full rounded-lg border-gray-300">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">
                        Pilih Poli
                    </label>
                    <select name="poli_id" class="w-full rounded-lg border-gray-300">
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
                        class="bg-blue-700 hover:bg-blue-800
                        text-white px-5 py-2.5 rounded-lg">
                        Filter
                    </button>

                    <a href="{{ route('admin.laporan.index') }}"
                        class="bg-gray-100 hover:bg-gray-200
                   text-gray-700 px-5 py-2.5 rounded-lg">
                        Reset
                    </a>

                    {{-- <a href="{{ route('admin.laporan.pdf', request()->query()) }}"
                        class="bg-red-600 hover:bg-red-700 text-white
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
        <div class="grid grid-cols-1 sm:grid-cols-2
                xl:grid-cols-3 gap-4 mb-6">

            <div class="bg-white border rounded-xl p-5 shadow-sm">
                <p class="text-sm text-gray-500">Total Antrean</p>
                <h2 class="text-3xl font-bold text-gray-900 mt-2">
                    {{ $totalAntrean }}
                </h2>
            </div>

            <div class="bg-white border rounded-xl p-5 shadow-sm">
                <p class="text-sm text-gray-500">Menunggu</p>
                <h2 class="text-3xl font-bold text-yellow-600 mt-2">
                    {{ $menunggu }}
                </h2>
            </div>

            <div class="bg-white border rounded-xl p-5 shadow-sm">
                <p class="text-sm text-gray-500">Dipanggil</p>
                <h2 class="text-3xl font-bold text-blue-600 mt-2">
                    {{ $dipanggil }}
                </h2>
            </div>

            <div class="bg-white border rounded-xl p-5 shadow-sm">
                <p class="text-sm text-gray-500">Dilayani</p>
                <h2 class="text-3xl font-bold text-indigo-600 mt-2">
                    {{ $dilayani }}
                </h2>
            </div>

            <div class="bg-white border rounded-xl p-5 shadow-sm">
                <p class="text-sm text-gray-500">Selesai</p>
                <h2 class="text-3xl font-bold text-green-600 mt-2">
                    {{ $selesai }}
                </h2>
            </div>

            <div class="bg-white border rounded-xl p-5 shadow-sm">
                <p class="text-sm text-gray-500">Dilewati</p>
                <h2 class="text-3xl font-bold text-red-600 mt-2">
                    {{ $dilewati }}
                </h2>
            </div>

        </div>

        {{-- Grafik --}}
        <div class="bg-white border rounded-xl shadow-sm p-5 mb-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">
                Jumlah Antrean Berdasarkan Poli
            </h2>

            <div class="h-80">
                <canvas id="grafikPoli"></canvas>
            </div>
        </div>

        {{-- Tabel laporan --}}
        <div class="bg-white border rounded-xl shadow-sm">

            <div class="p-5 border-b">
                <h2 class="text-lg font-semibold">
                    Riwayat Antrean
                </h2>
                <p class="text-sm text-gray-500">
                    Data antrean berdasarkan periode yang dipilih.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-600">
                    <thead class="bg-gray-50 text-gray-700 uppercase text-xs">
                        <tr>
                            <th class="px-6 py-4">No.</th>
                            <th class="px-6 py-4">Nomor Antrean</th>
                            <th class="px-6 py-4">Pasien</th>
                            <th class="px-6 py-4">Poli</th>
                            <th class="px-6 py-4">Tanggal</th>
                            <th class="px-6 py-4">Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($antrians as $antrian)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-6 py-4">
                                    {{ $loop->iteration + ($antrians->currentPage() - 1) * $antrians->perPage() }}
                                </td>

                                <td class="px-6 py-4 font-semibold text-gray-900">
                                    {{ $antrian->nomor_antrean }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ $antrian->user->name ?? '-' }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ $antrian->poli->nama_poli ?? '-' }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ \Carbon\Carbon::parse($antrian->tanggal_antrean)->format('d-m-Y') }}
                                </td>

                                <td class="px-6 py-4">
                                    @php
                                        $warna = [
                                            'menunggu' => 'bg-yellow-100 text-yellow-800',
                                            'dipanggil' => 'bg-blue-100 text-blue-800',
                                            'dilayani' => 'bg-indigo-100 text-indigo-800',
                                            'selesai' => 'bg-green-100 text-green-800',
                                            'dilewati' => 'bg-red-100 text-red-800',
                                        ];

                                        $status = $antrian->status;
                                    @endphp

                                    <span
                                        class="px-3 py-1 rounded-full text-xs font-medium
                                    {{ $warna[$status] ?? 'bg-gray-100 text-gray-700' }}">
                                        {{ ucfirst($status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-8 text-gray-500">
                                    Tidak ada data antrean pada periode ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-5">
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
