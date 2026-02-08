<?php

use App\Http\Controllers\Auth\FirebaseAuthController;
use App\Http\Controllers\Auth\ProfileCompletionController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Backend\AdminController;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\FrontEnd\AgencyController;
use App\Http\Controllers\FrontEnd\BlogController;
use App\Http\Controllers\FrontEnd\DestinationController;
use App\Http\Controllers\FrontEnd\FrontendController;
use App\Http\Controllers\FrontEnd\LocalGuideController;
use App\Http\Controllers\FrontEnd\NavigationFilterController;
use App\Http\Controllers\FrontEnd\ReviewController;
use App\Http\Controllers\FrontEnd\SearchController;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| Frontend Routes (Public)
|--------------------------------------------------------------------------
*/

// Home page with latest guides, agencies, blogs and destinations
Route::get('/', [FrontendController::class, 'index'])->name('home');

// Other frontend sections
//Route::get('/destinations-page', [FrontendController::class, 'destinations'])->name('destinations.page');
/*Route::get('/destinations', [FrontendController::class, 'destinations'])->name('destinations');*/

/*Route::get('/destinations', [FrontendController::class, 'destinations'])->name('destinations');*/

Route::get('/destinations', [DestinationController::class, 'index'])->name('destinations.index');
Route::get('/about', [FrontendController::class, 'about'])->name('about');
Route::get('/contact', [FrontendController::class, 'contact'])->name('contact');

// Dynamic Guide Routes
Route::get('/guides', [LocalGuideController::class, 'index'])->name('guides');
Route::get('/guide/{id}', [LocalGuideController::class, 'show'])->name('guide.show');

// Dynamic Agency Routes
Route::get('/agencies', [AgencyController::class, 'index'])->name('agencies');
Route::get('/agency/{id}', [AgencyController::class, 'show'])->name('agency.show');

// Blog Routes
Route::get('/blogs', [BlogController::class, 'index'])->name('blogs.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blogs.show');
Route::get('/blogs/load-more', [BlogController::class, 'loadMore'])->name('blogs.loadMore');

// Destination Routes
/*Route::get('/destinations', [DestinationController::class, 'index'])->name('destinations.index');*/
Route::get('/destination/{slug}', [DestinationController::class, 'show'])->name('destinations.show');


# 3. Add route
Route::get('/filter/results', [NavigationFilterController::class, 'filterResults'])->name('filter.results');



Route::get('/search', [SearchController::class, 'index'])->name('search');

// ========================================
// EMAIL VERIFICATION ROUTES (NEW)
// ========================================

// Send email verification link (AJAX)
Route::post('/api/send-email-verification', [RegisterController::class, 'sendEmailVerificationLink'])
    ->name('api.send.email.verification');

// Verify email link (user clicks from Gmail)
Route::get('/verify-email/{token}', [RegisterController::class, 'verifyEmailLink'])
    ->name('verify.email.link');

// ========================================
// EXISTING ROUTES (keep as is)
// ========================================

// Registration Routes
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
});

// ✅ CORRECT - AJAX routes OUTSIDE middleware (but still need auth manually in method)
Route::middleware(['auth'])->group(function () {  // ← Only 'auth', remove 'verified'
    Route::get('/api/regions/{country}', [ProfileCompletionController::class, 'getRegions'])
        ->name('api.regions');
    Route::get('/api/cities/{region}', [ProfileCompletionController::class, 'getCities'])
        ->name('api.cities');
});

// Profile Completion Routes (Guide/Agency)
Route::middleware(['auth'])->group(function () {

    // Step 2: Additional Info
    Route::get('/profile/complete', [ProfileCompletionController::class, 'showCompleteProfile'])
        ->name('profile.complete.show');
    Route::post('/profile/complete', [ProfileCompletionController::class, 'storeCompleteProfile'])
        ->name('profile.complete.store');

    // Step 3: Upload Photos
    Route::get('/profile/upload', [ProfileCompletionController::class, 'showUploadPhotos'])
        ->name('profile.upload.show');
    Route::post('/profile/upload', [ProfileCompletionController::class, 'storeUploadPhotos'])
        ->name('profile.upload.store');

    // Awaiting Approval Page
    Route::get('/profile/awaiting-approval', [ProfileCompletionController::class, 'showAwaitingApproval'])
        ->name('profile.awaiting.approval');

    //Profile Edit
    Route::get('/profile/edit', [ProfileCompletionController::class, 'edit'])
        ->name('profile.edit');

    Route::post('/profile/update/basic', [ProfileCompletionController::class, 'updateBasic'])
        ->name('profile.update.basic');

    Route::post('/profile/update/professional', [ProfileCompletionController::class, 'updateProfessional'])
        ->name('profile.update.professional');

    Route::post('/profile/update/photos', [ProfileCompletionController::class, 'updatePhotos'])
        ->name('profile.update.photos');

    Route::post('/profile/update/password', [ProfileCompletionController::class, 'updatePassword'])
        ->name('profile.update.password');
});

// Firebase Phone Verification API Routes
Route::post('/api/firebase/verify-phone', [FirebaseAuthController::class, 'verifyPhone'])
    ->name('firebase.verify.phone');
Route::post('/api/check-email', [FirebaseAuthController::class, 'checkEmail'])
    ->name('api.check.email');
Route::post('/api/check-phone', [FirebaseAuthController::class, 'checkPhone'])
    ->name('api.check.phone');

/*
|--------------------------------------------------------------------------
| Backend Dashboard Routes (Authenticated + Verified + Active Status)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified', 'status.active'])->group(function () {

    // Main Dashboard (role-based redirect handled in DashboardController)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Role-specific Dashboards
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])
        ->name('admin.dashboard')->middleware('role:admin');

    Route::get('/tourist/dashboard', [DashboardController::class, 'touristDashboard'])
        ->name('tourist.dashboard')->middleware('role:tourist');

    Route::get('/guide/dashboard', [DashboardController::class, 'guideDashboard'])
        ->name('guide.dashboard')->middleware('role:guide');

    Route::get('/agency/dashboard', [DashboardController::class, 'agencyDashboard'])
        ->name('agency.dashboard')->middleware('role:agency');

    /*
    |--------------------------------------------------------------------------
    | Admin Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {

        // User Management
        Route::get('/users', [AdminController::class, 'users'])->name('users.index');
        Route::get('/users/tourists', [AdminController::class, 'tourists'])->name('users.tourists');
        Route::get('/users/guides', [AdminController::class, 'guides'])->name('users.guides');
        Route::get('/users/agencies', [AdminController::class, 'agencies'])->name('users.agencies');
        Route::get('/users/{user}', [AdminController::class, 'userShow'])->name('users.show');
        Route::patch('/users/{user}/status', [AdminController::class, 'userUpdateStatus'])->name('users.update-status');

        // Verification / Approvals
        Route::get('/verifications/guides', [AdminController::class, 'pendingGuides'])->name('verifications.guides');
        Route::get('/verifications/agencies', [AdminController::class, 'pendingAgencies'])->name('verifications.agencies');
        Route::get('/verifications/guides/{guide}', [AdminController::class, 'guideReview'])->name('verifications.guide-review');
        Route::get('/verifications/agencies/{agency}', [AdminController::class, 'agencyReview'])->name('verifications.agency-review');
        Route::post('/verifications/guides/{guide}/approve', [AdminController::class, 'approveGuide'])->name('verifications.guide-approve');
        Route::post('/verifications/guides/{guide}/reject', [AdminController::class, 'rejectGuide'])->name('verifications.guide-reject');
        Route::post('/verifications/agencies/{agency}/approve', [AdminController::class, 'approveAgency'])->name('verifications.agency-approve');
        Route::post('/verifications/agencies/{agency}/reject', [AdminController::class, 'rejectAgency'])->name('verifications.agency-reject');

        // Bookings
        Route::get('/bookings', [AdminController::class, 'bookings'])->name('bookings.index');
        Route::get('/bookings/{booking}', [AdminController::class, 'bookingShow'])->name('bookings.show');

        // Reviews
        Route::get('/reviews', [AdminController::class, 'reviews'])->name('reviews.index');
        Route::post('/reviews/{review}/approve', [AdminController::class, 'approveReview'])->name('reviews.approve');
        Route::post('/reviews/{review}/reject', [AdminController::class, 'rejectReview'])->name('reviews.reject');

        // Blog Management
        Route::get('/blogs', [AdminController::class, 'blogs'])->name('blogs.index');
        Route::get('/blogs/pending', [AdminController::class, 'pendingBlogs'])->name('blogs.pending');
        Route::get('/blogs/{post}', [AdminController::class, 'blogShow'])->name('blogs.show');
        Route::post('/blogs/{post}/approve', [AdminController::class, 'approveBlog'])->name('blogs.approve');
        Route::post('/blogs/{post}/reject', [AdminController::class, 'rejectBlog'])->name('blogs.reject');
        Route::post('/blogs/{post}/toggle-featured', [AdminController::class, 'toggleBlogFeatured'])->name('blogs.toggle-featured');

        // Subscriptions
        Route::get('/subscriptions', [AdminController::class, 'subscriptions'])->name('subscriptions.index');
        Route::get('/subscriptions/users', [AdminController::class, 'userSubscriptions'])->name('subscriptions.users');

        // Destinations
        Route::get('/destinations', [AdminController::class, 'destinations'])->name('destinations.index');
        Route::get('/destinations/create', [AdminController::class, 'destinationCreate'])->name('destinations.create');
        Route::post('/destinations', [AdminController::class, 'destinationStore'])->name('destinations.store');
        Route::get('/destinations/{destination}/edit', [AdminController::class, 'destinationEdit'])->name('destinations.edit');
        Route::put('/destinations/{destination}', [AdminController::class, 'destinationUpdate'])->name('destinations.update');
        Route::delete('/destinations/{destination}', [AdminController::class, 'destinationDestroy'])->name('destinations.destroy');

        // Settings
        Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
        Route::post('/settings', [AdminController::class, 'settingsUpdate'])->name('settings.update');
    });

    /*
    |--------------------------------------------------------------------------
    | Tourist Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:tourist'])->prefix('tourist')->name('tourist.')->group(function () {
        // Bookings
        Route::get('/bookings', function () {
            return 'Tourist: My Bookings';
        })->name('bookings.index');

        // Favorites
        Route::get('/favorites/guides', function () {
            return 'Tourist: Favorite Guides';
        })->name('favorites.guides');

        Route::get('/favorites/agencies', function () {
            return 'Tourist: Favorite Agencies';
        })->name('favorites.agencies');

        // Messages
        Route::get('/messages', function () {
            return 'Tourist: Messages';
        })->name('messages.index');

        // Reviews
        Route::get('/reviews', function () {
            return 'Tourist: My Reviews';
        })->name('reviews.index');

        // My Blogs
        Route::get('/blogs', function () {
            return 'Tourist: My Blog Posts';
        })->name('blogs.index');
    });

    /*
    |--------------------------------------------------------------------------
    | Guide Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:guide'])->prefix('guide')->name('guide.')->group(function () {
        // Profile Management
        Route::get('/profile', function () {
            return 'Guide: My Profile';
        })->name('profile.index');

        // Bookings
        Route::get('/bookings', function () {
            return 'Guide: My Bookings';
        })->name('bookings.index');

        // Reviews
        Route::get('/reviews', function () {
            return 'Guide: My Reviews';
        })->name('reviews.index');

        // Availability Calendar
        Route::get('/availability', function () {
            return 'Guide: Availability Calendar';
        })->name('availability.index');

        // Earnings
        Route::get('/earnings', function () {
            return 'Guide: Earnings & Payments';
        })->name('earnings.index');

        // My Blogs
        Route::get('/blogs', function () {
            return 'Guide: My Blog Posts';
        })->name('blogs.index');
    });

    /*
    |--------------------------------------------------------------------------
    | Agency Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:agency'])->prefix('agency')->name('agency.')->group(function () {
        // Company Profile
        Route::get('/profile', function () {
            return 'Agency: Company Profile';
        })->name('profile.index');

        // Tour Packages
        Route::get('/packages', function () {
            return 'Agency: Tour Packages';
        })->name('packages.index');

        // Team Members
        Route::get('/team', function () {
            return 'Agency: Team Members';
        })->name('team.index');

        // Bookings
        Route::get('/bookings', function () {
            return 'Agency: My Bookings';
        })->name('bookings.index');

        // Reviews
        Route::get('/reviews', function () {
            return 'Agency: My Reviews';
        })->name('reviews.index');

        // Earnings
        Route::get('/earnings', function () {
            return 'Agency: Earnings & Payments';
        })->name('earnings.index');

        // My Blogs
        Route::get('/blogs', function () {
            return 'Agency: My Blog Posts';
        })->name('blogs.index');
    });


    Route::post('/blog/{slug}/like', [BlogController::class, 'like'])->name('blogs.like');
    Route::post('/blog/{slug}/comment', [BlogController::class, 'comment'])->name('blogs.comment');
    Route::post('/blog/comment/{id}/like', [BlogController::class, 'likeComment'])->name('blogs.comment.like');
    Route::post('/blog/comment/{id}/reply', [BlogController::class, 'replyComment'])->name('blogs.comment.reply');





    Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');

// For tourists to get list of guides/agencies to review
    Route::get('/reviews/guides', [ReviewController::class, 'getGuidesForReview'])->name('reviews.guides');
    Route::get('/reviews/agencies', [ReviewController::class, 'getAgenciesForReview'])->name('reviews.agencies');




});

/*
|--------------------------------------------------------------------------
| Helper Route for Dynamic Cities (for dropdowns)
|--------------------------------------------------------------------------
*/
Route::get('/get-cities/{region_id}', function ($region_id) {
    $cities = \App\Models\City::where('region_id', $region_id)
        ->where('is_active', true)
        ->orderBy('name')
        ->get(['id', 'name']);
    return response()->json($cities);
});

// Auth routes (provided by Breeze)
require __DIR__.'/auth.php';
