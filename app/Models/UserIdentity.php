<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserIdentity extends Model
{
    protected $primaryKey = 'user_id';

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = [
        'identity_doc_type',
        'identity_doc_url',
    ];

    protected $hidden = ['identity_doc_url'];

    protected function casts(): array
    {
        return [
            'identity_verified_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'identity_verified_by', 'id');
    }
}
