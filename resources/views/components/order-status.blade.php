@props(['order'])

@php
    $classes = match ($order->status) {
        'pending_payment' => 'bg-tint text-ink-2',
        'pending_verification' => 'bg-amber-100 text-amber-800',
        'processing' => 'bg-soft text-brand',
        'shipped' => 'bg-sky text-brand-dark',
        'completed' => 'bg-green-100 text-green-700',
        'cancelled' => 'bg-red-100 text-danger',
        default => 'bg-tint text-muted',
    };
@endphp

<span {{ $attributes->merge(['class' => 'pill '.$classes]) }}>{{ $order->status_label }}</span>