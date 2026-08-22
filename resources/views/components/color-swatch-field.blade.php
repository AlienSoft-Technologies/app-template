@props([
    'label',
    // Livewire property holding the hex color code.
    'wireModel',
])

<div {{ $attributes->only('class') }} x-data>
    <label class="flex cursor-pointer items-center gap-3">
        <span class="relative inline-flex">
            <input
                type="color"
                class="absolute inset-0 size-full cursor-pointer opacity-0"
                wire:model.live="{{ $wireModel }}"
            />
            <span
                class="pointer-events-none block size-9 rounded-full ring-1 ring-black/10 dark:ring-white/20"
                :style="{ backgroundColor: $wire.{{ $wireModel }} }"
            ></span>
        </span>

        <span class="flex flex-col">
            <span class="text-sm font-semibold text-gray-800 dark:text-gray-200">{{ $label }}</span>
            <span class="text-xs uppercase text-neutral-500 dark:text-neutral-400" x-text="$wire.{{ $wireModel }}"></span>
        </span>
    </label>

    @error($wireModel)
        <flux:text class="mt-1 text-xs text-red-600 dark:text-red-500">{{ $message }}</flux:text>
    @enderror
</div>
