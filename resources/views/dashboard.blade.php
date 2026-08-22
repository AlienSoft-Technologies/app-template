<x-layouts::app :title="__('Dashboard')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        {{-- <div>
            <flux:heading size="xl">{{ $organisation->name }}</flux:heading>
            <flux:subheading>{{ __('Organisation overview') }}</flux:subheading>
        </div> --}}

        {{-- Stat cards --}}
        <div class="grid auto-rows-min gap-4 md:grid-cols-3">
            @for ($i = 0; $i < 3; $i++)
                <div class="rounded-xl border border-neutral-200 p-6 dark:border-neutral-700">
                    <div class="skeleton h-3 w-24 rounded"></div>
                    <div class="skeleton mt-4 h-8 w-32 rounded"></div>
                </div>
            @endfor
        </div>

        {{-- Graphs --}}
        <div class="grid gap-4 md:grid-cols-2">
            @for ($i = 0; $i < 2; $i++)
                <div class="rounded-xl border border-neutral-200 p-6 dark:border-neutral-700">
                    <div class="skeleton h-3 w-32 rounded"></div>
                    <div class="skeleton mt-4 h-56 w-full rounded-lg"></div>
                </div>
            @endfor
        </div>

        {{-- Full-width table --}}
        <div class="relative h-full flex-1 rounded-xl border border-neutral-200 p-6 dark:border-neutral-700">
            <div class="skeleton h-3 w-40 rounded"></div>
            <div class="mt-6 space-y-3">
                @for ($i = 0; $i < 6; $i++)
                    <div class="skeleton h-10 w-full rounded-lg"></div>
                @endfor
            </div>
        </div>
    </div>
</x-layouts::app>
