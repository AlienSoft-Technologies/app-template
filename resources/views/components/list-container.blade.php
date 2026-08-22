{{--
    List Container — a WireUI card wrapping a divided <ul> of
    <x-list-container.item> rows. Use to show a simple list: each item has a
    title, an optional leading/trailing icon or image, content below the title,
    and a trailing action (custom slot, or an auto chevron when :href is set).

    Usage:
        <x-list-container :title="__('Team members')">
            @foreach ($members as $member)
                <x-list-container.item
                    :wire:key="$member->id"
                    :title="$member->name"
                    :image="$member->avatar_url"
                    :href="route('members.show', $member)"
                >{{ $member->email }}</x-list-container.item>
            @endforeach
        </x-list-container>
--}}
@props([
    // Optional card header title.
    'title' => null,
    // Optional card header subtitle.
    'subtitle' => null,
])

<x-card padding="none" {{ $attributes }}>
    @if ($title || $subtitle)
        <x-slot name="header" class="border-b border-neutral-100 px-4 py-5 sm:px-6 dark:border-navy-800">
            @if ($title)
                <flux:heading size="lg">{{ $title }}</flux:heading>
            @endif
            @if ($subtitle)
                <flux:subheading class="mt-1">{{ $subtitle }}</flux:subheading>
            @endif
        </x-slot>
    @endif

    <ul role="list" class="divide-y divide-neutral-200 px-4 sm:px-6 dark:divide-navy-700">
        {{ $slot }}
    </ul>
</x-card>
