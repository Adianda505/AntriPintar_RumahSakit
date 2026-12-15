<x-auth-split-layout
    title="Masuk"
    headline="Selamat Datang Kembali di AntriPintar"
    description="Masuk ke akun Anda untuk mengambil nomor antrean poli, memantau giliran secara real-time, dan mengakses layanan rumah sakit dengan lebih mudah."
>
    <div class="flex flex-col gap-6">
        <div class="flex flex-col gap-1">
            <h2 class="text-2xl font-bold text-slate-900 tracking-tight">
                Masuk ke Akun
            </h2>
            <p class="text-sm text-slate-500">
                Masukkan email dan kata sandi Anda untuk melanjutkan.
            </p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="flex flex-col gap-5">
            @csrf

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
                    autofocus
                    autocomplete="username"
                    placeholder="nama@email.com"
                />
                <x-input-error :messages="$errors->get('email')" />
            </div>

            <!-- Password -->
            <div class="flex flex-col gap-1.5">
                <div class="flex items-center justify-between gap-2">
                    <x-input-label for="password" :value="__('Password')" class="text-slate-700 font-medium" />
                    @if (Route::has('password.request'))
                        <a
                            class="text-xs font-medium text-teal-700 hover:text-teal-800 underline-offset-4 hover:underline rounded focus:outline-none focus:ring-2 focus:ring-teal-600"
                            href="{{ route('password.request') }}"
                        >
                            {{ __('Forgot your password?') }}
                        </a>
                    @endif
                </div>

                <x-text-input
                    id="password"
                    class="sq-input"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    placeholder="••••••••"
                />
                <x-input-error :messages="$errors->get('password')" />
            </div>

            <!-- Remember Me -->
            <div class="flex items-center">
                <label for="remember_me" class="inline-flex items-center gap-2 cursor-pointer">
                    <input
                        id="remember_me"
                        type="checkbox"
                        class="rounded border-stone-300 text-teal-700 shadow-sm focus:ring-teal-600"
                        name="remember"
                    >
                    <span class="text-sm text-slate-600">{{ __('Remember me') }}</span>
                </label>
            </div>

            <!-- Login Button -->
            <button
                type="submit"
                class="sq-btn-primary w-full py-2.5"
            >
                {{ __('Log in') }}
            </button>
        </form>

        @if (Route::has('register'))
            <div class="relative flex items-center">
                <div class="flex-grow border-t border-stone-200"></div>
                <span class="px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                    Belum punya akun?
                </span>
                <div class="flex-grow border-t border-stone-200"></div>
            </div>

            <a
                href="{{ route('register') }}"
                class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-white border border-stone-300 rounded-lg font-semibold text-sm text-slate-700 hover:bg-stone-50 hover:text-slate-900 focus:outline-none focus:ring-2 focus:ring-teal-600/20 transition ease-in-out duration-150"
            >
                {{ __('Register') }}
            </a>
        @endif
    </div>
</x-auth-split-layout>
