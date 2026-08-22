<?php

namespace App\Data;

use App\Enums\NotificationCategory;
use Spatie\LaravelData\Data;

/**
 * The payload stored in a database notification's `data` column. Kept flat and
 * consistent so the notification UI can render any notification the same way.
 */
class NotificationData extends Data
{
    /**
     * @param  string  $title  Short headline shown in bold.
     * @param  string  $message  Supporting body text.
     * @param  NotificationCategory  $category  Semantic grouping, drives the tag/chip.
     * @param  string|null  $url  Relative link to the resource. Null means the row only supports mark-as-read.
     * @param  string|null  $actor_name  Name of the person who triggered the notification (for the avatar).
     * @param  string|null  $actor_initials  Pre-computed initials for the avatar square.
     */
    public function __construct(
        public string $title,
        public string $message,
        public NotificationCategory $category = NotificationCategory::General,
        public ?string $url = null,
        public ?string $actor_name = null,
        public ?string $actor_initials = null,
    ) {}
}
