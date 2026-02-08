<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\FrontEnd\Controller;
use App\Models\Agency;
use App\Models\Guide;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    /**
     * Main dashboard - redirects based on role
     */
    public function index()
    {
        $user = Auth::user();

        // Check if guide/agency needs to complete profile
        if ($user->hasRole('guide') || $user->hasRole('agency')) {
            if ($user->profile_completion_status === 'incomplete') {
                return redirect()->route('profile.complete.show');
            }
            if ($user->profile_completion_status === 'profile_filled') {
                return redirect()->route('profile.upload.show');
            }
            if ($user->profile_completion_status === 'pending_approval') {
                return redirect()->route('profile.awaiting.approval');
            }
        }

        // Role-based redirect
        if ($user->hasRole('admin')) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->hasRole('guide')) {
            return redirect()->route('guide.dashboard');
        } elseif ($user->hasRole('agency')) {
            return redirect()->route('agency.dashboard');
        }

        return redirect()->route('tourist.dashboard');
    }

    /**
     * Admin Dashboard
     */
    public function adminDashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'total_guides' => User::role('guide')->count(),
            'total_agencies' => User::role('agency')->count(),
            'total_tourists' => User::role('tourist')->count(),
            'pending_guides' => Guide::where('status', 'pending')->count(),
            'pending_agencies' => Agency::where('status', 'pending')->count(),
        ];

        return view('backend.dashboard.admin', compact('stats'));
    }

    /**
     * Tourist Dashboard
     */
    public function touristDashboard()
    {
        $user = Auth::user();

        $stats = [
            'total_bookings' => 0,
            'favorite_guides' => 0,
            'favorite_agencies' => 0,
            'reviews_given' => 0,
        ];

        return view('backend.dashboard.tourist', compact('stats', 'user'));
    }

    /**
     * Guide Dashboard
     */
    public function guideDashboard()
    {
        $user = Auth::user();
        $guide = $user->guide;

        // Check if approved
        if ($guide->status === 'pending') {
            return redirect()->route('profile.awaiting.approval')
                ->with('warning', 'Your profile is still pending approval.');
        }

        $stats = [
            'total_bookings' => $guide->tours_completed,
            'total_earnings' => 0,
            'average_rating' => $guide->rating,
            'total_reviews' => $guide->reviews_count,
            'profile_views' => 0,
            'upcoming_tours' => 0,
        ];

        return view('backend.dashboard.guide', compact('stats', 'user', 'guide'));
    }

    /**
     * Agency Dashboard
     */
    public function agencyDashboard()
    {
        $user = Auth::user();
        $agency = $user->agency;

        // Check if approved
        if ($agency->status === 'pending') {
            return redirect()->route('profile.awaiting.approval')
                ->with('warning', 'Your profile is still pending approval.');
        }

        $stats = [
            'total_packages' => 0,
            'total_bookings' => 0,
            'total_earnings' => 0,
            'average_rating' => $agency->rating,
            'team_members' => $agency->team_size,
            'active_packages' => 0,
        ];

        return view('backend.dashboard.agency', compact('stats', 'user', 'agency'));
    }
}
