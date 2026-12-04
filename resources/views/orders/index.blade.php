<x-shop-layout title="Pesanan saya">
    <div class="mx-auto max-w-4xl px-4 py-6 sm:px-6 lg:px-8">

        <h1 class="text-xl font-bold tracking-tight sm:text-2xl">Pesanan saya</h1>
        <p class="mt-1 text-sm text-neutral-500">{{ $orders->total() }} pesanan</p>

        @if ($orders->isEmpty())
            <div class="mt-6 rounded-lg border border-neutral-200 bg-white px-6 py-16 text-center">
                <p class="text-base font-semibold">Belum ada pesanan</p>
                <p class="mx-auto mt-1 max-w-sm text-sm text-neutral-500">
                    Pesanan yang kamu buat akan muncul di sini.
                </p>
                <a href="{{ route('catalog.index') }}"
                   class="mt-5 inline-block rounded-lg bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-700">
                    Mulai belanja
                </a>
            </div>
        @else
            <ul class="mt-5 space-y-3">
                @foreach ($orders as $order)
                    @php
                        $first = $order->items->first();
                        $others = $order->items_count - 1;
                    @endphp

                    <li class="rounded-lg border border-neutral-200 bg-white">
                        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-neutral-100 px-4 py-3 sm:px-5">
                            <p class="text-sm">
                                <span class="font-semibold">{{ $order->order_code }}</span>
                                <span class="ml-2 text-neutral-500">
                                    {{ $order->created_at->locale('id')->translatedFormat('d F Y, H:i') }}
                                </span>
                            </p>
                            <x-order-status :order="$order" />
                        </div>

                        <div class="flex gap-4 px-4 py-4 sm:px-5">
                            <div class="h-16 w-16 shrink-0 overflow-hidden rounded-lg border border-neutral-200 bg-neutral-100">
                                @if ($first?->product?->image)
                                    <img src="{{ asset('storage/'.$first->product->image) }}"
                                         alt="{{ $first->product_name }}" loading="lazy"
                                         class="h-full w-full object-cover">
                                @endif
                            </div>

                            <div class="min-w-0 flex-1">
                                <p class="line-clamp-2 text-sm font-medium leading-snug">
                                    {{ $first?->product_name ?? 'Pesanan' }}
                                </p>
                                @if ($first)
                                    <p class="mt-0.5 text-xs text-neutral-500">
                                        {{ $first->quantity }} x Rp {{ number_format($first->price, 0, ',', '.') }}
                                    </p>
                                @endif
                                @if ($others > 0)
                                    <p class="mt-1 text-xs text-neutral-500">+ {{ $others }} produk lainnya</p>
                                @endif
                            </div>

                            <div class="text-right">
                                <p class="text-xs text-neutral-500">Total</p>
                                <p class="whitespace-nowrap text-base font-bold">
                                    Rp {{ number_format($order->total, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center justify-end gap-3 border-t border-neutral-100 px-4 py-3 sm:px-5">
                            @if ($order->status === 'pending')
                                <a href="{{ route('orders.show', $order) }}"
                                   class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700">
                                    Bayar sekarang
                                </a>
                            @endif
                            <a href="{{ route('orders.show', $order) }}"
                               class="rounded-lg border border-neutral-300 px-4 py-2 text-sm font-medium text-neutral-700 hover:bg-neutral-50">
                                Lihat detail
                            </a>
                        </div>
                    </li>
                @endforeach
            </ul>

            <div class="mt-6">{{ $orders->links() }}</div>
        @endif
    </div>
</x-shop-layout>