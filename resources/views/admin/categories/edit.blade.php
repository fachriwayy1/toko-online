<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-bold tracking-tight">Ubah kategori</h1>
    </x-slot>

    <div class="mt-4 max-w-xl rounded-lg border border-neutral-200 bg-white p-5 sm:p-6">
        <form method="POST" action="{{ route('admin.categories.update', $category) }}">
            @csrf
            @method('PUT')
            @include('admin.categories._form')
        </form>
    </div>
</x-app-layout>