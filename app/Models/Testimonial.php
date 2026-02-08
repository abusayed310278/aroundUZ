<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'designation',
        'company',
        'photo',
        'text',
        'rating',
        'order_no',
        'status',
    ];

    /**
     * Scope: Get only active testimonials
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope: Order by order_no (lowest first)
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order_no', 'asc');
    }
}
