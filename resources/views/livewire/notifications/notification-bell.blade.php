{{-- Topbar notifications bell: unread badge + compact dropdown. --}}
<div
    class="relative"
    x-data="{ open: false }"
    @keydown.escape.window="open = false"
    wire:poll.30s
>
    {{-- <flux:tooltip :content="__('Notifications')" position="bottom"> --}}
        <button
            type="button"
            @click="open = ! open"
            class="relative flex size-9 items-center justify-center rounded-lg text-zinc-500 hover:bg-zinc-100 hover:text-zinc-800 dark:text-zinc-400 dark:hover:bg-white/10 dark:hover:text-zinc-100 cursor-pointer"
            aria-label="{{ __('Notifications') }}"
        >
            <flux:icon name="bell" variant="outline" class="size-5" />

            @if ($this->unreadCount > 0)
                <span class="absolute -right-0.5 -top-0.5 flex min-w-4 items-center justify-center rounded-full bg-blue-600 px-1 text-[10px] font-semibold leading-4 text-white">
                    {{ $this->unreadCount > 99 ? '99+' : $this->unreadCount }}
                </span>
            @endif
        </button>
    {{-- </flux:tooltip> --}}

    {{-- Dropdown panel --}}
    <div
        x-show="open"
        x-cloak
        @click.outside="open = false"
        x-transition.origin.top.right
        class="absolute right-0 z-50 mt-2 flex max-h-[32rem] w-96 max-w-[calc(100vw-1.5rem)] flex-col overflow-hidden rounded-xl bg-white shadow-lg ring-1 ring-black/5 dark:bg-navy-800 dark:ring-navy-700"
    >
        {{-- Header --}}
        <div class="flex items-center gap-2 px-4 pb-3 pt-4">
            <flux:heading size="lg">{{ __('Notifications') }}</flux:heading>
            @if ($this->unreadCount > 0)
                <span class="rounded-full bg-zinc-100 px-2 py-0.5 text-xs font-medium text-zinc-600 dark:bg-white/10 dark:text-zinc-300">
                    {{ $this->unreadCount }}
                </span>
            @endif
        </div>

        {{-- Tabs --}}
        <div class="flex gap-4 border-b border-zinc-200 px-4 dark:border-navy-700">
            @foreach (['all' => __('All'), 'organisation' => __('Organisation'), 'personal' => __('Personal')] as $key => $label)
                <button
                    type="button"
                    wire:click="setTab('{{ $key }}')"
                    @class([
                        '-mb-px flex items-center gap-1.5 border-b-2 pb-2.5 text-sm transition-colors',
                        'border-zinc-900 font-semibold text-zinc-900 dark:border-white dark:text-white' => $tab === $key,
                        'border-transparent text-zinc-500 hover:text-zinc-800 dark:text-zinc-400 dark:hover:text-zinc-200' => $tab !== $key,
                    ])
                >
                    {{ $label }}
                    @if ($this->tabCounts[$key] > 0)
                        <span @class([
                            'rounded-full px-1.5 text-[10px] font-semibold leading-4',
                            'bg-zinc-900 text-white dark:bg-white dark:text-zinc-900' => $tab === $key,
                            'bg-zinc-100 text-zinc-600 dark:bg-white/10 dark:text-zinc-300' => $tab !== $key,
                        ])>
                            {{ $this->tabCounts[$key] > 99 ? '99+' : $this->tabCounts[$key] }}
                        </span>
                    @endif
                </button>
            @endforeach
        </div>

        {{-- List --}}
        <div class="flex-1 divide-y divide-zinc-100 overflow-y-auto dark:divide-navy-700/60">
            @forelse ($this->notifications as $notification)
                <x-notifications.row :notification="$notification" />
            @empty
                <div class="flex flex-col items-center justify-center gap-2 px-4 py-12 text-center">
                    <flux:icon name="bell-slash" variant="outline" class="size-8 text-zinc-300 dark:text-zinc-600" />
                    <flux:text class="text-sm">{{ __('You\'re all caught up.') }}</flux:text>
                </div>
            @endforelse
        </div>

        {{-- Footer --}}
        <div class="flex items-center justify-between border-t border-zinc-200 px-4 py-3 dark:border-navy-700">
            <button
                type="button"
                wire:click="clearAll"
                class="text-sm text-zinc-500 hover:text-zinc-800 disabled:opacity-50 dark:text-zinc-400 dark:hover:text-zinc-200"
                @disabled($this->unreadCount === 0)
            >
                {{ __('Clear all') }}
            </button>

            <button
                type="button"
                wire:click="viewAll"
                @click="open = false"
                class="rounded-lg border border-zinc-200 px-3 py-1.5 text-sm font-medium text-zinc-700 hover:bg-zinc-50 dark:border-white/10 dark:text-zinc-200 dark:hover:bg-white/5"
            >
                {{ __('View all') }}
            </button>
        </div>
    </div>
</div>
