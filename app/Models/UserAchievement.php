<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserAchievement extends Model
{
    protected $fillable = [
        'user_id',
        'achievement_type',
        'achievement_name',
        'description',
        'badge_icon',
        'badge_color',
        'metadata',
        'earned_at',
        'is_featured',
    ];

    protected $casts = [
        'metadata' => 'array',
        'earned_at' => 'datetime',
        'is_featured' => 'boolean',
    ];

    /**
     * Get the user that owns the achievement.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the badge color class for UI.
     */
    public function getBadgeColorClassAttribute(): string
    {
        return match($this->badge_color) {
            'gold' => 'bg-amber-500 text-white',
            'silver' => 'bg-slate-400 text-white',
            'bronze' => 'bg-orange-600 text-white',
            'blue' => 'bg-sky-500 text-white',
            'green' => 'bg-emerald-500 text-white',
            'red' => 'bg-red-500 text-white',
            'purple' => 'bg-violet-500 text-white',
            default => 'bg-slate-500 text-white'
        };
    }

    /**
     * Get the icon HTML for display.
     */
    public function getIconHtmlAttribute(): string
    {
        if ($this->badge_icon) {
            return "<i class=\"{$this->badge_icon}\"></i>";
        }
        return '<i class="fas fa-trophy"></i>';
    }
}
