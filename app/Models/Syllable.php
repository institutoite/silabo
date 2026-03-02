<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Syllable extends Model
{
    protected $fillable = [
        'slug',
        'text',
        'image_url',
        'audio_url',
        'display_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function words(): BelongsToMany
    {
        return $this->belongsToMany(Word::class, 'word_syllable')
            ->withPivot('position')
            ->withTimestamps()
            ->orderBy('word_syllable.position');
    }
}
