@extends('layouts.admin')

@section('content')
<div class="max-w-4xl">

    <div class="mb-6">
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Edit Petugas</h1>
        <p class="text-sm text-slate-500 mt-1">
            Perbarui informasi akun dan penempatan poli.
        </p>
    </div>

    <div class="sq-card p-6">

        <form action="{{ route('admin.petugas.update', $petuga->id) }}"
              method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <div>
                    <label class="block mb-2 text-sm font-medium text-slate-700">
                        Nama Petugas
                    </label>
                    <input type="text"
                           name="name"
                           value="{{ old('name', $petuga->name) }}"
                           required
                           class="sq-input">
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
                           value="{{ old('email', $petuga->email) }}"
                           required
                           class="sq-input">
                    @error('email')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block mb-2 text-sm font-medium text-slate-700">
                        Password Baru
                    </label>
                    <input type="password"
                           name="password"
                           class="sq-input"
                           placeholder="Kosongkan jika tidak diubah">
                    @error('password')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block mb-2 text-sm font-medium text-slate-700">
                        Konfirmasi Password Baru
                    </label>
                    <input type="password"
                           name="password_confirmation"
                           class="sq-input"
                           placeholder="Ulangi password baru">
                </div>

            </div>

            <div class="mt-6 pt-6 border-t border-stone-100">
                <h3 class="text-sm font-bold text-slate-900 mb-1">
                    Penempatan Poli
                </h3>

                <p class="text-xs text-slate-500 mb-4">
                    Centang poli yang menjadi tanggung jawab petugas.
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @foreach($polis as $poli)
                        <label class="flex items-center gap-3 p-3.5 border border-stone-200 rounded-xl hover:bg-stone-50/80 hover:border-teal-300 cursor-pointer transition-colors">
                            <input type="checkbox"
                                   name="polis[]"
                                   value="{{ $poli->id }}"
                                   @checked(in_array(
                                       $poli->id,
                                       old('polis', $poliTerpilih)
                                   ))
                                   class="w-4 h-4 text-teal-700 bg-white border-stone-300 rounded focus:ring-teal-600">

                            <span class="text-sm font-medium text-slate-800">
                                {{ $poli->nama_poli }}
                            </span>
                        </label>
                    @endforeach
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
                    Simpan Perubahan
                </button>
            </div>

        </form>
    </div>
</div>
@endsection
