{{--
    Stats — a responsive grid wrapper for <x-stat> cards. Stacks on mobile,
    2-up on sm, and :cols-up on lg (default 3).

    Usage:
        <x-stats :cols="3">
            <x-stat icon="users"           :title="__('Total Subscribers')" value="71,897" change="122"   change-direction="up" :href="route('...')" />
            <x-stat icon="envelope-open"   :title="__('Avg. Open Rate')"     value="58.16%" change="5.4%"  change-direction="up" />
            <x-stat icon="cursor-arrow-rays" :title="__('Avg. Click Rate')"   value="24.57%" change="-3.2%" />
        </x-stats>
--}}
@props([
    // Columns at the lg breakpoint (2, 3 or 4). Always 1 on mobile, 2 on sm.
    'cols' => 3,
])

@php
    $lgCols = match ((int) $cols) {
        2 => 'lg:grid-cols-2',
        4 => 'lg:grid-cols-4',
        default => 'lg:grid-cols-3',
    };
@endphp

<dl {{ $attributes->class(['grid grid-cols-1 gap-5 sm:grid-cols-2', $lgCols]) }}>
    {{ $slot }}
</dl>
