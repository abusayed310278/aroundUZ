<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HeroSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'subtitle',
        'background_image',
        'is_active',
    ];

    /**
     * Get active hero setting
     */
    public static function getActive()
    {
        return self::where('is_active', 1)->latest('id')->first();
    }
}
