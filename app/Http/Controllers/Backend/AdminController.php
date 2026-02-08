<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\FrontEnd\Controller;
use App\Models\Agency;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\Booking;
use App\Models\Destination;
use App\Models\Guide;
use App\Models\Payment;
use App\Models\Review;
use App\Models\SiteSetting;
use App\Models\SubscriptionPlan;
use App\Models\User;
use App\Models\UserSubscription;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified', 'status.active', 'role:admin']);
    }

    // =============================================
    // DASHBOARD
    // =============================================

    public function dashboard()
    {
        $stats = [
            'total_users'          => User::count(),
            'total_guides'         => User::role('guide')->count(),
            'total_agencies'       => User::role('agency')->count(),
            'total_tourists'       => User::role('tourist')->count(),
            'pending_guides'       => Guide::where('status', 'pending')->count(),
            'pending_agencies'     => Agency::where('status', 'pending')->count(),
            'total_bookings'       => Booking::count(),
            'pending_bookings'     => Booking::where('status', 'pending')->count(),
            'total_revenue'        => Payment::where('status', 'completed')->sum('amount'),
            'monthly_revenue'      => Payment::where('status', 'completed')
                                        ->where('paid_at', '>=', Carbon::now()->subDays(30))->sum('amount'),
            'pending_reviews'      => Review::where('status', 'pending')->count(),
            'pending_blogs'        => BlogPost::where('status', 'pending')->count(),
            'new_users_month'      => User::where('created_at', '>=', Carbon::now()->subDays(30))->count(),
            'active_subscriptions' => UserSubscription::where('status', 'active')->count(),
        ];

        $recentUsers = User::latest()->take(10)->get();
        $recentBookings = Booking::with(['user', 'bookable'])->latest()->take(5)->get();
        $recentReviews = Review::with(['user', 'reviewable'])->latest()->take(5)->get();
        $pendingGuides = Guide::where('status', 'pending')->with('user')->latest()->take(5)->get();
        $pendingAgencies = Agency::where('status', 'pending')->with('user')->latest()->take(5)->get();

        return view('backend.admin.dashboard', compact(
            'stats', 'recentUsers', 'recentBookings', 'recentReviews',
            'pendingGuides', 'pendingAgencies'
        ));
    }

    // =============================================
    // USER MANAGEMENT
    // =============================================

    public function users(Request $request)
    {
        $query = User::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->role($request->role);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $users = $query->latest()->paginate(20)->withQueryString();

        return view('backend.admin.users.index', compact('users'));
    }

    public function tourists(Request $request)
    {
        $query = User::role('tourist');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $users = $query->latest()->paginate(20)->withQueryString();

        return view('backend.admin.users.tourists', compact('users'));
    }

    public function guides(Request $request)
    {
        $query = User::role('guide')->with(['guide', 'guide.city', 'guide.region']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $users = $query->latest()->paginate(20)->withQueryString();

        return view('backend.admin.users.guides', compact('users'));
    }

    public function agencies(Request $request)
    {
        $query = User::role('agency')->with(['agency', 'agency.city', 'agency.region']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $users = $query->latest()->paginate(20)->withQueryString();

        return view('backend.admin.users.agencies', compact('users'));
    }

    public function userShow(User $user)
    {
        $user->load(['guide', 'agency', 'guide.languages', 'guide.specializations',
                      'guide.city', 'guide.region', 'guide.country',
                      'agency.languages', 'agency.specializations',
                      'agency.city', 'agency.region', 'agency.country']);

        return view('backend.admin.users.show', compact('user'));
    }

    public function userUpdateStatus(Request $request, User $user)
    {
        $request->validate(['status' => 'required|in:active,inactive,suspended']);

        $user->update(['status' => $request->status]);

        if ($request->status === 'suspended') {
            if ($user->hasRole('guide') && $user->guide) {
                $user->guide->update(['status' => 'offline']);
            }
            if ($user->hasRole('agency') && $user->agency) {
                $user->agency->update(['status' => 'offline']);
            }
        }

        return back()->with('success', "User status updated to {$request->status}.");
    }

    // =============================================
    // VERIFICATIONS / APPROVALS
    // =============================================

    public function pendingGuides()
    {
        $guides = Guide::where('status', 'pending')
            ->with(['user', 'city', 'region', 'country', 'languages', 'specializations'])
            ->latest()
            ->paginate(15);

        return view('backend.admin.verifications.guides', compact('guides'));
    }

    public function pendingAgencies()
    {
        $agencies = Agency::where('status', 'pending')
            ->with(['user', 'city', 'region', 'country', 'languages', 'specializations'])
            ->latest()
            ->paginate(15);

        return view('backend.admin.verifications.agencies', compact('agencies'));
    }

    public function guideReview(Guide $guide)
    {
        $guide->load(['user', 'city', 'region', 'country', 'languages', 'specializations',
                       'certifications', 'galleryImages']);

        return view('backend.admin.verifications.guide-review', compact('guide'));
    }

    public function agencyReview(Agency $agency)
    {
        $agency->load(['user', 'city', 'region', 'country', 'languages', 'specializations',
                        'teamMembers', 'galleryImages']);

        return view('backend.admin.verifications.agency-review', compact('agency'));
    }

    public function approveGuide(Guide $guide)
    {
        $guide->update([
            'status'   => 'online',
            'verified' => true,
        ]);
        $guide->user->update([
            'status'                    => 'active',
            'profile_completion_status' => 'completed',
        ]);

        Log::info('Guide approved', ['guide_id' => $guide->id, 'admin_id' => Auth::id()]);

        return back()->with('success', "Guide {$guide->user->name} has been approved.");
    }

    public function rejectGuide(Request $request, Guide $guide)
    {
        $request->validate(['rejection_reason' => 'required|string|max:500']);

        $guide->update(['status' => 'offline']);
        $guide->user->update(['profile_completion_status' => 'rejected']);

        Log::info('Guide rejected', ['guide_id' => $guide->id, 'reason' => $request->rejection_reason]);

        return back()->with('success', "Guide {$guide->user->name} has been rejected.");
    }

    public function approveAgency(Agency $agency)
    {
        $agency->update([
            'status'   => 'online',
            'verified' => true,
        ]);
        $agency->user->update([
            'status'                    => 'active',
            'profile_completion_status' => 'completed',
        ]);

        Log::info('Agency approved', ['agency_id' => $agency->id, 'admin_id' => Auth::id()]);

        return back()->with('success', "Agency {$agency->name} has been approved.");
    }

    public function rejectAgency(Request $request, Agency $agency)
    {
        $request->validate(['rejection_reason' => 'required|string|max:500']);

        $agency->update(['status' => 'offline']);
        $agency->user->update(['profile_completion_status' => 'rejected']);

        Log::info('Agency rejected', ['agency_id' => $agency->id, 'reason' => $request->rejection_reason]);

        return back()->with('success', "Agency {$agency->name} has been rejected.");
    }

    // =============================================
    // BOOKINGS
    // =============================================

    public function bookings(Request $request)
    {
        $query = Booking::with(['user', 'bookable']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }
        if ($request->filled('search')) {
            $query->whereHas('user', fn($q) => $q->where('name', 'like', "%{$request->search}%"));
        }
        if ($request->filled('date_from')) {
            $query->where('tour_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('tour_date', '<=', $request->date_to);
        }

        $bookings = $query->latest()->paginate(20)->withQueryString();

        $bookingStats = [
            'total'     => Booking::count(),
            'pending'   => Booking::where('status', 'pending')->count(),
            'confirmed' => Booking::where('status', 'confirmed')->count(),
            'completed' => Booking::where('status', 'completed')->count(),
            'cancelled' => Booking::where('status', 'cancelled')->count(),
        ];

        return view('backend.admin.bookings.index', compact('bookings', 'bookingStats'));
    }

    public function bookingShow(Booking $booking)
    {
        $booking->load(['user', 'bookable', 'reviews', 'messages']);

        return view('backend.admin.bookings.show', compact('booking'));
    }

    // =============================================
    // REVIEWS
    // =============================================

    public function reviews(Request $request)
    {
        $query = Review::with(['user', 'reviewable']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('rating')) {
            $query->where('rating', $request->rating);
        }

        $reviews = $query->latest()->paginate(20)->withQueryString();

        $reviewStats = [
            'total'    => Review::count(),
            'pending'  => Review::where('status', 'pending')->count(),
            'approved' => Review::where('status', 'approved')->count(),
            'rejected' => Review::where('status', 'rejected')->count(),
        ];

        return view('backend.admin.reviews.index', compact('reviews', 'reviewStats'));
    }

    public function approveReview(Review $review)
    {
        $review->update(['status' => 'approved']);
        return back()->with('success', 'Review approved successfully.');
    }

    public function rejectReview(Review $review)
    {
        $review->update(['status' => 'rejected']);
        return back()->with('success', 'Review rejected.');
    }

    // =============================================
    // BLOGS
    // =============================================

    public function blogs(Request $request)
    {
        $query = BlogPost::with(['author', 'category']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }
        if ($request->filled('search')) {
            $query->where('title', 'like', "%{$request->search}%");
        }

        $posts = $query->latest()->paginate(20)->withQueryString();
        $categories = BlogCategory::orderBy('name')->get();

        return view('backend.admin.blogs.index', compact('posts', 'categories'));
    }

    public function pendingBlogs()
    {
        $posts = BlogPost::where('status', 'pending')
            ->with(['author', 'category'])
            ->latest()
            ->paginate(20);

        return view('backend.admin.blogs.pending', compact('posts'));
    }

    public function blogShow(BlogPost $post)
    {
        $post->load(['author', 'category', 'tags', 'images', 'comments']);

        return view('backend.admin.blogs.show', compact('post'));
    }

    public function approveBlog(BlogPost $post)
    {
        $post->update([
            'status'       => 'approved',
            'approved_by'  => Auth::id(),
            'approved_at'  => now(),
            'published_at' => now(),
        ]);

        return back()->with('success', 'Blog post approved and published.');
    }

    public function rejectBlog(Request $request, BlogPost $post)
    {
        $request->validate(['rejection_reason' => 'required|string|max:500']);

        $post->update([
            'status'           => 'rejected',
            'rejection_reason' => $request->rejection_reason,
        ]);

        return back()->with('success', 'Blog post rejected.');
    }

    public function toggleBlogFeatured(BlogPost $post)
    {
        $post->update(['featured' => !$post->featured]);
        return back()->with('success', 'Featured status updated.');
    }

    // =============================================
    // SUBSCRIPTIONS
    // =============================================

    public function subscriptions()
    {
        $plans = SubscriptionPlan::withCount('subscriptions')->orderBy('order')->get();
        $activeSubscriptions = UserSubscription::where('status', 'active')->count();
        $totalRevenue = Payment::where('status', 'completed')->sum('amount');

        return view('backend.admin.subscriptions.index', compact('plans', 'activeSubscriptions', 'totalRevenue'));
    }

    public function userSubscriptions(Request $request)
    {
        $query = UserSubscription::with(['user', 'subscriptionPlan']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('plan')) {
            $query->where('subscription_plan_id', $request->plan);
        }

        $subscriptions = $query->latest()->paginate(20)->withQueryString();
        $plans = SubscriptionPlan::all();

        return view('backend.admin.subscriptions.user-subscriptions', compact('subscriptions', 'plans'));
    }

    // =============================================
    // DESTINATIONS
    // =============================================

    public function destinations()
    {
        $destinations = Destination::orderBy('order')->paginate(20);

        return view('backend.admin.destinations.index', compact('destinations'));
    }

    public function destinationCreate()
    {
        return view('backend.admin.destinations.create');
    }

    public function destinationStore(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'slug'        => 'required|string|max:255|unique:destinations,slug',
            'tagline'     => 'nullable|string|max:255',
            'description' => 'required|string',
            'image'       => 'nullable|image|max:2048',
            'featured'    => 'nullable|boolean',
            'order'       => 'nullable|integer|min:0',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('destinations', 'public');
        }

        $validated['featured'] = $request->boolean('featured');
        $validated['order'] = $validated['order'] ?? 0;

        Destination::create($validated);

        return redirect()->route('admin.destinations.index')->with('success', 'Destination created successfully.');
    }

    public function destinationEdit(Destination $destination)
    {
        $destination->load('highlights');

        return view('backend.admin.destinations.edit', compact('destination'));
    }

    public function destinationUpdate(Request $request, Destination $destination)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'slug'        => 'required|string|max:255|unique:destinations,slug,' . $destination->id,
            'tagline'     => 'nullable|string|max:255',
            'description' => 'required|string',
            'image'       => 'nullable|image|max:2048',
            'featured'    => 'nullable|boolean',
            'order'       => 'nullable|integer|min:0',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('destinations', 'public');
        } else {
            unset($validated['image']);
        }

        $validated['featured'] = $request->boolean('featured');
        $validated['order'] = $validated['order'] ?? 0;

        $destination->update($validated);

        return redirect()->route('admin.destinations.index')->with('success', 'Destination updated successfully.');
    }

    public function destinationDestroy(Destination $destination)
    {
        $destination->highlights()->delete();
        $destination->delete();

        return redirect()->route('admin.destinations.index')->with('success', 'Destination deleted.');
    }

    // =============================================
    // SETTINGS
    // =============================================

    public function settings()
    {
        $settings = SiteSetting::pluck('value', 'key')->toArray();

        return view('backend.admin.settings.index', compact('settings'));
    }

    public function settingsUpdate(Request $request)
    {
        $keys = [
            'site_name', 'site_tagline', 'site_email', 'site_phone',
            'site_address', 'facebook_url', 'instagram_url', 'twitter_url',
            'youtube_url', 'telegram_url', 'meta_description', 'meta_keywords',
            'google_analytics_id', 'footer_text',
        ];

        foreach ($keys as $key) {
            if ($request->has($key)) {
                SiteSetting::updateOrCreate(
                    ['key' => $key],
                    ['value' => $request->input($key)]
                );
            }
        }

        return back()->with('success', 'Settings updated successfully.');
    }
}
