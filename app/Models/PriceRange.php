<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PriceRange extends Model
{
    use HasFactory;

    protected $fillable = [
        'country_id',
        'min_price',
        'max_price',
        'label',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'country_id' => 'integer',
        'min_price'  => 'decimal:2',
        'max_price'  => 'decimal:2',
        'is_active'  => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * Relationship: Price range belongs to country
     */
    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    /**
     * Scope: Active price ranges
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
     * Scope: Filter by country
     */
    public function scopeForCountry($query, $countryId)
    {
        return $query->where('country_id', $countryId);
    }

    /**
     * Get all active price ranges for a country
     */
    public static function getActiveForCountry($countryId)
    {
        return self::active()->forCountry($countryId)->ordered()->get();
    }

    /**
     * Get all active price ranges ordered (default country: 1 = UZS)
     */
    public static function getActive($countryId = 1)
    {
        return self::active()->forCountry($countryId)->ordered()->get();
    }
}
