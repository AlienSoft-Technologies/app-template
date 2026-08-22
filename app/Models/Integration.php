<?php

namespace App\Models;

use App\Enums\IntegrationStatus;
use Database\Factories\IntegrationFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property int $organisation_id
 * @property string $category
 * @property string $name
 * @property string $icon
 * @property-read string $icon_url
 * @property string|null $description
 * @property array<string, mixed>|null $config
 * @property string|null $support_meta
 * @property IntegrationStatus $status
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Organisation $organisation
 */
class Integration extends Model
{
    /** @use HasFactory<IntegrationFactory> */
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'organisation_id',
        'category',
        'name',
        'icon',
        'description',
        'config',
        'support_meta',
        'status',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'integer',
            'organisation_id' => 'integer',
            'config' => 'array',
            'status' => IntegrationStatus::class,
        ];
    }

    /**
     * The organisation this integration belongs to.
     *
     * @return BelongsTo<Organisation, $this>
     */
    public function organisation(): BelongsTo
    {
        return $this->belongsTo(Organisation::class);
    }

    /**
     * Public URL to the integration's icon image. Absolute URLs are used as-is;
     * a stored relative path is resolved against the application root.
     *
     * @return Attribute<string, never>
     */
    public function iconUrl(): Attribute
    {
        return Attribute::make(get: fn (): string => Str::isUrl($this->icon)
            ? $this->icon
            : asset($this->icon));
    }
}
