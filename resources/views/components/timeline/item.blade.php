{{--
    A single entry inside <x-timeline>. Shows a leading dot — an icon tile tinted
    by :color, or an avatar image when :avatar is set — connected to the next item
    by a running line, a bold :title, a content slot, and a right-aligned
    timestamp rendered as a human diff with the exact date/time on hover.

    :timestamp accepts a Carbon instance, a model timestamp, or a parseable date
    string. The tooltip shows it formatted 'd M Y, h:i A'.

    Add wire:key on looped items.

    Usage:
        <x-timeline.item icon="check" color="success" :title="__('Payment settled')" :timestamp="$log->created_at">
            Settled to <a href="#" class="font-medium text-neutral-900 dark:text-white">Acme Ltd</a>.
        </x-timeline.item>
        <x-timeline.item :avatar="$user->avatar_url" :title="__('Advanced to review')" :timestamp="$log->created_at" />
--}}
@props([
    // Heroicon name for the dot's icon tile (ignored when :avatar is set).
    'icon' => null,
    // Avatar image URL — renders in place of the icon tile.
    'avatar' => null,
    // Dot color variant: primary | secondary | success | danger | warning | info
    // (plus aliases positive/negative/gray). Defaults to a neutral gray.
    'color' => 'secondary',
    // Bold heading line for the entry.
    'title' => null,
    // Carbon instance, model timestamp, or parseable date string.
    'timestamp' => null,
])

@php
    // Map the requested variant onto the app's theme tokens.
    $variants = [
        'primary'   => 'bg-primary-500',
        'secondary' => 'bg-neutral-400 dark:bg-neutral-600',
        'gray'      => 'bg-neutral-400 dark:bg-neutral-600',
        'success'   => 'bg-positive-500',
        'positive'  => 'bg-positive-500',
        'danger'    => 'bg-negative-500',
        'negative'  => 'bg-negative-500',
        'warning'   => 'bg-warning-500',
        'info'      => 'bg-info-500',
    ];
    $dotBg = $variants[$color] ?? $variants['secondary'];

    $ts = $timestamp
        ? ($timestamp instanceof \Carbon\CarbonInterface ? $timestamp : \Illuminate\Support\Carbon::parse($timestamp))
        : null;
@endphp

<li {{ $attributes }}>
    <div class="relative pb-8">
        <span aria-hidden="true" class="timeline-line absolute top-4 left-4 -ml-px h-full w-0.5 bg-neutral-200 dark:bg-navy-700"></span>

        <div class="relative flex space-x-3">
            <div>
                @if ($avatar)
                    <img
                        src="{{ $avatar }}"
                        alt="{{ $title }}"
                        class="size-8 rounded-full object-cover ring-8 ring-white dark:ring-navy-900"
                    />
                @else
                    <span class="flex size-8 items-center justify-center rounded-full ring-8 ring-white dark:ring-navy-900 {{ $dotBg }}">
                        @if ($icon)
                            <flux:icon :name="$icon" variant="mini" class="size-5 text-white" />
                        @endif
                    </span>
                @endif
            </div>

            <div class="flex min-w-0 flex-1 justify-between space-x-4 pt-1.5">
                <div class="min-w-0">
                    @if ($title)
                        <p class="text-sm font-medium text-neutral-900 dark:text-white">{{ $title }}</p>
                    @endif
                    @if (trim($slot) !== '')
                        <div class="text-sm text-neutral-500 dark:text-neutral-400">{{ $slot }}</div>
                    @endif
                </div>

                @if ($ts)
                    <div class="text-right text-sm whitespace-nowrap text-neutral-500 dark:text-neutral-400">
                        <flux:tooltip :content="$ts->format('d M Y, h:i A')">
                            <time datetime="{{ $ts->toIso8601String() }}">{{ $ts->diffForHumans() }}</time>
                        </flux:tooltip>
                    </div>
                @endif
            </div>
        </div>
    </div>
</li>
