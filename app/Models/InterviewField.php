<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InterviewField extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'category',
        'difficulty_level',
        'is_active',
        'icon',
        'color',
        'estimated_duration_minutes',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the questions for this field.
     */
    public function questions(): HasMany
    {
        return $this->hasMany(Question::class);
    }

    /**
     * Get the interviews for this field.
     */
    public function interviews(): HasMany
    {
        return $this->hasMany(Interview::class);
    }
}
