@extends('layouts.pasien')

@section('content')
<div class="max-w-7xl mx-auto">

    <div class="mb-7">
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">
            Pengambilan Nomor Antrean
        </h1>

        <p class="text-sm text-slate-500 mt-1">
            Pilih poli tujuan untuk mendapatkan nomor antrean.
        </p>
    </div>

    @if($antreanAktif->isNotEmpty())
        <div class="mb-8">
            <h2 class="text-base font-bold text-slate-900 mb-3.5">
                Antrean Aktif Saya
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($antreanAktif as $item)
                    <a href="{{ route('pasien.antrian.show', $item->id) }}"
                       class="sq-card block p-5 border-l-4 border-l-teal-700 hover:shadow-card-hover hover:border-teal-300 transition-all">

                        <div class="flex justify-between items-center gap-3">
                            <div>
                                <p class="text-xs font-medium text-slate-500">
                                    {{ $item->poli->nama_poli }}
                                </p>

                                <h3 class="text-2xl font-mono font-bold text-teal-700 mt-1 tabular-nums">
                                    {{ $item->poli->kode_poli }}-{{ str_pad($item->nomor_antrean, 3, '0', STR_PAD_LEFT) }}
                                </h3>
                            </div>

                            <span class="inline-flex items-center px-2.5 py-0.5 text-xs font-medium rounded-full ring-1 ring-inset
                                {{ $item->status === 'menunggu' ? 'bg-amber-50 text-amber-800 ring-amber-600/20' : 'bg-teal-50 text-teal-800 ring-teal-600/20' }}">
                                {{ ucfirst($item->status) }}
                            </span>
                        </div>

                        <p class="text-xs font-semibold text-teal-700 mt-3.5">
                            Lihat detail antrean &rarr;
                        </p>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    <h2 class="text-base font-bold text-slate-900 mb-3.5">
        Pilih Poli
    </h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

        @forelse($polis as $poli)
            <div class="sq-card p-5 flex flex-col justify-between hover:shadow-card-hover transition-shadow">

                <div>
                    <div class="w-10 h-10 flex items-center justify-center bg-teal-50 border border-teal-100 rounded-lg mb-4 text-teal-700">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M12 6v12m6-6H6"/>
                        </svg>
                    </div>

                    <h3 class="text-base font-bold text-slate-900">
                        {{ $poli->nama_poli }}
                    </h3>

                    <p class="text-xs text-slate-500 mt-1">
                        Kode Poli: <span class="font-mono font-semibold text-slate-700">{{ $poli->kode_poli }}</span>
                    </p>
                </div>

                @if(in_array($poli->id, $poliSudahDiambil))
                    <button disabled
                            class="w-full mt-5 px-4 py-2.5 text-xs font-semibold text-slate-400 bg-stone-100 border border-stone-200/80 rounded-lg cursor-not-allowed">
                        Sudah Mengambil Antrean
                    </button>
                @else
                    <form action="{{ route('pasien.antrian.store', $poli->id) }}"
                          method="POST"
                          class="mt-5"
                          onsubmit="return confirm('Ambil nomor antrean untuk {{ $poli->nama_poli }}?')">
                        @csrf

                        <button type="submit"
                                class="sq-btn-primary w-full">
                            Ambil Nomor Antrean
                        </button>
                    </form>
                @endif

            </div>
        @empty
            <div class="col-span-full sq-card p-10 text-center">
                <p class="text-sm text-slate-500">
                    Belum ada poli yang tersedia.
                </p>
            </div>
        @endforelse

    </div>

    <div class="mt-8">
        <a href="{{ route('pasien.antrian.riwayat') }}"
           class="text-sm font-semibold text-teal-700 hover:text-teal-800 hover:underline underline-offset-4">
            Lihat Riwayat Antrean &rarr;
        </a>
    </div>

</div>
@endsection
