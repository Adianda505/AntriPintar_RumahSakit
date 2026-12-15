@extends('layouts.pasien')

@section('title', 'Dashboard Pasien - SmartQueue')

@section('content')

<div class="mb-6">
    <h1 class="text-2xl font-bold tracking-tight text-slate-900">
        Dashboard Pasien
    </h1>
    <p class="text-sm text-slate-500 mt-1">
        Selamat datang, {{ auth()->user()->name }}. Pantau antrean rumah sakit Anda di sini.
    </p>
</div>

<!-- Welcome -->
<div class="relative overflow-hidden bg-[#0B3B38] rounded-2xl p-6 md:p-8 text-white mb-7 border border-teal-900/50 shadow-card">
    <div class="pointer-events-none absolute inset-0 opacity-[0.06]" style="background-image: linear-gradient(to right, #ffffff 1px, transparent 1px), linear-gradient(to bottom, #ffffff 1px, transparent 1px); background-size: 28px 28px;"></div>
    <div class="relative z-10 max-w-2xl">
        <p class="text-teal-200/80 text-[11px] font-semibold uppercase tracking-widest mb-2">SMARTQUEUE RUMAH SAKIT</p>
        <h2 class="text-2xl md:text-3xl font-bold tracking-tight">
            Pelayanan lebih mudah, tanpa antre panjang.
        </h2>
        <p class="text-teal-100/80 text-sm md:text-base mt-2.5 leading-relaxed">
            Ambil nomor antrean secara online dan pantau status pelayanan Anda.
        </p>

        <a href="{{ route('pasien.antrian.index') }}"
           class="inline-flex items-center gap-2 mt-5 px-5 py-2.5 bg-white text-teal-900 text-sm font-semibold rounded-lg hover:bg-teal-50 transition-colors shadow-sm">
            <span>Ambil Nomor Antrean</span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
            </svg>
        </a>
    </div>
</div>

<!-- Statistik -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-7">

    <div class="sq-card p-5">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Antrean</p>
        <h3 class="text-3xl font-bold text-slate-900 mt-2 tabular-nums">
            {{ $totalAntrean }}
        </h3>
        <p class="text-xs text-slate-400 mt-1.5">Seluruh riwayat antrean</p>
    </div>

    <div class="sq-card p-5 border-l-4 border-l-amber-500">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Menunggu Hari Ini</p>
        <h3 class="text-3xl font-bold text-amber-700 mt-2 tabular-nums">
            {{ $antreanMenunggu }}
        </h3>
        <p class="text-xs text-slate-400 mt-1.5">Antrean belum dipanggil</p>
    </div>

    <div class="sq-card p-5 border-l-4 border-l-emerald-600">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Selesai Hari Ini</p>
        <h3 class="text-3xl font-bold text-emerald-700 mt-2 tabular-nums">
            {{ $antreanSelesai }}
        </h3>
        <p class="text-xs text-slate-400 mt-1.5">Pelayanan telah selesai</p>
    </div>

</div>

<!-- Antrean hari ini -->
<div class="sq-card overflow-hidden">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-5 border-b border-stone-200/80">
        <div>
            <h2 class="text-base font-bold text-slate-900">Antrean Saya Hari Ini</h2>
            <p class="text-xs text-slate-500 mt-0.5">
                {{ now()->translatedFormat('l, d F Y') }}
            </p>
        </div>

        <a href="{{ route('pasien.antrian.riwayat') }}"
           class="text-sm text-teal-700 font-semibold hover:text-teal-800 hover:underline underline-offset-4">
            Lihat semua riwayat &rarr;
        </a>
    </div>

    <div class="p-5">
        @forelse($antreanHariIni as $item)
            <a href="{{ route('pasien.antrian.show', $item->id) }}"
               class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-4 mb-3 last:mb-0 border border-stone-200/80 rounded-xl hover:bg-stone-50/80 hover:border-teal-300 transition-colors">

                <div>
                    <p class="font-semibold text-slate-900">
                        {{ $item->poli->nama_poli }}
                    </p>
                    <p class="text-xs text-slate-500 mt-1 tabular-nums">
                        {{ $item->tanggal_antrean->format('d-m-Y') }}
                    </p>
                </div>

                <div class="flex items-center gap-4">
                    <span class="font-mono font-bold text-xl text-teal-700 tabular-nums">
                        {{ $item->poli->kode_poli }}-{{ str_pad($item->nomor_antrean, 3, '0', STR_PAD_LEFT) }}
                    </span>

                    <span class="inline-flex items-center px-2.5 py-0.5 text-xs font-medium rounded-full ring-1 ring-inset
                        {{ $item->status === 'menunggu' ? 'bg-amber-50 text-amber-800 ring-amber-600/20' :
                        ($item->status === 'selesai' ? 'bg-emerald-50 text-emerald-800 ring-emerald-600/20' : 'bg-teal-50 text-teal-800 ring-teal-600/20') }}">
                        {{ ucfirst($item->status) }}
                    </span>
                </div>
            </a>
        @empty
            <div class="text-center py-10">
                <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-xl bg-stone-100 text-slate-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                </div>
                <h3 class="text-sm font-semibold text-slate-800">
                    Belum Ada Antrean
                </h3>
                <p class="text-xs text-slate-500 mt-1">
                    Anda belum mengambil nomor antrean hari ini.
                </p>
                <a href="{{ route('pasien.antrian.index') }}"
                   class="sq-btn-primary mt-4">
                    Ambil Antrean Sekarang
                </a>
            </div>
        @endforelse
    </div>
</div>

@endsection
