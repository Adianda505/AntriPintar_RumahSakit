@extends('layouts.admin')

@section('title', 'Data Poli')
@section('page-title', 'Data Poli')

@section('content')

<div class="flex flex-col sm:flex-row sm:items-center
    sm:justify-between gap-4 mb-6">

    <div>
        <h2 class="text-2xl font-bold tracking-tight text-slate-900">
            Manajemen Poli
        </h2>
        <p class="text-sm text-slate-500 mt-1">
            Kelola data poli rumah sakit.
        </p>
    </div>

    <a href="{{ route('admin.poli.create') }}"
        class="sq-btn-primary">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
        </svg>
        <span>Tambah Poli</span>
    </a>

</div>

{{-- PENCARIAN --}}
<form method="GET" action="{{ route('admin.poli.index') }}"
    class="mb-5">

    <div class="flex gap-2 max-w-lg">

        <input type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Cari kode atau nama poli..."
            class="sq-input">

        <button type="submit"
            class="px-5 py-2.5 text-sm font-semibold text-white
            bg-slate-800 rounded-lg hover:bg-slate-900 transition-colors shrink-0">
            Cari
        </button>

    </div>
</form>

{{-- TABEL --}}
<div class="sq-card overflow-hidden">

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left text-slate-600">

            <thead class="sq-table-head">
                <tr>
                    <th class="px-6 py-3.5">No.</th>
                    <th class="px-6 py-3.5">Kode Poli</th>
                    <th class="px-6 py-3.5">Nama Poli</th>
                    <th class="px-6 py-3.5">Dokter</th>
                    <th class="px-6 py-3.5">Antrean</th>
                    <th class="px-6 py-3.5">Status</th>
                    <th class="px-6 py-3.5">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-stone-100">

                @forelse($polis as $index => $poli)

                    <tr class="bg-white hover:bg-stone-50/70 transition-colors">

                        <td class="px-6 py-4 text-slate-500 tabular-nums">
                            {{ $polis->firstItem() + $index }}
                        </td>

                        <td class="px-6 py-4 font-mono font-semibold text-teal-700">
                            {{ $poli->kode_poli }}
                        </td>

                        <td class="px-6 py-4 font-semibold text-slate-900">
                            {{ $poli->nama_poli }}
                        </td>

                        <td class="px-6 py-4 tabular-nums">
                            {{ $poli->dokters_count }}
                        </td>

                        <td class="px-6 py-4 tabular-nums">
                            {{ $poli->antrians_count }}
                        </td>

                        <td class="px-6 py-4">

                            @if($poli->is_active)
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 text-xs font-medium
                                    text-emerald-800 bg-emerald-50 ring-1 ring-inset ring-emerald-600/20 rounded-full">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                    Aktif
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 text-xs font-medium
                                    text-rose-800 bg-rose-50 ring-1 ring-inset ring-rose-600/20 rounded-full">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-600"></span>
                                    Nonaktif
                                </span>
                            @endif

                        </td>

                        <td class="px-6 py-4">

                            <div class="flex items-center gap-3">

                                <a href="{{ route('admin.poli.edit', $poli) }}"
                                    class="font-semibold text-teal-700 hover:text-teal-800 hover:underline underline-offset-4">
                                    Edit
                                </a>

                                <form action="{{ route('admin.poli.status', $poli) }}"
                                    method="POST"
                                    class="js-confirm-form"
                                    data-confirm-variant="warning"
                                    data-confirm-title="Ubah Status Poli"
                                    data-confirm-message="Yakin ingin {{ $poli->is_active ? 'menonaktifkan' : 'mengaktifkan' }} poli {{ $poli->nama_poli }}?"
                                    data-confirm-label="{{ $poli->is_active ? 'Ya, Nonaktifkan' : 'Ya, Aktifkan' }}">

                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                        class="font-semibold text-amber-600 hover:text-amber-700 hover:underline underline-offset-4">
                                        {{ $poli->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>

                                </form>

                                <form action="{{ route('admin.poli.destroy', $poli) }}"
                                    method="POST"
                                    class="js-delete-form"
                                    data-name="poli {{ $poli->nama_poli }}">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="font-semibold text-rose-600 hover:text-rose-700 hover:underline underline-offset-4">
                                        Hapus
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7"
                            class="px-6 py-10 text-center text-sm text-slate-400">
                            Data poli belum tersedia.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>
    </div>

    <div class="p-4 border-t border-stone-100">
        {{ $polis->links() }}
    </div>

</div>

@endsection
