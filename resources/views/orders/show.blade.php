@php
    $statusNote = match ($order->status) {
        'paid'       => 'Pembayaran diterima. Pesananmu akan segera diproses.',
        'processing' => 'Pesananmu sedang diproses.',
        'shipped'    => 'Pesananmu sedang dalam pengiriman.',
        'completed'  => 'Pesanan selesai. Terima kasih sudah berbelanja.',
        'cancelled'  => 'Pesanan ini dibatalkan.',
        'expired'    => 'Waktu pembayaran habis, jadi pesanan ini dibatalkan.',
        default      => '',
    };
@endphp

<x-shop-layout :title="'Pesanan '.$order->order_code">
    <div class="mx-auto max-w-5xl px-4 py-6 sm:px-6 lg:px-8">

        <a href="{{ route('orders.index') }}"
           class="inline-flex items-center gap-1 text-sm font-medium text-brand-700 hover:underline">
            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" d="M12.7 5.3a1 1 0 0 1 0 1.4L9.4 10l3.3 3.3a1 1 0 0 1-1.4 1.4l-4-4a1 1 0 0 1 0-1.4l4-4a1 1 0 0 1 1.4 0Z" clip-rule="evenodd" />
            </svg>
            Semua pesanan
        </a>

        @if (session('success'))
            <div role="status" class="mt-4 rounded-lg border border-brand-200 bg-brand-50 px-4 py-3 text-sm text-brand-800">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div role="alert" class="mt-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

        <div class="mt-4 flex flex-wrap items-start justify-between gap-3">
            <div>
                <p class="text-sm text-neutral-500">Kode pesanan</p>
                <h1 class="text-xl font-bold tracking-tight sm:text-2xl">{{ $order->order_code }}</h1>
                <p class="mt-1 text-sm text-neutral-500">
                    {{ $order->created_at->locale('id')->translatedFormat('d F Y, H:i') }}
                </p>
            </div>
            <x-order-status :order="$order" />
        </div>

        <div class="mt-5 grid gap-6 lg:grid-cols-12">

            {{-- Ringkasan pembayaran (di HP tampil paling atas) --}}
            <aside class="order-1 lg:order-2 lg:col-span-4">
                <div class="rounded-lg border border-neutral-200 bg-white p-5 lg:sticky lg:top-24">
                    <h2 class="text-base font-bold">Ringkasan pembayaran</h2>

                    <div class="mt-4 flex justify-between gap-4 text-base font-bold">
                        <span>Total bayar</span>
                        <span>Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                    </div>

                    @if ($order->status === 'pending')
                        <p class="mt-3 text-sm text-neutral-600">
                            Selesaikan pembayaran agar pesananmu diproses. Kalau sudah membayar tetapi status belum berubah,
                            klik "Cek status pembayaran".
                        </p>

                        <button type="button" id="pay-button"
                                class="mt-4 w-full rounded-lg bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-700 disabled:cursor-wait disabled:opacity-60 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600">
                            Bayar Sekarang
                        </button>

                        <form method="POST" action="{{ route('orders.check', $order) }}" class="mt-3">
                            @csrf
                            <button type="submit"
                                    class="w-full rounded-lg border border-neutral-300 px-5 py-2.5 text-sm font-medium text-neutral-700 hover:bg-neutral-50">
                                Cek status pembayaran
                            </button>
                        </form>

                        <p id="pay-error" role="alert" class="mt-3 hidden text-sm text-red-700"></p>
                    @else
                        <p class="mt-3 text-sm text-neutral-600">{{ $statusNote }}</p>
                    @endif
                </div>
            </aside>

            {{-- Barang dan alamat --}}
            <div class="order-2 space-y-4 lg:order-1 lg:col-span-8">
                <div class="rounded-lg border border-neutral-200 bg-white p-5 sm:p-6">
                    <h2 class="text-base font-bold">Rincian barang</h2>

                    <ul class="mt-2 divide-y divide-neutral-200">
                        @foreach ($order->items as $item)
                            <li class="flex gap-4 py-4">
                                <div class="h-16 w-16 shrink-0 overflow-hidden rounded-lg border border-neutral-200 bg-neutral-100">
                                    @if ($item->product?->image)
                                        <img src="{{ asset('storage/'.$item->product->image) }}"
                                             alt="{{ $item->product_name }}" loading="lazy"
                                             class="h-full w-full object-cover">
                                    @endif
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-medium leading-snug">{{ $item->product_name }}</p>
                                    <p class="mt-0.5 text-xs text-neutral-500">
                                        {{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}
                                    </p>
                                </div>
                                <p class="whitespace-nowrap text-sm font-semibold">
                                    Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                </p>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="rounded-lg border border-neutral-200 bg-white p-5 sm:p-6">
                    <h2 class="text-base font-bold">Alamat pengiriman</h2>
                    <p class="mt-2 text-sm leading-relaxed text-neutral-700">{!! nl2br(e($order->shipping_address)) !!}</p>
                </div>
            </div>
        </div>
    </div>

    @if ($order->status === 'pending')
        @push('scripts')
            <script src="{{ config('midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
                    data-client-key="{{ config('midtrans.client_key') }}"></script>
            <script>
                const payButton = document.getElementById('pay-button');
                const payError = document.getElementById('pay-error');

                function showPayError(message) {
                    payError.textContent = message;
                    payError.classList.remove('hidden');
                }

                payButton.addEventListener('click', async () => {
                    payError.classList.add('hidden');
                    payButton.disabled = true;

                    try {
                        const response = await fetch(@json(route('orders.pay', $order)), {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Accept': 'application/json',
                            },
                        });
                        const data = await response.json();

                        if (! response.ok) {
                            throw new Error(data.message || 'Gagal memulai pembayaran.');
                        }

                        window.snap.pay(data.snap_token, {
                            onSuccess: () => window.location.reload(),
                            onPending: () => window.location.reload(),
                            onError: () => showPayError('Pembayaran gagal. Silakan coba lagi.'),
                            onClose: () => {},
                        });
                    } catch (e) {
                        showPayError(e.message);
                    } finally {
                        payButton.disabled = false;
                    }
                });
            </script>
        @endpush
    @endif
</x-shop-layout>