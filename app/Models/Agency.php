<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agency extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'country_id',
        'region_id',
        'city_id',
        'name',
        'tagline',
        'type',
        'established',
        'location',
        'address',
        'rating',
        'reviews_count',
        'tours_completed',
        'phone',
        'email',
        'website',
        'description',
        'license_number',
        'verified',
        'status',
        'logo',
        'cover_image',
    ];

    protected $casts = [
        'rating' => 'decimal:2',
        'verified' => 'boolean',
    ];

    /**
     * Get the user that owns the agency
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the country
     */
    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    /**
     * Get the region
     */
    public function region()
    {
        return $this->belongsTo(Region::class);
    }

    /**
     * Get the city
     */
    public function city()
    {
        return $this->belongsTo(City::class);
    }

    /**
     * Get the languages the agency supports
     */
    public function languages()
    {
        return $this->belongsToMany(Language::class, 'agency_languages');
    }

    /**
     * Get the agency's specializations
     */
    public function specializations()
    {
        return $this->belongsToMany(Specialization::class, 'agency_specializations');
    }

    /**
     * Get the agency's social media accounts
     */
    public function socialAccounts()
    {
        return $this->hasMany(AgencySocialAccount::class);
    }

    /**
     * Get the agency's team members
     */
    public function teamMembers()
    {
        return $this->hasMany(AgencyTeamMember::class);
    }

    /**
     * Get the agency's tour packages
     */
    public function tourPackages()
    {
        return $this->hasMany(TourPackage::class);
    }

    /**
     * Get the agency's gallery images (polymorphic)
     */
    public function galleryImages()
    {
        return $this->morphMany(GalleryImage::class, 'imageable');
    }

    /**
     * Get the agency's reviews (polymorphic)
     */
    public function reviews()
    {
        return $this->morphMany(Review::class, 'reviewable');
    }

    /**
     * Get the agency's bookings (polymorphic)
     */
    public function bookings()
    {
        return $this->morphMany(Booking::class, 'bookable');
    }

    /**
     * Get the agency's favorites (polymorphic)
     */
    public function favorites()
    {
        return $this->morphMany(Favorite::class, 'favoritable');
    }

    /**
     * Scope to filter by active agencies
     */
    public function scopeActive($query)
    {
        return $query->where('status', '!=', 'offline')
            ->whereHas('user', function($q) {
                $q->where('status', 'active');
            });
    }

    /**
     * Scope to filter by verified agencies
     */
    public function scopeVerified($query)
    {
        return $query->where('verified', true);
    }

    /**
     * Scope to filter by location
     */
    public function scopeByLocation($query, $location)
    {
        return $query->where(function($q) use ($location) {
            $q->where('location', 'like', '%' . $location . '%')
                ->orWhereHas('city', function($cityQuery) use ($location) {
                    $cityQuery->where('name', 'like', '%' . $location . '%');
                });
        });
    }

    /**
     * Scope to filter by minimum rating
     */
    public function scopeByMinRating($query, $rating)
    {
        return $query->where('rating', '>=', $rating);
    }
}
