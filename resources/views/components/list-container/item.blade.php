{{--
    A single row inside <x-list-container>. Shows an optional leading (or trailing,
    per :iconPosition) icon tile or image, a title, and content below (default
    slot). Trailing action: pass an `action` slot, or set :href to make the whole
    row a link with an auto chevron. Add wire:key on looped items.

    Usage:
        <x-list-container.item :title="$user->name" :image="$user->avatar_url" :href="route('users.show', $user)">
            {{ $user->email }}
        </x-list-container.item>
--}}
@props([
    // Row title (top line).
    'title' => null,
    // Heroicon name for a leading/trailing icon tile (ignored when :image set).
    'icon' => null,
    // Image URL for a leading/trailing avatar (takes precedence over :icon).
    'image' => null,
    // 'left' (default) or 'right' — which side the icon/image sits on.
    'iconPosition' => 'left',
    // When set, the whole row becomes a link and shows a trailing chevron.
    'href' => null,
])

@php
    $tag = $href ? 'a' : 'div';
    $onRight = $iconPosition === 'right';
    $hasMedia = $image || $icon;
@endphp

<li {{ $attributes->class(['-mx-4 sm:-mx-6']) }}>
    <{{ $tag }}
        @if ($href) href="{{ $href }}" wire:navigate @endif
        @class([
            'flex items-center gap-3 px-4 py-4 sm:px-6',
            'transition-colors hover:bg-neutral-50 dark:hover:bg-navy-800/50' => (bool) $href,
        ])
    >
        @if ($hasMedia && ! $onRight)
            <x-list-container.media :icon="$icon" :image="$image" :title="$title" />
        @endif

        <div class="min-w-0 flex-1">
            @if ($title)
                <div class="truncate font-medium text-neutral-900 dark:text-neutral-100">{{ $title }}</div>
            @endif
            @if (trim($slot) !== '')
                <div class="truncate text-sm text-neutral-500 dark:text-neutral-400">{{ $slot }}</div>
            @endif
        </div>

        @if ($hasMedia && $onRight)
            <x-list-container.media :icon="$icon" :image="$image" :title="$title" />
        @endif

        @isset($action)
            <div class="ms-auto shrink-0">{{ $action }}</div>
        @elseif ($href)
            <flux:icon name="chevron-right" variant="mini" class="ms-auto size-5 shrink-0 text-neutral-400" />
        @endisset
    </{{ $tag }}>
</li>
