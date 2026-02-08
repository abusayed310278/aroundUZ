<?php

namespace App\Http\Controllers\FrontEnd;

use App\Models\Agency;
use App\Models\CtaSectionIndicator;
use App\Models\CtaSectionSetting;
use App\Models\Guide;
use App\Models\Review;
use App\Models\User;

class CtaController extends Controller
{
    /**
     * Get CTA section data
     */
    public function getCtaData()
    {
        // Get CTA content from database
        $ctaSetting = CtaSectionSetting::getActive();

        // Get trust indicators from database
        $indicators = CtaSectionIndicator::getActive();

        // Get stats from existing tables
        $stats = $this->getStats();

        return [
            'setting' => $ctaSetting,
            'indicators' => $indicators,
            'stats' => $stats,
        ];
    }

    /**
     * Get statistics from database
     */
    private function getStats()
    {
        // Guides count (active only)
        $guidesCount = Guide::whereHas('user', function($q) {
            $q->where('status', 'active');
        })->count();

        // Agencies count (active only)
        $agenciesCount = Agency::whereHas('user', function($q) {
            $q->where('status', 'active');
        })->count();

        // Happy travelers count (all users)
        $travelersCount = User::count();

        // Average rating (from approved reviews)
        $averageRating = Review::where('status', 'approved')->avg('rating') ?? 4.9;

        return [
            'guides_count' => $guidesCount,
            'agencies_count' => $agenciesCount,
            'travelers_count' => $travelersCount,
            'average_rating' => round($averageRating, 1),
        ];
    }
}
