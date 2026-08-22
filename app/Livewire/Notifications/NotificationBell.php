<?php

namespace App\Livewire\Notifications;

use App\Concerns\InteractsWithNotifications;
use Illuminate\Contracts\View\View;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Component;

/**
 * The topbar bell: unread badge plus a compact dropdown of the latest
 * notifications, filtered by All / Organisation / Personal. The full list lives
 * in {@see NotificationsPanel}, opened via the "View all" button.
 */
class NotificationBell extends Component
{
    use InteractsWithNotifications;

    /** Number of rows shown in the compact dropdown. */
    private const LIMIT = 6;

    /** Active tab: all | organisation | personal. */
    public string $tab = 'all';

    /**
     * Latest notifications for the active tab.
     *
     * @return Collection<int, DatabaseNotification>
     */
    #[Computed]
    public function notifications(): Collection
    {
        return $this->notificationsQuery($this->tab)
            ->whereNull('read_at')
            ->latest()
            ->limit(self::LIMIT)
            ->get();
    }

    #[Computed]
    public function unreadCount(): int
    {
        return $this->unreadNotificationsCount();
    }

    /**
     * Unread counts per tab, shown as badges next to the tab labels.
     *
     * @return array{all: int, organisation: int, personal: int}
     */
    #[Computed]
    public function tabCounts(): array
    {
        return [
            'all' => $this->notificationsQuery('all')->whereNull('read_at')->count(),
            'organisation' => $this->notificationsQuery('organisation')->whereNull('read_at')->count(),
            'personal' => $this->notificationsQuery('personal')->whereNull('read_at')->count(),
        ];
    }

    public function setTab(string $tab): void
    {
        $this->tab = in_array($tab, ['all', 'organisation', 'personal'], true) ? $tab : 'all';
    }

    /**
     * Mark a single notification as read (the x button, or a row on click).
     */
    public function markRead(string $id): void
    {
        $this->markNotificationRead($id);
    }

    /**
     * Mark every notification as read.
     */
    public function clearAll(): void
    {
        $this->markAllNotificationsRead();
    }

    /**
     * Ask the full panel component to open.
     */
    public function viewAll(): void
    {
        $this->dispatch('open-notifications-panel');
    }

    public function render(): View
    {
        return view('livewire.notifications.notification-bell');
    }
}
