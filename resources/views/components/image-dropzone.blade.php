@props([
    'label' => null,
    // Livewire property the chosen file uploads to.
    'wireModel',
    // Current/initial image URL (null shows the empty dropzone).
    'previewUrl' => null,
    // Whether an image currently exists (controls the Remove button).
    'hasImage' => false,
    // Livewire action to call to remove the current image.
    'removeAction' => null,
    'accept' => 'image/png,image/jpeg,image/svg+xml,image/bmp,image/webp',
    // Short hint shown inside the dropzone, e.g. "(PNG/SVG)".
    'formats' => null,
    // Helper lines shown under the dropzone.
    'usageHint' => null,
    'recommendedHint' => null,
    // Width ÷ height the image must fit. When set, picking a file opens a
    // crop overlay locked to this ratio before the upload happens.
    'ratio' => null,
    // Pixel width of the cropped image that gets uploaded.
    'outputWidth' => 2000,
])

@php($formats ??= __('PNG, JPG, SVG or BMP'))

<div
    {{ $attributes->only('class') }}
    x-data="imageDropzone({
        property: @js($wireModel),
        previewUrl: @js($previewUrl),
        hasImage: @js((bool) $hasImage),
        ratio: @js($ratio),
        outputWidth: @js($outputWidth),
    })"
>
    @if ($label)
        <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-400">{{ $label }}</label>
    @endif

    <label
        class="relative flex min-h-40 w-full cursor-pointer flex-col items-center justify-center gap-2 rounded-xl border-2 border-dashed p-6 text-center transition"
        :class="dragging
            ? 'border-blue-500 bg-blue-50 dark:border-blue-400 dark:bg-blue-950/30'
            : 'border-neutral-300 hover:border-neutral-400 dark:border-neutral-600 dark:hover:border-neutral-500'"
        x-on:dragover.prevent="dragging = true"
        x-on:dragleave.prevent="dragging = false"
        x-on:drop.prevent="dragging = false; handleFiles($event.dataTransfer.files)"
    >
        <input
            type="file"
            class="sr-only"
            x-ref="input"
            accept="{{ $accept }}"
            x-on:change="handleFiles($event.target.files)"
        />

        <img x-show="preview" x-cloak :src="preview" alt="{{ $label }}" class="max-h-28 max-w-full object-contain" />

        <div x-show="! preview" class="flex flex-col items-center gap-2">
            <flux:icon name="cloud-arrow-up" class="size-9 text-blue-900 dark:text-blue-300" />
            <span class="text-sm font-semibold text-blue-950 dark:text-blue-100">
                {{ $slot->isEmpty() ? __('Drag and drop your image or click to browse') : $slot }}
            </span>
            <span class="text-xs text-neutral-400">{{ $formats }}</span>
        </div>

        <div
            x-show="uploading"
            x-cloak
            class="absolute inset-0 flex items-center justify-center rounded-xl bg-white/70 dark:bg-neutral-900/70"
        >
            <flux:icon name="arrow-path" class="size-6 animate-spin text-neutral-500" />
        </div>
    </label>

    <div class="mt-2 space-y-0.5">
        @if ($usageHint)
            <flux:text class="text-xs text-neutral-500 dark:text-neutral-400">{{ $usageHint }}</flux:text>
        @endif

        @if ($recommendedHint)
            <flux:text class="text-xs text-neutral-500 dark:text-neutral-400">{{ $recommendedHint }}</flux:text>
        @endif

        @error($wireModel)
            <flux:text class="text-xs text-red-600 dark:text-red-500">{{ $message }}</flux:text>
        @enderror

        @if ($removeAction)
            <div x-show="hasImage" x-cloak>
                <flux:button
                    type="button"
                    variant="subtle"
                    size="sm"
                    wire:click="{{ $removeAction }}"
                    x-on:click="preview = null; hasImage = false; $refs.input.value = '';"
                >
                    {{ __('Remove') }}
                </flux:button>
            </div>
        @endif
    </div>

    @if ($ratio)
        <x-image-crop-overlay :hint="__('Drag to reposition and scroll to zoom. The frame matches how the image will appear on documents.')" />
    @endif
</div>
