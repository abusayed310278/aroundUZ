<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\FrontEnd\Controller;
use App\Models\Agency;
use App\Models\City;
use App\Models\Country;
use App\Models\Guide;
use App\Models\Language;
use App\Models\Region;
use App\Models\Specialization;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;


class ProfileCompletionController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    /**
     * Show Step 2: Additional Info Form
     */
    public function showCompleteProfile()
    {
        $user = Auth::user();

        // Check if user needs to complete profile
        if ($user->profile_completion_status === 'approved') {
            return redirect()->route('dashboard')->with('info', 'Profile already completed.');
        }

        // ✅ If already filled step 2, go to step 3 (upload)
        if ($user->profile_completion_status === 'profile_filled') {
            return redirect()->route('profile.upload.show');
        }

        // ✅ If already uploaded photos, go to awaiting approval page
        if ($user->profile_completion_status === 'pending_approval') {
            return redirect()->route('profile.awaiting.approval');
        }
        // Get required data
        $countries = Country::orderBy('name')->get();
        $languages = Language::orderBy('name')->get();
        $specializations = Specialization::orderBy('name')->get();

        // Get existing data if resuming
        $guide = $user->hasRole('guide') ? $user->guide : null;
        $agency = $user->hasRole('agency') ? $user->agency : null;

        // Get regions and cities if editing
        $regions = Region::orderBy('name')->get();
        $cities = City::orderBy('name')->get();

        //return $cities;


        if ($guide && $guide->country_id) {
            $regions = Region::where('country_id', $guide->country_id)->orderBy('name')->get();
            if ($guide->region_id) {
                $cities = City::where('region_id', $guide->region_id)->orderBy('name')->get();
            }
        }

        if ($agency && $agency->country_id) {
            $regions = Region::where('country_id', $agency->country_id)->orderBy('name')->get();
            if ($agency->region_id) {
                $cities = City::where('region_id', $agency->region_id)->orderBy('name')->get();
            }
        }

        return view('auth.complete-profile', compact('user', 'countries', 'regions', 'cities', 'languages', 'specializations', 'guide', 'agency'));
    }

    /**
     * Store Step 2: Additional Info
     */
    public function storeCompleteProfile(Request $request)
    {
        $user = Auth::user();

        if ($user->hasRole('guide')) {
            return $this->storeGuideProfile($request, $user);
        } elseif ($user->hasRole('agency')) {
            return $this->storeAgencyProfile($request, $user);
        }

        return redirect()->route('dashboard');
    }

    /**
     * Store Guide Profile (Step 2)
     */
    private function storeGuideProfile(Request $request, $user)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'experience_years' => ['required', 'integer', 'min:0', 'max:50'],
            'hourly_rate' => ['nullable', 'numeric', 'min:0'],
            'daily_rate' => ['nullable', 'numeric', 'min:0'],
            'country_id' => ['required', 'exists:countries,id'],
            'region_id' => ['required', 'exists:regions,id'],
            'city_id' => ['required', 'exists:cities,id'],
            'location' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string'],
            'languages' => ['required', 'array', 'min:1'],
            'languages.*' => ['exists:languages,id'],
            'specializations' => ['required', 'array', 'min:1'],
            'specializations.*' => ['exists:specializations,id'],
            'bio' => ['required', 'string', 'min:50', 'max:2000'],
            'description' => ['nullable', 'string'],
        ]);

        DB::beginTransaction();
        try {
            // Create or update guide record
            $guide = Guide::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'country_id' => $validated['country_id'],
                    'region_id' => $validated['region_id'],
                    'city_id' => $validated['city_id'],
                    'title' => $validated['title'],
                    'tagline' => $validated['tagline'] ?? null,
                    'location' => $validated['location'] ?? null,
                    'address' => $validated['address'] ?? null,
                    'experience_years' => $validated['experience_years'],
                    'hourly_rate' => $validated['hourly_rate'],
                    'daily_rate' => $validated['daily_rate'],
                    'bio' => $validated['bio'],
                    'description' => $validated['description'] ?? null,
                    'status' => 'pending',
                    'available' => false,
                ]
            );

            // Attach languages and specializations
            $guide->languages()->sync($validated['languages']);
            $guide->specializations()->sync($validated['specializations']);

            // Update user profile completion status
            $user->update(['profile_completion_status' => 'profile_filled']);

            DB::commit();

            Log::info('Guide profile completed', ['user_id' => $user->id, 'guide_id' => $guide->id]);

            return redirect()->route('profile.upload.show')
                ->with('success', 'Profile information saved! Now upload your photos.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Guide profile save failed', ['user_id' => $user->id, 'error' => $e->getMessage()]);

            return back()->withInput()
                ->with('error', 'Failed to save profile. Please try again.');
        }
    }

    /**
     * Store Agency Profile (Step 2)
     */
    private function storeAgencyProfile(Request $request, $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'type' => ['required', 'string'],
            'license_number' => ['nullable', 'string', 'max:100'],
            'team_size' => ['required', 'integer', 'min:1', 'max:1000'],
            'established' => ['required', 'integer', 'min:1900', 'max:' . date('Y')],
            'country_id' => ['required', 'exists:countries,id'],
            'region_id' => ['required', 'exists:regions,id'],
            'city_id' => ['required', 'exists:cities,id'],
            'location' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string'],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'website' => ['nullable', 'url', 'max:255'],
            'languages' => ['required', 'array', 'min:1'],
            'languages.*' => ['exists:languages,id'],
            'specializations' => ['required', 'array', 'min:1'],
            'specializations.*' => ['exists:specializations,id'],
            'description' => ['required', 'string', 'min:100', 'max:3000'],
        ]);

        DB::beginTransaction();
        try {
            // Create or update agency record
            $agency = Agency::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'country_id' => $validated['country_id'],
                    'region_id' => $validated['region_id'],
                    'city_id' => $validated['city_id'],
                    'name' => $validated['name'],
                    'tagline' => $validated['tagline'] ?? null,
                    'type' => $validated['type'],
                    'license_number' => $validated['license_number'],
                    'team_size' => $validated['team_size'],
                    'established' => $validated['established'],
                    'location' => $validated['location'] ?? null,
                    'address' => $validated['address'] ?? null,
                    'phone' => $validated['phone'],
                    'email' => $validated['email'],
                    'website' => $validated['website'],
                    'description' => $validated['description'],
                    'status' => 'pending',
                ]
            );

            // Attach languages and specializations
            $agency->languages()->sync($validated['languages']);
            $agency->specializations()->sync($validated['specializations']);

            // Update user profile completion status
            $user->update(['profile_completion_status' => 'profile_filled']);

            DB::commit();

            Log::info('Agency profile completed', ['user_id' => $user->id, 'agency_id' => $agency->id]);

            return redirect()->route('profile.upload.show')
                ->with('success', 'Profile information saved! Now upload your photos.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Agency profile save failed', ['user_id' => $user->id, 'error' => $e->getMessage()]);

            return back()->withInput()
                ->with('error', 'Failed to save profile. Please try again.');
        }
    }

    /**
     * Show Step 3: Upload Photos Form
     */
    public function showUploadPhotos()
    {
        $user = Auth::user();

        // ✅ If already approved, go dashboard
        if ($user->profile_completion_status === 'approved') {
            return redirect()->route('dashboard');
        }

        // ✅ If already uploaded photos, go awaiting approval
        if ($user->profile_completion_status === 'pending_approval') {
            return redirect()->route('profile.awaiting.approval');
        }
        if ($user->profile_completion_status !== 'profile_filled') {
            return redirect()->route('profile.complete.show')
                ->with('error', 'Please complete your profile information first.');
        }

        return view('auth.upload-photos', compact('user'));
    }

    /**
     * Store Step 3: Upload Photos
     */
    public function storeUploadPhotos(Request $request)
    {
        $user = Auth::user();

        $rules = [
            'avatar' => ['required', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048'],
            'cover_image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120'],
        ];

        // Agency requires logo
        if ($user->hasRole('agency')) {
            $rules['logo'] = ['required', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048'];
        }

        $request->validate($rules);

        DB::beginTransaction();
        try {
            // Upload avatar
            if ($request->hasFile('avatar')) {
                $avatar = $this->uploadImage($request->file('avatar'), $user->id, 'avatar', 400, 400);
                $user->update(['avatar' => $avatar]);
            }

            // Upload cover image
            if ($request->hasFile('cover_image')) {
                $cover = $this->uploadImage($request->file('cover_image'), $user->id, 'cover', 1200, 400);
                $user->update(['cover_image' => $cover]);

                // Also save to guide/agency record
                if ($user->hasRole('guide')) {
                    $user->guide->update(['cover_image' => $cover]);
                } elseif ($user->hasRole('agency')) {
                    $user->agency->update(['cover_image' => $cover]);
                }
            }

            // Upload logo (agency only)
            if ($user->hasRole('agency') && $request->hasFile('logo')) {
                $logo = $this->uploadImage($request->file('logo'), $user->id, 'logo', 300, 300);
                $user->agency->update(['logo' => $logo]);
            }

            // Update profile completion status
            $user->update(['profile_completion_status' => 'pending_approval']);

            DB::commit();

            Log::info('Photos uploaded successfully', ['user_id' => $user->id]);

            return redirect()->route('profile.awaiting.approval')
                ->with('success', 'Profile completed! Awaiting admin approval.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Photo upload failed', ['user_id' => $user->id, 'error' => $e->getMessage()]);

            return back()->with('error', 'Failed to upload photos. Please try again.');
        }
    }

    /**
     * Upload and process image using Intervention Image
     */
    private function uploadImage($file, $userId, $type, $width, $height)
    {
        $date = now();
        $directory = 'profiles/' . $date->year . '/' . $date->format('m') . '/' . $date->format('d');
        $path = storage_path('app/public/' . $directory);

        if (!file_exists($path)) {
            mkdir($path, 0755, true);
        }

        $filename = 'user_' . $userId . '_' . $type . '_' . time() . '.' . $file->extension();
        $fullPath = $path . '/' . $filename;

        $manager = new ImageManager(new Driver());

        // ✅ read uploaded file correctly
        $image = $manager->read($file->getPathname());

        // ✅ fit/cover like your old fit()
        $image->cover($width, $height);

        // ✅ save
        $image->save($fullPath, quality: 90);

        return $directory . '/' . $filename;
    }

    /**
     * Show Awaiting Approval Page
     */
    public function showAwaitingApproval()
    {
        $user = Auth::user();

        if ($user->profile_completion_status === 'approved') {
            return redirect()->route('dashboard');
        }

        return view('auth.awaiting-approval', compact('user'));
    }

    /**
     * Show profile edit page
     */
    public function edit()
    {
        $user = Auth::user();

        // Get location data
        $countries = Country::orderBy('name')->get();
        $languages = Language::orderBy('name')->get();
        $specializations = Specialization::orderBy('name')->get();

        // Get user-specific data
        $guide = $user->hasRole('guide') ? $user->guide : null;
        $agency = $user->hasRole('agency') ? $user->agency : null;

        // Pre-load regions and cities for editing
        $regions = collect();
        $cities = collect();

        if ($guide && $guide->country_id) {
            $regions = Region::where('country_id', $guide->country_id)->orderBy('name')->get();
            if ($guide->region_id) {
                $cities = City::where('region_id', $guide->region_id)->orderBy('name')->get();
            }
        }

        if ($agency && $agency->country_id) {
            $regions = Region::where('country_id', $agency->country_id)->orderBy('name')->get();
            if ($agency->region_id) {
                $cities = City::where('region_id', $agency->region_id)->orderBy('name')->get();
            }
        }

        return view('auth.profile.edit', compact(
            'user',
            'guide',
            'agency',
            'countries',
            'regions',
            'cities',
            'languages',
            'specializations'
        ));
    }

    /**
     * Update basic info (name, email, phone)
     */
    public function updateBasic(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'phone' => ['required', 'string', 'max:20', 'unique:users,phone,' . $user->id],
        ]);

        try {
            $user->update($validated);

            Log::info('Basic info updated', ['user_id' => $user->id]);

            return back()->with('success', 'Basic information updated successfully!');

        } catch (\Exception $e) {
            Log::error('Basic info update failed', [
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);

            return back()->with('error', 'Failed to update information. Please try again.');
        }
    }

    /**
     * Update professional info (guide/agency)
     */
    public function updateProfessional(Request $request)
    {
        $user = Auth::user();

        if ($user->hasRole('guide')) {
            return $this->updateGuideInfo($request, $user);
        } elseif ($user->hasRole('agency')) {
            return $this->updateAgencyInfo($request, $user);
        }

        return back()->with('error', 'Invalid user role.');
    }

    /**
     * Update guide professional info
     */
    private function updateGuideInfo(Request $request, $user)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'experience_years' => ['required', 'integer', 'min:0', 'max:50'],
            'hourly_rate' => ['nullable', 'numeric', 'min:0'],
            'daily_rate' => ['nullable', 'numeric', 'min:0'],
            'country_id' => ['required', 'exists:countries,id'],
            'region_id' => ['required', 'exists:regions,id'],
            'city_id' => ['required', 'exists:cities,id'],
            'location' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string'],
            'languages' => ['required', 'array', 'min:1'],
            'languages.*' => ['exists:languages,id'],
            'specializations' => ['required', 'array', 'min:1'],
            'specializations.*' => ['exists:specializations,id'],
            'bio' => ['required', 'string', 'min:50', 'max:2000'],
            'description' => ['nullable', 'string'],
        ]);

        $guide = $user->guide;

        // Check if approval-required fields changed
        $requiresApproval = false;

        if ($guide->country_id != $validated['country_id'] ||
            $guide->region_id != $validated['region_id'] ||
            $guide->city_id != $validated['city_id']) {
            $requiresApproval = true;
        }

        // Check if languages changed
        $currentLanguages = $guide->languages->pluck('id')->sort()->toArray();
        $newLanguages = collect($validated['languages'])->sort()->toArray();
        if ($currentLanguages != $newLanguages) {
            $requiresApproval = true;
        }

        // Check if specializations changed
        $currentSpecs = $guide->specializations->pluck('id')->sort()->toArray();
        $newSpecs = collect($validated['specializations'])->sort()->toArray();
        if ($currentSpecs != $newSpecs) {
            $requiresApproval = true;
        }

        DB::beginTransaction();
        try {
            // Update guide info
            $guide->update([
                'country_id' => $validated['country_id'],
                'region_id' => $validated['region_id'],
                'city_id' => $validated['city_id'],
                'title' => $validated['title'],
                'tagline' => $validated['tagline'],
                'location' => $validated['location'],
                'address' => $validated['address'],
                'experience_years' => $validated['experience_years'],
                'hourly_rate' => $validated['hourly_rate'],
                'daily_rate' => $validated['daily_rate'],
                'bio' => $validated['bio'],
                'description' => $validated['description'],
                'status' => $requiresApproval ? 'pending' : $guide->status,
            ]);

            // Sync languages and specializations
            $guide->languages()->sync($validated['languages']);
            $guide->specializations()->sync($validated['specializations']);

            // Update user status if approval required
            if ($requiresApproval) {
                $user->update(['profile_completion_status' => 'pending_approval']);
            }

            DB::commit();

            Log::info('Guide info updated', [
                'user_id' => $user->id,
                'requires_approval' => $requiresApproval
            ]);

            if ($requiresApproval) {
                return back()->with('warning', 'Profile updated! Changes to location, languages, or specializations are pending admin approval.');
            }

            return back()->with('success', 'Professional information updated successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Guide info update failed', [
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);

            return back()->with('error', 'Failed to update information. Please try again.');
        }
    }

    /**
     * Update agency professional info
     */
    private function updateAgencyInfo(Request $request, $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'type' => ['required', 'string'],
            'license_number' => ['nullable', 'string', 'max:100'],
            'team_size' => ['required', 'integer', 'min:1', 'max:1000'],
            'established' => ['required', 'integer', 'min:1900', 'max:' . date('Y')],
            'country_id' => ['required', 'exists:countries,id'],
            'region_id' => ['required', 'exists:regions,id'],
            'city_id' => ['required', 'exists:cities,id'],
            'location' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string'],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'website' => ['nullable', 'url', 'max:255'],
            'languages' => ['required', 'array', 'min:1'],
            'languages.*' => ['exists:languages,id'],
            'specializations' => ['required', 'array', 'min:1'],
            'specializations.*' => ['exists:specializations,id'],
            'description' => ['required', 'string', 'min:100', 'max:3000'],
        ]);

        $agency = $user->agency;

        // Check if approval-required fields changed
        $requiresApproval = false;

        // Location changed
        if ($agency->country_id != $validated['country_id'] ||
            $agency->region_id != $validated['region_id'] ||
            $agency->city_id != $validated['city_id']) {
            $requiresApproval = true;
        }

        // Type changed
        if ($agency->type != $validated['type']) {
            $requiresApproval = true;
        }

        // Languages changed
        $currentLanguages = $agency->languages->pluck('id')->sort()->toArray();
        $newLanguages = collect($validated['languages'])->sort()->toArray();
        if ($currentLanguages != $newLanguages) {
            $requiresApproval = true;
        }

        // Specializations changed
        $currentSpecs = $agency->specializations->pluck('id')->sort()->toArray();
        $newSpecs = collect($validated['specializations'])->sort()->toArray();
        if ($currentSpecs != $newSpecs) {
            $requiresApproval = true;
        }

        DB::beginTransaction();
        try {
            // Update agency info
            $agency->update([
                'country_id' => $validated['country_id'],
                'region_id' => $validated['region_id'],
                'city_id' => $validated['city_id'],
                'name' => $validated['name'],
                'tagline' => $validated['tagline'],
                'type' => $validated['type'],
                'license_number' => $validated['license_number'],
                'team_size' => $validated['team_size'],
                'established' => $validated['established'],
                'location' => $validated['location'],
                'address' => $validated['address'],
                'phone' => $validated['phone'],
                'email' => $validated['email'],
                'website' => $validated['website'],
                'description' => $validated['description'],
                'status' => $requiresApproval ? 'pending' : $agency->status,
            ]);

            // Sync languages and specializations
            $agency->languages()->sync($validated['languages']);
            $agency->specializations()->sync($validated['specializations']);

            // Update user status if approval required
            if ($requiresApproval) {
                $user->update(['profile_completion_status' => 'pending_approval']);
            }

            DB::commit();

            Log::info('Agency info updated', [
                'user_id' => $user->id,
                'requires_approval' => $requiresApproval
            ]);

            if ($requiresApproval) {
                return back()->with('warning', 'Profile updated! Changes to location, type, languages, or specializations are pending admin approval.');
            }

            return back()->with('success', 'Professional information updated successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Agency info update failed', [
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);

            return back()->with('error', 'Failed to update information. Please try again.');
        }
    }

    /**
     * Update photos (avatar, cover, logo)
     */
    public function updatePhotos(Request $request)
    {
        $user = Auth::user();

        $rules = [
            'avatar' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048'],
            'cover_image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120'],
        ];

        if ($user->hasRole('agency')) {
            $rules['logo'] = ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048'];
        }

        $request->validate($rules);

        DB::beginTransaction();
        try {
            // Upload avatar
            if ($request->hasFile('avatar')) {
                $avatar = $this->uploadImage($request->file('avatar'), $user->id, 'avatar', 400, 400);
                $user->update(['avatar' => $avatar]);
            }

            // Upload cover image
            if ($request->hasFile('cover_image')) {
                $cover = $this->uploadImage($request->file('cover_image'), $user->id, 'cover', 1200, 400);
                $user->update(['cover_image' => $cover]);

                if ($user->hasRole('guide')) {
                    $user->guide->update(['cover_image' => $cover]);
                } elseif ($user->hasRole('agency')) {
                    $user->agency->update(['cover_image' => $cover]);
                }
            }

            // Upload logo (agency only)
            if ($user->hasRole('agency') && $request->hasFile('logo')) {
                $logo = $this->uploadImage($request->file('logo'), $user->id, 'logo', 300, 300);
                $user->agency->update(['logo' => $logo]);
            }

            DB::commit();

            Log::info('Photos updated', ['user_id' => $user->id]);

            return back()->with('success', 'Photos updated successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Photo update failed', [
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);

            return back()->with('error', 'Failed to upload photos. Please try again.');
        }
    }

    /**
     * Upload and process image
     */


    /**
     * Update password
     */
    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => [
                'required',
                'confirmed',
                Rules\Password::min(8)
                    ->letters()
                    ->mixedCase()
                    ->numbers()
                    ->symbols()
            ],
        ]);

        // Verify current password
        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        try {
            $user->update([
                'password' => Hash::make($validated['password'])
            ]);

            Log::info('Password updated', ['user_id' => $user->id]);

            return back()->with('success', 'Password updated successfully!');

        } catch (\Exception $e) {
            Log::error('Password update failed', [
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);

            return back()->with('error', 'Failed to update password. Please try again.');
        }
    }


    /**
     * Get regions by country (AJAX)
     */
    public function getRegions($countryId)
    {
        $regions = Region::where('country_id', $countryId)
            ->orderBy('name')
            ->get(['id', 'name']);

        return response()->json($regions);
    }

    /**
     * Get cities by region (AJAX)
     */
    public function getCities($regionId)
    {
        $cities = City::where('region_id', $regionId)
            ->orderBy('name')
            ->get(['id', 'name']);

        return response()->json($cities);
    }

}
