@extends('layouts.admin')

@section('title', 'Tambah Dokter')
@section('page-title', 'Tambah Dokter')

@section('content')

    <div class="max-w-3xl">

        <div class="mb-6">
            <h2 class="text-2xl font-bold tracking-tight text-slate-900">
                Tambah Data Dokter
            </h2>

            <p class="text-sm text-slate-500 mt-1">
                Masukkan data dokter dan tentukan poli tempat bertugas.
            </p>
        </div>

        <div class="sq-card p-6">

            <form action="{{ route('admin.dokter.store') }}" method="POST">

                @csrf

                {{-- NAMA --}}
                <div class="mb-5">

                    <label class="block mb-2 text-sm font-medium text-slate-700">
                        Nama Dokter
                    </label>

                    <input type="text" name="nama_dokter" value="{{ old('nama_dokter') }}"
                        placeholder="Contoh: Dr. Andi Saputra"
                        class="sq-input">

                    @error('nama_dokter')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror

                </div>

                {{-- JADWAL PRAKTIK --}}
                <div class="mb-5">

                    <label class="block mb-2 text-sm font-medium text-slate-700">
                        Jadwal Praktik
                    </label>

                    <input type="text" name="jadwal_praktik" value="{{ old('jadwal_praktik') }}"
                        placeholder="Contoh: Senin - Jumat, 08.00 - 12.00"
                        class="sq-input">

                    @error('jadwal_praktik')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror

                </div>

                {{-- NOMOR TELEPON --}}
                <div class="mb-5">

                    <label class="block mb-2 text-sm font-medium text-slate-700">
                        Nomor Telepon
                    </label>

                    <input type="text" name="nomor_telepon" value="{{ old('nomor_telepon') }}"
                        placeholder="Contoh: 081234567890"
                        class="sq-input">

                    @error('nomor_telepon')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror

                </div>

                {{-- PILIH POLI --}}
                <div class="mb-6">

                    <label class="block mb-2 text-sm font-medium text-slate-700">
                        Poli Tempat Bertugas
                    </label>

                    <select name="poli_id"
                        class="sq-input">

                        <option value="">-- Pilih Poli --</option>

                        @forelse($polis as $poli)
                            <option value="{{ $poli->id }}" @selected(old('poli_id') == $poli->id)>
                                {{ $poli->nama_poli }} ({{ $poli->kode_poli }})
                            </option>
                        @empty
                            <option value="" disabled>
                                Belum ada poli aktif
                            </option>
                        @endforelse

                    </select>

                    @error('poli_id')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror

                </div>

                {{-- BUTTON --}}
                <div class="flex justify-end gap-3 pt-2 border-t border-stone-100">

                    <a href="{{ route('admin.dokter.index') }}"
                        class="sq-btn-secondary">
                        Batal
                    </a>

                    <button type="submit"
                        class="sq-btn-primary">
                        Simpan Dokter
                    </button>

                </div>

            </form>

        </div>

    </div>

@endsection
