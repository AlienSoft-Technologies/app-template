<?php

namespace App\Actions\Integrations;

use App\Enums\IntegrationStatus;
use App\Models\Integration;

/**
 * Transitions an integration between its lifecycle states. Drives the card
 * actions: connect (→ connected), pause (→ paused) and disconnect
 * (→ not-connected).
 */
class UpdateIntegrationStatusAction
{
    public function handle(Integration $integration, IntegrationStatus $status): Integration
    {
        $integration->update(['status' => $status]);

        return $integration;
    }
}
