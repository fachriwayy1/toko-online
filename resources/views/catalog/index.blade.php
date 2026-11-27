<x-shop-layout title="Katalog Produk">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <h1 class="text-2xl font-bold mb-6">Katalog Produk</h1>

        {{-- Pencarian dan filter kategori --}}
        <form method="GET" action="{{ route('catalog.index') }}" class="flex flex-col sm:flex-row gap-3 mb-4">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari produk..."
                   class="flex-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            @if (request('kategori'))
                <input type="hidden" name="kategori" value="{{ request('kategori') }}">
            @endif
            <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700">Cari</button>
        </form>

        <div class="flex flex-wrap gap-2 mb-6">
            <a href="{{ route('catalog.index', array_filter(['q' => request('q')])) }}"
               class="px-3 py-1 rounded-full text-sm border {{ request('kategori') ? 'bg-white text-gray-700' : 'bg-gray-800 text-white' }}">
                Semua
            </a>
            @foreach ($categories as $category)
                <a href="{{ route('catalog.index', array_filter(['q' => request('q'), 'kategori' => $category->slug])) }}"
                   class="px-3 py-1 rounded-full text-sm border {{ request('kategori') === $category->slug ? 'bg-gray-800 text-white' : 'bg-white text-gray-700' }}">
                    {{ $category->name }}
                </a>
            @endforeach
        </div>

        {{-- Daftar produk --}}
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            @forelse ($products as $product)
                <a href="{{ route('catalog.show', $product) }}"
                   class="bg-white rounded-lg shadow-sm overflow-hidden hover:shadow-md transition block">
                    @if ($product->image)
                        <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}"
                             class="h-40 w-full object-cover">
                    @else
                        <div class="h-40 w-full bg-gray-200 flex items-center justify-center text-gray-400 text-sm">
                            Tanpa foto
                        </div>
                    @endif
                    <div class="p-3">
                        <p class="text-xs text-gray-500">{{ $product->category->name }}</p>
                        <h3 class="font-semibold leading-snug">{{ $product->name }}</h3>
                        <p class="mt-1 text-indigo-700 font-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                        @if ($product->stock < 1)
                            <span class="inline-block mt-1 text-xs px-2 py-0.5 rounded bg-red-100 text-red-700">Stok habis</span>
                        @endif
                    </div>
                </a>
            @empty
                <p class="col-span-full text-center text-gray-500 py-12">Produk tidak ditemukan.</p>
            @endforelse
        </div>

        <div class="mt-6">{{ $products->links() }}</div>
    </div>
</x-shop-layout>