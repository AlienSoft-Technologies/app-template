<?php

namespace App\Actions\Integrations;

use App\Models\Integration;

/**
 * Persists edited configuration for an integration. Only keys already present
 * in the stored config are updated — the form is generated from those keys, so
 * this guards against injecting arbitrary keys while preserving value types.
 */
class UpdateIntegrationConfigAction
{
    /**
     * @param  array<string, mixed>  $config  Edited key => value pairs.
     */
    public function handle(Integration $integration, array $config): Integration
    {
        $existing = $integration->config ?? [];

        $merged = collect($existing)
            ->map(fn (mixed $current, string $key): mixed => array_key_exists($key, $config)
                ? $this->coerce($current, $config[$key])
                : $current)
            ->all();

        $integration->update(['config' => $merged]);

        return $integration;
    }

    /**
     * Coerce an incoming value to the type of the stored value so the config
     * map keeps its original shape (booleans stay booleans, numbers numbers).
     */
    protected function coerce(mixed $current, mixed $incoming): mixed
    {
        return match (true) {
            is_bool($current) => (bool) $incoming,
            is_int($current) => (int) $incoming,
            is_float($current) => (float) $incoming,
            default => $incoming,
        };
    }
}
