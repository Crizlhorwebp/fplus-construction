<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Inquiry extends Model
{
    public const SERVICE_TYPES = [
        'Residential',
        'Commercial',
        'Renovation',
        'Architectural works',
    ];

    public const STATUSES = [
        'New',
        'Contacted',
        'Quoted',
        'Closed',
    ];

    /**
     * Price per square meter (PHP) by finish tier for the interactive cost estimator.
     *
     * @var array<string, float>
     */
    public const FINISH_TIERS = [
        'Standard' => 18000.00,
        'Deluxe' => 25000.00,
        'Premium' => 35000.00,
    ];

    protected $fillable = [
        'user_id',
        'client_name',
        'client_email',
        'client_phone',
        'service_type',
        'project_details',
        'floor_area',
        'finish_tier',
        'estimated_cost',
        'status',
        'admin_notes',
    ];

    protected $attributes = [
        'status' => 'New',
    ];

    protected function casts(): array
    {
        return [
            'floor_area' => 'float',
            'estimated_cost' => 'float',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function calculateEstimate(?float $floorArea, ?string $finishTier): ?float
    {
        if ($floorArea === null || $floorArea <= 0 || $finishTier === null) {
            return null;
        }

        $rate = self::FINISH_TIERS[$finishTier] ?? null;

        return $rate !== null ? round($floorArea * $rate, 2) : null;
    }
}
