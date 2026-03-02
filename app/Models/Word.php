<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Word extends Model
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

    public function syllables(): BelongsToMany
    {
        return $this->belongsToMany(Syllable::class, 'word_syllable')
            ->withPivot('position')
            ->withTimestamps()
            ->orderBy('word_syllable.position');
    }

    public function sentences(): BelongsToMany
    {
        return $this->belongsToMany(Sentence::class)
            ->withPivot('position')
            ->withTimestamps()
            ->orderBy('sentence_word.position');
    }
}
