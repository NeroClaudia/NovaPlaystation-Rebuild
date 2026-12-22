<?php

namespace App\Models;

use App\Enums\DeviceStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Device extends Model
{
    protected $primaryKey = 'device_id';

    public $timestamps = false;

    protected $fillable = [
        'device_name',
        'category',
        'serial_number',
        'price_per_day',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'price_per_day' => 'decimal:2',
            'status' => DeviceStatus::class,
        ];
    }

    public function deviceCategory(): BelongsTo
    {
        return $this->belongsTo(DeviceCategory::class, 'category', 'category');
    }

    public function rentals(): HasMany
    {
        return $this->hasMany(Rental::class, 'device_id', 'device_id');
    }
}
