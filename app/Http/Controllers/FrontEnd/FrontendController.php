<?php

namespace App\Http\Controllers\FrontEnd;

use App\Models\Agency;
use App\Models\BlogPost;
use App\Models\City;
use App\Models\Destination;
use App\Models\Guide;
use App\Models\HeroSetting;
use App\Models\Review;
use App\Models\ServiceType;
use App\Models\Testimonial;

class FrontendController extends Controller
{
    /**
     * Display the home page
     */
    public function index()
    {
        // Get latest 8 guides
        $latestGuides = Guide::with([
            'user',
            'languages',
            'specializations',
            'city'
        ])
            ->where('status', '!=', 'offline')
            ->whereHas('user', function($q) {
                $q->where('status', 'active');
            })
            ->orderBy('created_at', 'desc')
            ->take(8)
            ->get();

        // Get latest 8 agencies
        $latestAgencies = Agency::with([
            'user',
            'languages',
            'specializations',
            'city'
        ])
            ->where('status', '!=', 'offline')
            ->whereHas('user', function($q) {
                $q->where('status', 'active');
            })
            ->orderBy('created_at', 'desc')
            ->take(8)
            ->get();

        // Get top 8 agencies by rating and reviews
        $topAgencies = Agency::with([
            'user',
            'languages',
            'specializations',
            'city'
        ])
            ->where('status', '!=', 'offline')
            ->whereHas('user', function($q) {
                $q->where('status', 'active');
            })
            ->orderBy('rating', 'desc')
            ->orderBy('reviews_count', 'desc')
            ->take(8)
            ->get();

        // Get latest 6 blog posts for blog section
        $latestBlogs = BlogPost::with(['author', 'category', 'tags'])
            ->published()
            ->latest('published_at')
            ->take(6)
            ->get();

        // Get featured destinations (top 4 by guides+agencies count AND featured=1)
        $featuredDestinations = Destination::featured()
            ->popular()
            ->take(4)
            ->get();

        // Get active testimonials ordered by order_no
        $testimonials = Testimonial::active()
            ->ordered()
            ->get();


        // Get active hero setting
        $heroSetting = HeroSetting::getActive();

        //return $heroSetting->background_image;

        // Get active cities with images for dropdown
        $cities = City::active()
            ->get();

        // Get active service types ordered
        $serviceTypes = ServiceType::active()
            ->ordered()
            ->get();

        // Calculate stats
        $stats = [
            'guides_count' => Guide::whereHas('user', function($q) {
                $q->where('status', 'active');
            })->count(),

            'agencies_count' => Agency::whereHas('user', function($q) {
                $q->where('status', 'active');
            })->count(),

            'cities_count' => City::active()->count(),

            'average_rating' => Review::where('status', 'approved')
                    ->avg('rating') ?? 0,
        ];

        return view('frontend.pages.home', compact(
            'latestGuides',           // → guides-section.blade.php
            'latestAgencies',         // → agencies-section.blade.php
            'topAgencies',            // → top-agencies-section.blade.php
            'latestBlogs',            // → blog-section.blade.php (NEW)
            'featuredDestinations' ,   // → featured-destinations.blade.php (NEW)
            'testimonials',
            'heroSetting',
            'cities',
            'serviceTypes',
            'stats'
        ));
    }

    /**
     * Display destinations page
     */
    public function destinations()
    {
        return view('frontend.pages.destinations');
    }

    /**
     * Display about page
     */
    public function about()
    {
        return view('frontend.pages.about');
    }

    /**
     * Display contact page
     */
    public function contact()
    {
        return view('frontend.pages.contact');
    }
}
