{{--
    Fixed-ratio crop overlay, shown between choosing a file and uploading.
    Must be rendered inside an element using the `imageDropzone` Alpine
    component — it drives `cropping`, `round`, `cancelCrop()`, `applyCrop()`,
    `zoom()` and the `cropperImage` ref.
--}}
@props([
    'hint' => null,
])

@php($hint ??= __('Drag to reposition and scroll to zoom.'))

<div
    x-show="cropping"
    x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4"
    x-on:keydown.escape.window="cropping && cancelCrop()"
>
    <div class="w-full max-w-3xl rounded-2xl bg-white p-6 shadow-xl dark:bg-neutral-900" x-on:click.stop>
        <flux:heading size="lg">{{ __('Adjust image') }}</flux:heading>
        <flux:subheading>{{ $hint }}</flux:subheading>

        <div
            class="mt-4 h-[50vh] w-full overflow-hidden rounded-lg bg-neutral-100 dark:bg-neutral-800"
            :class="round && 'cropper-round'"
        >
            <img x-ref="cropperImage" class="block max-h-full max-w-full" alt="" />
        </div>

        <div class="mt-4 flex items-center justify-between gap-2">
            <div class="flex gap-2">
                <x-button secondary type="button" icon="magnifying-glass-minus" x-on:click="zoom(-0.1)" :title="__('Zoom out')" />
                <x-button secondary type="button" icon="magnifying-glass-plus" x-on:click="zoom(0.1)" :title="__('Zoom in')" />
            </div>

            <div class="flex gap-2">
                <x-button secondary type="button" x-on:click="cancelCrop()">{{ __('Cancel') }}</x-button>
                <x-button primary type="button" x-on:click="applyCrop()">{{ __('Apply crop') }}</x-button>
            </div>
        </div>
    </div>
</div>
