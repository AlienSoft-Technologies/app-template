{{--
    Tabs — URL/link-based navigation, typically on a resource view page to switch
    between sections (e.g. after a description list, tabs for related roles /
    attachments). Renders a native <select> on mobile and a horizontal nav on
    desktop from a single data source. Each tab may carry an icon and a rounded
    count badge. The tab body itself is NOT rendered here — drop it below the
    component on the routed page (tabs are navigation, not panels).

    Usage:
        <x-tabs :tabs="[
            ['label' => __('My Account'), 'icon' => 'user',  'href' => route('...'), 'current' => request()->routeIs('...')],
            ['label' => __('Team'),       'icon' => 'users', 'href' => route('...'), 'badge' => $team->count()],
            ['label' => __('Billing'),    'href' => route('...')],
        ]" />
--}}
@props([
    // Array of tabs. Each: ['label', 'icon' => null, 'badge' => null, 'href' => '#', 'current' => false]
    'tabs' => [],
])

<div {{ $attributes }}>
    {{-- Mobile: collapse tabs into a select that navigates on change. --}}
    <div class="sm:hidden">
        <label for="tabs-select" class="sr-only">{{ __('Select a tab') }}</label>
        <select
            id="tabs-select"
            x-data
            x-on:change="if ($event.target.value) window.location.assign($event.target.value)"
            class="block w-full appearance-none rounded-md border-neutral-300 bg-white py-2 pe-8 ps-3 text-base text-neutral-900 focus:border-primary-500 focus:ring-primary-500 dark:border-navy-700 dark:bg-navy-900 dark:text-neutral-100"
        >
            @foreach ($tabs as $tab)
                <option value="{{ $tab['href'] ?? '#' }}" @selected($tab['current'] ?? false)>{{ $tab['label'] }}</option>
            @endforeach
        </select>
    </div>

    {{-- Desktop: horizontal nav; scrolls horizontally rather than wrapping. --}}
    <div class="hidden sm:block">
        <div class="border-b border-neutral-200 dark:border-navy-700">
            <nav aria-label="{{ __('Tabs') }}" class="-mb-px flex space-x-8 overflow-x-auto">
                @foreach ($tabs as $tab)
                    @php($current = $tab['current'] ?? false)
                    <a
                        href="{{ $tab['href'] ?? '#' }}"
                        wire:navigate
                        @if ($current) aria-current="page" @endif
                        @class([
                            'group inline-flex shrink-0 items-center whitespace-nowrap border-b-2 px-1 py-4 text-sm font-medium',
                            'border-primary-500 text-primary-600 dark:border-primary-400 dark:text-primary-400' => $current,
                            'border-transparent text-neutral-500 hover:border-neutral-300 hover:text-neutral-700 dark:text-neutral-400 dark:hover:border-navy-500 dark:hover:text-neutral-300' => ! $current,
                        ])
                    >
                        @if (! empty($tab['icon']))
                            <flux:icon
                                :name="$tab['icon']"
                                variant="mini"
                                @class([
                                    '-ms-0.5 me-2 size-5',
                                    'text-primary-500 dark:text-primary-400' => $current,
                                    'text-neutral-400 group-hover:text-neutral-500 dark:text-neutral-500 dark:group-hover:text-neutral-400' => ! $current,
                                ])
                            />
                        @endif

                        <span>{{ $tab['label'] }}</span>

                        @if (isset($tab['badge']) && $tab['badge'] !== null && $tab['badge'] !== '')
                            <span @class([
                                'ms-2 hidden rounded-full px-2.5 py-0.5 text-xs font-medium sm:inline-block',
                                'bg-primary-100 text-primary-700 dark:bg-primary-400/10 dark:text-primary-400' => $current,
                                'bg-neutral-100 text-neutral-600 dark:bg-navy-800 dark:text-neutral-300' => ! $current,
                            ])>{{ $tab['badge'] }}</span>
                        @endif
                    </a>
                @endforeach
            </nav>
        </div>
    </div>
</div>
