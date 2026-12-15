@extends('layouts.admin')

@section('title', 'Detail Pasien')
@section('content')

<div class="mb-6">
    <a href="{{ route('admin.pasien.index') }}"
       class="inline-flex items-center gap-1.5 text-sm font-semibold text-teal-700 hover:text-teal-800 hover:underline underline-offset-4">
        &larr; Kembali ke Data Pasien
    </a>

    <h1 class="mt-3 text-2xl font-bold tracking-tight text-slate-900">
        Detail Pasien
    </h1>
</div>

<!-- Informasi Pasien -->
<div class="sq-card p-6 mb-6">

    <div class="flex flex-col gap-5 sm:flex-row sm:items-center">

        <div class="flex items-center justify-center w-14 h-14 text-xl font-bold text-teal-800 bg-teal-50 border border-teal-200/80 rounded-full shrink-0">
            {{ strtoupper(substr($pasien->name, 0, 1)) }}
        </div>

        <div>
            <h2 class="text-xl font-bold text-slate-900">
                {{ $pasien->name }}
            </h2>

            <p class="text-sm text-slate-500">
                {{ $pasien->email }}
            </p>

            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 mt-2 text-xs font-medium text-emerald-800 bg-emerald-50 ring-1 ring-inset ring-emerald-600/20 rounded-full">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                Pasien Terdaftar
            </span>
        </div>

    </div>

    <div class="grid grid-cols-1 gap-5 pt-5 mt-6 border-t border-stone-100 sm:grid-cols-2">

        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Tanggal Registrasi</p>
            <p class="mt-1 font-semibold text-slate-800">
                {{ $pasien->created_at?->format('d F Y') ?? '-' }}
            </p>
        </div>

        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Antrean</p>
            <p class="mt-1 font-semibold text-slate-800 tabular-nums">
                {{ $totalAntrean }} antrean
            </p>
        </div>

    </div>

</div>

<!-- Riwayat Antrean -->
<div class="sq-card overflow-hidden">

    <div class="p-5 border-b border-stone-200/80">
        <h3 class="text-base font-bold text-slate-900">
            Riwayat Antrean Pasien
        </h3>

        <p class="mt-0.5 text-xs text-slate-500">
            Seluruh riwayat pengambilan antrean pasien.
        </p>
    </div>

    <div class="overflow-x-auto">

        <table class="w-full text-sm text-left text-slate-600">

            <thead class="sq-table-head">
                <tr>
                    <th class="px-6 py-3.5">No.</th>
                    <th class="px-6 py-3.5">Nomor Antrean</th>
                    <th class="px-6 py-3.5">Poli</th>
                    <th class="px-6 py-3.5">Tanggal</th>
                    <th class="px-6 py-3.5">Status</th>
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

                        <td class="px-6 py-4 font-medium text-slate-900">
                            {{ $antrian->poli->nama_poli ?? '-' }}
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap text-slate-500 tabular-nums">
                            {{ \Carbon\Carbon::parse($antrian->tanggal_antrean)->format('d-m-Y') }}
                        </td>

                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 text-xs font-medium rounded-full ring-1 ring-inset
                                {{ $warnaStatus[$antrian->status] ?? 'bg-stone-100 text-slate-700 ring-stone-300' }}">
                                {{ ucfirst($antrian->status) }}
                            </span>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-sm text-slate-400">
                            Pasien belum memiliki riwayat antrean.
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

@endsection
