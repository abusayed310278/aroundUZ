<?php

namespace App\Http\Controllers\FrontEnd;

use App\Models\Agency;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AgencyController extends Controller
{
    /**
     * Display a listing of agencies
     */
    public function index(Request $request)
    {
        $query = Agency::with([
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

        // Filter by rating
        if ($request->filled('rating')) {
            $query->where('rating', '>=', $request->rating);
        }

        // Sorting
        switch ($request->get('sort', 'popular')) {
            case 'rating':
                $query->orderBy('rating', 'desc')
                    ->orderBy('reviews_count', 'desc');
                break;
            case 'newest':
                $query->orderBy('created_at', 'desc');
                break;
            default: // popular
                $query->orderBy('tours_completed', 'desc')
                    ->orderBy('rating', 'desc');
        }

        // Paginate results - 10 per page
        $agencies = $query->paginate(10);

        return view('frontend.pages.agency-details.list', compact('agencies'));
    }

    /**
     * Display the specified agency
     */
    public function show($id)
    {
        $agency = Agency::with([
            'user',
            'languages',
            'specializations',
            'socialAccounts.socialType',
            'teamMembers',
            'tourPackages' => function($query) {
                $query->where('status', 'active');
            },
            'galleryImages' => function($query) {
                $query->orderBy('order');
            },
            'city',
            'region',
            'country'
        ])->findOrFail($id);

        // Calculate real rating from reviews
        $reviewsData = DB::table('reviews')
            ->where('reviewable_type', 'App\\Models\\Agency')
            ->where('reviewable_id', $agency->id)
            ->where('status', 'approved')
            ->select(
                DB::raw('AVG(rating) as average_rating'),
                DB::raw('COUNT(*) as total_reviews')
            )
            ->first();

        $agency->rating = $reviewsData->average_rating ? round($reviewsData->average_rating, 1) : 0;
        $agency->reviews_count = $reviewsData->total_reviews ?? 0;

        // Get recent reviews with user info
        $reviews = DB::table('reviews')
            ->join('users', 'reviews.user_id', '=', 'users.id')
            ->leftJoin('bookings', 'reviews.booking_id', '=', 'bookings.id')
            ->where('reviews.reviewable_type', 'App\\Models\\Agency')
            ->where('reviews.reviewable_id', $agency->id)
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
        $galleryImages = $agency->galleryImages->map(function($image) {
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

        return view('frontend.pages.agency-details.index', compact('agency', 'reviews', 'galleryImages'));
    }
}
