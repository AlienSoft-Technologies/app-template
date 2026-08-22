# `<x-description-list>` / `<x-description-list.item>`

The major "show" component for a resource view page: a WireUI card with an optional
header (title + subtitle) and a body of label/value rows. Rows zebra-stripe
automatically. Values are slots, so any custom markup is allowed.

Files:
- [`resources/views/components/description-list.blade.php`](../../resources/views/components/description-list.blade.php)
- [`resources/views/components/description-list/item.blade.php`](../../resources/views/components/description-list/item.blade.php)

## `<x-description-list>` props

| Prop | Type | Default | Description |
|---|---|---|---|
| `title` | string\|null | `null` | Card header title. |
| `subtitle` | string\|null | `null` | Card header subtitle. |
| `compact` | `'none'`\|`'sm'`\|`'xs'` | `'none'` | Row density. Set once on the list; every item inherits it. |

The default slot holds the `<x-description-list.item>` rows. Extra attributes merge onto the card.

### Compactness

`compact` controls the vertical padding of every row. It's set once on `<x-description-list>` and inherited by each `<x-description-list.item>` via `@aware`.

| Value | Row padding | Use for |
|---|---|---|
| `none` (default) | `py-6` | Roomy resource "show" pages. |
| `sm` | `py-3.5` | Denser cards with many rows. |
| `xs` | `py-2` | Tightest — compact summary cards (e.g. a sidebar "Creditor & Case" panel). |

## `<x-description-list.item>` props

| Prop | Type | Default | Description |
|---|---|---|---|
| `label` | string\|null | `null` | The term shown for the row. |
| `stacked` | bool | `false` | Stack the value **below** the label instead of side-by-side. |

The value is the default slot.

## Behavior

- Side-by-side layout is `sm:grid sm:grid-cols-3` (label 1 col, value 2 cols); below `sm` it stacks automatically. `:stacked` forces stacked at all widths.
- Zebra striping via `odd:`/`even:` backgrounds; navy in dark mode.

## Example

```blade
<x-description-list :title="__('Applicant Information')" :subtitle="__('Personal details and application.')">
    <x-description-list.item :label="__('Full name')">{{ $applicant->name }}</x-description-list.item>
    <x-description-list.item :label="__('Email address')">{{ $applicant->email }}</x-description-list.item>
    <x-description-list.item :label="__('Salary expectation')">{{ money($applicant->salary) }}</x-description-list.item>
    <x-description-list.item :label="__('About')" stacked>
        {{ $applicant->bio }}
    </x-description-list.item>
</x-description-list>
```

### Compact example

```blade
<x-description-list :title="__('Creditor & Case')" compact="xs">
    <x-description-list.item :label="__('Creditor')">KCB Bank Kenya</x-description-list.item>
    <x-description-list.item :label="__('Type')">Commercial Bank</x-description-list.item>
    <x-description-list.item :label="__('Assigned Agent')">Sarah M.</x-description-list.item>
</x-description-list>
```
