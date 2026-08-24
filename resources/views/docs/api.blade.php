<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @php($title = __('API docs'))
        @include('partials.head')
    </head>
    <body class="min-h-svh bg-white text-[#0B1430] antialiased dark:bg-linear-to-b dark:from-neutral-950 dark:to-neutral-900 dark:text-white">
        <header class="border-b border-zinc-200 dark:border-white/10">
            <div class="mx-auto flex h-16 w-full max-w-6xl items-center justify-between gap-4 px-6">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <x-app-logo-wordmark class="h-7 w-auto" />
                    <span class="rounded-full bg-[#E0B53D]/20 px-2.5 py-1 text-xs font-semibold text-[#0B1430] dark:text-[#E0B53D]">{{ __('API docs') }}</span>
                </a>

                <div class="flex items-center gap-2">
                    <a href="{{ route('docs.postman') }}" class="hidden text-sm font-medium text-zinc-600 transition hover:text-[#E0B53D] md:inline-flex dark:text-zinc-300 dark:hover:text-[#E0B53D]">
                        {{ __('Download Postman collection') }}
                    </a>
                    <x-theme-switcher />
                    @auth
                        <flux:button href="{{ route('dashboard') }}" size="sm" variant="primary">{{ __('Dashboard') }}</flux:button>
                    @else
                        <flux:button href="{{ route('login') }}" size="sm" variant="ghost" class="hidden sm:inline-flex">{{ __('Log in') }}</flux:button>
                    @endauth
                </div>
            </div>
        </header>

        <div class="mx-auto flex w-full max-w-[100rem] flex-col gap-10 px-6 py-10 xl:flex-row">
            <nav class="hidden w-56 shrink-0 xl:block" aria-label="{{ __('API documentation') }}">
                <div class="sticky top-24 max-h-[calc(100svh-8rem)] space-y-7 overflow-y-auto pb-10">
                    @foreach ($groups as $group)
                        <div>
                            <h2 class="px-3 text-xs font-bold uppercase tracking-wide text-zinc-500 dark:text-zinc-400">{{ __($group['title']) }}</h2>
                            <ul role="list" class="mt-2 space-y-1">
                                @foreach ($group['pages'] as $item)
                                    @php($isCurrent = $item['slug'] === $page['slug'])
                                    <li>
                                        <a
                                            href="{{ $item['slug'] === '' ? route('docs.index') : route('docs.show', $item['slug']) }}"
                                            @class([
                                                'block rounded-lg px-3 py-2 text-sm transition',
                                                'bg-primary-100 font-semibold text-[#0B1430] dark:bg-primary-400/15 dark:text-primary-300' => $isCurrent,
                                                'text-zinc-600 hover:bg-zinc-100 hover:text-[#0B1430] dark:text-zinc-400 dark:hover:bg-white/10 dark:hover:text-white' => ! $isCurrent,
                                            ])
                                            @if ($isCurrent) aria-current="page" @endif
                                        >
                                            {{ __($item['title']) }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                </div>
            </nav>

            <details class="w-full rounded-xl border border-zinc-200 bg-white xl:hidden dark:border-white/10 dark:bg-zinc-900">
                <summary class="cursor-pointer list-none px-4 py-3 text-sm font-semibold">
                    {{ __('API documentation') }} <span class="font-normal text-zinc-500 dark:text-zinc-400">— {{ __($page['title']) }}</span>
                </summary>
                <div class="space-y-5 border-t border-zinc-200 px-4 py-4 dark:border-white/10">
                    @foreach ($groups as $group)
                        <div>
                            <h2 class="text-xs font-bold uppercase tracking-wide text-zinc-500 dark:text-zinc-400">{{ __($group['title']) }}</h2>
                            <ul role="list" class="mt-2 space-y-1">
                                @foreach ($group['pages'] as $item)
                                    <li><a href="{{ $item['slug'] === '' ? route('docs.index') : route('docs.show', $item['slug']) }}" class="block py-1 text-sm {{ $item['slug'] === $page['slug'] ? 'font-semibold text-primary-600 dark:text-primary-300' : 'text-zinc-600 dark:text-zinc-400' }}">{{ __($item['title']) }}</a></li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                </div>
            </details>

            <main class="min-w-0 flex-1">
                <article class="api-docs max-w-none dark:text-zinc-100">
                    {!! $html !!}
                </article>
            </main>

            @if (count($headings) > 1)
                <aside class="hidden w-52 shrink-0 xl:block" aria-label="{{ __('On this page') }}">
                    <div class="sticky top-24 max-h-[calc(100svh-8rem)] overflow-y-auto pb-10">
                        <h2 class="text-xs font-bold uppercase tracking-wide text-zinc-500 dark:text-zinc-400">{{ __('On this page') }}</h2>
                        <ul role="list" class="mt-3 space-y-2 border-l border-zinc-200 dark:border-white/10">
                            @foreach ($headings as $heading)
                                <li>
                                    <a href="#{{ $heading['id'] }}" @class([
                                        'block border-l border-transparent py-0.5 text-zinc-500 transition hover:border-primary hover:text-[#0B1430] dark:text-zinc-400 dark:hover:text-white',
                                        'pl-4 text-sm' => $heading['level'] === 2,
                                        'pl-7 text-xs' => $heading['level'] === 3,
                                    ])>{{ $heading['title'] }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </aside>
            @endif
        </div>

        @fluxScripts
    </body>
</html>
