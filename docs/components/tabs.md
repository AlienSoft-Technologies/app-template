# `<x-tabs>`

URL/link-based tab navigation. Renders a native `<select>` on mobile (`< sm`) and a
horizontal nav on desktop (`sm+`) from a **single array**. Typically placed on a
resource "show" page to switch between sections; the tab body is rendered by the
routed page **below** the component (tabs are navigation, not in-page panels).

File: [`resources/views/components/tabs.blade.php`](../../resources/views/components/tabs.blade.php)

## Props

| Prop | Type | Default | Description |
|---|---|---|---|
| `tabs` | array | `[]` | List of tab definitions (see below). |

Each entry in `tabs`:

| Key | Type | Default | Description |
|---|---|---|---|
| `label` | string | — | Tab text (required). |
| `icon` | string\|null | `null` | Heroicon name for a leading icon. |
| `badge` | string\|int\|null | `null` | Count badge (rendered rounded, desktop only). |
| `href` | string | `'#'` | Destination URL. |
| `current` | bool | `false` | Marks the active tab. |

## Behavior

- **Active** tab: gold underline + text (`primary-500/600`, `dark:primary-400`).
- **Mobile** `<select>` navigates on change to the selected `href`.
- **Desktop** nav uses `wire:navigate` and `overflow-x-auto` (scrolls horizontally rather than wrapping when tabs overflow).

## Example

```blade
<x-tabs :tabs="[
    ['label' => __('My Account'),   'icon' => 'user',  'href' => route('users.show', $user),          'current' => request()->routeIs('users.show')],
    ['label' => __('Team Members'), 'icon' => 'users', 'href' => route('users.team', $user),          'badge'   => $user->team->count()],
    ['label' => __('Billing'),      'icon' => 'credit-card', 'href' => route('users.billing', $user)],
]" />

{{-- The active section's content goes here, on the routed page --}}
```
