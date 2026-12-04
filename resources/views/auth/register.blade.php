<x-guest-layout>
    <h1 class="text-xl font-bold tracking-tight">Buat akun</h1>
    <p class="mt-1 text-sm text-neutral-500">Daftar untuk mulai berbelanja.</p>

    <form method="POST" action="{{ route('register') }}" x-data="{ show: false }" class="mt-6 space-y-4">
        @csrf

        <div>
            <label for="name" class="block text-sm font-medium text-neutral-700">Nama lengkap</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}"
                   required autofocus autocomplete="name"
                   class="mt-1 block h-10 w-full rounded-lg border-neutral-300 text-sm shadow-sm focus:border-brand-600 focus:ring-1 focus:ring-brand-600">
            <x-input-error :messages="$errors->get('name')" class="mt-1" />
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-neutral-700">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}"
                   required autocomplete="username"
                   class="mt-1 block h-10 w-full rounded-lg border-neutral-300 text-sm shadow-sm focus:border-brand-600 focus:ring-1 focus:ring-brand-600">
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-neutral-700">Kata sandi</label>
            <div class="relative mt-1">
                <input id="password" name="password" type="password" :type="show ? 'text' : 'password'"
                       required autocomplete="new-password"
                       class="block h-10 w-full rounded-lg border-neutral-300 pr-24 text-sm shadow-sm focus:border-brand-600 focus:ring-1 focus:ring-brand-600">
                <button type="button" @click="show = ! show"
                        class="absolute right-2 top-1/2 -translate-y-1/2 rounded px-2 py-1 text-xs font-medium text-neutral-500 hover:text-brand-700"
                        x-text="show ? 'Sembunyikan' : 'Tampilkan'">Tampilkan</button>
            </div>
            <p class="mt-1 text-xs text-neutral-500">Minimal 8 karakter.</p>
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-neutral-700">Ulangi kata sandi</label>
            <input id="password_confirmation" name="password_confirmation" type="password" :type="show ? 'text' : 'password'"
                   required autocomplete="new-password"
                   class="mt-1 block h-10 w-full rounded-lg border-neutral-300 text-sm shadow-sm focus:border-brand-600 focus:ring-1 focus:ring-brand-600">
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
        </div>

        <button type="submit"
                class="w-full rounded-lg bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600">
            Daftar
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-neutral-600">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-semibold text-brand-700 hover:underline">Masuk</a>
    </p>
</x-guest-layout>