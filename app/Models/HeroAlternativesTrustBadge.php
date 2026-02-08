<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HeroAlternativesTrustBadge extends Model
{
    use HasFactory;

    protected $fillable = [
        'hero_alternative_setting_id',
        'text',
        'icon',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * Relationship: Trust badge belongs to hero setting
     */
    public function heroAlternativeSetting()
    {
        return $this->belongsTo(HeroAlternativeSetting::class, 'hero_alternative_setting_id');
    }

    /**
     * Scope: Active badges
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope: Ordered by sort_order
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order', 'asc');
    }
}
