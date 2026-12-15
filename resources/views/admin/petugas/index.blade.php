@extends('layouts.admin')

@section('content')
<div class="max-w-full">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Data Petugas</h1>
            <p class="text-sm text-slate-500 mt-1">
                Kelola akun petugas dan penempatan poli.
            </p>
        </div>

        <a href="{{ route('admin.petugas.create') }}"
           class="sq-btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            <span>Tambah Petugas</span>
        </a>
    </div>

    <div class="sq-card overflow-hidden">

        <div class="p-4 border-b border-stone-200/80">
            <form action="{{ route('admin.petugas.index') }}"
                  method="GET"
                  class="flex flex-col sm:flex-row gap-3">

                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Cari nama atau email petugas..."
                       class="sq-input sm:max-w-md">

                <button type="submit"
                        class="sq-btn-primary">
                    Cari
                </button>

                <a href="{{ route('admin.petugas.index') }}"
                   class="sq-btn-secondary">
                    Reset
                </a>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-slate-600">
                <thead class="sq-table-head">
                    <tr>
                        <th class="px-6 py-3.5">No.</th>
                        <th class="px-6 py-3.5">Nama Petugas</th>
                        <th class="px-6 py-3.5">Email</th>
                        <th class="px-6 py-3.5">Poli Ditangani</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-stone-100">
                    @forelse($petugas as $index => $item)
                        <tr class="bg-white hover:bg-stone-50/70 transition-colors">
                            <td class="px-6 py-4 text-slate-500 tabular-nums">
                                {{ $petugas->firstItem() + $index }}
                            </td>

                            <td class="px-6 py-4 font-semibold text-slate-900">
                                {{ $item->name }}
                            </td>

                            <td class="px-6 py-4 text-slate-600">
                                {{ $item->email }}
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex flex-wrap gap-1.5">
                                    @forelse($item->polis as $poli)
                                        <span class="px-2.5 py-0.5 text-xs font-medium text-teal-800 bg-teal-50 ring-1 ring-inset ring-teal-600/20 rounded-md">
                                            {{ $poli->nama_poli }}
                                        </span>
                                    @empty
                                        <span class="text-xs text-slate-400">
                                            Belum ditugaskan
                                        </span>
                                    @endforelse
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                @if($item->is_active)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 text-xs font-medium text-emerald-800 bg-emerald-50 ring-1 ring-inset ring-emerald-600/20 rounded-full">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 text-xs font-medium text-rose-800 bg-rose-50 ring-1 ring-inset ring-rose-600/20 rounded-full">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-600"></span>
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-2">

                                    <a href="{{ route('admin.petugas.edit', $item->id) }}"
                                       class="px-3 py-1.5 text-xs font-semibold text-teal-700 bg-teal-50 border border-teal-200/70 rounded-lg hover:bg-teal-100 transition-colors">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.petugas.status', $item->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin mengubah status petugas ini?')">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="px-3 py-1.5 text-xs font-semibold text-slate-700 bg-stone-100 border border-stone-200 rounded-lg hover:bg-stone-200 transition-colors">
                                            {{ $item->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-sm text-slate-400">
                                Belum ada data petugas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-stone-100">
            {{ $petugas->links() }}
        </div>

    </div>
</div>
@endsection
