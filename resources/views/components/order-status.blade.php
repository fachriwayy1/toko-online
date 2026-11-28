@props(['order'])

@php
    $classes = match ($order->status) {
        'pending'              => 'bg-yellow-100 text-yellow-800',
        'paid', 'completed'    => 'bg-green-100 text-green-800',
        'processing', 'shipped' => 'bg-blue-100 text-blue-800',
        'cancelled', 'expired' => 'bg-red-100 text-red-800',
        default                => 'bg-gray-200 text-gray-700',
    };
@endphp

<span class="px-2 py-1 text-xs rounded {{ $classes }}">{{ $order->statusLabel() }}</span>