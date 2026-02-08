<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guide extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'country_id',
        'region_id',
        'city_id',
        'title',
        'tagline',
        'location',
        'address',
        'rating',
        'reviews_count',
        'tours_completed',
        'experience_years',
        'hourly_rate',
        'daily_rate',
        'description',
        'license_number',
        'verified',
        'available',
        'status',
        'cover_image',
    ];

    protected $casts = [
        'verified' => 'boolean',
        'available' => 'boolean',
        'hourly_rate' => 'decimal:2',
        'daily_rate' => 'decimal:2',
        'rating' => 'decimal:2',
    ];

    /**
     * Get the user that owns the guide profile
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
     * Get the languages the guide speaks
     */
    public function languages()
    {
        return $this->belongsToMany(Language::class, 'guide_languages');
    }

    /**
     * Get the guide's specializations
     */
    public function specializations()
    {
        return $this->belongsToMany(Specialization::class, 'guide_specializations');
    }

    /**
     * Get the guide's social media accounts
     */
    public function socialAccounts()
    {
        return $this->hasMany(GuideSocialAccount::class);
    }

    /**
     * Get the guide's certifications
     */
    public function certifications()
    {
        return $this->hasMany(GuideCertification::class);
    }

    /**
     * Get the guide's itineraries
     */
    public function itineraries()
    {
        return $this->hasMany(Itinerary::class);
    }

    /**
     * Get the guide's gallery images (polymorphic)
     */
    public function galleryImages()
    {
        return $this->morphMany(GalleryImage::class, 'imageable');
    }

    /**
     * Get the guide's reviews (polymorphic)
     */
    public function reviews()
    {
        return $this->morphMany(Review::class, 'reviewable');
    }

    /**
     * Get the guide's bookings (polymorphic)
     */
    public function bookings()
    {
        return $this->morphMany(Booking::class, 'bookable');
    }

    /**
     * Get the guide's favorites (polymorphic)
     */
    public function favorites()
    {
        return $this->morphMany(Favorite::class, 'favoritable');
    }

    /**
     * Get the guide's availability
     */
    public function availability()
    {
        return $this->morphMany(Availability::class, 'available');
    }

    /**
     * Scope to filter by active guides
     */
    public function scopeActive($query)
    {
        return $query->where('status', '!=', 'offline')
            ->whereHas('user', function($q) {
                $q->where('status', 'active');
            });
    }

    /**
     * Scope to filter by verified guides
     */
    public function scopeVerified($query)
    {
        return $query->where('verified', true);
    }

    /**
     * Scope to filter by available guides
     */
    public function scopeAvailable($query)
    {
        return $query->where('available', true);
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

    /**
     * Scope to filter by price range
     */
    public function scopeByPriceRange($query, $min = null, $max = null)
    {
        if ($min) {
            $query->where('hourly_rate', '>=', $min);
        }
        if ($max) {
            $query->where('hourly_rate', '<=', $max);
        }
        return $query;
    }
}
