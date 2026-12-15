@extends('layouts.admin')

@section('title', 'Data Dokter')
@section('page-title', 'Data Dokter')

@section('content')

<div class="flex flex-col sm:flex-row sm:items-center
    sm:justify-between gap-4 mb-6">

    <div>
        <h2 class="text-2xl font-bold tracking-tight text-slate-900">
            Manajemen Dokter
        </h2>

        <p class="text-sm text-slate-500 mt-1">
            Kelola dokter dan penempatan poli rumah sakit.
        </p>
    </div>

    <a href="{{ route('admin.dokter.create') }}"
        class="sq-btn-primary">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
        </svg>
        <span>Tambah Dokter</span>
    </a>

</div>

{{-- FILTER --}}
<form method="GET"
    action="{{ route('admin.dokter.index') }}"
    class="flex flex-col sm:flex-row gap-3 mb-5">

    <input type="text"
        name="search"
        value="{{ request('search') }}"
        placeholder="Cari nama atau Jadwal Praktek dokter..."
        class="sq-input sm:max-w-md">

    <select name="poli_id"
        class="sq-input sm:max-w-xs">

        <option value="">Semua Poli</option>

        @foreach($polis as $poli)
            <option value="{{ $poli->id }}"
                @selected(request('poli_id') == $poli->id)>
                {{ $poli->nama_poli }}
            </option>
        @endforeach

    </select>

    <button type="submit"
        class="px-5 py-2.5 text-sm font-semibold text-white
        bg-slate-800 rounded-lg hover:bg-slate-900 transition-colors shrink-0">
        Filter
    </button>

</form>

{{-- TABEL --}}
<div class="sq-card overflow-hidden">

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left text-slate-600">

            <thead class="sq-table-head">
                <tr>
                    <th class="px-6 py-3.5">No.</th>
                    <th class="px-6 py-3.5">Nama Dokter</th>
                    <th class="px-6 py-3.5">Poli</th>
                    <th class="px-6 py-3.5">Telepon</th>
                    <th class="px-6 py-3.5">Jadwal Praktik</th>
                    <th class="px-6 py-3.5">Status</th>
                    <th class="px-6 py-3.5">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-stone-100">

                @forelse($dokters as $index => $dokter)

                    <tr class="bg-white hover:bg-stone-50/70 transition-colors">

                        <td class="px-6 py-4 text-slate-500 tabular-nums">
                            {{ $dokters->firstItem() + $index }}
                        </td>

                        <td class="px-6 py-4 font-semibold text-slate-900">
                            {{ $dokter->nama_dokter }}
                        </td>

                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 text-xs font-medium
                                text-teal-800 bg-teal-50 ring-1 ring-inset ring-teal-600/20 rounded-full">
                                {{ $dokter->poli->nama_poli ?? '-' }}
                            </span>
                        </td>

                        <td class="px-6 py-4 text-slate-600 tabular-nums">
                            {{ $dokter->nomor_telepon ?? '-' }}
                        </td>

                        <td class="px-6 py-4 text-slate-600">
                            {{ $dokter->jadwal_praktik ?? '-' }}
                        </td>

                        <td class="px-6 py-4">

                            @if($dokter->is_active)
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

                                <a href="{{ route('admin.dokter.edit', $dokter) }}"
                                    class="font-semibold text-teal-700 hover:text-teal-800 hover:underline underline-offset-4">
                                    Edit
                                </a>

                                <form
                                    action="{{ route('admin.dokter.status', $dokter) }}"
                                    method="POST"
                                    class="js-confirm-form"
                                    data-confirm-variant="warning"
                                    data-confirm-title="Ubah Status Dokter"
                                    data-confirm-message="Yakin ingin {{ $dokter->is_active ? 'menonaktifkan' : 'mengaktifkan' }} dokter {{ $dokter->nama_dokter }}?"
                                    data-confirm-label="{{ $dokter->is_active ? 'Ya, Nonaktifkan' : 'Ya, Aktifkan' }}">

                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                        class="font-semibold text-amber-600 hover:text-amber-700 hover:underline underline-offset-4">
                                        {{ $dokter->is_active
                                            ? 'Nonaktifkan'
                                            : 'Aktifkan' }}
                                    </button>

                                </form>

                                <form action="{{ route('admin.dokter.destroy', $dokter) }}"
                                    method="POST"
                                    class="js-delete-form"
                                    data-name="dokter {{ $dokter->nama_dokter }}">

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
                            Data dokter belum tersedia.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>
    </div>

    <div class="p-4 border-t border-stone-100">
        {{ $dokters->links() }}
    </div>

</div>

@endsection
