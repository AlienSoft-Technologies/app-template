<section class="w-full">
    <x-settings.layout
        :heading="__('Integrations')"
        :subheading="__('Connect :name to the tools that power communication, payments and more.', ['name' => $organisation->name])"
    >
        {{-- Search + status filter, mirroring the "Search Integrations…" / "Filter by" controls. --}}
        <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-end">
            <div class="sm:w-72">
                <x-input
                    wire:model.live.debounce.300ms="search"
                    type="search"
                    icon="magnifying-glass"
                    :placeholder="__('Search integrations…')"
                />
            </div>

            <div class="sm:w-56">
                <flux:select wire:model.live="statusFilter" :placeholder="__('Filter by: All')">
                    <flux:select.option value="">{{ __('All') }}</flux:select.option>
                    <flux:select.option value="connected">{{ __('Connected') }}</flux:select.option>
                    <flux:select.option value="not-connected">{{ __('Not Connected') }}</flux:select.option>
                    <flux:select.option value="paused">{{ __('Paused') }}</flux:select.option>
                </flux:select>
            </div>
        </div>

        @forelse ($this->grouped as $category => $integrations)
            <div class="mb-8">
                <flux:heading size="sm" class="mb-3 uppercase tracking-wide text-neutral-500 dark:text-neutral-400">
                    {{ $category }}
                </flux:heading>

                <div class="grid gap-4 md:grid-cols-3 xl:grid-cols-3">
                    @foreach ($integrations as $integration)
                        <div class="flex flex-col rounded-xl border border-neutral-200 bg-white p-6 shadow-sm dark:border-neutral-700 dark:bg-neutral-900">
                            <div class="flex items-start justify-between">
                                <span class="flex size-11 items-center justify-center rounded-lg border border-neutral-200 bg-neutral-50 dark:border-neutral-700 dark:bg-neutral-800">
                                    <img src="{{ $integration->icon_url }}" alt="" class="size-6 object-contain" />
                                </span>

                                <flux:badge size="sm" :color="$integration->status->color()">
                                    {{ $integration->status->label() }}
                                </flux:badge>
                            </div>

                            <flux:heading size="lg" class="mt-4">{{ $integration->name }}</flux:heading>
                            <flux:subheading class="mt-1">{{ $integration->description }}</flux:subheading>

                            <div class="mt-6">
                                @if ($integration->status->isConfigurable())
                                    <flux:button
                                        variant="ghost"
                                        size="sm"
                                        icon-trailing="arrow-right"
                                        class=" text-amber-600 hover:text-amber-700 dark:text-amber-500 cursor-pointer"
                                        wire:click="configure({{ $integration->getKey() }})"
                                        wire:key="configure-{{ $integration->getKey() }}"
                                    >
                                        {{ __('Configure') }}
                                    </flux:button>
                                @else
                                    <x-button
                                        primary
                                        wire:click="connect({{ $integration->getKey() }})"
                                        spinner="connect({{ $integration->getKey() }})"
                                        wire:key="connect-{{ $integration->getKey() }}"
                                    >
                                        {{ __('Connect') }}
                                    </x-button>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @empty
            <flux:text class="py-12 text-center text-neutral-500">
                {{ __('No integrations match your search.') }}
            </flux:text>
        @endforelse
    </x-settings.layout>

    {{-- Configure modal: a generated form driven by the integration's stored config. --}}
    <flux:modal name="configure-integration" :show="$errors->isNotEmpty()" focusable class="max-w-lg">
        @if ($this->configuring)
            <form wire:submit="saveConfig" class="space-y-6">
                <div>
                    <flux:heading size="lg">{{ __('Configure :name', ['name' => $this->configuring->name]) }}</flux:heading>

                    @if ($this->configuring->support_meta)
                        <div class="prose prose-sm mt-2 max-w-none text-neutral-500 dark:prose-invert dark:text-neutral-400 [&_a]:font-medium [&_a]:text-amber-600 [&_a]:underline [&_a]:underline-offset-2 hover:[&_a]:text-amber-700 dark:[&_a]:text-amber-500">
                            {!! $this->configuring->support_meta !!}
                        </div>
                    @endif
                </div>

                <div class="space-y-4">
                    @forelse ($this->configFields as $field)
                        @switch ($field->type)
                            @case('boolean')
                                <x-toggle wire:model="form.{{ $field->key }}" :label="$field->label" />
                                @break

                            @case('number')
                                <x-input
                                    type="number"
                                    step="any"
                                    wire:model="form.{{ $field->key }}"
                                    :label="$field->label"
                                />
                                @break

                            @default
                                <x-input
                                    type="text"
                                    wire:model="form.{{ $field->key }}"
                                    :label="$field->label"
                                />
                        @endswitch
                    @empty
                        <flux:text class="text-neutral-500">
                            {{ __('This integration has no configurable options.') }}
                        </flux:text>
                    @endforelse
                </div>

                <div class="flex items-center justify-between gap-2">
                    <div class="flex gap-2">
                        @if ($this->configuring->status === \App\Enums\IntegrationStatus::Connected)
                            <x-button
                                secondary
                                icon="pause"
                                wire:click="pause({{ $this->configuring->getKey() }})"
                                spinner="pause({{ $this->configuring->getKey() }})"
                            >
                                {{ __('Pause') }}
                            </x-button>
                        @endif

                        <x-button
                            negative
                            icon="x-mark"
                            wire:click="disconnect({{ $this->configuring->getKey() }})"
                            spinner="disconnect({{ $this->configuring->getKey() }})"
                        >
                            {{ __('Disconnect') }}
                        </x-button>
                    </div>

                    <div class="flex gap-2">
                        <flux:modal.close>
                            <x-button secondary>{{ __('Cancel') }}</x-button>
                        </flux:modal.close>

                        <x-button primary type="submit" icon="check" spinner="saveConfig">
                            {{ __('Save') }}
                        </x-button>
                    </div>
                </div>
            </form>
        @endif
    </flux:modal>
</section>
