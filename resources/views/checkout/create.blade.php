@php
    // Aman dipakai walaupun controller belum mengirim $direct
    $direct = $direct ?? false;

    $input = 'mt-1 block w-full rounded-lg border-neutral-300 text-sm shadow-sm placeholder:text-neutral-400 focus:border-brand-600 focus:ring-1 focus:ring-brand-600';
    $label = 'block text-sm font-medium text-neutral-700';
@endphp

<x-shop-layout title="Checkout">
    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">

        <a href="{{ $direct ? route('catalog.show', $items->first()->product) : route('cart.index') }}"
           class="inline-flex items-center gap-1 text-sm font-medium text-brand-700 hover:underline">
            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" d="M12.7 5.3a1 1 0 0 1 0 1.4L9.4 10l3.3 3.3a1 1 0 0 1-1.4 1.4l-4-4a1 1 0 0 1 0-1.4l4-4a1 1 0 0 1 1.4 0Z" clip-rule="evenodd" />
            </svg>
            {{ $direct ? 'Kembali ke produk' : 'Kembali ke keranjang' }}
        </a>

        <h1 class="mt-3 text-xl font-bold tracking-tight sm:text-2xl">Checkout</h1>

        @if ($direct)
            <p class="mt-1 text-sm text-neutral-500">
                Pembelian langsung. Hanya produk di bawah ini yang dipesan, isi keranjangmu tidak berubah.
            </p>
        @endif

        <form method="POST" action="{{ route('checkout.store') }}" class="mt-5 grid gap-6 lg:grid-cols-12">
            @csrf
            @if ($direct)
                <input type="hidden" name="langsung" value="1">
            @endif

            {{-- Alamat pengiriman --}}
            <div class="lg:col-span-7">
                <div class="rounded-lg border border-neutral-200 bg-white p-5 sm:p-6">
                    <h2 class="text-base font-bold">Alamat pengiriman</h2>
                    <p class="mt-1 text-sm text-neutral-500">Pastikan data penerima dan alamat sudah benar.</p>

                    <div class="mt-5 grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="recipient_name" class="{{ $label }}">Nama penerima</label>
                            <input id="recipient_name" name="recipient_name" type="text" maxlength="100"
                                   autocomplete="name" value="{{ old('recipient_name', auth()->user()->name) }}"
                                   class="{{ $input }}">
                            <x-input-error :messages="$errors->get('recipient_name')" class="mt-1" />
                        </div>

                        <div>
                            <label for="recipient_phone" class="{{ $label }}">Nomor telepon</label>
                            <input id="recipient_phone" name="recipient_phone" type="tel" inputmode="numeric"
                                   autocomplete="tel" placeholder="08xxxxxxxxxx" maxlength="20"
                                   value="{{ old('recipient_phone', auth()->user()->phone) }}"
                                   class="{{ $input }}">
                            <x-input-error :messages="$errors->get('recipient_phone')" class="mt-1" />
                        </div>

                        <div>
                            <label for="province" class="{{ $label }}">Provinsi</label>
                            <select id="province" name="province" autocomplete="address-level1" class="{{ $input }}">
                                <option value="">Pilih provinsi</option>
                                @foreach (config('provinces') as $province)
                                    <option value="{{ $province }}" @selected(old('province') === $province)>{{ $province }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('province')" class="mt-1" />
                        </div>

                        <div>
                            <label for="city" class="{{ $label }}">Kota atau kabupaten</label>
                            <input id="city" name="city" type="text" maxlength="100"
                                   autocomplete="address-level2" placeholder="Contoh: Tangerang Selatan"
                                   value="{{ old('city') }}" class="{{ $input }}">
                            <x-input-error :messages="$errors->get('city')" class="mt-1" />
                        </div>

                        <div>
                            <label for="district" class="{{ $label }}">Kecamatan</label>
                            <input id="district" name="district" type="text" maxlength="100"
                                   placeholder="Contoh: Pamulang" value="{{ old('district') }}"
                                   class="{{ $input }}">
                            <x-input-error :messages="$errors->get('district')" class="mt-1" />
                        </div>

                        <div>
                            <label for="postal_code" class="{{ $label }}">Kode pos</label>
                            <input id="postal_code" name="postal_code" type="text" inputmode="numeric"
                                   maxlength="5" autocomplete="postal-code" placeholder="5 digit"
                                   value="{{ old('postal_code') }}" class="{{ $input }}">
                            <x-input-error :messages="$errors->get('postal_code')" class="mt-1" />
                        </div>

                        <div class="sm:col-span-2">
                            <label for="address_detail" class="{{ $label }}">Alamat lengkap</label>
                            <textarea id="address_detail" name="address_detail" rows="3" maxlength="255"
                                      autocomplete="street-address"
                                      placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan"
                                      class="{{ $input }}">{{ old('address_detail') }}</textarea>
                            <x-input-error :messages="$errors->get('address_detail')" class="mt-1" />
                        </div>

                        <div class="sm:col-span-2">
                            <label for="address_note" class="{{ $label }}">
                                Patokan atau catatan untuk kurir <span class="font-normal text-neutral-500">(opsional)</span>
                            </label>
                            <input id="address_note" name="address_note" type="text" maxlength="150"
                                   placeholder="Contoh: pagar hijau, dekat masjid"
                                   value="{{ old('address_note') }}" class="{{ $input }}">
                            <x-input-error :messages="$errors->get('address_note')" class="mt-1" />
                        </div>
                    </div>
                </div>
            </div>

            {{-- Ringkasan pesanan --}}
            <div class="lg:col-span-5">
                <div class="rounded-lg border border-neutral-200 bg-white p-5 sm:p-6 lg:sticky lg:top-24">
                    <h2 class="text-base font-bold">Ringkasan pesanan</h2>

                    <ul class="mt-4 divide-y divide-neutral-200">
                        @foreach ($items as $item)
                            <li class="flex gap-3 py-3">
                                <div class="h-12 w-12 shrink-0 overflow-hidden rounded-md border border-neutral-200 bg-neutral-100">
                                    @if ($item->product->image)
                                        <img src="{{ asset('storage/'.$item->product->image) }}"
                                             alt="{{ $item->product->name }}" class="h-full w-full object-cover">
                                    @endif
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="line-clamp-2 text-sm font-medium leading-snug">{{ $item->product->name }}</p>
                                    <p class="mt-0.5 text-xs text-neutral-500">
                                        {{ $item->quantity }} x Rp {{ number_format($item->product->price, 0, ',', '.') }}
                                    </p>
                                </div>
                                <p class="whitespace-nowrap text-sm font-semibold">
                                    Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}
                                </p>
                            </li>
                        @endforeach
                    </ul>

                    <div class="mt-2 flex justify-between gap-4 border-t border-neutral-200 pt-4 text-base font-bold">
                        <span>Total bayar</span>
                        <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>

                    <button type="submit"
                            class="mt-5 w-full rounded-lg bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600">
                        Buat Pesanan
                    </button>
                    <p class="mt-3 text-xs text-neutral-500">
                        Setelah pesanan dibuat, kamu diarahkan ke halaman pesanan untuk membayar lewat Midtrans.
                    </p>
                </div>
            </div>
        </form>
    </div>
</x-shop-layout>