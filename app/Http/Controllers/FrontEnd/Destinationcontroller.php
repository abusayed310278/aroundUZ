<?php

namespace App\Http\Controllers\FrontEnd;

use App\Models\Agency;
use App\Models\Destination;
use App\Models\Guide;
use Illuminate\Http\Request;

class DestinationController extends Controller
{
    /**
     * Get featured destinations for homepage (top 4)
     */


    /**
     * Show all destinations with filters
     */
    public function index(Request $request)
    {
        $query = Destination::query();

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('tagline', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        // Featured filter
        if ($request->filled('featured')) {
            $query->where('featured', true);
        }

        // Sorting
        $sort = $request->get('sort', 'popular');
        switch ($sort) {
            case 'popular':
                $query->orderByRaw('(guides_count + agencies_count) DESC');
                break;
            case 'newest':
                $query->latest();
                break;
            case 'name':
                $query->orderBy('name', 'asc');
                break;
            case 'guides':
                $query->orderBy('guides_count', 'desc');
                break;
            case 'agencies':
                $query->orderBy('agencies_count', 'desc');
                break;
            default:
                $query->orderByRaw('(guides_count + agencies_count) DESC');
        }

        $destinations = $query->paginate(12)->withQueryString();

        return view('frontend.pages.destinations.list', compact('destinations'));
    }

    /**
     * Show single destination
     */
    public function show($slug)
    {
        $destination = Destination::with('highlights')
            ->where('slug', $slug)
            ->firstOrFail();

        // Get guides in this destination
        $guides = Guide::where(function($query) use ($destination) {
            $query->where('location', 'like', '%' . $destination->name . '%')
                ->orWhereHas('city', function($q) use ($destination) {
                    $q->where('name', $destination->name);
                });
        })
            ->where('status', '!=', 'offline')
            ->whereHas('user', function($q) {
                $q->where('status', 'active');
            })
            ->with(['user', 'languages', 'specializations'])
            ->take(8)
            ->get();

       // return $guides;

        // Get agencies in this destination
        $agencies = Agency::where(function($query) use ($destination) {
            $query->where('location', 'like', '%' . $destination->name . '%')
                ->orWhereHas('city', function($q) use ($destination) {
                    $q->where('name', $destination->name);
                });
        })
            ->where('status', '!=', 'offline')
            ->whereHas('user', function($q) {
                $q->where('status', 'active');
            })
            ->with(['user', 'languages', 'specializations'])
            ->take(8)
            ->get();

        //return $agencies;
        return view('frontend.pages.destinations.index', compact('destination', 'guides', 'agencies'));
    }
}
