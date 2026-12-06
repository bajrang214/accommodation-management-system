<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PropertySetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'property_id',
        'rent_due_day',
        'grace_period_days',
        'late_fee_enabled',
        'late_fee_type',
        'late_fee_amount',
        'proration_enabled',
        'automatic_rent_generation',
        'complaint_qr_token',
    ];

    protected function casts(): array
    {
        return [
            'rent_due_day' => 'integer',
            'grace_period_days' => 'integer',
            'late_fee_enabled' => 'boolean',
            'late_fee_amount' => 'decimal:2',
            'proration_enabled' => 'boolean',
            'automatic_rent_generation' => 'boolean',
        ];
    }

    /**
     * Property to which these settings belong.
     */
    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }
}