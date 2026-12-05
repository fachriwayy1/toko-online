@php
    $input = 'mt-1 block w-full rounded-lg border-neutral-300 text-sm shadow-sm focus:border-brand-600 focus:ring-1 focus:ring-brand-600';
    $label = 'block text-sm font-medium text-neutral-700';
@endphp

<div class="space-y-5">
    <div>
        <label for="category_id" class="{{ $label }}">Kategori</label>
        <select id="category_id" name="category_id" required class="{{ $input }} h-10">
            <option value="">Pilih kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}"
                    @selected(old('category_id', $product->category_id ?? '') == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('category_id')" class="mt-1" />
    </div>

    <div>
        <label for="name" class="{{ $label }}">Nama produk</label>
        <input id="name" name="name" type="text" value="{{ old('name', $product->name ?? '') }}" required
               class="{{ $input }} h-10">
        <x-input-error :messages="$errors->get('name')" class="mt-1" />
    </div>

    <div>
        <label for="description" class="{{ $label }}">
            Deskripsi <span class="font-normal text-neutral-500">(opsional)</span>
        </label>
        <textarea id="description" name="description" rows="4"
                  class="{{ $input }}">{{ old('description', $product->description ?? '') }}</textarea>
        <x-input-error :messages="$errors->get('description')" class="mt-1" />
    </div>

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="price" class="{{ $label }}">Harga (Rp)</label>
            <input id="price" name="price" type="number" min="0" step="1"
                   value="{{ old('price', isset($product) ? (int) $product->price : '') }}" required
                   class="{{ $input }} h-10">
            <x-input-error :messages="$errors->get('price')" class="mt-1" />
        </div>
        <div>
            <label for="stock" class="{{ $label }}">Stok</label>
            <input id="stock" name="stock" type="number" min="0" step="1"
                   value="{{ old('stock', $product->stock ?? 0) }}" required
                   class="{{ $input }} h-10">
            <x-input-error :messages="$errors->get('stock')" class="mt-1" />
        </div>
    </div>

    <div>
        <label for="image" class="{{ $label }}">Foto produk</label>
        @if (! empty($product->image))
            <div class="mt-2 flex items-center gap-3">
                <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}"
                     class="h-20 w-20 rounded-lg border border-neutral-200 object-cover">
                <p class="text-xs text-neutral-500">Pilih file baru hanya jika ingin mengganti foto.</p>
            </div>
        @endif
        <input id="image" name="image" type="file" accept="image/png,image/jpeg,image/webp"
               class="mt-2 block w-full text-sm text-neutral-700 file:mr-3 file:rounded-lg file:border-0 file:bg-neutral-100 file:px-4 file:py-2 file:text-sm file:font-medium file:text-neutral-700 hover:file:bg-neutral-200">
        <p class="mt-1 text-xs text-neutral-500">Format jpg, png, atau webp. Maksimal 2 MB.</p>
        <x-input-error :messages="$errors->get('image')" class="mt-1" />
    </div>

    <div class="flex items-center gap-2">
        <input type="hidden" name="is_active" value="0">
        <input id="is_active" name="is_active" type="checkbox" value="1"
               class="rounded border-neutral-300 text-brand-600 shadow-sm focus:ring-brand-600"
               @checked(old('is_active', $product->is_active ?? true))>
        <label for="is_active" class="text-sm text-neutral-700">Tampilkan di katalog</label>
    </div>

    <div class="flex items-center gap-4 pt-1">
        <button type="submit"
                class="rounded-lg bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600">
            Simpan
        </button>
        <a href="{{ route('admin.products.index') }}" class="text-sm font-medium text-neutral-600 hover:underline">Batal</a>
    </div>
</div>