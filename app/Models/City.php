<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    use HasFactory;

    protected $fillable = [
        'region_id',
        'country_id',
        'name',
        'code',
        'image',
        'description',
        'is_active',
    ];

    /**
     * Relationships
     */
    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function region()
    {
        return $this->belongsTo(Region::class);
    }

    public function guides()
    {
        return $this->hasMany(Guide::class);
    }

    public function agencies()
    {
        return $this->hasMany(Agency::class);
    }

    /**
     * Scope: Get only active cities
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', 1);
    }
}
