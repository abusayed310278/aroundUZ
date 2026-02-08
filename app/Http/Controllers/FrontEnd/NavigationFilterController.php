<?php

namespace App\Http\Controllers\FrontEnd;

use App\Models\Agency;
use App\Models\Guide;
use App\Models\PriceRange;
use Illuminate\Http\Request;

class NavigationFilterController extends Controller
{
    /**
     * Handle AJAX filter request
     */
    public function filterResults(Request $request)
    {
        $tab = $request->input('tab', 'guides');
        $cityId = $request->input('city_id');
        $languageId = $request->input('language_id');
        $priceRangeId = $request->input('price_range_id');
        $rating = $request->input('rating');
        $sort = $request->input('sort', 'popular');
        $view = $request->input('view', 'grid');

        if ($tab === 'guides') {
            $results = $this->filterGuides($cityId, $languageId, $priceRangeId, $rating, $sort);

            // Choose card view based on grid/list
            $cardView = $view === 'list' ? 'frontend.sections.guide-list-card' : 'frontend.sections.guide-card';

            // Render guides
            $html = '';
            foreach ($results as $guide) {
                $html .= view($cardView, ['guide' => $guide])->render();
            }

        } else {
            $results = $this->filterAgencies($cityId, $languageId, $priceRangeId, $rating, $sort);

            // Choose card view based on grid/list
            $cardView = $view === 'list' ? 'frontend.sections.agency-list-card' : 'frontend.sections.agency-card';

            // Render agencies
            $html = '';
            foreach ($results as $agency) {
                // Transform agency to card format (same as your existing code)
                $agencyCard = [
                    'id' => $agency->id,
                    'name' => $agency->name,
                    'title' => $agency->type ?? 'Travel Agency',
                    'location' => $agency->location ?? ($agency->city->name ?? 'Uzbekistan'),
                    'image' => \App\Helpers\ImageHelper::getCoverImageUrl($agency->cover_image),
                    'avatar' => \App\Helpers\ImageHelper::getLogoUrl($agency->logo ?? null, $agency->name),
                    'rating' => round($agency->rating, 1),
                    'reviews' => $agency->reviews_count,
                    'consultation_fee' => number_format($agency->tours_completed, 0),
                    'status' => $agency->status ?? 'available',
                    'description' => \Illuminate\Support\Str::limit($agency->description ?? 'Professional travel agency', 150),
                    'tags' => $agency->specializations->take(4)->pluck('name')->toArray(),
                    'specialties' => [
                        ['icon' => 'building', 'text' => $agency->type ?? 'Agency'],
                        ['icon' => 'users', 'text' => $agency->tours_completed . '+ Tours'],
                        ['icon' => 'calendar', 'text' => 'Since ' . ($agency->established ?? date('Y'))],
                        ['icon' => 'language', 'text' => $agency->languages->count() . ' Languages']
                    ],
                    'favorite' => false
                ];

                $html .= view($cardView, ['agency' => $agencyCard])->render();
            }
        }

        // If no results, show empty state
        if ($results->isEmpty()) {
            $html = view('frontend.sections.empty-state', [
                'tab' => $tab,
                'icon' => $tab === 'guides' ? 'user-tie' : 'building',
                'title' => 'No ' . ucfirst($tab) . ' Found',
                'message' => 'Try adjusting your filters'
            ])->render();
        }

        return response()->json([
            'success' => true,
            'html' => $html,
            'count' => $results->total(),
            'pagination' => $results->links()->render(),
            'view' => $view // Send view type back to frontend
        ]);
    }

    /**
     * Filter guides based on criteria
     */
    private function filterGuides($cityId, $languageId, $priceRangeId, $rating, $sort)
    {
        $query = Guide::query()
            ->with(['user', 'city', 'languages', 'specializations'])
            ->withCount('bookings')
            ->whereHas('user', function($q) {
                $q->where('status', 'active');
            });

        // City filter
        if ($cityId) {
            $query->where('city_id', $cityId);
        }

        // Language filter
        if ($languageId) {
            $query->whereHas('languages', function($q) use ($languageId) {
                $q->where('languages.id', $languageId);
            });
        }

        // Price range filter
        if ($priceRangeId) {
            $priceRange = PriceRange::find($priceRangeId);
            if ($priceRange) {
                $query->where(function($q) use ($priceRange) {
                    $q->where(function($subQ) use ($priceRange) {
                        $subQ->whereNotNull('hourly_rate')
                            ->where('hourly_rate', '>=', $priceRange->min_price);

                        if ($priceRange->max_price) {
                            $subQ->where('hourly_rate', '<=', $priceRange->max_price);
                        }
                    })->orWhere(function($subQ) use ($priceRange) {
                        $subQ->whereNotNull('daily_rate')
                            ->where('daily_rate', '>=', $priceRange->min_price);

                        if ($priceRange->max_price) {
                            $subQ->where('daily_rate', '<=', $priceRange->max_price);
                        }
                    });
                });
            }
        }

        // Rating filter
        if ($rating) {
            $query->where('rating', '>=', $rating);
        }

        // Sorting
        switch ($sort) {
            case 'rating':
                $query->orderBy('rating', 'desc');
                break;
            case 'price-low':
                $query->orderByRaw('COALESCE(hourly_rate, daily_rate) ASC');
                break;
            case 'price-high':
                $query->orderByRaw('COALESCE(hourly_rate, daily_rate) DESC');
                break;
            case 'newest':
                $query->orderBy('created_at', 'desc');
                break;
            case 'popular':
            default:
                $query->orderBy('bookings_count', 'desc')
                    ->orderBy('rating', 'desc');
                break;
        }

        return $query->paginate(12);
    }

    /**
     * Filter agencies based on criteria
     */
    private function filterAgencies($cityId, $languageId, $priceRangeId, $rating, $sort)
    {
        $query = Agency::query()
            ->with(['user', 'city', 'languages', 'specializations'])
            ->whereHas('user', function($q) {
                $q->where('status', 'active');
            });

        // City filter
        if ($cityId) {
            $query->where('city_id', $cityId);
        }

        // Language filter
        if ($languageId) {
            $query->whereHas('languages', function($q) use ($languageId) {
                $q->where('languages.id', $languageId);
            });
        }

        // Price range filter (agencies might have tour packages)
        if ($priceRangeId) {
            $priceRange = PriceRange::find($priceRangeId);
            if ($priceRange) {
                $query->whereHas('tourPackages', function($q) use ($priceRange) {
                    $q->where('price', '>=', $priceRange->min_price);

                    if ($priceRange->max_price) {
                        $q->where('price', '<=', $priceRange->max_price);
                    }
                });
            }
        }

        // Rating filter
        if ($rating) {
            $query->where('rating', '>=', $rating);
        }

        // Sorting
        switch ($sort) {
            case 'rating':
                $query->orderBy('rating', 'desc');
                break;
            case 'price-low':
                $query->orderBy('starting_price', 'asc');
                break;
            case 'price-high':
                $query->orderBy('starting_price', 'desc');
                break;
            case 'newest':
                $query->orderBy('created_at', 'desc');
                break;
            case 'popular':
            default:
                $query->orderBy('tours_completed', 'desc')
                    ->orderBy('rating', 'desc');
                break;
        }

        return $query->paginate(12);
    }
}
