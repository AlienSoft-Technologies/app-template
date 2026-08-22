<?php

namespace App\Enums;

enum IntegrationStatus: string
{
    case NotConnected = 'not-connected';
    case Connected = 'connected';
    case Paused = 'paused';

    /**
     * Human-friendly label shown on the integration card badge.
     */
    public function label(): string
    {
        return match ($this) {
            self::NotConnected => __('Not Connected'),
            self::Connected => __('Connected'),
            self::Paused => __('Paused'),
        };
    }

    /**
     * Flux badge colour for the status pill.
     */
    public function color(): string
    {
        return match ($this) {
            self::NotConnected => 'zinc',
            self::Connected => 'green',
            self::Paused => 'amber',
        };
    }

    /**
     * Whether the integration has been set up and can therefore be configured
     * (Connected or Paused), as opposed to needing an initial connection.
     */
    public function isConfigurable(): bool
    {
        return $this !== self::NotConnected;
    }
}
