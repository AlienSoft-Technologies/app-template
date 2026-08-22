<?php

namespace App\Notifications\Channels;

use Illuminate\Notifications\Channels\DatabaseChannel as BaseDatabaseChannel;
use Illuminate\Notifications\Notification;

/**
 * Database channel that also persists an `organisation_id` column alongside the
 * standard notification payload. A notification opts in by exposing an
 * `organisationId($notifiable): ?int` method; personal notifications simply
 * return null (or omit the method), leaving the column null.
 */
class DatabaseChannel extends BaseDatabaseChannel
{
    /**
     * @param  mixed  $notifiable
     * @return array<string, mixed>
     */
    protected function buildPayload($notifiable, Notification $notification): array
    {
        return array_merge(parent::buildPayload($notifiable, $notification), [
            'organisation_id' => method_exists($notification, 'organisationId')
                ? $notification->organisationId($notifiable)
                : null,
        ]);
    }
}
