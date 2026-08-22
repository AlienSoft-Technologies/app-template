<?php

namespace App\Data;

use Illuminate\Support\Str;
use Spatie\LaravelData\Data;

/**
 * Describes a single editable field in an integration's configure form. The
 * shape is inferred from the value stored in the integration's `config` map so
 * the modal can render an appropriate control (switch, number or text input).
 */
class IntegrationConfigFieldData extends Data
{
    /**
     * @param  string  $key  The raw config key (used when persisting).
     * @param  string  $label  Humanised label shown next to the control.
     * @param  string  $type  One of "boolean", "number" or "text".
     * @param  bool|int|float|string|null  $value  Current value.
     */
    public function __construct(
        public string $key,
        public string $label,
        public string $type,
        public bool|int|float|string|null $value,
    ) {}

    /**
     * Build an ordered list of field descriptors from a config map, inferring a
     * control type from each stored value. Keys are rendered in their stored
     * order.
     *
     * @param  array<string, mixed>|null  $config
     * @return array<int, self>
     */
    public static function collectionFromConfig(?array $config): array
    {
        return collect($config ?? [])
            ->map(fn (mixed $value, string $key): self => new self(
                key: $key,
                label: Str::of($key)->replace(['_', '-'], ' ')->headline()->toString(),
                type: self::inferType($value),
                value: is_scalar($value) || is_null($value) ? $value : json_encode($value),
            ))
            ->values()
            ->all();
    }

    /**
     * Infer the control type from a stored value.
     */
    protected static function inferType(mixed $value): string
    {
        return match (true) {
            is_bool($value) => 'boolean',
            is_int($value), is_float($value) => 'number',
            default => 'text',
        };
    }
}
