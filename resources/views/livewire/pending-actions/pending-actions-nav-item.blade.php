<flux:sidebar.item
    icon="clipboard-document-list"
    :href="route('organisation.pending-actions.index', $organisation)"
    :current="request()->routeIs('organisation.pending-actions.*')"
    :badge="$pendingActionsCount ?: null"
    badge:color="amber"
    wire:navigate
>
    {{ __('Pending Actions') }}
</flux:sidebar.item>
