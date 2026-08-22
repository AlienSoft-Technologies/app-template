# `<x-stats>` / `<x-stat>`

Metric "stat" cards in a responsive grid. `<x-stats>` is the grid wrapper;
`<x-stat>` is a single metric rendered as a WireUI card.

Files:
- [`resources/views/components/stats.blade.php`](../../resources/views/components/stats.blade.php)
- [`resources/views/components/stat.blade.php`](../../resources/views/components/stat.blade.php)

## `<x-stats>` props

| Prop | Type | Default | Description |
|---|---|---|---|
| `cols` | 2\|3\|4 | `3` | Columns at `lg`. Always 1 on mobile, 2 on `sm`. |

Default slot holds `<x-stat>` cards.

## `<x-stat>` props

| Prop | Type | Default | Description |
|---|---|---|---|
| `icon` | string\|null | `null` | Heroicon for the gold icon tile. |
| `title` | string\|null | `null` | Metric label. |
| `value` | string\|number\|null | `null` | Metric value. |
| `change` | string\|null | `null` | Change text, e.g. `"122"`, `"5.4%"`, `"-3.2%"`. Null hides the indicator. |
| `changeDirection` | `'up'`\|`'down'`\|null | `null` | Arrow direction. Auto-derived from a leading `-` on `change` when null. |
| `changeColor` | `'positive'`\|`'negative'`\|null | `null` | Change color. Auto-derived from direction when null. |
| `href` | string\|null | `null` | Renders a "View all" footer link. |

For a fully custom footer, pass a `footer` slot instead of `href`.

## Behavior

- Change indicator shows an up/down arrow + `positive`/`negative` color, with an `sr-only` "Increased/Decreased by" for screen readers.
- Direction/color auto-derivation: a leading `-` (or `change-direction="down"`) → down/negative; otherwise up/positive. Override explicitly with `change-direction` / `change-color`.
- Grid: `grid-cols-1` → `sm:grid-cols-2` → `lg:grid-cols-{cols}`.

## Example

```blade
<x-stats :cols="3">
    <x-stat icon="users"            :title="__('Total Subscribers')" value="71,897" change="122"   change-direction="up" :href="route('subscribers.index')" />
    <x-stat icon="envelope-open"    :title="__('Avg. Open Rate')"    value="58.16%" change="5.4%"  change-direction="up" />
    <x-stat icon="cursor-arrow-rays" :title="__('Avg. Click Rate')"  value="24.57%" change="-3.2%" />
</x-stats>
```

### Custom footer

```blade
<x-stat icon="banknotes" :title="__('Revenue')" value="$48,290">
    <x-slot name="footer">
        <flux:badge color="green">{{ __('On track') }}</flux:badge>
    </x-slot>
</x-stat>
```
