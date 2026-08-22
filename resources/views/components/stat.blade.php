{{--
    Stat — a single metric card (WireUI card). Shows an icon tile, title, value,
    an optional change indicator (with auto up/down arrow + positive/negative
    color), and an optional footer "View all" link (:href) or custom footer slot.

    Change color/direction are auto-derived: a leading "-" on :change (or
    change-direction="down") reads as negative; anything else positive. Override
    with change-direction and/or change-color explicitly.

    Usage:
        <x-stat icon="users" :title="__('Total Subscribers')" value="71,897" change="122" change-direction="up" :href="route('...')" />
        <x-stat icon="cursor-arrow-rays" :title="__('Avg. Click Rate')" value="24.57%" change="-3.2%" />
--}}
@props([
    // Heroicon name for the icon tile.
    'icon' => null,
    // Metric label.
    'title' => null,
    // Metric value (string or number).
    'value' => null,
    // Change text, e.g. "122" or "5.4%" or "-3.2%". Null hides the indicator.
    'change' => null,
    // 'up' | 'down' | null — arrow direction. Auto from a leading "-" when null.
    'changeDirection' => null,
    // 'positive' | 'negative' | null — color. Auto from direction when null.
    'changeColor' => null,
    // Optional "View all" link URL (renders a card footer).
    'href' => null,
])

@php
    $direction = $changeDirection ?? (is_string($change) && str_starts_with(trim($change), '-') ? 'down' : 'up');
    $color = $changeColor ?? ($direction === 'down' ? 'negative' : 'positive');
    $isDown = $direction === 'down';
@endphp

<x-card {{ $attributes }}>
    <dt class="flex items-center gap-4">
        @if ($icon)
            <span class="grid size-12 shrink-0 place-items-center rounded-md bg-primary-500">
                <flux:icon :name="$icon" variant="outline" class="size-6 text-white" />
            </span>
        @endif
        <p class="truncate text-sm font-medium text-neutral-500 dark:text-neutral-400">{{ $title }}</p>
    </dt>

    <dd class="mt-4 flex items-baseline gap-2">
        <flux:heading size="xl">{{ $value }}</flux:heading>

        @if ($change !== null && $change !== '')
            <p @class([
                'flex items-baseline text-sm font-semibold',
                'text-positive-600 dark:text-positive-400' => $color === 'positive',
                'text-negative-600 dark:text-negative-400' => $color === 'negative',
            ])>
                <flux:icon
                    :name="$isDown ? 'arrow-down' : 'arrow-up'"
                    variant="micro"
                    class="size-4 shrink-0 self-center"
                />
                <span class="sr-only">{{ $isDown ? __('Decreased by') : __('Increased by') }}</span>
                {{ $change }}
            </p>
        @endif
    </dd>

    @if ($href || isset($footer))
        <x-slot name="footer" class="!px-4 !py-4 text-sm">
            @isset($footer)
                {{ $footer }}
            @else
                <a href="{{ $href }}" wire:navigate class="font-medium text-primary-600 hover:text-primary-500 dark:text-primary-400">
                    {{ __('View all') }}<span class="sr-only"> {{ $title }}</span>
                </a>
            @endisset
        </x-slot>
    @endif
</x-card>
