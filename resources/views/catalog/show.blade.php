<x-shop-layout :title="$product->name">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <a href="{{ route('catalog.index') }}" class="text-sm text-gray-600 hover:underline">&larr; Kembali ke katalog</a>

        <div class="mt-4 bg-white rounded-lg shadow-sm p-6 grid grid-cols-1 md:grid-cols-2 gap-8">
            <div>
                @if ($product->image)
                    <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}"
                         class="w-full rounded-lg object-cover">
                @else
                    <div class="h-64 w-full bg-gray-200 rounded-lg flex items-center justify-center text-gray-400">
                        Tanpa foto
                    </div>
                @endif
            </div>

            <div>
                <p class="text-sm text-gray-500">{{ $product->category->name }}</p>
                <h1 class="text-2xl font-bold mt-1">{{ $product->name }}</h1>
                <p class="mt-3 text-2xl font-bold text-indigo-700">
                    Rp {{ number_format($product->price, 0, ',', '.') }}
                </p>

                <p class="mt-2 text-sm {{ $product->stock > 0 ? 'text-green-700' : 'text-red-700' }}">
                    {{ $product->stock > 0 ? 'Stok tersedia: '.$product->stock : 'Stok habis' }}
                </p>

                @if ($product->description)
                    <div class="mt-4 text-gray-700">{!! nl2br(e($product->description)) !!}</div>
                @endif
            </div>
        </div>

        @if ($related->isNotEmpty())
            <h2 class="text-lg font-semibold mt-10 mb-4">Produk lain di kategori ini</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach ($related as $item)
                    <a href="{{ route('catalog.show', $item) }}"
                       class="bg-white rounded-lg shadow-sm p-3 hover:shadow-md transition block">
                        <h3 class="font-semibold leading-snug">{{ $item->name }}</h3>
                        <p class="text-indigo-700 font-bold">Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</x-shop-layout>