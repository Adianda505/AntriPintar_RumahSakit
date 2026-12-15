<x-auth-split-layout
    title="Daftar"
    headline="Buat Akun Pasien AntriPintar"
    description="Daftarkan diri Anda sekarang untuk menikmati kemudahan pendaftaran antrean rumah sakit secara online, cepat, dan tanpa ribet."
>
    <div class="flex flex-col gap-6">
        <div class="flex flex-col gap-1">
            <h2 class="text-2xl font-bold text-slate-900 tracking-tight">
                Daftar Akun Baru
            </h2>
            <p class="text-sm text-slate-500">
                Lengkapi data berikut untuk membuat akun Anda.
            </p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="flex flex-col gap-4">
            @csrf

            <!-- Name -->
            <div class="flex flex-col gap-1.5">
                <x-input-label for="name" :value="__('Name')" class="text-slate-700 font-medium" />
                <x-text-input
                    id="name"
                    class="sq-input"
                    type="text"
                    name="name"
                    :value="old('name')"
                    required
                    autofocus
                    autocomplete="name"
                    placeholder="Nama lengkap"
                />
                <x-input-error :messages="$errors->get('name')" />
            </div>

            <!-- Email Address -->
            <div class="flex flex-col gap-1.5">
                <x-input-label for="email" :value="__('Email')" class="text-slate-700 font-medium" />
                <x-text-input
                    id="email"
                    class="sq-input"
                    type="email"
                    name="email"
                    :value="old('email')"
                    required
                    autocomplete="username"
                    placeholder="nama@email.com"
                />
                <x-input-error :messages="$errors->get('email')" />
            </div>

            <!-- Password -->
            <div class="flex flex-col gap-1.5">
                <x-input-label for="password" :value="__('Password')" class="text-slate-700 font-medium" />
                <x-text-input
                    id="password"
                    class="sq-input"
                    type="password"
                    name="password"
                    required
                    autocomplete="new-password"
                    placeholder="••••••••"
                />
                <x-input-error :messages="$errors->get('password')" />
            </div>

            <!-- Confirm Password -->
            <div class="flex flex-col gap-1.5">
                <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="text-slate-700 font-medium" />
                <x-text-input
                    id="password_confirmation"
                    class="sq-input"
                    type="password"
                    name="password_confirmation"
                    required
                    autocomplete="new-password"
                    placeholder="••••••••"
                />
                <x-input-error :messages="$errors->get('password_confirmation')" />
            </div>

            <!-- Register Button -->
            <button
                type="submit"
                class="sq-btn-primary w-full py-2.5 mt-1"
            >
                {{ __('Register') }}
            </button>
        </form>

        @if (Route::has('login'))
            <div class="relative flex items-center">
                <div class="flex-grow border-t border-stone-200"></div>
                <span class="px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                    Sudah punya akun?
                </span>
                <div class="flex-grow border-t border-stone-200"></div>
            </div>

            <a
                href="{{ route('login') }}"
                class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-white border border-stone-300 rounded-lg font-semibold text-sm text-slate-700 hover:bg-stone-50 hover:text-slate-900 focus:outline-none focus:ring-2 focus:ring-teal-600/20 transition ease-in-out duration-150"
            >
                {{ __('Log in') }}
            </a>
        @endif
    </div>
</x-auth-split-layout>
