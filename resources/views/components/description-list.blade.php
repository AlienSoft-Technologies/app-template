{{--
    Description List — the major "show" component on a resource view page. A
    WireUI card with an (optional) header (title + subtitle) and a body of
    <x-description-list.item> rows. Rows zebra-stripe automatically. Each item's
    label sits on the left by default, or above the value when :stacked. Values
    are a slot, so any custom markup can be dropped in.

    Usage:
        <x-description-list :title="__('Applicant Information')" :subtitle="__('Personal details and application.')">
            <x-description-list.item :label="__('Full name')">Margot Foster</x-description-list.item>
            <x-description-list.item :label="__('Email address')">margotfoster@example.com</x-description-list.item>
            <x-description-list.item :label="__('About')" stacked>Fugiat ipsum ipsum deserunt culpa aute…</x-description-list.item>
        </x-description-list>
--}}
@props([
    // Optional card header title.
    'title' => null,
    // Optional card header subtitle.
    'subtitle' => null,
    // Row density: 'none' (default, roomy), 'sm', or 'xs' (tightest). Inherited
    // by every <x-description-list.item> via @aware.
    'compact' => 'none',
])

<x-card padding="none" {{ $attributes }}>
    @if ($title || $subtitle)
        <x-slot name="header" class="border-b border-neutral-100 px-4 py-5 sm:px-6 dark:border-navy-800">
            @if ($title)
                <flux:heading size="lg">{{ $title }}</flux:heading>
            @endif
            @if ($subtitle)
                <flux:subheading class="mt-1 max-w-2xl">{{ $subtitle }}</flux:subheading>
            @endif
        </x-slot>
    @endif

    <dl class="divide-y divide-neutral-100 dark:divide-navy-800">
        {{ $slot }}
    </dl>
</x-card>
