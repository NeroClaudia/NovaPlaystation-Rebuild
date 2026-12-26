<?php

namespace App\Models;

use App\Enums\RentalStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Rental extends Model
{
    protected $primaryKey = 'rental_id';

    public $timestamps = false;

    protected $fillable = [
        'start_time',
        'duration_hours',
    ];

    protected function casts(): array
    {
        return [
            'start_time' => 'datetime',
            'duration_hours' => 'integer',
            'price_per_day' => 'decimal:2',
            'rented_at' => 'datetime',
            'overdue_at' => 'datetime',
            'returned_at' => 'datetime',
            'rental_status' => RentalStatus::class,
        ];
    }

    /** @return BelongsTo<Booking, $this> */
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class, 'booking_id', 'booking_id');
    }

    /** @return BelongsTo<Device, $this> */
    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class, 'device_id', 'device_id');
    }

    /** @return HasOne<LateFee, $this> */
    public function lateFee(): HasOne
    {
        return $this->hasOne(LateFee::class, 'rental_id', 'rental_id');
    }

    /** @return HasMany<RentalExtension, $this> */
    public function extensions(): HasMany
    {
        return $this->hasMany(RentalExtension::class, 'rental_id', 'rental_id');
    }
}
