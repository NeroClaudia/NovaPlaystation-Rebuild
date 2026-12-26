<?php

namespace App\Models;

use App\Enums\RefundStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Refund extends Model
{
    protected $primaryKey = 'payment_id';

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = [
        'refund_note',
    ];

    protected function casts(): array
    {
        return [
            'refund_amount' => 'decimal:2',
            'refund_received_at' => 'datetime',
            'refunded_at' => 'datetime',
            'requires_eligibility' => 'boolean',
            'refund_status' => RefundStatus::class,
        ];
    }

    /** @return BelongsTo<Payment, $this> */
    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class, 'payment_id', 'payment_id');
    }

    /** @return BelongsTo<User, $this> */
    public function processedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'refunded_by', 'id');
    }
}
