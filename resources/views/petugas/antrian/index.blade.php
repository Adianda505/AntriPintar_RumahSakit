@extends('layouts.petugas')

@section('title', 'Data Antrean')
@section('page-heading', 'Data Antrean')

@section('content')

    {{-- HEADER --}}
    <div class="mb-6">
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">
            Data Antrean Pasien
        </h1>
        <p class="mt-1 text-sm text-slate-500">
            Pantau dan kelola antrean pasien dari Poli yang Anda tangani.
        </p>
    </div>

    {{-- DAFTAR POLI --}}
    <div class="sq-card p-5 mb-6">
        <h3 class="mb-3 text-sm font-bold text-slate-800">
            Poli yang Ditugaskan
        </h3>

        <div class="flex flex-wrap gap-2">
            @forelse($daftarPoli as $poli)
                <span
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-teal-800 bg-teal-50 border border-teal-200/70 rounded-lg">
                    <span class="w-1.5 h-1.5 rounded-full bg-teal-600"></span>
                    {{ $poli->nama_poli }}
                </span>
            @empty
                <p class="text-sm text-rose-600">
                    Anda belum mendapatkan penugasan Poli.
                    Silakan hubungi Admin.
                </p>
            @endforelse
        </div>
    </div>

    {{-- FILTER ANTREAN --}}
    <div class="sq-card p-5 mb-6">
        <h3 class="mb-4 text-sm font-bold text-slate-800">
            Filter Data Antrean
        </h3>

        <form action="{{ route('petugas.antrian.index') }}" method="GET" class="grid grid-cols-1 gap-4 sm:grid-cols-3">

            {{-- FILTER POLI --}}
            <div>
                <label class="block mb-2 text-xs font-semibold text-slate-600">
                    Pilih Poli
                </label>

                <select name="poli_id"
                    class="w-full rounded-lg border-stone-200 text-sm text-slate-700 focus:border-teal-500 focus:ring-teal-500">

                    <option value="">Semua Poli</option>

                    @foreach ($daftarPoli as $poli)
                        <option value="{{ $poli->id }}" {{ request('poli_id') == $poli->id ? 'selected' : '' }}>
                            {{ $poli->nama_poli }}
                        </option>
                    @endforeach

                </select>
            </div>

            {{-- FILTER STATUS --}}
            <div>
                <label class="block mb-2 text-xs font-semibold text-slate-600">
                    Status Antrean
                </label>

                <select name="status"
                    class="w-full rounded-lg border-stone-200 text-sm text-slate-700 focus:border-teal-500 focus:ring-teal-500">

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

            {{-- TOMBOL FILTER --}}
            <div class="flex items-end gap-2">
                <button type="submit"
                    class="flex-1 px-4 py-2.5 text-sm font-semibold text-white bg-teal-700 rounded-lg hover:bg-teal-800 transition-colors">
                    Filter
                </button>

                <a href="{{ route('petugas.antrian.index') }}"
                    class="px-4 py-2.5 text-sm font-semibold text-slate-600 bg-stone-100 rounded-lg hover:bg-stone-200 transition-colors">
                    Reset
                </a>
            </div>

        </form>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="mb-6 p-4 text-sm text-emerald-700 bg-emerald-50 border border-emerald-200 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-6 p-4 text-sm text-rose-700 bg-rose-50 border border-rose-200 rounded-lg">
            {{ session('error') }}
        </div>
    @endif

    {{-- TABEL DATA ANTREAN --}}
    <div class="sq-card overflow-hidden">

        {{-- HEADER TABEL --}}
        <div class="flex flex-col gap-2 p-5 border-b border-stone-200/80 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h3 class="text-base font-bold text-slate-900">
                    Daftar Antrean Pasien
                </h3>
                <p class="mt-0.5 text-xs text-slate-500">
                    Antrean pasien hari ini berdasarkan Poli yang ditugaskan.
                </p>
            </div>

            <span
                class="inline-flex items-center px-3 py-1.5 text-xs font-semibold text-teal-800 bg-teal-50 border border-teal-200 rounded-lg">
                {{ $antrians->total() }} Data Antrean
            </span>
        </div>

        {{-- ISI TABEL --}}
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
                        <th class="px-6 py-3.5 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-stone-100">

                    @forelse($antrians as $index => $antrian)
                        <tr class="bg-white hover:bg-stone-50/70 transition-colors">

                            {{-- NOMOR --}}
                            <td class="px-6 py-4 text-slate-500">
                                {{ $antrians->firstItem() + $index }}
                            </td>

                            {{-- NOMOR ANTREAN --}}
                            <td class="px-6 py-4 font-mono font-bold text-teal-700 tabular-nums">
                                {{ $antrian->nomor_tampilan }}
                            </td>

                            {{-- NAMA PASIEN --}}
                            <td class="px-6 py-4 font-medium text-slate-900">
                                {{ $antrian->user->name ?? 'Pasien' }}
                            </td>

                            {{-- POLI --}}
                            <td class="px-6 py-4 text-slate-600">
                                {{ $antrian->poli->nama_poli ?? '-' }}
                            </td>

                            {{-- TANGGAL --}}
                            <td class="px-6 py-4 text-slate-600 whitespace-nowrap">
                                {{ $antrian->tanggal_antrean->format('d/m/Y') }}
                            </td>

                            {{-- STATUS --}}
                            <td class="px-6 py-4">

                                @switch($antrian->status)
                                    @case('menunggu')
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 text-xs font-medium rounded-full bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-200">
                                            Menunggu
                                        </span>
                                    @break

                                    @case('dipanggil')
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 text-xs font-medium rounded-full bg-teal-50 text-teal-700 ring-1 ring-inset ring-teal-200">
                                            Dipanggil
                                        </span>
                                    @break

                                    @case('dilayani')
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 text-xs font-medium rounded-full bg-indigo-50 text-indigo-700 ring-1 ring-inset ring-indigo-200">
                                            Dilayani
                                        </span>
                                    @break

                                    @case('selesai')
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 text-xs font-medium rounded-full bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-200">
                                            Selesai
                                        </span>
                                    @break

                                    @case('dilewati')
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 text-xs font-medium rounded-full bg-rose-50 text-rose-700 ring-1 ring-inset ring-rose-200">
                                            Dilewati
                                        </span>
                                    @break

                                    @default
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 text-xs font-medium rounded-full bg-stone-100 text-slate-700 ring-1 ring-inset ring-stone-300">
                                            {{ ucfirst($antrian->status) }}
                                        </span>
                                @endswitch

                            </td>


                            <td class="px-6 py-4">
                                <div class="flex flex-wrap items-center justify-center gap-2">

                                    {{-- STATUS MENUNGGU --}}
                                    @if ($antrian->status === 'menunggu')
                                        <form action="{{ route('petugas.antrian.panggil', $antrian->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                class="px-3 py-1.5 text-xs font-semibold text-white bg-teal-700 rounded-lg hover:bg-teal-800 transition-colors"
                                                onclick="return confirm('Panggil pasien ini?')">
                                                Panggil
                                            </button>
                                        </form>

                                        <form action="{{ route('petugas.antrian.lewati', $antrian->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                class="px-3 py-1.5 text-xs font-semibold text-rose-700 bg-rose-50 border border-rose-200 rounded-lg hover:bg-rose-100 transition-colors"
                                                onclick="return confirm('Lewati antrean pasien ini?')">
                                                Lewati
                                            </button>
                                        </form>

                                        {{-- STATUS DIPANGGIL --}}
                                    @elseif($antrian->status === 'dipanggil')
                                        <form action="{{ route('petugas.antrian.mulai', $antrian->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                class="px-3 py-1.5 text-xs font-semibold text-white bg-indigo-600 rounded-lg hover:bg-indigo-700 transition-colors">
                                                Mulai Layanan
                                            </button>
                                        </form>

                                        <form action="{{ route('petugas.antrian.lewati', $antrian->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                class="px-3 py-1.5 text-xs font-semibold text-rose-700 bg-rose-50 border border-rose-200 rounded-lg hover:bg-rose-100 transition-colors"
                                                onclick="return confirm('Lewati antrean pasien ini?')">
                                                Lewati
                                            </button>
                                        </form>

                                        {{-- STATUS DILAYANI --}}
                                    @elseif($antrian->status === 'dilayani')
                                        <form action="{{ route('petugas.antrian.selesai', $antrian->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                class="px-3 py-1.5 text-xs font-semibold text-white bg-emerald-600 rounded-lg hover:bg-emerald-700 transition-colors"
                                                onclick="return confirm('Selesaikan pelayanan pasien ini?')">
                                                Selesaikan
                                            </button>
                                        </form>

                                        {{-- STATUS SELESAI --}}
                                    @elseif($antrian->status === 'selesai')
                                        <span class="text-xs font-medium text-emerald-600">
                                            <span class="mr-1">✓</span> Selesai
                                        </span>

                                        {{-- STATUS DILEWATI --}}
                                    @elseif($antrian->status === 'dilewati')
                                        <span class="text-xs font-medium text-rose-500">
                                            Antrean Dilewati
                                        </span>
                                    @endif

                                </div>
                            </td>

                        </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center">

                                    <div class="flex flex-col items-center">
                                        <p class="text-sm font-semibold text-slate-500">
                                            Belum ada antrean pasien.
                                        </p>

                                        <p class="mt-1 text-xs text-slate-400">
                                            Data antrean pasien hari ini akan muncul di sini.
                                        </p>
                                    </div>

                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- PAGINATION --}}
            @if ($antrians->hasPages())
                <div class="p-5 border-t border-stone-200/80">
                    {{ $antrians->links() }}
                </div>
            @endif

        </div>

    @endsection
