@extends('layouts.admin')

@section('title', 'Edit Dokter')
@section('page-title', 'Edit Dokter')

@section('content')

    <div class="max-w-3xl">

        <div class="mb-6">
            <h2 class="text-2xl font-bold tracking-tight text-slate-900">
                Edit Data Dokter
            </h2>

            <p class="text-sm text-slate-500 mt-1">
                Perbarui informasi dan penempatan poli dokter.
            </p>
        </div>

        <div class="sq-card p-6">

            <form action="{{ route('admin.dokter.update', $dokter) }}" method="POST">

                @csrf
                @method('PUT')

                <div class="mb-5">

                    <label class="block mb-2 text-sm font-medium text-slate-700">
                        Nama Dokter
                    </label>

                    <input type="text" name="nama_dokter" value="{{ old('nama_dokter', $dokter->nama_dokter) }}"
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

                    <input type="text" name="jadwal_praktik" value="{{ old('jadwal_praktik', $dokter->jadwal_praktik) }}"
                        placeholder="Contoh: Senin - Jumat, 08.00 - 12.00"
                        class="sq-input">

                    @error('jadwal_praktik')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror

                </div>

                <div class="mb-5">

                    <label class="block mb-2 text-sm font-medium text-slate-700">
                        Nomor Telepon
                    </label>

                    <input type="text" name="nomor_telepon" value="{{ old('nomor_telepon', $dokter->nomor_telepon) }}"
                        class="sq-input">

                    @error('nomor_telepon')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror

                </div>

                <div class="mb-6">

                    <label class="block mb-2 text-sm font-medium text-slate-700">
                        Poli Tempat Bertugas
                    </label>

                    <select name="poli_id"
                        class="sq-input">

                        <option value="">-- Pilih Poli --</option>

                        @foreach ($polis as $poli)
                            <option value="{{ $poli->id }}" @selected(old('poli_id', $dokter->poli_id) == $poli->id)>
                                {{ $poli->nama_poli }} ({{ $poli->kode_poli }})
                                {{ !$poli->is_active ? '- Nonaktif' : '' }}
                            </option>
                        @endforeach

                    </select>

                    @error('poli_id')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror

                </div>

                <div class="flex justify-end gap-3 pt-2 border-t border-stone-100">

                    <a href="{{ route('admin.dokter.index') }}"
                        class="sq-btn-secondary">
                        Batal
                    </a>

                    <button type="submit"
                        class="sq-btn-primary">
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>

    </div>

@endsection
