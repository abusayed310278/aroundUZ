@extends('backend.layouts.master')

@section('title', 'Edit Profile - AroundUz')

@section('content')
    <section class="py-12 md:py-20 bg-gradient-to-br from-blue-50 via-cyan-50 to-indigo-100">
        <div class="container mx-auto px-4">
            <div class="max-w-5xl mx-auto">

                <!-- Header -->
                <div class="bg-white rounded-2xl shadow-xl border border-gray-100 mb-6 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-3xl font-bold text-gray-900">
                                <i class="fa-solid fa-user-gear text-skyblue mr-3"></i>Edit Profile
                            </h1>
                            <p class="text-gray-600 mt-2">Manage your account settings and information</p>
                        </div>
                        <a href="{{ route('dashboard') }}"
                           class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors">
                            <i class="fa-solid fa-arrow-left mr-2"></i>Back to Dashboard
                        </a>
                    </div>
                </div>

                <!-- Pending Approval Banner -->
                @if($user->profile_completion_status === 'pending_approval')
                    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6 rounded-lg">
                        <div class="flex items-center">
                            <i class="fa-solid fa-clock text-yellow-600 text-2xl mr-3"></i>
                            <div>
                                <h3 class="text-yellow-800 font-semibold">Profile Changes Pending Approval</h3>
                                <p class="text-yellow-700 text-sm mt-1">Your recent changes to location, languages, or
                                    specializations are awaiting admin approval.</p>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Success/Error Messages -->
                @if(session('success'))
                    <div class="bg-green-50 border-l-4 border-green-400 p-4 mb-6 rounded-lg">
                        <div class="flex items-center">
                            <i class="fa-solid fa-check-circle text-green-600 text-xl mr-3"></i>
                            <p class="text-green-700 font-medium">{{ session('success') }}</p>
                        </div>
                    </div>
                @endif

                @if(session('warning'))
                    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6 rounded-lg">
                        <div class="flex items-center">
                            <i class="fa-solid fa-exclamation-triangle text-yellow-600 text-xl mr-3"></i>
                            <p class="text-yellow-700 font-medium">{{ session('warning') }}</p>
                        </div>
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-red-50 border-l-4 border-red-400 p-4 mb-6 rounded-lg">
                        <div class="flex items-center">
                            <i class="fa-solid fa-times-circle text-red-600 text-xl mr-3"></i>
                            <p class="text-red-700 font-medium">{{ session('error') }}</p>
                        </div>
                    </div>
                @endif

                <!-- Tabs Container -->
                <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">

                    <!-- Tab Navigation -->
                    <div class="border-b border-gray-200">
                        <nav class="flex -mb-px">
                            <button type="button" data-tab="basic"
                                    class="tab-button active flex-1 px-6 py-4 text-center font-semibold transition-colors border-b-2 border-skyblue text-skyblue">
                                <i class="fa-solid fa-user mr-2"></i>Basic Info
                            </button>

                            @if($user->hasRole('guide') || $user->hasRole('agency'))
                                <button type="button" data-tab="professional"
                                        class="tab-button flex-1 px-6 py-4 text-center font-semibold transition-colors border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">
                                    <i class="fa-solid fa-briefcase mr-2"></i>Professional
                                </button>
                            @endif

                            <button type="button" data-tab="photos"
                                    class="tab-button flex-1 px-6 py-4 text-center font-semibold transition-colors border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">
                                <i class="fa-solid fa-camera mr-2"></i>Photos
                            </button>

                            <button type="button" data-tab="security"
                                    class="tab-button flex-1 px-6 py-4 text-center font-semibold transition-colors border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">
                                <i class="fa-solid fa-lock mr-2"></i>Security
                            </button>
                        </nav>
                    </div>

                    <!-- Tab Content -->
                    <div class="p-8">

                        <!-- TAB 1: Basic Info -->
                        <div id="tab-basic" class="tab-content">
                            <h2 class="text-2xl font-bold text-gray-900 mb-6">
                                <i class="fa-solid fa-user text-skyblue mr-2"></i>Basic Information
                            </h2>

                            <form method="POST" action="{{ route('profile.update.basic') }}" class="space-y-6">
                                @csrf

                                <!-- Name -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        <i class="fa-solid fa-signature text-skyblue mr-2"></i>Full Name <span
                                                class="text-red-500">*</span>
                                    </label>
                                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue @error('name') border-red-500 @enderror">
                                    @error('name')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Email -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        <i class="fa-solid fa-envelope text-skyblue mr-2"></i>Email Address <span
                                                class="text-red-500">*</span>
                                    </label>
                                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue @error('email') border-red-500 @enderror">
                                    @error('email')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Phone -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        <i class="fa-solid fa-phone text-skyblue mr-2"></i>Phone Number <span
                                                class="text-red-500">*</span>
                                    </label>
                                    <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}" required
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue @error('phone') border-red-500 @enderror">
                                    @error('phone')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Submit Button -->
                                <div class="flex justify-end pt-4">
                                    <button type="submit"
                                            class="px-8 py-3 bg-gradient-to-r from-skyblue to-blue-500 text-white rounded-lg font-semibold hover:shadow-lg transition-all duration-300">
                                        <i class="fa-solid fa-save mr-2"></i>Save Basic Info
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- TAB 2: Professional Info (Guide/Agency Only) -->
                        @if($user->hasRole('guide') || $user->hasRole('agency'))
                            <div id="tab-professional" class="tab-content hidden">
                                <h2 class="text-2xl font-bold text-gray-900 mb-6">
                                    <i class="fa-solid fa-briefcase text-skyblue mr-2"></i>Professional Information
                                </h2>

                                <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mb-6 rounded">
                                    <p class="text-blue-800 text-sm">
                                        <i class="fa-solid fa-info-circle mr-2"></i>
                                        <strong>Note:</strong> Changes to location, languages,
                                        specializations{{ $user->hasRole('agency') ? ', or agency type' : '' }} require
                                        admin approval.
                                    </p>
                                </div>

                                <form method="POST" action="{{ route('profile.update.professional') }}"
                                      class="space-y-6">
                                    @csrf

                                    @if($user->hasRole('guide'))
                                        @include('auth.profile.partials.guide-professional-form')
                                    @else
                                        @include('auth.profile.partials.agency-professional-form')
                                    @endif

                                    <!-- Submit Button -->
                                    <div class="flex justify-end pt-4">
                                        <button type="submit"
                                                class="px-8 py-3 bg-gradient-to-r from-skyblue to-blue-500 text-white rounded-lg font-semibold hover:shadow-lg transition-all duration-300">
                                            <i class="fa-solid fa-save mr-2"></i>Save Professional Info
                                        </button>
                                    </div>
                                </form>
                            </div>
                        @endif

                        <!-- TAB 3: Photos -->
                        <div id="tab-photos" class="tab-content hidden">
                            <h2 class="text-2xl font-bold text-gray-900 mb-6">
                                <i class="fa-solid fa-camera text-skyblue mr-2"></i>Profile Photos
                            </h2>

                            <form method="POST" action="{{ route('profile.update.photos') }}"
                                  enctype="multipart/form-data" class="space-y-6">
                                @csrf

                                <!-- Current Avatar -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-3">Current Profile
                                        Picture</label>
                                    <div class="flex items-center gap-6">
                                        @if($user->avatar)
                                            <img src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar"
                                                 class="w-32 h-32 rounded-full object-cover border-4 border-skyblue">
                                        @else
                                            <div class="w-32 h-32 rounded-full bg-gray-200 flex items-center justify-center">
                                                <i class="fa-solid fa-user text-4xl text-gray-400"></i>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <!-- Upload New Avatar -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        <i class="fa-solid fa-user-circle text-skyblue mr-2"></i>Upload New Profile
                                        Picture
                                    </label>
                                    <input type="file" name="avatar" accept="image/*" id="avatarInput"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue">
                                    <p class="text-xs text-gray-500 mt-1">Square image recommended (400x400px). Max
                                        2MB.</p>

                                    <!-- Avatar Preview -->
                                    <div id="avatarPreview" class="mt-3 hidden">
                                        <p class="text-sm font-medium text-gray-700 mb-2">Preview:</p>
                                        <img src="" alt="Preview"
                                             class="w-32 h-32 object-cover rounded-full border-4 border-skyblue">
                                    </div>
                                </div>

                                <!-- Current Cover Image -->
                                @if($user->hasRole('guide') || $user->hasRole('agency'))
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-3">Current Cover
                                            Photo</label>
                                        <div>
                                            @if($user->cover_image)
                                                <img src="{{ asset('storage/' . $user->cover_image) }}" alt="Cover"
                                                     class="w-full h-48 object-cover rounded-lg border-2 border-gray-300">
                                            @else
                                                <div class="w-full h-48 bg-gray-200 rounded-lg flex items-center justify-center">
                                                    <i class="fa-solid fa-image text-4xl text-gray-400"></i>
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Upload New Cover -->
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                                            <i class="fa-solid fa-image text-purple-500 mr-2"></i>Upload New Cover Photo
                                        </label>
                                        <input type="file" name="cover_image" accept="image/*" id="coverInput"
                                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue">
                                        <p class="text-xs text-gray-500 mt-1">Wide image recommended (1200x400px). Max
                                            5MB.</p>

                                        <!-- Cover Preview -->
                                        <div id="coverPreview" class="mt-3 hidden">
                                            <p class="text-sm font-medium text-gray-700 mb-2">Preview:</p>
                                            <img src="" alt="Preview"
                                                 class="w-full h-48 object-cover rounded-lg border-2 border-gray-300">
                                        </div>
                                    </div>
                                @endif

                                <!-- Logo (Agency Only) -->
                                @if($user->hasRole('agency'))
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-3">Current
                                            Logo</label>
                                        <div>
                                            @if($agency && $agency->logo)
                                                <img src="{{ asset('storage/' . $agency->logo) }}" alt="Logo"
                                                     class="w-32 h-32 object-contain rounded-lg border-2 border-gray-300 bg-white p-2">
                                            @else
                                                <div class="w-32 h-32 bg-gray-200 rounded-lg flex items-center justify-center">
                                                    <i class="fa-solid fa-building text-4xl text-gray-400"></i>
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                                            <i class="fa-solid fa-building text-green-600 mr-2"></i>Upload New Logo
                                        </label>
                                        <input type="file" name="logo" accept="image/*" id="logoInput"
                                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue">
                                        <p class="text-xs text-gray-500 mt-1">Square logo recommended (300x300px). PNG
                                            with transparent background preferred.</p>

                                        <!-- Logo Preview -->
                                        <div id="logoPreview" class="mt-3 hidden">
                                            <p class="text-sm font-medium text-gray-700 mb-2">Preview:</p>
                                            <img src="" alt="Preview"
                                                 class="w-32 h-32 object-contain rounded-lg border-2 border-gray-300 bg-white p-2">
                                        </div>
                                    </div>
                                @endif

                                <!-- Submit Button -->
                                <div class="flex justify-end pt-4">
                                    <button type="submit"
                                            class="px-8 py-3 bg-gradient-to-r from-skyblue to-blue-500 text-white rounded-lg font-semibold hover:shadow-lg transition-all duration-300">
                                        <i class="fa-solid fa-upload mr-2"></i>Update Photos
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- TAB 4: Security -->
                        <div id="tab-security" class="tab-content hidden">
                            <h2 class="text-2xl font-bold text-gray-900 mb-6">
                                <i class="fa-solid fa-lock text-skyblue mr-2"></i>Security Settings
                            </h2>

                            <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6 rounded">
                                <p class="text-yellow-800 text-sm">
                                    <i class="fa-solid fa-shield-halved mr-2"></i>
                                    <strong>Password Requirements:</strong> Minimum 8 characters, including uppercase,
                                    lowercase, numbers, and symbols.
                                </p>
                            </div>

                            <form method="POST" action="{{ route('profile.update.password') }}" class="space-y-6">
                                @csrf

                                <!-- Current Password -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        <i class="fa-solid fa-key text-skyblue mr-2"></i>Current Password <span
                                                class="text-red-500">*</span>
                                    </label>
                                    <input type="password" name="current_password" required
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue @error('current_password') border-red-500 @enderror">
                                    @error('current_password')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- New Password -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        <i class="fa-solid fa-lock text-skyblue mr-2"></i>New Password <span
                                                class="text-red-500">*</span>
                                    </label>
                                    <input type="password" name="password" required
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue @error('password') border-red-500 @enderror">
                                    @error('password')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Confirm Password -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        <i class="fa-solid fa-lock text-skyblue mr-2"></i>Confirm New Password <span
                                                class="text-red-500">*</span>
                                    </label>
                                    <input type="password" name="password_confirmation" required
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue">
                                </div>

                                <!-- Submit Button -->
                                <div class="flex justify-end pt-4">
                                    <button type="submit"
                                            class="px-8 py-3 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-lg font-semibold hover:shadow-lg transition-all duration-300">
                                        <i class="fa-solid fa-shield-halved mr-2"></i>Update Password
                                    </button>
                                </div>
                            </form>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>

    @push('scripts')
        <script>
            // ========================================
            // TAB SWITCHING
            // ========================================
            document.querySelectorAll('.tab-button').forEach(button => {
                button.addEventListener('click', function () {
                    const tab = this.getAttribute('data-tab');

                    // Remove active from all buttons
                    document.querySelectorAll('.tab-button').forEach(btn => {
                        btn.classList.remove('active', 'border-skyblue', 'text-skyblue');
                        btn.classList.add('border-transparent', 'text-gray-500');
                    });

                    // Add active to clicked button
                    this.classList.add('active', 'border-skyblue', 'text-skyblue');
                    this.classList.remove('border-transparent', 'text-gray-500');

                    // Hide all tab content
                    document.querySelectorAll('.tab-content').forEach(content => {
                        content.classList.add('hidden');
                    });

                    // Show selected tab
                    document.getElementById('tab-' + tab).classList.remove('hidden');
                });
            });

            // ========================================
            // IMAGE PREVIEW
            // ========================================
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
            const coverInput = document.getElementById('coverInput');
            if (coverInput) {
                coverInput.addEventListener('change', function (e) {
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
            }

            // Logo preview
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
