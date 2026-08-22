@props([
    'notification',
])

@php
    use App\Enums\NotificationCategory;

    $data = $notification->data;
    $title = $data['title'] ?? '';
    $message = $data['message'] ?? '';
    $url = $data['url'] ?? null;
    $url = is_string($url) && $url !== '' ? $url : null;
    $category = isset($data['category'])
        ? NotificationCategory::tryFrom($data['category'])
        : NotificationCategory::General;
    $category ??= NotificationCategory::General;

    $id = $notification->id;
    $isUnread = $notification->read_at === null;
    $isPersonal = $notification->organisation_id === null;

    // Rows with a resource url render as a real anchor (native navigation, opens
    // in a new tab on middle-click) and mark themselves read on the way out.
    // Rows without a url just mark read when clicked.
    $tag = $url !== null ? 'a' : 'div';
@endphp

<{{ $tag }}
    wire:key="notification-{{ $id }}"
    @if ($url !== null)
        href="{{ url($url) }}"
        wire:navigate
        x-on:click="$wire.markRead('{{ $id }}')"
    @else
        role="button"
        wire:click="markRead('{{ $id }}')"
    @endif
    @class([
        'group relative flex cursor-pointer gap-3 px-4 py-3 text-inherit no-underline transition-colors hover:bg-zinc-50 dark:hover:bg-white/5',
        'bg-blue-50/60 dark:bg-blue-500/5' => $isUnread,
    ])
>
    {{-- Category icon square --}}
    <div class="flex size-9 shrink-0 items-center justify-center rounded-lg {{ $category->avatarClasses() }}">
        <flux:icon :name="$category->icon()" variant="mini" />
    </div>

    <div class="min-w-0 flex-1">
        <p class="pr-6 text-sm text-zinc-900 dark:text-zinc-100">{{ $title }}</p>

        @if ($message)
            <p class="mt-0.5 line-clamp-2 text-xs text-zinc-500 dark:text-zinc-400">{{ $message }}</p>
        @endif

        <div class="mt-1 flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-zinc-400 dark:text-zinc-500">
            <span>{{ $notification->created_at?->diffForHumans(short: true) }}</span>

            <span class="text-zinc-500 dark:text-zinc-400">
                {{ $isPersonal ? __('Personal') : __('Organisation') }}
            </span>

            <span>&middot;</span>
            <span class="rounded-full bg-zinc-100 px-2 py-0.5 dark:bg-white/5">
                # {{ $category->label() }}
            </span>
        </div>
    </div>

    {{-- Unread dot --}}
    @if ($isUnread)
        <span class="absolute right-9 top-4 size-2 rounded-full bg-blue-500"></span>
    @endif

    {{-- Mark-as-read (x). Stops the row click so it neither navigates nor bubbles. --}}
    <button
        type="button"
        wire:click.stop.prevent="markRead('{{ $id }}')"
        aria-label="{{ __('Mark as read') }}"
        @class([
            'absolute right-3 top-3 flex size-5 items-center justify-center rounded text-zinc-400 hover:bg-zinc-200/70 hover:text-zinc-700 dark:hover:bg-white/10 dark:hover:text-zinc-200',
            'opacity-0 group-hover:opacity-100' => ! $isUnread,
        ])
    >
        <flux:icon name="x-mark" variant="micro" />
    </button>
</{{ $tag }}>
