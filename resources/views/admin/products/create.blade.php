<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-bold tracking-tight">Tambah produk</h1>
    </x-slot>

    <div class="mt-4 max-w-2xl rounded-lg border border-neutral-200 bg-white p-5 sm:p-6">
        <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
            @csrf
            @include('admin.products._form')
        </form>
    </div>
</x-app-layout>