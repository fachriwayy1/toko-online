<div>
    <label for="name" class="block text-sm font-medium text-neutral-700">Nama kategori</label>
    <input id="name" name="name" type="text" value="{{ old('name', $category->name ?? '') }}" required autofocus
           class="mt-1 block h-10 w-full rounded-lg border-neutral-300 text-sm shadow-sm focus:border-brand-600 focus:ring-1 focus:ring-brand-600">
    <x-input-error :messages="$errors->get('name')" class="mt-1" />
</div>

<div class="mt-6 flex items-center gap-4">
    <button type="submit"
            class="rounded-lg bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600">
        Simpan
    </button>
    <a href="{{ route('admin.categories.index') }}" class="text-sm font-medium text-neutral-600 hover:underline">Batal</a>
</div>