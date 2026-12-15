@extends('layouts.pasien')

@section('content')
<div class="max-w-6xl mx-auto">

    <div class="mb-6">
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">
            Riwayat Antrean
        </h1>

        <p class="text-sm text-slate-500 mt-1">
            Daftar seluruh antrean yang pernah Anda ambil.
        </p>
    </div>

    <div class="sq-card overflow-hidden">

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-slate-600">

                <thead class="sq-table-head">
                    <tr>
                        <th class="px-6 py-3.5">No.</th>
                        <th class="px-6 py-3.5">Nomor Antrean</th>
                        <th class="px-6 py-3.5">Poli</th>
                        <th class="px-6 py-3.5">Tanggal</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5">Detail</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-stone-100">
                    @forelse($antrians as $index => $item)
                        <tr class="bg-white hover:bg-stone-50/70 transition-colors">

                            <td class="px-6 py-4 text-slate-500 tabular-nums">
                                {{ $antrians->firstItem() + $index }}
                            </td>

                            <td class="px-6 py-4 font-mono font-bold text-teal-700 tabular-nums">
                                {{ $item->poli->kode_poli }}-{{ str_pad($item->nomor_antrean, 3, '0', STR_PAD_LEFT) }}
                            </td>

                            <td class="px-6 py-4 font-medium text-slate-900">
                                {{ $item->poli->nama_poli }}
                            </td>

                            <td class="px-6 py-4 text-slate-500 tabular-nums">
                                {{ $item->tanggal_antrean->format('d-m-Y') }}
                            </td>

                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 text-xs font-medium rounded-full ring-1 ring-inset
                                    @if($item->status === 'menunggu')
                                        bg-amber-50 text-amber-800 ring-amber-600/20
                                    @elseif($item->status === 'dipanggil')
                                        bg-teal-50 text-teal-800 ring-teal-600/20
                                    @elseif($item->status === 'dilayani')
                                        bg-indigo-50 text-indigo-800 ring-indigo-600/20
                                    @elseif($item->status === 'selesai')
                                        bg-emerald-50 text-emerald-800 ring-emerald-600/20
                                    @else
                                        bg-stone-100 text-slate-700 ring-stone-300
                                    @endif">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>

                            <td class="px-6 py-4">
                                <a href="{{ route('pasien.antrian.show', $item->id) }}"
                                   class="font-semibold text-teal-700 hover:text-teal-800 hover:underline underline-offset-4">
                                    Lihat
                                </a>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-sm text-slate-400">
                                Belum ada riwayat antrean.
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
@endsection
