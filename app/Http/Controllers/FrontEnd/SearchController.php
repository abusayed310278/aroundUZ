<?php

namespace App\Http\Controllers\FrontEnd;

use App\Models\Agency;
use App\Models\City;
use App\Models\Guide;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    /**
     * Combined search results page
     *
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $keyword = $request->input('search', '');
        $cityCode = $request->input('city', '');
        $serviceType = $request->input('service', ''); // '', 'guides', 'agencies'

        // Get city object if city selected
        $selectedCity = null;
        if ($cityCode) {
            $selectedCity = City::where('code', $cityCode)
                ->orWhere('name', 'LIKE', $cityCode)
                ->first();
        }

        // Initialize queries
        $guidesQuery = Guide::with(['user', 'city', 'languages', 'specializations'])
            ->whereHas('user', function($q) {
                $q->where('status', 'active');
            });

        $agenciesQuery = Agency::with(['user', 'city', 'languages', 'specializations'])
            ->whereHas('user', function($q) {
                $q->where('status', 'active');
            });

        // Apply city filter
        if ($selectedCity) {
            $guidesQuery->where('city_id', $selectedCity->id);
            $agenciesQuery->where('city_id', $selectedCity->id);
        }

        // Apply keyword search
        if ($keyword) {
            // Search in guides
            $guidesQuery->where(function($q) use ($keyword) {
                $q->whereHas('user', function($query) use ($keyword) {
                    $query->where('name', 'LIKE', "%{$keyword}%");
                })
                    ->orWhere('title', 'LIKE', "%{$keyword}%")
                    ->orWhere('tagline', 'LIKE', "%{$keyword}%")
                    ->orWhere('description', 'LIKE', "%{$keyword}%")
                    ->orWhere('location', 'LIKE', "%{$keyword}%");
            });

            // Search in agencies
            $agenciesQuery->where(function($q) use ($keyword) {
                $q->where('name', 'LIKE', "%{$keyword}%")
                    ->orWhere('tagline', 'LIKE', "%{$keyword}%")
                    ->orWhere('description', 'LIKE', "%{$keyword}%")
                    ->orWhere('location', 'LIKE', "%{$keyword}%");
            });
        }

        // Determine what to fetch based on service type
        $guides = collect();
        $agencies = collect();

        if ($serviceType === 'guides') {
            // Only guides
            $guides = $guidesQuery->paginate(12);
            $guides->appends($request->except('page'));
        } elseif ($serviceType === 'agencies') {
            // Only agencies
            $agencies = $agenciesQuery->paginate(12);
            $agencies->appends($request->except('page'));
        } else {
            // Both (All Services)
            $guides = $guidesQuery->paginate(12, ['*'], 'guides_page');
            $guides->appends($request->except('guides_page'));

            $agencies = $agenciesQuery->paginate(12, ['*'], 'agencies_page');
            $agencies->appends($request->except('agencies_page'));
        }

        // Default active tab
        $activeTab = 'guides';
        if ($serviceType === 'agencies') {
            $activeTab = 'agencies';
        } elseif ($serviceType === '') {
            // All services - show guides tab if has guides, else agencies
            $activeTab = $guides->count() > 0 ? 'guides' : 'agencies';
        }

        return view('frontend.sections.search.index', compact(
            'guides',
            'agencies',
            'keyword',
            'cityCode',
            'serviceType',
            'selectedCity',
            'activeTab'
        ));
    }
}
