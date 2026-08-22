<?php

namespace App\Notifications;

use App\Data\NotificationData;
use App\Notifications\Channels\DatabaseChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

/**
 * A simple database notification used for exercising the notifications UI.
 * Seeded via the `notifications:seed-test` command.
 */
class TestNotification extends Notification
{
    use Queueable;

    public function __construct(
        private NotificationData $data,
        private ?int $organisationId = null,
    ) {}

    /**
     * Persist to the database via our organisation-aware channel.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return [DatabaseChannel::class];
    }

    /**
     * The JSON payload stored in the `data` column.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return $this->data->toArray();
    }

    /**
     * Owning organisation for this notification (null = personal). Read by
     * {@see DatabaseChannel} to populate the `organisation_id` column.
     */
    public function organisationId(object $notifiable): ?int
    {
        return $this->organisationId;
    }
}
