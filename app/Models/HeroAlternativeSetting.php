<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HeroAlternativeSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'subtitle',
        'badge_text',
        'rotation_speed',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'rotation_speed' => 'integer',
        'sort_order' => 'integer',
    ];

    /**
     * Relationship: Hero has many images
     */
    public function images()
    {
        return $this->hasMany(HeroAlternativesImage::class, 'hero_alternative_setting_id')
            ->where('is_active', true)
            ->orderBy('sort_order', 'asc');
    }

    /**
     * Relationship: Hero has many features
     */
    public function features()
    {
        return $this->hasMany(HeroAlternativesFeature::class, 'hero_alternative_setting_id')
            ->where('is_active', true)
            ->orderBy('sort_order', 'asc');
    }

    /**
     * Relationship: Hero has many trust badges
     */
    public function trustBadges()
    {
        return $this->hasMany(HeroAlternativesTrustBadge::class, 'hero_al_setting_id')
            ->where('is_active', true)
            ->orderBy('sort_order', 'asc');
    }

    /**
     * Scope: Get active hero settings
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

    /**
     * Get the active hero alternative with lowest sort_order
     */
    public static function getActive()
    {
        return self::active()
            ->ordered()
            ->with(['images', 'features', 'trustBadges'])
            ->first();
    }
}
