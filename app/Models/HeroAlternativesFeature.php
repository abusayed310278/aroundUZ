<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HeroAlternativesFeature extends Model
{
    use HasFactory;

    protected $fillable = [
        'hero_alternative_setting_id',
        'title',
        'subtitle',
        'icon',
        'color',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * Relationship: Feature belongs to hero setting
     */
    public function heroAlternativeSetting()
    {
        return $this->belongsTo(HeroAlternativeSetting::class, 'hero_alternative_setting_id');
    }

    /**
     * Scope: Active features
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
