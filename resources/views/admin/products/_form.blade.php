<div class="space-y-6">
    <div>
        <x-input-label for="category_id" value="Kategori" />
        <select id="category_id" name="category_id" required
                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            <option value="">-- Pilih kategori --</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}"
                    @selected(old('category_id', $product->category_id ?? '') == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="name" value="Nama produk" />
        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full"
                      :value="old('name', $product->name ?? '')" required />
        <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="description" value="Deskripsi" />
        <textarea id="description" name="description" rows="4"
                  class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description', $product->description ?? '') }}</textarea>
        <x-input-error :messages="$errors->get('description')" class="mt-2" />
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
        <div>
            <x-input-label for="price" value="Harga (Rp)" />
            <x-text-input id="price" name="price" type="number" min="0" step="0.01" class="mt-1 block w-full"
                          :value="old('price', $product->price ?? '')" required />
            <x-input-error :messages="$errors->get('price')" class="mt-2" />
        </div>
        <div>
            <x-input-label for="stock" value="Stok" />
            <x-text-input id="stock" name="stock" type="number" min="0" step="1" class="mt-1 block w-full"
                          :value="old('stock', $product->stock ?? 0)" required />
            <x-input-error :messages="$errors->get('stock')" class="mt-2" />
        </div>
    </div>

    <div>
        <x-input-label for="image" value="Foto produk (jpg, png, webp, maks. 2 MB)" />
        @if (! empty($product->image))
            <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}"
                 class="mt-2 h-24 w-24 rounded object-cover">
            <p class="text-xs text-gray-500 mt-1">Pilih file baru hanya jika ingin mengganti foto.</p>
        @endif
        <input id="image" name="image" type="file" accept="image/png,image/jpeg,image/webp" class="mt-2 block w-full text-sm">
        <x-input-error :messages="$errors->get('image')" class="mt-2" />
    </div>

    <div class="flex items-center gap-2">
        <input type="hidden" name="is_active" value="0">
        <input id="is_active" name="is_active" type="checkbox" value="1"
               class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
               @checked(old('is_active', $product->is_active ?? true))>
        <label for="is_active" class="text-sm text-gray-700">Tampilkan di katalog</label>
    </div>

    <div class="flex items-center gap-3">
        <x-primary-button>Simpan</x-primary-button>
        <a href="{{ route('admin.products.index') }}" class="text-sm text-gray-600 underline">Batal</a>
    </div>
</div>