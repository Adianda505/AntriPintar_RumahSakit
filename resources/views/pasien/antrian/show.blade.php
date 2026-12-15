@extends('layouts.pasien')

@section('content')
<div class="max-w-2xl mx-auto py-4">

    <div class="sq-card overflow-hidden">

        <div class="bg-[#0B3B38] text-white text-center px-6 py-6 border-b border-teal-900/40">
            <h1 class="text-lg font-bold tracking-tight">
                Nomor Antrean Anda
            </h1>

            <p class="text-xs text-teal-200/80 mt-1">
                SmartQueue Rumah Sakit
            </p>
        </div>

        <div class="p-6 sm:p-8 text-center">

            <p class="text-sm font-medium text-slate-500">
                {{ $antrian->poli->nama_poli }}
            </p>

            <h2 class="text-5xl font-mono font-bold text-teal-700 my-5 tracking-tight tabular-nums">
                {{ $antrian->poli->kode_poli }}-{{ str_pad($antrian->nomor_antrean, 3, '0', STR_PAD_LEFT) }}
            </h2>

            <div class="inline-flex items-center px-3.5 py-1 rounded-full text-xs font-semibold ring-1 ring-inset
                @if($antrian->status === 'menunggu')
                    bg-amber-50 text-amber-800 ring-amber-600/20
                @elseif($antrian->status === 'dipanggil')
                    bg-teal-50 text-teal-800 ring-teal-600/20
                @elseif($antrian->status === 'dilayani')
                    bg-indigo-50 text-indigo-800 ring-indigo-600/20
                @elseif($antrian->status === 'selesai')
                    bg-emerald-50 text-emerald-800 ring-emerald-600/20
                @else
                    bg-stone-100 text-slate-700 ring-stone-300
                @endif">

                {{ ucfirst($antrian->status) }}

            </div>

            <div class="grid grid-cols-2 gap-3.5 mt-8 pt-6 border-t border-dashed border-stone-200 text-left">

                <div class="p-4 bg-stone-50/80 border border-stone-200/70 rounded-xl">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Tanggal Antrean</p>
                    <p class="font-semibold text-slate-900 mt-1 tabular-nums">
                        {{ $antrian->tanggal_antrean->format('d-m-Y') }}
                    </p>
                </div>

                <div class="p-4 bg-stone-50/80 border border-stone-200/70 rounded-xl">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Nomor Antrean</p>
                    <p class="font-mono font-semibold text-slate-900 mt-1 tabular-nums">
                        {{ $antrian->nomor_antrean }}
                    </p>
                </div>

            </div>

            @if($antrian->status === 'menunggu')
                <div class="mt-5 p-5 bg-teal-50/70 border border-teal-200/70 rounded-xl">
                    <p class="text-xs font-medium text-teal-900">
                        Perkiraan posisi antrean berdasarkan nomor yang masih menunggu
                    </p>

                    <p class="text-3xl font-mono font-bold text-teal-700 mt-2 tabular-nums">
                        {{ $posisi }}
                    </p>
                </div>
            @elseif($antrian->status === 'dipanggil')
                <div class="mt-5 p-4 bg-teal-50/70 border border-teal-200/70 rounded-xl">
                    <p class="text-sm font-semibold text-teal-900">
                        Silakan menuju loket pelayanan.
                    </p>
                </div>
            @elseif($antrian->status === 'dilayani')
                <div class="mt-5 p-4 bg-indigo-50/70 border border-indigo-200/70 rounded-xl">
                    <p class="text-sm font-semibold text-indigo-900">
                        Anda sedang mendapatkan pelayanan.
                    </p>
                </div>
            @elseif($antrian->status === 'selesai')
                <div class="mt-5 p-4 bg-emerald-50/70 border border-emerald-200/70 rounded-xl">
                    <p class="text-sm font-semibold text-emerald-900">
                        Pelayanan telah selesai.
                    </p>
                </div>
            @elseif($antrian->status === 'dilewati')
                <div class="mt-5 p-4 bg-stone-100 border border-stone-200 rounded-xl">
                    <p class="text-sm font-semibold text-slate-700">
                        Antrean Anda telah dilewati.
                    </p>
                </div>
            @endif

            <div class="flex flex-col sm:flex-row justify-center gap-3 mt-8">

                <a href="{{ route('pasien.antrian.index') }}"
                   class="sq-btn-primary">
                    Kembali ke Daftar Poli
                </a>

                <a href="{{ route('pasien.antrian.riwayat') }}"
                   class="sq-btn-secondary">
                    Riwayat Antrean
                </a>

            </div>

        </div>
    </div>
</div>
@endsection
