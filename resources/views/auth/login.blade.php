<x-guest-layout>
    <h1 class="text-xl font-bold tracking-tight">Masuk</h1>
    <p class="mt-1 text-sm text-neutral-500">Masuk untuk melanjutkan belanja.</p>

    <x-auth-session-status class="mt-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" x-data="{ show: false }" class="mt-6 space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-neutral-700">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}"
                   required autofocus autocomplete="username"
                   class="mt-1 block h-10 w-full rounded-lg border-neutral-300 text-sm shadow-sm focus:border-brand-600 focus:ring-1 focus:ring-brand-600">
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <div>
            <div class="flex items-center justify-between">
                <label for="password" class="block text-sm font-medium text-neutral-700">Kata sandi</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-sm font-medium text-brand-700 hover:underline">
                        Lupa kata sandi?
                    </a>
                @endif
            </div>
            <div class="relative mt-1">
                <input id="password" name="password" type="password" :type="show ? 'text' : 'password'"
                       required autocomplete="current-password"
                       class="block h-10 w-full rounded-lg border-neutral-300 pr-24 text-sm shadow-sm focus:border-brand-600 focus:ring-1 focus:ring-brand-600">
                <button type="button" @click="show = ! show"
                        class="absolute right-2 top-1/2 -translate-y-1/2 rounded px-2 py-1 text-xs font-medium text-neutral-500 hover:text-brand-700"
                        x-text="show ? 'Sembunyikan' : 'Tampilkan'">Tampilkan</button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <label for="remember_me" class="flex items-center gap-2 text-sm text-neutral-600">
            <input id="remember_me" type="checkbox" name="remember"
                   class="rounded border-neutral-300 text-brand-600 shadow-sm focus:ring-brand-600">
            Ingat saya
        </label>

        <button type="submit"
                class="w-full rounded-lg bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600">
            Masuk
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-neutral-600">
        Belum punya akun?
        <a href="{{ route('register') }}" class="font-semibold text-brand-700 hover:underline">Daftar</a>
    </p>
</x-guest-layout>