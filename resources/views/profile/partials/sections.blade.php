@php
    $user = auth()->user();
    $input = 'mt-1 block h-10 w-full rounded-lg border-neutral-300 text-sm shadow-sm focus:border-brand-600 focus:ring-1 focus:ring-brand-600';
    $label = 'block text-sm font-medium text-neutral-700';
    $button = 'rounded-lg bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600';
@endphp

{{-- Informasi akun --}}
<section class="rounded-lg border border-neutral-200 bg-white p-5 sm:p-6">
    <h2 class="text-base font-bold">Informasi akun</h2>
    <p class="mt-1 text-sm text-neutral-500">Perbarui nama, email, dan nomor telepon.</p>

    <form method="POST" action="{{ route('profile.update') }}" class="mt-5 space-y-4">
        @csrf
        @method('PATCH')

        <div>
            <label for="name" class="{{ $label }}">Nama</label>
            <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required
                   autocomplete="name" class="{{ $input }}">
            <x-input-error :messages="$errors->get('name')" class="mt-1" />
        </div>

        <div>
            <label for="email" class="{{ $label }}">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required
                   autocomplete="username" class="{{ $input }}">
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <div>
            <label for="phone" class="{{ $label }}">
                Nomor telepon <span class="font-normal text-neutral-500">(opsional)</span>
            </label>
            <input id="phone" name="phone" type="tel" inputmode="numeric" maxlength="20" autocomplete="tel"
                   placeholder="08xxxxxxxxxx" value="{{ old('phone', $user->phone) }}" class="{{ $input }}">
            <p class="mt-1 text-xs text-neutral-500">Dipakai untuk mengisi data pengiriman saat checkout.</p>
            <x-input-error :messages="$errors->get('phone')" class="mt-1" />
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="{{ $button }}">Simpan</button>
            @if (session('status') === 'profile-updated')
                <p role="status" class="text-sm font-medium text-brand-700">Tersimpan.</p>
            @endif
        </div>
    </form>
</section>

{{-- Kata sandi --}}
<section class="rounded-lg border border-neutral-200 bg-white p-5 sm:p-6">
    <h2 class="text-base font-bold">Ubah kata sandi</h2>
    <p class="mt-1 text-sm text-neutral-500">Gunakan kata sandi yang panjang dan sulit ditebak.</p>

    <form method="POST" action="{{ route('password.update') }}" class="mt-5 space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="update_password_current_password" class="{{ $label }}">Kata sandi saat ini</label>
            <input id="update_password_current_password" name="current_password" type="password"
                   autocomplete="current-password" class="{{ $input }}">
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-1" />
        </div>

        <div>
            <label for="update_password_password" class="{{ $label }}">Kata sandi baru</label>
            <input id="update_password_password" name="password" type="password"
                   autocomplete="new-password" class="{{ $input }}">
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-1" />
        </div>

        <div>
            <label for="update_password_password_confirmation" class="{{ $label }}">Ulangi kata sandi baru</label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password"
                   autocomplete="new-password" class="{{ $input }}">
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-1" />
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="{{ $button }}">Ubah kata sandi</button>
            @if (session('status') === 'password-updated')
                <p role="status" class="text-sm font-medium text-brand-700">Tersimpan.</p>
            @endif
        </div>
    </form>
</section>

{{-- Hapus akun (tidak tersedia untuk admin) --}}
@unless ($user->isAdmin())
    <section class="rounded-lg border border-red-200 bg-white p-5 sm:p-6">
        <h2 class="text-base font-bold text-red-700">Hapus akun</h2>
        <p class="mt-1 text-sm text-neutral-600">
            Akun dan seluruh riwayat pesananmu akan dihapus permanen dan tidak bisa dikembalikan.
        </p>

        <form method="POST" action="{{ route('profile.destroy') }}" class="mt-4 space-y-3"
              onsubmit="return confirm('Hapus akun secara permanen?')">
            @csrf
            @method('DELETE')

            <div>
                <label for="delete_password" class="{{ $label }}">Masukkan kata sandi untuk melanjutkan</label>
                <input id="delete_password" name="password" type="password" autocomplete="current-password"
                       class="{{ $input }}">
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-1" />
            </div>

            <button type="submit"
                    class="rounded-lg bg-red-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-red-700">
                Hapus akun
            </button>
        </form>
    </section>
@endunless