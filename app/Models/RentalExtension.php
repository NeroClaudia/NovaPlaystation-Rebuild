<?php

namespace App\Models;

use App\Enums\ExtensionStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RentalExtension extends Model
{
    protected $primaryKey = 'extension_id';

    public $timestamps = false;

    protected $fillable = [
        'extra_days',
    ];

    protected $hidden = [
        'payment_proof_url',
    ];

    protected function casts(): array
    {
        return [
            'extra_days' => 'integer',
            'created_at' => 'datetime',
            'reviewed_at' => 'datetime',
            'status' => ExtensionStatus::class,
        ];
    }

    public function rental(): BelongsTo
    {
        return $this->belongsTo(Rental::class, 'rental_id', 'rental_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by', 'id');
    }
}
