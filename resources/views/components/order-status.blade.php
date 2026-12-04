@props(['order'])

@php
    $classes = match ($order->status) {
        'pending'               => 'bg-amber-50 text-amber-800 ring-amber-200',
        'paid', 'completed'     => 'bg-brand-50 text-brand-800 ring-brand-200',
        'processing', 'shipped' => 'bg-sky-50 text-sky-800 ring-sky-200',
        'cancelled', 'expired'  => 'bg-red-50 text-red-700 ring-red-200',
        default                 => 'bg-neutral-100 text-neutral-700 ring-neutral-300',
    };
@endphp

<span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium ring-1 ring-inset {{ $classes }}">
    {{ $order->statusLabel() }}
</span>