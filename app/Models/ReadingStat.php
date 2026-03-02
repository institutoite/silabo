<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReadingStat extends Model
{
    protected $fillable = [
        'user_id',
        'type',
        'item_key',
        'correct_count',
        'incorrect_count',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
