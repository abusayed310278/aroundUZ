<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'value',
        'icon',
        'color',
        'bg_color',
        'description',
        'order_no',
        'is_active',
    ];

    /**
     * Scope: Get only active services
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', 1);
    }

    /**
     * Scope: Order by order_no
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order_no', 'asc');
    }
}
