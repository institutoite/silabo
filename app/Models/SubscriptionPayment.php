<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubscriptionPayment extends Model
{
    protected $fillable = [
        'user_id',
        'plan_type',
        'payment_method',
        'amount',
        'currency',
        'reference',
        'status',
        'proof_path',
        'proof_uploaded_at',
        'paid_at',
        'reviewed_by',
        'reviewed_at',
        'review_notes',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'proof_uploaded_at' => 'datetime',
            'paid_at' => 'datetime',
            'reviewed_at' => 'datetime',
            'metadata' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
