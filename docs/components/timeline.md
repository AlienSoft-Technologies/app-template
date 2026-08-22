# `<x-timeline>` / `<x-timeline.item>`

A vertical activity feed for logs, audit trails, status history and similar
chronological data. A `flow-root` list of entries, each with a leading icon (or
avatar) dot joined by a running vertical line, a bold title, a content slot, and
a right-aligned timestamp shown as a human diff (exact date/time on hover).

Files:
- [`resources/views/components/timeline.blade.php`](../../resources/views/components/timeline.blade.php)
- [`resources/views/components/timeline/item.blade.php`](../../resources/views/components/timeline/item.blade.php)

## `<x-timeline>` props

No props. The default slot holds the `<x-timeline.item>` rows. Extra attributes
merge onto the root `flow-root` container.

## `<x-timeline.item>` props

| Prop | Type | Default | Description |
|---|---|---|---|
| `icon` | string\|null | `null` | Heroicon name for the dot's icon tile. Ignored when `avatar` is set. |
| `avatar` | string\|null | `null` | Avatar image URL — renders in place of the icon tile. |
| `color` | string | `secondary` | Dot color variant (see below). |
| `title` | string\|null | `null` | Bold heading line for the entry. |
| `timestamp` | Carbon\|string\|null | `null` | Carbon instance, model timestamp, or parseable date string. |

The entry body is the default slot (custom markup allowed).

### Color variants

Mapped onto the app's theme tokens:

| Variant | Token |
|---|---|
| `primary` | Gold (`primary-500`) |
| `secondary` / `gray` | Neutral gray (default) |
| `success` / `positive` | Green (`positive-500`) |
| `danger` / `negative` | Red (`negative-500`) |
| `warning` | Amber (`warning-500`) |
| `info` | Blue (`info-500`) |

## Behavior

- The connector line is drawn on every item and hidden on the last one
  automatically (`[&>li:last-child_.timeline-line]:hidden` on the list) — callers
  never manage it.
- `timestamp` is normalized to Carbon; a raw string is parsed via
  `Carbon::parse()`. The `<time>` shows `diffForHumans()` and a `flux:tooltip`
  reveals the exact `d M Y, h:i A` on hover.
- Set `avatar` to swap the icon dot for a round avatar image; `color` is ignored
  in that case.
- Add `wire:key` on looped items.

## Example

```blade
<x-timeline>
    <x-timeline.item icon="user" :title="__('Applied')" :timestamp="$log->created_at">
        Applied to <a href="#" class="font-medium text-neutral-900 dark:text-white">Front End Developer</a>
    </x-timeline.item>

    <x-timeline.item icon="hand-thumb-up" color="info" :title="__('Advanced to phone screening')" :timestamp="$log->created_at">
        by <a href="#" class="font-medium text-neutral-900 dark:text-white">Bethany Blake</a>
    </x-timeline.item>

    <x-timeline.item icon="check" color="success" :title="__('Completed interview')" :timestamp="$log->created_at">
        with <a href="#" class="font-medium text-neutral-900 dark:text-white">Katherine Snyder</a>
    </x-timeline.item>

    <x-timeline.item :avatar="$user->avatar_url" :title="__('Note added')" :timestamp="$log->created_at" />
</x-timeline>
```
