# `<x-list-container>` / `<x-list-container.item>`

A WireUI card wrapping a divided list of rows. Each row has a title, optional
leading/trailing icon or image, content below the title, and a trailing action
(custom slot, or an automatic chevron when the row links somewhere).

Files:
- [`resources/views/components/list-container.blade.php`](../../resources/views/components/list-container.blade.php)
- [`resources/views/components/list-container/item.blade.php`](../../resources/views/components/list-container/item.blade.php)
- `list-container/media.blade.php` — internal (shared icon/avatar); not called directly.

## `<x-list-container>` props

| Prop | Type | Default | Description |
|---|---|---|---|
| `title` | string\|null | `null` | Card header title. |
| `subtitle` | string\|null | `null` | Card header subtitle. |

Default slot holds the `<x-list-container.item>` rows.

## `<x-list-container.item>` props

| Prop | Type | Default | Description |
|---|---|---|---|
| `title` | string\|null | `null` | Top line of the row. |
| `icon` | string\|null | `null` | Heroicon for an icon tile (ignored if `image` set). |
| `image` | string\|null | `null` | Avatar image URL (takes precedence over `icon`). |
| `iconPosition` | `'left'`\|`'right'` | `'left'` | Which side the icon/image sits on. |
| `href` | string\|null | `null` | When set, the whole row becomes a link with a trailing chevron. |

Content below the title is the default slot. Trailing custom action: pass an
`action` slot (takes precedence over the auto chevron).

## Behavior

- Rows use `flex` + `min-w-0`/`truncate`, so long titles never push the action/chevron off-screen on mobile.
- `:href` rows use `wire:navigate` and a hover background.
- Add `wire:key` on looped items.

## Example

```blade
<x-list-container :title="__('Team members')">
    @foreach ($members as $member)
        <x-list-container.item
            wire:key="member-{{ $member->id }}"
            :title="$member->name"
            :image="$member->avatar_url"
            :href="route('members.show', $member)"
        >
            {{ $member->email }}
        </x-list-container.item>
    @endforeach

    {{-- Row with a custom action instead of a link --}}
    <x-list-container.item :title="__('Pending invite')" icon="envelope">
        invitee@example.com
        <x-slot name="action">
            <x-button sm outline secondary>{{ __('Resend') }}</x-button>
        </x-slot>
    </x-list-container.item>
</x-list-container>
```
