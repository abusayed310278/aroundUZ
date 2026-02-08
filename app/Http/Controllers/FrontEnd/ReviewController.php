<?php

namespace App\Http\Controllers\FrontEnd;

use App\Helpers\ImageHelper;
use App\Models\Agency;
use App\Models\Guide;
use App\Models\Review;
use App\Models\ReviewImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;

class ReviewController extends Controller
{
    /**
     * Get approved reviews for homepage reviews
     */
    public function getApprovedReviews()
    {
        return Review::with(['user', 'images'])
            ->where('status', 'approved')
            ->latest()
            ->get();
    }

    /**
     * Store a new review (authenticated users only)
     */
    public function store(Request $request)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Please login to submit a review'
            ], 401);
        }

        try {
            $user = Auth::user();

            // Check if user has allowed role (Spatie)
            if (!$user->hasAnyRole(['tourist', 'guide', 'agency'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'You do not have permission to submit reviews'
                ], 403);
            }

            // Validation rules
            $rules = [
                'rating' => 'required|integer|min:1|max:5',
                'title' => 'nullable|string|max:255',
                'review' => 'required|string|min:10|max:1000',
                'tour_type' => 'nullable|string|max:255',
                'image' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048'
            ];

            // Add reviewable_type and reviewable_id validation for tourists
            if ($user->hasRole('tourist')) {
                $rules['reviewable_type'] = 'required|in:guide,agency';
                $rules['reviewable_id'] = 'required|integer';
            }

            $request->validate($rules);

            // Determine reviewable_type and reviewable_id
            $reviewableType = null;
            $reviewableId = null;

            if ($user->hasRole('tourist')) {
                // Tourist reviews Guide or Agency
                if ($request->reviewable_type === 'guide') {
                    $guide = Guide::findOrFail($request->reviewable_id);
                    $reviewableType = 'App\Models\Guide';
                    $reviewableId = $guide->id;
                } elseif ($request->reviewable_type === 'agency') {
                    $agency = Agency::findOrFail($request->reviewable_id);
                    $reviewableType = 'App\Models\Agency';
                    $reviewableId = $agency->id;
                }
            } elseif ($user->hasAnyRole(['guide', 'agency'])) {
                // Guide/Agency reviews AroundUz system
                $reviewableType = null;
                $reviewableId = null;
            }

            // Create review
            $review = Review::create([
                'user_id' => Auth::id(),
                'reviewable_type' => $reviewableType,
                'reviewable_id' => $reviewableId,
                'rating' => $request->rating,
                'title' => $request->title,
                'review' => $request->review,
                'tour_type' => $request->tour_type,
                'status' => 'pending' // Admin approval required
            ]);

            // Handle image upload if provided
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $filename = 'review_' . $review->id . '_' . time() . '.jpg';
                $path = 'reviews/' . $filename;

                // Crop and resize image to standard size (800x600)
                $img = Image::make($image)
                    ->fit(800, 600, function ($constraint) {
                        $constraint->upsize();
                    })
                    ->encode('jpg', 85);

                // Save to storage
                Storage::disk('public')->put($path, $img);

                // Create review image record
                ReviewImage::create([
                    'review_id' => $review->id,
                    'image_path' => $path
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Thank you! Your review has been submitted and is pending approval.'
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->validator->errors()->first()
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Review submission error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to submit review. Please try again.'
            ], 500);
        }
    }

    /**
     * Get guides for tourist to review (Spatie check)
     */
    public function getGuidesForReview(Request $request)
    {
        // Check authentication first
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        // Check if user has tourist role (Spatie)
        if (!Auth::user()->hasRole('tourist')) {
            return response()->json(['success' => false, 'message' => 'Only tourists can review guides'], 403);
        }

        try {
            $guides = Guide::with(['user', 'city'])
                ->whereHas('user', function($q) {
                    $q->where('status', 'active');
                })
                ->get()
                ->map(function($guide) {
                    return [
                        'id' => $guide->id,
                        'name' => $guide->user->name,
                        'location' => $guide->city->name ?? $guide->location ?? 'Unknown',
                        'avatar' => ImageHelper::getAvatarUrl(
                            $guide->user->avatar,
                            $guide->user->name,
                            'guide'
                        ),
                        'rating' => round($guide->rating ?? 0, 1)
                    ];
                });

            return response()->json([
                'success' => true,
                'guides' => $guides
            ]);
        } catch (\Exception $e) {
            \Log::error('Get guides error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to load guides'
            ], 500);
        }
    }

    /**
     * Get agencies for tourist to review (Spatie check)
     */
    public function getAgenciesForReview(Request $request)
    {
        // Check authentication first
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        // Check if user has tourist role (Spatie)
        if (!Auth::user()->hasRole('tourist')) {
            return response()->json(['success' => false, 'message' => 'Only tourists can review agencies'], 403);
        }

        try {
            $agencies = Agency::with(['user', 'city'])
                ->whereHas('user', function($q) {
                    $q->where('status', 'active');
                })
                ->get()
                ->map(function($agency) {
                    return [
                        'id' => $agency->id,
                        'name' => $agency->company_name ?? $agency->user->name,
                        'location' => $agency->city->name ?? $agency->location ?? 'Unknown',
                        'avatar' => ImageHelper::getLogoUrl(
                            $agency->logo ?? null,
                            $agency->company_name ?? $agency->user->name
                        ),
                        'rating' => round($agency->rating ?? 0, 1)
                    ];
                });

            return response()->json([
                'success' => true,
                'agencies' => $agencies
            ]);
        } catch (\Exception $e) {
            \Log::error('Get agencies error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to load agencies'
            ], 500);
        }
    }
}
