{{-- Internal: leading/trailing avatar or icon tile for <x-list-container.item>. --}}
@props([
    'icon' => null,
    'image' => null,
    'title' => null,
])

@if ($image)
    <img src="{{ $image }}" alt="{{ $title }}" class="size-10 shrink-0 rounded-full object-cover" />
@elseif ($icon)
    <span class="grid size-10 shrink-0 place-items-center rounded-full bg-neutral-100 dark:bg-navy-800">
        <flux:icon :name="$icon" variant="mini" class="size-5 text-neutral-500 dark:text-neutral-400" />
    </span>
@endif
