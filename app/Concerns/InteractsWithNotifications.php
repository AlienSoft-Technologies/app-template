<?php

namespace App\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Facades\Auth;

/**
 * Shared query + mutation helpers for the notification UI components (the topbar
 * bell and the full "View all" panel). Keeps tab scoping and read-state changes
 * in one place.
 */
trait InteractsWithNotifications
{
    /**
     * Base query for the signed-in user's notifications, scoped by the active
     * tab: `all`, `organisation` (current org) or `personal` (no org).
     *
     * @return Builder<DatabaseNotification>
     */
    protected function notificationsQuery(string $tab): Builder
    {
        $user = Auth::user();

        /** @var Builder<DatabaseNotification> $query */
        $query = $user->notifications()->getQuery();

        return match ($tab) {
            'organisation' => $query->where('organisation_id', $user->current_organisation_id),
            'personal' => $query->whereNull('organisation_id'),
            default => $query,
        };
    }

    /**
     * Mark a single notification (owned by the current user) as read.
     */
    protected function markNotificationRead(string $id): void
    {
        Auth::user()->notifications()->whereKey($id)->first()?->markAsRead();
    }

    /**
     * Mark every unread notification for the current user as read.
     */
    protected function markAllNotificationsRead(): void
    {
        Auth::user()->unreadNotifications()->update(['read_at' => now()]);
    }

    /**
     * Number of unread notifications for the current user.
     */
    protected function unreadNotificationsCount(): int
    {
        return Auth::user()->unreadNotifications()->count();
    }
}
