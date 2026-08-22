<?php

namespace App\Enums;

/**
 * Semantic grouping for a notification. Drives the filter chips and the small
 * tag shown under each notification row.
 */
enum NotificationCategory: string
{
    case Task = 'task';
    case General = 'general';

    /**
     * Human-friendly label for the tag/chip.
     */
    public function label(): string
    {
        return __(ucfirst($this->value));
    }

    /**
     * Heroicon name shown in the notification's avatar square.
     */
    public function icon(): string
    {
        return match ($this) {
            self::Task => 'clipboard-document-check',
            self::General => 'bell',
        };
    }

    /**
     * Tailwind classes (light + dark) for the avatar square background/icon.
     */
    public function avatarClasses(): string
    {
        return match ($this) {
            self::Task => 'bg-blue-100 text-blue-700 dark:bg-blue-500/15 dark:text-blue-300',
            self::General => 'bg-amber-100 text-amber-700 dark:bg-amber-500/15 dark:text-amber-300',
        };
    }
}
