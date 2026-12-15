@extends('layouts.admin')

@section('title', 'Tambah Poli')
@section('page-title', 'Tambah Poli')

@section('content')

<div class="max-w-3xl">

    <div class="mb-6">
        <h2 class="text-2xl font-bold tracking-tight text-slate-900">
            Tambah Data Poli
        </h2>
        <p class="text-sm text-slate-500 mt-1">
            Masukkan informasi poli baru.
        </p>
    </div>

    <div class="sq-card p-6">

        <form action="{{ route('admin.poli.store') }}" method="POST">
            @csrf

            <div class="mb-5">
                <label class="block mb-2 text-sm font-medium text-slate-700">
                    Kode Poli
                </label>

                <input type="text"
                    name="kode_poli"
                    value="{{ old('kode_poli') }}"
                    placeholder="Contoh: UMUM"
                    class="sq-input">

                @error('kode_poli')
                    <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-5">
                <label class="block mb-2 text-sm font-medium text-slate-700">
                    Nama Poli
                </label>

                <input type="text"
                    name="nama_poli"
                    value="{{ old('nama_poli') }}"
                    placeholder="Contoh: Poli Umum"
                    class="sq-input">

                @error('nama_poli')
                    <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block mb-2 text-sm font-medium text-slate-700">
                    Deskripsi
                </label>

                <textarea name="deskripsi" rows="4"
                    placeholder="Keterangan mengenai poli..."
                    class="sq-input">{{ old('deskripsi') }}</textarea>

                @error('deskripsi')
                    <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end gap-3 pt-2 border-t border-stone-100">

                <a href="{{ route('admin.poli.index') }}"
                    class="sq-btn-secondary">
                    Batal
                </a>

                <button type="submit"
                    class="sq-btn-primary">
                    Simpan Poli
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
