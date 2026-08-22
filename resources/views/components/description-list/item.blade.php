{{--
    A single row inside <x-description-list>. Label on the left by default, or
    above the value when :stacked. The value is the default slot (custom markup
    allowed). Zebra striping is applied automatically via odd/even.

    Usage:
        <x-description-list.item :label="__('Full name')">Margot Foster</x-description-list.item>
        <x-description-list.item :label="__('About')" stacked>…</x-description-list.item>
--}}
@props([
    // The term / label shown for this row.
    'label' => null,
    // Stack the value below the label (instead of side-by-side on sm+).
    'stacked' => false,
])

{{-- Row density is set once on the parent <x-description-list> and inherited here. --}}
@aware(['compact' => 'none'])

@php
    $rowPadding = match ($compact) {
        'xs' => 'px-4 py-2 sm:px-6',
        'sm' => 'px-4 py-3.5 sm:px-6',
        default => 'px-4 py-6 sm:px-6',
    };
@endphp

<div {{ $attributes->class([
    $rowPadding,
    'odd:bg-white even:bg-neutral-50 dark:odd:bg-navy-900 dark:even:bg-navy-800/25',
    'sm:grid sm:grid-cols-3 sm:gap-4' => ! $stacked,
]) }}>
    <dt @class([
        'text-sm/6 font-medium text-neutral-900 dark:text-white',
        'mb-1' => $stacked,
    ])>{{ $label }}</dt>
    <dd @class([
        'text-sm/6 text-neutral-700 dark:text-neutral-300',
        'mt-1 sm:col-span-2 sm:mt-0' => ! $stacked,
    ])>{{ $slot }}</dd>
</div>
