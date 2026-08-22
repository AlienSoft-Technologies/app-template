{{-- Full "View all" notifications flyout: search, filter, group by day. --}}
<div>
    <flux:modal name="notifications-panel" variant="flyout" position="right" class="w-full max-w-md p-0!">
        <div class="flex h-full flex-col">
            {{-- Header --}}
            <div class="space-y-4 px-5 pb-4 pt-6">
                <div class="flex items-center gap-2">
                    <flux:heading size="xl">{{ __('All notifications') }}</flux:heading>
                    <span class="rounded-full bg-zinc-100 px-2 py-0.5 text-xs font-medium text-zinc-600 dark:bg-white/10 dark:text-zinc-300">
                        {{ $this->notifications->count() }}
                    </span>
                </div>

                <flux:input
                    wire:model.live.debounce.300ms="search"
                    icon="magnifying-glass"
                    :placeholder="__('Search notifications')"
                    clearable
                />

                {{-- Filter chips --}}
                <div class="flex flex-wrap gap-2">
                    @foreach ($this->filters as $key => $label)
                        <button
                            type="button"
                            wire:click="$set('filter', '{{ $key }}')"
                            @class([
                                'rounded-full px-3 py-1 text-sm transition-colors',
                                'bg-zinc-900 text-white dark:bg-white dark:text-zinc-900' => $filter === $key,
                                'bg-zinc-100 text-zinc-600 hover:bg-zinc-200 dark:bg-navy-700 dark:text-zinc-300 dark:hover:bg-navy-600' => $filter !== $key,
                            ])
                        >
                            {{ $label }}
                        </button>
                    @endforeach
                </div>

                {{-- Secondary filters --}}
                <div class="flex items-center justify-between">
                    <button
                        type="button"
                        wire:click="$toggle('lastSevenDays')"
                        @class([
                            'rounded-lg border px-3 py-1.5 text-sm transition-colors',
                            'border-zinc-900 bg-zinc-900 text-white dark:border-white dark:bg-white dark:text-zinc-900' => $lastSevenDays,
                            'border-zinc-200 text-zinc-600 hover:bg-zinc-50 dark:border-navy-700 dark:text-zinc-300 dark:hover:bg-navy-700' => ! $lastSevenDays,
                        ])
                    >
                        {{ __('Last 7 days') }}
                    </button>

                    <flux:switch wire:model.live="unreadOnly" :label="__('Unread only')" align="right" />
                </div>
            </div>

            {{-- Grouped list --}}
            <div class="flex-1 overflow-y-auto border-t border-zinc-200 dark:border-navy-700">
                @forelse ($this->grouped as $label => $items)
                    <div class="px-5 pb-1 pt-4 text-xs font-semibold uppercase tracking-wide text-zinc-400 dark:text-zinc-500">
                        {{ $label }}
                    </div>
                    <div class="divide-y divide-zinc-100 dark:divide-navy-700/60">
                        @foreach ($items as $notification)
                            <x-notifications.row :notification="$notification" />
                        @endforeach
                    </div>
                @empty
                    <div class="flex flex-col items-center justify-center gap-2 px-5 py-16 text-center">
                        <flux:icon name="bell-slash" variant="outline" class="size-8 text-zinc-300 dark:text-zinc-600" />
                        <flux:text class="text-sm">{{ __('No notifications match your filters.') }}</flux:text>
                    </div>
                @endforelse
            </div>

            {{-- Footer --}}
            <div class="flex items-center justify-between border-t border-zinc-200 px-5 py-3 dark:border-navy-700">
                <button
                    type="button"
                    wire:click="clearAll"
                    class="text-sm text-zinc-500 hover:text-zinc-800 dark:text-zinc-400 dark:hover:text-zinc-200"
                >
                    {{ __('Clear all') }}
                </button>

                <flux:text class="text-sm text-zinc-400">
                    {{ __('Showing :count', ['count' => $this->notifications->count()]) }}
                </flux:text>
            </div>
        </div>
    </flux:modal>
</div>
