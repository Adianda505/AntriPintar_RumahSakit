@extends('layouts.admin')

@section('title', 'Data Antrean')
@section('content')

<div class="mb-6">
    <h1 class="text-2xl font-bold tracking-tight text-slate-900">
        Data Antrean
    </h1>

    <p class="mt-1 text-sm text-slate-500">
        Pantau seluruh antrean pasien dari semua Poli.
    </p>
</div>

<!-- Statistik -->
<div class="grid grid-cols-1 gap-4 mb-6 sm:grid-cols-2 xl:grid-cols-3">

    <div class="sq-card p-5">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Antrean</p>
        <h2 class="mt-2.5 text-3xl font-bold text-slate-900 tabular-nums">
            {{ $totalAntrean }}
        </h2>
    </div>

    <div class="sq-card p-5 border-l-4 border-l-amber-500">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Menunggu</p>
        <h2 class="mt-2.5 text-3xl font-bold text-amber-700 tabular-nums">
            {{ $antreanMenunggu }}
        </h2>
    </div>

    <div class="sq-card p-5 border-l-4 border-l-teal-600">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Dipanggil</p>
        <h2 class="mt-2.5 text-3xl font-bold text-teal-700 tabular-nums">
            {{ $antreanDipanggil }}
        </h2>
    </div>

    <div class="sq-card p-5 border-l-4 border-l-indigo-500">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Sedang Dilayani</p>
        <h2 class="mt-2.5 text-3xl font-bold text-indigo-700 tabular-nums">
            {{ $antreanDilayani }}
        </h2>
    </div>

    <div class="sq-card p-5 border-l-4 border-l-emerald-600">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Selesai</p>
        <h2 class="mt-2.5 text-3xl font-bold text-emerald-700 tabular-nums">
            {{ $antreanSelesai }}
        </h2>
    </div>

    <div class="sq-card p-5 border-l-4 border-l-rose-500">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Dilewati</p>
        <h2 class="mt-2.5 text-3xl font-bold text-rose-700 tabular-nums">
            {{ $antreanDilewati }}
        </h2>
    </div>

</div>

<!-- Filter -->
<div class="sq-card p-5 mb-6">

    <h3 class="mb-4 text-sm font-bold text-slate-900">
        Filter Data Antrean
    </h3>

    <form method="GET"
          action="{{ route('admin.antrian.index') }}"
          class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">

        <!-- Pencarian -->
        <div>
            <label class="block mb-2 text-xs font-semibold uppercase tracking-wider text-slate-500">
                Cari Pasien
            </label>

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Nama atau email pasien"
                class="sq-input">
        </div>

        <!-- Tanggal -->
        <div>
            <label class="block mb-2 text-xs font-semibold uppercase tracking-wider text-slate-500">
                Tanggal Antrean
            </label>

            <input
                type="date"
                name="tanggal"
                value="{{ request('tanggal') }}"
                class="sq-input">
        </div>

        <!-- Poli -->
        <div>
            <label class="block mb-2 text-xs font-semibold uppercase tracking-wider text-slate-500">
                Poli
            </label>

            <select
                name="poli_id"
                class="sq-input">

                <option value="">Semua Poli</option>

                @foreach($polis as $poli)
                    <option
                        value="{{ $poli->id }}"
                        {{ request('poli_id') == $poli->id ? 'selected' : '' }}>
                        {{ $poli->nama_poli }}
                    </option>
                @endforeach

            </select>
        </div>

        <!-- Status -->
        <div>
            <label class="block mb-2 text-xs font-semibold uppercase tracking-wider text-slate-500">
                Status Antrean
            </label>

            <select
                name="status"
                class="sq-input">

                <option value="">Semua Status</option>

                <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>
                    Menunggu
                </option>

                <option value="dipanggil" {{ request('status') == 'dipanggil' ? 'selected' : '' }}>
                    Dipanggil
                </option>

                <option value="dilayani" {{ request('status') == 'dilayani' ? 'selected' : '' }}>
                    Dilayani
                </option>

                <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>
                    Selesai
                </option>

                <option value="dilewati" {{ request('status') == 'dilewati' ? 'selected' : '' }}>
                    Dilewati
                </option>

            </select>
        </div>

        <div class="flex flex-wrap gap-2 md:col-span-2 xl:col-span-4 pt-1">

            <button type="submit"
                class="sq-btn-primary">
                Terapkan Filter
            </button>

            <a href="{{ route('admin.antrian.index') }}"
                class="sq-btn-secondary">
                Reset
            </a>

        </div>

    </form>
</div>

<!-- Tabel Antrean -->
<div class="sq-card overflow-hidden">

    <div class="p-5 border-b border-stone-200/80">
        <h3 class="text-base font-bold text-slate-900">
            Seluruh Data Antrean
        </h3>

        <p class="mt-0.5 text-xs text-slate-500">
            Menampilkan {{ $antrians->firstItem() ?? 0 }}
            - {{ $antrians->lastItem() ?? 0 }}
            dari {{ $antrians->total() }} data.
        </p>
    </div>

    <div class="overflow-x-auto">

        <table class="w-full text-sm text-left text-slate-600">

            <thead class="sq-table-head">
                <tr>
                    <th class="px-6 py-3.5">No.</th>
                    <th class="px-6 py-3.5">Nomor Antrean</th>
                    <th class="px-6 py-3.5">Nama Pasien</th>
                    <th class="px-6 py-3.5">Poli</th>
                    <th class="px-6 py-3.5">Tanggal</th>
                    <th class="px-6 py-3.5">Status</th>
                    <th class="px-6 py-3.5">Waktu Dipanggil</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-stone-100">

                @forelse($antrians as $index => $antrian)

                    @php
                        $warnaStatus = [
                            'menunggu' => 'bg-amber-50 text-amber-800 ring-amber-600/20',
                            'dipanggil' => 'bg-teal-50 text-teal-800 ring-teal-600/20',
                            'dilayani' => 'bg-indigo-50 text-indigo-800 ring-indigo-600/20',
                            'selesai' => 'bg-emerald-50 text-emerald-800 ring-emerald-600/20',
                            'dilewati' => 'bg-rose-50 text-rose-800 ring-rose-600/20',
                        ];
                    @endphp

                    <tr class="bg-white hover:bg-stone-50/70 transition-colors">

                        <td class="px-6 py-4 text-slate-500 tabular-nums">
                            {{ $antrians->firstItem() + $index }}
                        </td>

                        <td class="px-6 py-4 font-mono font-bold text-teal-700 tabular-nums">
                            {{ $antrian->nomor_antrean }}
                        </td>

                        <td class="px-6 py-4">
                            <div class="font-semibold text-slate-900">
                                {{ $antrian->user->name ?? 'Pasien tidak ditemukan' }}
                            </div>

                            <div class="text-xs text-slate-400">
                                {{ $antrian->user->email ?? '-' }}
                            </div>
                        </td>

                        <td class="px-6 py-4 text-slate-600">
                            {{ $antrian->poli->nama_poli ?? '-' }}
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap text-slate-500 tabular-nums">
                            {{ \Carbon\Carbon::parse($antrian->tanggal_antrean)->format('d-m-Y') }}
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 text-xs font-medium rounded-full ring-1 ring-inset
                                {{ $warnaStatus[$antrian->status] ?? 'bg-stone-100 text-slate-700 ring-stone-300' }}">
                                {{ ucfirst($antrian->status) }}
                            </span>
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap font-mono text-xs text-slate-500 tabular-nums">
                            {{ $antrian->waktu_dipanggil
                                ? \Carbon\Carbon::parse($antrian->waktu_dipanggil)->format('H:i')
                                : '-' }}
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="px-6 py-10 text-center text-sm text-slate-400">
                            Belum ada data antrean yang ditemukan.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <!-- Pagination -->
    <div class="p-4 border-t border-stone-100">
        {{ $antrians->links() }}
    </div>

</div>

@endsection
