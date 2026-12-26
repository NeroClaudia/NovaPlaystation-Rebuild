<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Delivery extends Model
{
    protected $primaryKey = 'booking_id';

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = [
        'address_snapshot',
        'delivery_latitude',
        'delivery_longitude',
    ];

    protected function casts(): array
    {
        return [
            'shipped_at' => 'datetime',
            'shipping_cost' => 'integer',
            'delivery_latitude' => 'decimal:7',
            'delivery_longitude' => 'decimal:7',
            'delivery_distance_meters' => 'integer',
            'delivery_duration_seconds' => 'integer',
        ];
    }

    /** @return BelongsTo<Booking, $this> */
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class, 'booking_id', 'booking_id');
    }
}
