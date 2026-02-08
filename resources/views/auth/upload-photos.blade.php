@extends('frontend.layouts.master_frontend')

@section('title', 'Upload Photos - AroundUz')

@section('content')
    <section class="py-12 md:py-20 bg-gradient-to-br from-blue-50 via-cyan-50 to-indigo-100">
        <div class="container mx-auto px-4">
            <div class="max-w-3xl mx-auto">

                <!-- Progress Steps -->
                <div class="mb-8">
                    <div class="flex items-center justify-center">
                        <div class="flex items-center">
                            <div class="flex items-center text-skyblue">
                                <div
                                    class="w-10 h-10 bg-skyblue rounded-full flex items-center justify-center text-white font-bold">
                                    <i class="fa-solid fa-check"></i>
                                </div>
                                <span class="ml-2 font-semibold text-sm">Register</span>
                            </div>
                            <div class="w-12 h-1 bg-skyblue mx-2"></div>
                            <div class="flex items-center text-skyblue">
                                <div
                                    class="w-10 h-10 bg-skyblue rounded-full flex items-center justify-center text-white font-bold">
                                    <i class="fa-solid fa-check"></i>
                                </div>
                                <span class="ml-2 font-semibold text-sm">Profile</span>
                            </div>
                            <div class="w-12 h-1 bg-skyblue mx-2"></div>
                            <div class="flex items-center text-skyblue">
                                <div
                                    class="w-10 h-10 bg-skyblue rounded-full flex items-center justify-center text-white font-bold">
                                    3
                                </div>
                                <span class="ml-2 font-semibold text-sm">Photos</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Upload Card -->
                <div class="bg-white rounded-2xl shadow-2xl border border-gray-100 overflow-hidden">
                    <!-- Header -->
                    <div class="bg-gradient-to-r from-skyblue to-blue-500 px-6 py-8 text-center">
                        <div
                            class="w-16 h-16 bg-white bg-opacity-20 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fa-solid fa-camera text-3xl text-white"></i>
                        </div>
                        <h2 class="text-2xl font-bold text-white">Upload Your Photos</h2>
                        <p class="text-blue-100 mt-2">Add photos to complete your profile</p>
                    </div>

                    <!-- Form -->
                    <form method="POST" action="{{ route('profile.upload.store') }}" enctype="multipart/form-data"
                          class="p-6 space-y-6">
                        @csrf

                        <!-- Avatar (Required) -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fa-solid fa-user-circle text-skyblue mr-2"></i>Profile Picture <span
                                    class="text-red-500">*</span>
                            </label>
                            <input type="file" name="avatar" accept="image/*" required id="avatarInput"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue @error('avatar') border-red-500 @enderror">
                            <p class="text-xs text-gray-500 mt-1">Square image recommended (400x400px). Max 2MB. JPG,
                                PNG, WebP accepted.</p>
                            @error('avatar')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror

                            <!-- Avatar Preview -->
                            <div id="avatarPreview" class="mt-3 hidden">
                                <p class="text-sm font-medium text-gray-700 mb-2">Preview:</p>
                                <img src="" alt="Avatar Preview"
                                     class="w-32 h-32 object-cover rounded-full border-4 border-skyblue">
                            </div>
                        </div>

                        <!-- Cover Image (Optional) -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fa-solid fa-image text-purple-500 mr-2"></i>Cover Photo (Optional)
                            </label>
                            <input type="file" name="cover_image" accept="image/*" id="coverInput"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue @error('cover_image') border-red-500 @enderror">
                            <p class="text-xs text-gray-500 mt-1">Wide image recommended (1200x400px). Max 5MB. JPG,
                                PNG, WebP accepted.</p>
                            @error('cover_image')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror

                            <!-- Cover Preview -->
                            <div id="coverPreview" class="mt-3 hidden">
                                <p class="text-sm font-medium text-gray-700 mb-2">Preview:</p>
                                <img src="" alt="Cover Preview"
                                     class="w-full h-32 object-cover rounded-lg border-2 border-gray-300">
                            </div>
                        </div>

                        @if($user->hasRole('agency'))
                            <!-- Logo (Agency Only - Required) -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fa-solid fa-building text-green-600 mr-2"></i>Company Logo <span
                                        class="text-red-500">*</span>
                                </label>
                                <input type="file" name="logo" accept="image/*" required id="logoInput"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue @error('logo') border-red-500 @enderror">
                                <p class="text-xs text-gray-500 mt-1">Square logo recommended (300x300px). Max 2MB. PNG
                                    with transparent background preferred.</p>
                                @error('logo')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror

                                <!-- Logo Preview -->
                                <div id="logoPreview" class="mt-3 hidden">
                                    <p class="text-sm font-medium text-gray-700 mb-2">Preview:</p>
                                    <img src="" alt="Logo Preview"
                                         class="w-32 h-32 object-contain rounded-lg border-2 border-gray-300 bg-white p-2">
                                </div>
                            </div>
                        @endif

                        <!-- Info Box -->
                        <div class="bg-blue-50 border-l-4 border-skyblue p-4 rounded">
                            <div class="flex items-start">
                                <i class="fa-solid fa-lightbulb text-skyblue text-xl mr-3 mt-1"></i>
                                <div>
                                    <h4 class="font-semibold text-gray-900 mb-1">Photo Tips:</h4>
                                    <ul class="text-sm text-gray-700 space-y-1">
                                        <li>• Use high-quality, clear photos</li>
                                        <li>• Profile picture should show your face clearly (for guides) or company
                                            branding (for agencies)
                                        </li>
                                        <li>• Cover photo can showcase your work, destinations, or team</li>
                                        @if($user->hasRole('agency'))
                                            <li>• Logo should be on transparent or white background for best results
                                            </li>
                                        @endif
                                        <li>• All photos will be automatically resized and optimized</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="flex gap-4">
                            <button type="button" onclick="window.history.back()"
                                    class="px-6 py-3 border-2 border-gray-300 text-gray-700 rounded-lg font-semibold hover:bg-gray-50 transition-colors">
                                <i class="fa-solid fa-arrow-left mr-2"></i>Back
                            </button>
                            <button type="submit"
                                    class="flex-1 bg-gradient-to-r from-green-500 to-green-600 text-white py-3 rounded-lg font-semibold hover:shadow-lg transition-all duration-300">
                                <i class="fa-solid fa-check mr-2"></i>Complete Profile
                            </button>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </section>

    @push('scripts')
        <script>
            // Avatar preview
            document.getElementById('avatarInput').addEventListener('change', function (e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        const preview = document.getElementById('avatarPreview');
                        preview.querySelector('img').src = e.target.result;
                        preview.classList.remove('hidden');
                    };
                    reader.readAsDataURL(file);
                }
            });

            // Cover preview
            document.getElementById('coverInput').addEventListener('change', function (e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        const preview = document.getElementById('coverPreview');
                        preview.querySelector('img').src = e.target.result;
                        preview.classList.remove('hidden');
                    };
                    reader.readAsDataURL(file);
                }
            });

            // Logo preview (if agency)
            const logoInput = document.getElementById('logoInput');
            if (logoInput) {
                logoInput.addEventListener('change', function (e) {
                    const file = e.target.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function (e) {
                            const preview = document.getElementById('logoPreview');
                            preview.querySelector('img').src = e.target.result;
                            preview.classList.remove('hidden');
                        };
                        reader.readAsDataURL(file);
                    }
                });
            }
        </script>
    @endpush
@endsection
