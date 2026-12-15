@extends('layouts.admin')

@section('content')
<div class="max-w-4xl">

    <div class="mb-6">
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Tambah Petugas</h1>
        <p class="text-sm text-slate-500 mt-1">
            Tambahkan akun petugas dan tentukan poli yang ditangani.
        </p>
    </div>

    <div class="sq-card p-6">

        <form action="{{ route('admin.petugas.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <div>
                    <label class="block mb-2 text-sm font-medium text-slate-700">
                        Nama Petugas
                    </label>
                    <input type="text"
                           name="name"
                           value="{{ old('name') }}"
                           required
                           class="sq-input"
                           placeholder="Masukkan nama petugas">
                    @error('name')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block mb-2 text-sm font-medium text-slate-700">
                        Email
                    </label>
                    <input type="email"
                           name="email"
                           value="{{ old('email') }}"
                           required
                           class="sq-input"
                           placeholder="petugas@email.com">
                    @error('email')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block mb-2 text-sm font-medium text-slate-700">
                        Password
                    </label>
                    <input type="password"
                           name="password"
                           required
                           class="sq-input"
                           placeholder="Minimal 8 karakter">
                    @error('password')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block mb-2 text-sm font-medium text-slate-700">
                        Konfirmasi Password
                    </label>
                    <input type="password"
                           name="password_confirmation"
                           required
                           class="sq-input"
                           placeholder="Ulangi password">
                </div>

            </div>

            <div class="mt-6 pt-6 border-t border-stone-100">
                <h3 class="text-sm font-bold text-slate-900 mb-1">
                    Penempatan Poli
                </h3>

                <p class="text-xs text-slate-500 mb-4">
                    Pilih satu atau beberapa poli yang akan ditangani petugas.
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @forelse($polis as $poli)
                        <label class="flex items-center gap-3 p-3.5 border border-stone-200 rounded-xl hover:bg-stone-50/80 hover:border-teal-300 cursor-pointer transition-colors">
                            <input type="checkbox"
                                   name="polis[]"
                                   value="{{ $poli->id }}"
                                   @checked(in_array($poli->id, old('polis', [])))
                                   class="w-4 h-4 text-teal-700 bg-white border-stone-300 rounded focus:ring-teal-600">

                            <span class="text-sm font-medium text-slate-800">
                                {{ $poli->nama_poli }}
                            </span>
                        </label>
                    @empty
                        <p class="text-sm text-rose-600">
                            Belum ada poli aktif. Tambahkan poli terlebih dahulu.
                        </p>
                    @endforelse
                </div>

                @error('polis')
                    <p class="mt-2 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror

                @error('polis.*')
                    <p class="mt-2 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end gap-3 mt-8 pt-4 border-t border-stone-100">
                <a href="{{ route('admin.petugas.index') }}"
                   class="sq-btn-secondary">
                    Batal
                </a>

                <button type="submit"
                        class="sq-btn-primary">
                    Simpan Petugas
                </button>
            </div>

        </form>
    </div>
</div>
@endsection
