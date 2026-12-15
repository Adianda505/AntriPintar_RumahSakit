@extends('layouts.admin')

@section('title', 'Data Pasien')
@section('content')

<div class="mb-6">
    <h1 class="text-2xl font-bold tracking-tight text-slate-900">
        Data Pasien
    </h1>

    <p class="mt-1 text-sm text-slate-500">
        Kelola dan pantau informasi seluruh pasien terdaftar.
    </p>
</div>

<!-- Statistik -->
<div class="grid grid-cols-1 gap-4 mb-6 sm:grid-cols-2">

    <div class="sq-card p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Pasien</p>

                <h2 class="mt-2.5 text-3xl font-bold text-slate-900 tabular-nums">
                    {{ $totalPasien }}
                </h2>
            </div>

            <div class="p-2.5 text-teal-700 bg-teal-50 border border-teal-100 rounded-lg">
                <svg class="w-6 h-6" fill="none"
                     stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="1.8"
                          d="M17 20h5v-2a3 3 0 00-5.196-2.045M17 20H7m10 0v-2c0-.653-.124-1.277-.35-1.85M7 20H2v-2a3 3 0 015.196-2.045M7 20v-2c0-.653.124-1.277.35-1.85m0 0a5.002 5.002 0 019.3 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                    </path>
                </svg>
            </div>
        </div>
    </div>

    <div class="sq-card p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Pasien Terdaftar Hari Ini
                </p>

                <h2 class="mt-2.5 text-3xl font-bold text-emerald-700 tabular-nums">
                    {{ $pasienTerdaftarHariIni }}
                </h2>
            </div>

            <div class="p-2.5 text-emerald-700 bg-emerald-50 border border-emerald-100 rounded-lg">
                <svg class="w-6 h-6" fill="none"
                     stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="1.8"
                          d="M12 4v16m8-8H4">
                    </path>
                </svg>
            </div>
        </div>
    </div>

</div>

<!-- Pencarian -->
<div class="sq-card p-5 mb-6">

    <form method="GET"
          action="{{ route('admin.pasien.index') }}"
          class="flex flex-col gap-3 sm:flex-row">

        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Cari nama atau email pasien..."
            class="sq-input flex-1">

        <button type="submit"
            class="sq-btn-primary">
            Cari Pasien
        </button>

        <a href="{{ route('admin.pasien.index') }}"
            class="sq-btn-secondary">
            Reset
        </a>

    </form>

</div>

<!-- Tabel Pasien -->
<div class="sq-card overflow-hidden">

    <div class="p-5 border-b border-stone-200/80">
        <h3 class="text-base font-bold text-slate-900">
            Daftar Pasien
        </h3>

        <p class="mt-0.5 text-xs text-slate-500">
            Menampilkan {{ $pasiens->firstItem() ?? 0 }}
            - {{ $pasiens->lastItem() ?? 0 }}
            dari {{ $pasiens->total() }} pasien.
        </p>
    </div>

    <div class="overflow-x-auto">

        <table class="w-full text-sm text-left text-slate-600">

            <thead class="sq-table-head">
                <tr>
                    <th class="px-6 py-3.5">No.</th>
                    <th class="px-6 py-3.5">Nama Pasien</th>
                    <th class="px-6 py-3.5">Email</th>
                    <th class="px-6 py-3.5">Tanggal Registrasi</th>
                    <th class="px-6 py-3.5">Total Antrean</th>
                    <th class="px-6 py-3.5">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-stone-100">

                @forelse($pasiens as $index => $pasien)

                    <tr class="bg-white hover:bg-stone-50/70 transition-colors">

                        <td class="px-6 py-4 text-slate-500 tabular-nums">
                            {{ $pasiens->firstItem() + $index }}
                        </td>

                        <td class="px-6 py-4 font-semibold text-slate-900">
                            {{ $pasien->name }}
                        </td>

                        <td class="px-6 py-4 text-slate-600">
                            {{ $pasien->email }}
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap text-slate-500 tabular-nums">
                            {{ $pasien->created_at?->format('d-m-Y') ?? '-' }}
                        </td>

                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 text-xs font-medium text-teal-800 bg-teal-50 ring-1 ring-inset ring-teal-600/20 rounded-full tabular-nums">
                                {{ $pasien->antrians_count }} antrean
                            </span>
                        </td>

                        <td class="px-6 py-4">
                            <a href="{{ route('admin.pasien.show', $pasien->id) }}"
                               class="font-semibold text-teal-700 hover:text-teal-800 hover:underline underline-offset-4">
                                Detail
                            </a>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="px-6 py-10 text-center text-sm text-slate-400">
                            Belum ada data pasien yang ditemukan.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="p-4 border-t border-stone-100">
        {{ $pasiens->links() }}
    </div>

</div>

@endsection
