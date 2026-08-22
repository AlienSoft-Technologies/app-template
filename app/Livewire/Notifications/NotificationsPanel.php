<?php

namespace App\Livewire\Notifications;

use App\Concerns\InteractsWithNotifications;
use App\Enums\NotificationCategory;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

/**
 * The "View all" flyout: the full, searchable and filterable notification list,
 * grouped by day. Opened from {@see NotificationBell::viewAll()}.
 */
class NotificationsPanel extends Component
{
    use InteractsWithNotifications;

    /** Active filter: all | organisation | personal | a NotificationCategory value. */
    public string $filter = 'all';

    public string $search = '';

    public bool $unreadOnly = true;

    /** Limit to the last N days when set. */
    public bool $lastSevenDays = false;

    #[On('open-notifications-panel')]
    public function show(): void
    {
        Flux::modal('notifications-panel')->show();
    }

    /**
     * Notifications matching the current filters, most recent first.
     *
     * @return Collection<int, DatabaseNotification>
     */
    #[Computed]
    public function notifications(): Collection
    {
        return $this->filteredQuery()->latest()->limit(100)->get();
    }

    /**
     * Notifications grouped into day buckets (Today / Yesterday / date).
     *
     * @return Collection<string, Collection<int, DatabaseNotification>>
     */
    #[Computed]
    public function grouped(): Collection
    {
        return $this->notifications()->groupBy(function (DatabaseNotification $notification): string {
            $date = $notification->created_at;

            return match (true) {
                $date === null => __('Earlier'),
                $date->isToday() => __('Today'),
                $date->isYesterday() => __('Yesterday'),
                default => $date->format('M j, Y'),
            };
        });
    }

    /**
     * The filter chips: the three scopes plus a chip per category.
     *
     * @return array<string, string>
     */
    #[Computed]
    public function filters(): array
    {
        $chips = [
            'all' => __('All'),
            'organisation' => __('Organisation'),
            'personal' => __('Personal'),
        ];

        foreach (NotificationCategory::cases() as $category) {
            $chips[$category->value] = $category->label();
        }

        return $chips;
    }

    public function markRead(string $id): void
    {
        $this->markNotificationRead($id);
    }

    public function clearAll(): void
    {
        $this->markAllNotificationsRead();
    }

    public function render(): View
    {
        return view('livewire.notifications.notifications-panel');
    }

    /**
     * Build the filtered query from the scope, search, unread and date filters.
     *
     * @return Builder<DatabaseNotification>
     */
    private function filteredQuery(): Builder
    {
        $scope = in_array($this->filter, ['organisation', 'personal'], true) ? $this->filter : 'all';

        $query = $this->notificationsQuery($scope);

        // Category chip (any value that isn't one of the three scopes).
        if (NotificationCategory::tryFrom($this->filter) !== null) {
            $query->where('data->category', $this->filter);
        }

        if (trim($this->search) !== '') {
            $term = '%'.trim($this->search).'%';
            $query->where(function (Builder $q) use ($term): void {
                $q->where('data->title', 'like', $term)
                    ->orWhere('data->message', 'like', $term);
            });
        }

        if ($this->unreadOnly) {
            $query->whereNull('read_at');
        }

        if ($this->lastSevenDays) {
            $query->where('created_at', '>=', now()->subDays(7));
        }

        return $query;
    }
}
