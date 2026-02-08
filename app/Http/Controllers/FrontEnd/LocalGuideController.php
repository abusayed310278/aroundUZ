<?php

namespace App\Http\Controllers\FrontEnd;

use App\Models\Guide;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LocalGuideController extends Controller
{
    /**
     * Display a listing of guides
     */
    public function index(Request $request)
    {
        $query = Guide::with([
            'user',
            'languages',
            'specializations',
            'city',
            'region',
            'country'
        ])
            ->where('status', '!=', 'offline')
            ->whereHas('user', function($q) {
                $q->where('status', 'active');
            });

        // Filter by location
        if ($request->filled('location')) {
            $query->where(function($q) use ($request) {
                $q->where('location', 'like', '%' . $request->location . '%')
                    ->orWhereHas('city', function($cityQuery) use ($request) {
                        $cityQuery->where('name', 'like', '%' . $request->location . '%');
                    });
            });
        }

        // Filter by language
        if ($request->filled('language')) {
            $query->whereHas('languages', function($q) use ($request) {
                $q->where('languages.id', $request->language);
            });
        }

        // Filter by specialization
        if ($request->filled('specialization')) {
            $query->whereHas('specializations', function($q) use ($request) {
                $q->where('specializations.id', $request->specialization);
            });
        }

        // Filter by price range
        if ($request->filled('min_price')) {
            $query->where('hourly_rate', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('hourly_rate', '<=', $request->max_price);
        }

        // Filter by rating
        if ($request->filled('rating')) {
            $query->where('rating', '>=', $request->rating);
        }

        // Sorting
        switch ($request->get('sort', 'popular')) {
            case 'rating':
                $query->orderBy('rating', 'desc');
                break;
            case 'price-low':
                $query->orderBy('hourly_rate', 'asc');
                break;
            case 'price-high':
                $query->orderBy('hourly_rate', 'desc');
                break;
            case 'newest':
                $query->orderBy('created_at', 'desc');
                break;
            default: // popular
                $query->orderBy('tours_completed', 'desc')
                    ->orderBy('rating', 'desc');
        }

        // Paginate results - 10 per page
        $guides = $query->paginate(10);

        //return $guides;

        return view('frontend.pages.local-guide.list', compact('guides'));
    }

    /**
     * Display the specified guide
     */
    public function show($id)
    {
        $guide = Guide::with([
            'user',
            'languages',
            'specializations',
            'socialAccounts.socialType',
            'certifications',
            'itineraries.stops',
            'itineraries.includes',
            'galleryImages' => function($query) {
                $query->orderBy('order');
            },
            'city',
            'region',
            'country'
        ])->findOrFail($id);

        // Calculate real rating from reviews
        $reviewsData = DB::table('reviews')
            ->where('reviewable_type', 'App\\Models\\Guide')
            ->where('reviewable_id', $guide->id)
            ->where('status', 'approved')
            ->select(
                DB::raw('AVG(rating) as average_rating'),
                DB::raw('COUNT(*) as total_reviews')
            )
            ->first();

        $guide->rating = $reviewsData->average_rating ? round($reviewsData->average_rating, 1) : 0;
        $guide->reviews_count = $reviewsData->total_reviews ?? 0;

        // Get recent reviews with user info
        $reviews = DB::table('reviews')
            ->join('users', 'reviews.user_id', '=', 'users.id')
            ->leftJoin('bookings', 'reviews.booking_id', '=', 'bookings.id')
            ->where('reviews.reviewable_type', 'App\\Models\\Guide')
            ->where('reviews.reviewable_id', $guide->id)
            ->where('reviews.status', 'approved')
            ->select(
                'reviews.*',
                'users.name as user_name',
                'users.avatar as user_avatar'
            )
            ->orderBy('reviews.created_at', 'desc')
            ->limit(10)
            ->get();

        // Get gallery images
        $galleryImages = $guide->galleryImages->map(function($image) {
            return asset('storage/' . $image->image_path);
        })->toArray();

        // If no gallery images, use placeholder images
        if (empty($galleryImages)) {
            $galleryImages = [
                'https://images.unsplash.com/photo-1596422846543-75c6fc197f07?w=1200',
                'https://images.unsplash.com/photo-1512632578888-169bbbc64f33?w=1200',
                'https://images.unsplash.com/photo-1585001793483-c5e7ebdb5a1e?w=1200',
                'https://images.unsplash.com/photo-1512453979798-5ea266f8880c?w=1200',
                'https://images.unsplash.com/photo-1564507592333-c60657eea523?w=1200',
                'https://images.unsplash.com/photo-1590523741831-ab7e8b8f9c7f?w=1200',
            ];
        }

        // Format services data
        $services = $this->getGuideServices($guide);

        // Format FAQ data
        $faqs = $this->getGuideFAQs();

        return view('frontend.pages.local-guide.index', compact('guide', 'reviews', 'galleryImages', 'services', 'faqs'));
    }

    /**
     * Get guide services (can be moved to database later)
     */
    private function getGuideServices($guide)
    {
        return [
            [
                'icon' => 'landmark',
                'title' => 'Historical Tours',
                'description' => 'Deep dive into ancient Silk Road history, architecture, and archaeological sites',
                'duration' => '2-8 hours',
                'price' => '$' . number_format($guide->hourly_rate, 0) . '/hour'
            ],
            [
                'icon' => 'camera',
                'title' => 'Photography Tours',
                'description' => 'Perfect angles and golden hour shots at iconic locations',
                'duration' => '3-6 hours',
                'price' => '$' . number_format($guide->hourly_rate + 5, 0) . '/hour'
            ],
            [
                'icon' => 'utensils',
                'title' => 'Food & Culture Tours',
                'description' => 'Explore local markets, traditional restaurants, and authentic Uzbek cuisine',
                'duration' => '3-5 hours',
                'price' => '$' . number_format($guide->hourly_rate + 10, 0) . '/hour'
            ],
            [
                'icon' => 'walking',
                'title' => 'Walking Tours',
                'description' => 'Leisurely walks through old city streets and hidden neighborhoods',
                'duration' => '2-4 hours',
                'price' => '$' . number_format($guide->hourly_rate - 5, 0) . '/hour'
            ],
            [
                'icon' => 'users',
                'title' => 'Custom Group Tours',
                'description' => 'Tailored experiences for families, groups, or special occasions',
                'duration' => 'Flexible',
                'price' => '$' . number_format($guide->daily_rate, 0) . '/day'
            ],
            [
                'icon' => 'certificate',
                'title' => 'Educational Tours',
                'description' => 'In-depth learning experiences for students and researchers',
                'duration' => 'Full day',
                'price' => '$' . number_format($guide->daily_rate - 30, 0) . '/day'
            ]
        ];
    }

    /**
     * Get guide FAQs (static for now)
     */
    private function getGuideFAQs()
    {
        return [
            [
                'question' => 'How do I book a tour with you?',
                'answer' => 'You can book directly through the booking form on this page, or contact me via WhatsApp, Telegram, or email. I recommend booking at least 2-3 days in advance to ensure availability.'
            ],
            [
                'question' => 'What languages do you speak?',
                'answer' => 'I speak multiple languages fluently. I can conduct tours in any of these languages.'
            ],
            [
                'question' => 'Can you customize tours?',
                'answer' => 'Absolutely! I specialize in creating personalized experiences. Just let me know your interests, pace, and any specific places you\'d like to visit, and I\'ll create a custom itinerary for you.'
            ],
            [
                'question' => 'What\'s your cancellation policy?',
                'answer' => 'Free cancellation up to 24 hours before the tour. Cancellations within 24 hours are subject to a 50% fee. No-shows are non-refundable.'
            ],
            [
                'question' => 'Do you provide transportation?',
                'answer' => 'Transportation can be arranged for full-day tours at an additional cost. For walking tours within the old city, no transportation is needed as everything is within walking distance.'
            ],
            [
                'question' => 'What should I bring on the tour?',
                'answer' => 'Comfortable walking shoes, sunscreen, hat, water bottle, and camera. For mosque visits, women should bring a headscarf. I\'ll provide bottled water during the tour.'
            ],
            [
                'question' => 'Are entrance fees included?',
                'answer' => 'Entrance fees are typically not included in the base price but can be added to your package. I\'ll let you know the total cost including all fees when you book.'
            ],
            [
                'question' => 'Can you accommodate dietary restrictions?',
                'answer' => 'Yes! If your tour includes meals or food tastings, please let me know about any dietary restrictions or allergies in advance, and I\'ll make sure to accommodate them.'
            ]
        ];
    }
}
