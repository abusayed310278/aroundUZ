<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Destination extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'tagline',
        'description',
        'image',
        'guides_count',
        'agencies_count',
        'tours_count',
        'featured',
        'order',
    ];

    protected $casts = [
        'featured' => 'boolean',
    ];

    /**
     * Get destination highlights
     */
    public function highlights()
    {
        return $this->hasMany(DestinationHighlight::class)->orderBy('order');
    }

    /**
     * Scope for featured destinations
     */
    public function scopeFeatured($query)
    {
        return $query->where('featured', true);
    }

    /**
     * Scope ordered destinations
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }

    /**
     * Scope by most popular (guides + agencies count)
     */
    public function scopePopular($query)
    {
        return $query->orderByRaw('(guides_count + agencies_count) DESC');
    }
}
