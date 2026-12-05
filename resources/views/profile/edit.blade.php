@if (auth()->user()->isAdmin())
    <x-app-layout :back="route('admin.dashboard')" back-label="Panel admin">
        <x-slot name="header">
            <h1 class="text-xl font-bold tracking-tight">Profil</h1>
        </x-slot>

        <div class="mt-4 max-w-2xl space-y-6">
            @include('profile.partials.sections')
        </div>
    </x-app-layout>
@else
    <x-shop-layout title="Profil saya">
        <div class="mx-auto max-w-2xl px-4 py-6 sm:px-6 lg:px-8">
            <a href="{{ route('catalog.index') }}"
               class="inline-flex items-center gap-1 text-sm font-medium text-brand-700 hover:underline">
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M12.7 5.3a1 1 0 0 1 0 1.4L9.4 10l3.3 3.3a1 1 0 0 1-1.4 1.4l-4-4a1 1 0 0 1 0-1.4l4-4a1 1 0 0 1 1.4 0Z" clip-rule="evenodd" />
                </svg>
                Kembali ke toko
            </a>

            <h1 class="mt-3 text-xl font-bold tracking-tight sm:text-2xl">Profil saya</h1>

            <div class="mt-5 space-y-6">
                @include('profile.partials.sections')
            </div>
        </div>
    </x-shop-layout>
@endif