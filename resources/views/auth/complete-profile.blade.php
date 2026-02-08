@extends('frontend.layouts.master_frontend')

@section('title', 'Complete Your Profile - AroundUz')

@section('content')
    <section class="py-12 md:py-20 bg-gradient-to-br from-blue-50 via-cyan-50 to-indigo-100">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto">

                <!-- Progress Steps -->
                <div class="mb-8">
                    <div class="flex items-center justify-center">
                        <div class="flex items-center">
                            <div class="flex items-center text-skyblue">
                                <div
                                    class="w-10 h-10 bg-skyblue rounded-full flex items-center justify-center text-white font-bold">
                                    <i class="fa-solid fa-check"></i>
                                </div>
                                <span class="ml-2 font-semibold">Register</span>
                            </div>
                            <div class="w-16 h-1 bg-skyblue mx-2"></div>
                            <div class="flex items-center text-skyblue">
                                <div
                                    class="w-10 h-10 bg-skyblue rounded-full flex items-center justify-center text-white font-bold">
                                    2
                                </div>
                                <span class="ml-2 font-semibold">Profile Info</span>
                            </div>
                            <div class="w-16 h-1 bg-gray-300 mx-2"></div>
                            <div class="flex items-center text-gray-400">
                                <div
                                    class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center font-bold">
                                    3
                                </div>
                                <span class="ml-2">Photos</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Profile Card -->
                <div class="bg-white rounded-2xl shadow-2xl border border-gray-100 overflow-hidden">
                    <!-- Header -->
                    <div class="bg-gradient-to-r from-skyblue to-blue-500 px-6 py-8 text-center">
                        <div
                            class="w-16 h-16 bg-white bg-opacity-20 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fa-solid fa-{{ $user->hasRole('guide') ? 'user-tie' : 'building' }} text-3xl text-white"></i>
                        </div>
                        <h2 class="text-2xl font-bold text-white">Complete
                            Your {{ $user->hasRole('guide') ? 'Guide' : 'Agency' }} Profile</h2>
                        <p class="text-blue-100 mt-2">Tell us more about yourself</p>
                    </div>

                    <!-- Form -->
                    <form method="POST" action="{{ route('profile.complete.store') }}" class="p-6 space-y-6"
                          id="profileForm">
                        @csrf

                        @if($user->hasRole('guide'))
                            <!-- ========================================
                             GUIDE FORM
                        ======================================== -->
                            <div class="space-y-6">

                                <!-- Title -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        <i class="fa-solid fa-id-badge text-skyblue mr-2"></i>Professional Title <span
                                            class="text-red-500">*</span>
                                    </label>
                                    <input type="text" name="title" value="{{ old('title', $guide->title ?? '') }}"
                                           required maxlength="255"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue @error('title') border-red-500 @enderror"
                                           placeholder="e.g., Professional Tour Guide, Licensed Guide">
                                    @error('title')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Tagline -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        <i class="fa-solid fa-quote-left text-purple-500 mr-2"></i>Tagline (Optional)
                                    </label>
                                    <input type="text" name="tagline"
                                           value="{{ old('tagline', $guide->tagline ?? '') }}" maxlength="255"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue"
                                           placeholder="e.g., Your gateway to Uzbekistan's hidden gems">
                                </div>

                                <!-- Experience & Rates -->
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                                            <i class="fa-solid fa-award text-skyblue mr-2"></i>Years of Experience <span
                                                class="text-red-500">*</span>
                                        </label>
                                        <input type="number" name="experience_years"
                                               value="{{ old('experience_years', $guide->experience_years ?? '') }}"
                                               required min="0" max="50"
                                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue @error('experience_years') border-red-500 @enderror"
                                               placeholder="5">
                                        @error('experience_years')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                                            <i class="fa-solid fa-dollar-sign text-green-500 mr-2"></i>Hourly Rate (USD)
                                        </label>
                                        <input type="number" name="hourly_rate"
                                               value="{{ old('hourly_rate', $guide->hourly_rate ?? '') }}" step="0.01"
                                               min="0"
                                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue"
                                               placeholder="25.00">
                                    </div>

                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                                            <i class="fa-solid fa-dollar-sign text-green-500 mr-2"></i>Daily Rate (USD)
                                        </label>
                                        <input type="number" name="daily_rate"
                                               value="{{ old('daily_rate', $guide->daily_rate ?? '') }}" step="0.01"
                                               min="0"
                                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue"
                                               placeholder="150.00">
                                    </div>
                                </div>

                                <!-- CASCADING DROPDOWNS: Country → Region → City -->
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                                            <i class="fa-solid fa-globe text-blue-500 mr-2"></i>Country <span
                                                class="text-red-500">*</span>
                                        </label>
                                        <select name="country_id" id="country_id" required
                                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue @error('country_id') border-red-500 @enderror">
                                            <option value="">Select Country</option>
                                            @foreach($countries as $country)
                                                <option
                                                    value="{{ $country->id }}" {{ old('country_id', $guide->country_id ?? '') == $country->id ? 'selected' : '' }}>
                                                    {{ $country->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('country_id')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                                            <i class="fa-solid fa-map text-purple-500 mr-2"></i>Region <span
                                                class="text-red-500">*</span>
                                        </label>
                                        <select name="region_id" id="region_id" required
                                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue @error('region_id') border-red-500 @enderror"
                                                disabled>
                                            <option value="">Select Region</option>
                                            @foreach($regions as $region)
                                                <option
                                                    value="{{ $region->id }}" {{ old('region_id', $guide->region_id ?? '') == $region->id ? 'selected' : '' }}>
                                                    {{ $region->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('region_id')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                                            <i class="fa-solid fa-location-dot text-red-500 mr-2"></i>City <span
                                                class="text-red-500">*</span>
                                        </label>
                                        <select name="city_id" id="city_id" required
                                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue @error('city_id') border-red-500 @enderror"
                                                disabled>
                                            <option value="">Select City</option>
                                            @foreach($cities as $city)
                                                <option
                                                    value="{{ $city->id }}" {{ old('city_id', $guide->city_id ?? '') == $city->id ? 'selected' : '' }}>
                                                    {{ $city->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('city_id')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Location & Address -->
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                                            <i class="fa-solid fa-map-pin text-orange-500 mr-2"></i>Location (Optional)
                                        </label>
                                        <input type="text" name="location"
                                               value="{{ old('location', $guide->location ?? '') }}" maxlength="255"
                                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue"
                                               placeholder="e.g., City Center, Old Town">
                                    </div>

                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                                            <i class="fa-solid fa-address-card text-indigo-500 mr-2"></i>Address
                                            (Optional)
                                        </label>
                                        <input type="text" name="address"
                                               value="{{ old('address', $guide->address ?? '') }}"
                                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue"
                                               placeholder="Full address">
                                    </div>
                                </div>

                                <!-- Languages -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        <i class="fa-solid fa-language text-purple-500 mr-2"></i>Languages (Select
                                        multiple) <span class="text-red-500">*</span>
                                    </label>
                                    <select name="languages[]" multiple required
                                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue @error('languages') border-red-500 @enderror"
                                            size="5">
                                        @foreach($languages as $language)
                                            <option value="{{ $language->id }}"
                                                {{ in_array($language->id, old('languages', $guide ? $guide->languages->pluck('id')->toArray() : [])) ? 'selected' : '' }}>
                                                {{ $language->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <p class="text-xs text-gray-500 mt-1">Hold Ctrl (Cmd on Mac) to select multiple</p>
                                    @error('languages')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Specializations -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        <i class="fa-solid fa-star text-yellow-500 mr-2"></i>Specializations (Select
                                        multiple) <span class="text-red-500">*</span>
                                    </label>
                                    <select name="specializations[]" multiple required
                                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue @error('specializations') border-red-500 @enderror"
                                            size="5">
                                        @foreach($specializations as $specialization)
                                            <option value="{{ $specialization->id }}"
                                                {{ in_array($specialization->id, old('specializations', $guide ? $guide->specializations->pluck('id')->toArray() : [])) ? 'selected' : '' }}>
                                                {{ $specialization->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <p class="text-xs text-gray-500 mt-1">Hold Ctrl (Cmd on Mac) to select multiple</p>
                                    @error('specializations')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Bio -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        <i class="fa-solid fa-file-lines text-skyblue mr-2"></i>Bio / About Me <span
                                            class="text-red-500">*</span>
                                    </label>
                                    <textarea name="bio" rows="5" required minlength="50" maxlength="2000"
                                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue @error('bio') border-red-500 @enderror"
                                              placeholder="Tell travelers about yourself, your experience, and what makes you unique...">{{ old('bio', $guide->bio ?? '') }}</textarea>
                                    <p class="text-xs text-gray-500 mt-1">Minimum 50 characters, maximum 2000</p>
                                    @error('bio')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Description (Optional) -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        <i class="fa-solid fa-align-left text-gray-500 mr-2"></i>Additional Description
                                        (Optional)
                                    </label>
                                    <textarea name="description" rows="3"
                                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue"
                                              placeholder="Any additional information...">{{ old('description', $guide->description ?? '') }}</textarea>
                                </div>
                            </div>

                        @else
                            <!-- ========================================
                             AGENCY FORM
                        ======================================== -->
                            <div class="space-y-6">

                                <!-- Company Name -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        <i class="fa-solid fa-building text-green-600 mr-2"></i>Company / Agency Name
                                        <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" name="name" value="{{ old('name', $agency->name ?? '') }}"
                                           required maxlength="255"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue @error('name') border-red-500 @enderror"
                                           placeholder="e.g., Silk Road Travel Agency">
                                    @error('name')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Tagline -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        <i class="fa-solid fa-quote-left text-purple-500 mr-2"></i>Tagline (Optional)
                                    </label>
                                    <input type="text" name="tagline"
                                           value="{{ old('tagline', $agency->tagline ?? '') }}" maxlength="255"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue"
                                           placeholder="e.g., Your trusted partner in Uzbekistan">
                                </div>

                                <!-- Type & License Number -->
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                                            <i class="fa-solid fa-tag text-purple-500 mr-2"></i>Agency Type <span
                                                class="text-red-500">*</span>
                                        </label>
                                        <select name="type" required
                                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue @error('type') border-red-500 @enderror">
                                            <option value="">Select Type</option>
                                            <option
                                                value="Tour Operator" {{ old('type', $agency->type ?? '') == 'Tour Operator' ? 'selected' : '' }}>
                                                Tour Operator
                                            </option>
                                            <option
                                                value="Travel Agency" {{ old('type', $agency->type ?? '') == 'Travel Agency' ? 'selected' : '' }}>
                                                Travel Agency
                                            </option>
                                            <option
                                                value="DMC" {{ old('type', $agency->type ?? '') == 'DMC' ? 'selected' : '' }}>
                                                Destination Management Company (DMC)
                                            </option>
                                            <option
                                                value="Online Travel Agency" {{ old('type', $agency->type ?? '') == 'Online Travel Agency' ? 'selected' : '' }}>
                                                Online Travel Agency
                                            </option>
                                        </select>
                                        @error('type')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                                            <i class="fa-solid fa-certificate text-blue-500 mr-2"></i>License Number
                                            (Optional)
                                        </label>
                                        <input type="text" name="license_number"
                                               value="{{ old('license_number', $agency->license_number ?? '') }}"
                                               maxlength="100"
                                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue"
                                               placeholder="e.g., LIC-12345">
                                    </div>
                                </div>

                                <!-- Team Size & Established -->
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                                            <i class="fa-solid fa-users text-orange-500 mr-2"></i>Team Size <span
                                                class="text-red-500">*</span>
                                        </label>
                                        <input type="number" name="team_size"
                                               value="{{ old('team_size', $agency->team_size ?? '') }}" required min="1"
                                               max="1000"
                                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue @error('team_size') border-red-500 @enderror"
                                               placeholder="10">
                                        @error('team_size')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                                            <i class="fa-solid fa-calendar text-indigo-500 mr-2"></i>Established Year
                                            <span class="text-red-500">*</span>
                                        </label>
                                        <input type="number" name="established"
                                               value="{{ old('established', $agency->established ?? '') }}" required
                                               min="1900" max="{{ date('Y') }}"
                                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue @error('established') border-red-500 @enderror"
                                               placeholder="2010">
                                        @error('established')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <!-- CASCADING DROPDOWNS: Country → Region → City -->
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                                            <i class="fa-solid fa-globe text-blue-500 mr-2"></i>Country <span
                                                class="text-red-500">*</span>
                                        </label>
                                        <select name="country_id" id="country_id" required
                                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue @error('country_id') border-red-500 @enderror">
                                            <option value="">Select Country</option>
                                            @foreach($countries as $country)
                                                <option
                                                    value="{{ $country->id }}" {{ old('country_id', $agency->country_id ?? '') == $country->id ? 'selected' : '' }}>
                                                    {{ $country->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('country_id')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                                            <i class="fa-solid fa-map text-purple-500 mr-2"></i>Region <span
                                                class="text-red-500">*</span>
                                        </label>
                                        <select name="region_id" id="region_id" required
                                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue @error('region_id') border-red-500 @enderror"
                                                disabled>
                                            <option value="">Select Region</option>
                                            @foreach($regions as $region)
                                                <option
                                                    value="{{ $region->id }}" {{ old('region_id', $agency->region_id ?? '') == $region->id ? 'selected' : '' }}>
                                                    {{ $region->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('region_id')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                                            <i class="fa-solid fa-location-dot text-red-500 mr-2"></i>City <span
                                                class="text-red-500">*</span>
                                        </label>
                                        <select name="city_id" id="city_id" required
                                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue @error('city_id') border-red-500 @enderror"
                                                disabled>
                                            <option value="">Select City</option>
                                            @foreach($cities as $city)
                                                <option
                                                    value="{{ $city->id }}" {{ old('city_id', $agency->city_id ?? '') == $city->id ? 'selected' : '' }}>
                                                    {{ $city->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('city_id')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Location & Address -->
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                                            <i class="fa-solid fa-map-pin text-orange-500 mr-2"></i>Location (Optional)
                                        </label>
                                        <input type="text" name="location"
                                               value="{{ old('location', $agency->location ?? '') }}" maxlength="255"
                                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue"
                                               placeholder="e.g., Business District">
                                    </div>

                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                                            <i class="fa-solid fa-address-card text-indigo-500 mr-2"></i>Address
                                            (Optional)
                                        </label>
                                        <input type="text" name="address"
                                               value="{{ old('address', $agency->address ?? '') }}"
                                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue"
                                               placeholder="Full business address">
                                    </div>
                                </div>

                                <!-- Contact Info: Phone, Email, Website -->
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                                            <i class="fa-solid fa-phone text-green-500 mr-2"></i>Business Phone
                                            (Optional)
                                        </label>
                                        <input type="tel" name="phone" value="{{ old('phone', $agency->phone ?? '') }}"
                                               maxlength="20"
                                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue"
                                               placeholder="+998901234567">
                                    </div>

                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                                            <i class="fa-solid fa-envelope text-blue-500 mr-2"></i>Business Email
                                            (Optional)
                                        </label>
                                        <input type="email" name="email"
                                               value="{{ old('email', $agency->email ?? '') }}" maxlength="255"
                                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue"
                                               placeholder="info@agency.com">
                                    </div>

                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                                            <i class="fa-solid fa-globe text-skyblue mr-2"></i>Website (Optional)
                                        </label>
                                        <input type="url" name="website"
                                               value="{{ old('website', $agency->website ?? '') }}" maxlength="255"
                                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue"
                                               placeholder="https://www.example.com">
                                    </div>
                                </div>

                                <!-- Languages -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        <i class="fa-solid fa-language text-purple-500 mr-2"></i>Languages Offered
                                        (Select multiple) <span class="text-red-500">*</span>
                                    </label>
                                    <select name="languages[]" multiple required
                                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue @error('languages') border-red-500 @enderror"
                                            size="5">
                                        @foreach($languages as $language)
                                            <option value="{{ $language->id }}"
                                                {{ in_array($language->id, old('languages', $agency ? $agency->languages->pluck('id')->toArray() : [])) ? 'selected' : '' }}>
                                                {{ $language->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <p class="text-xs text-gray-500 mt-1">Hold Ctrl (Cmd on Mac) to select multiple</p>
                                    @error('languages')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Specializations -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        <i class="fa-solid fa-star text-yellow-500 mr-2"></i>Specializations (Select
                                        multiple) <span class="text-red-500">*</span>
                                    </label>
                                    <select name="specializations[]" multiple required
                                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue @error('specializations') border-red-500 @enderror"
                                            size="5">
                                        @foreach($specializations as $specialization)
                                            <option value="{{ $specialization->id }}"
                                                {{ in_array($specialization->id, old('specializations', $agency ? $agency->specializations->pluck('id')->toArray() : [])) ? 'selected' : '' }}>
                                                {{ $specialization->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <p class="text-xs text-gray-500 mt-1">Hold Ctrl (Cmd on Mac) to select multiple</p>
                                    @error('specializations')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Description -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        <i class="fa-solid fa-file-lines text-skyblue mr-2"></i>Company Description
                                        <span class="text-red-500">*</span>
                                    </label>
                                    <textarea name="description" rows="6" required minlength="100" maxlength="3000"
                                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue @error('description') border-red-500 @enderror"
                                              placeholder="Describe your company, services, what makes you unique, and why travelers should choose you...">{{ old('description', $agency->description ?? '') }}</textarea>
                                    <p class="text-xs text-gray-500 mt-1">Minimum 100 characters, maximum 3000</p>
                                    @error('description')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        <!-- Submit Buttons -->
                        <div class="flex gap-4">
                            <button type="button" onclick="window.history.back()"
                                    class="px-6 py-3 border-2 border-gray-300 text-gray-700 rounded-lg font-semibold hover:bg-gray-50 transition-colors">
                                <i class="fa-solid fa-arrow-left mr-2"></i>Back
                            </button>
                            <button type="submit"
                                    class="flex-1 bg-gradient-to-r from-skyblue to-blue-500 text-white py-3 rounded-lg font-semibold hover:shadow-lg transition-all duration-300">
                                <i class="fa-solid fa-arrow-right mr-2"></i>Continue to Photos
                            </button>
                        </div>

                    </form>
                </div>

                <!-- Help Text -->
                <div class="mt-6 text-center">
                    <p class="text-sm text-gray-600">
                        <i class="fa-solid fa-info-circle text-skyblue mr-1"></i>
                        Your information is saved automatically. You can come back and complete it later.
                    </p>
                </div>

            </div>
        </div>
    </section>

    @push('scripts')
        <script>
            // ========================================
            // CASCADING DROPDOWNS (Country → Region → City)
            // ========================================

            document.getElementById('country_id').addEventListener('change', function () {
                const countryId = this.value;
                const regionSelect = document.getElementById('region_id');
                const citySelect = document.getElementById('city_id');

                // Reset region and city
                regionSelect.innerHTML = '<option value="">Select Region</option>';
                citySelect.innerHTML = '<option value="">Select City</option>';
                regionSelect.disabled = true;
                citySelect.disabled = true;

                if (countryId) {
                    // Fetch regions via AJAX
                    fetch(`/api/regions/${countryId}`)
                        .then(response => response.json())
                        .then(data => {
                            data.forEach(region => {
                                const option = document.createElement('option');
                                option.value = region.id;
                                option.textContent = region.name;
                                regionSelect.appendChild(option);
                            });
                            regionSelect.disabled = false;
                        })
                        .catch(error => console.error('Error fetching regions:', error));
                }
            });

            document.getElementById('region_id').addEventListener('change', function () {
                const regionId = this.value;
                const citySelect = document.getElementById('city_id');

                // Reset city
                citySelect.innerHTML = '<option value="">Select City</option>';
                citySelect.disabled = true;

                if (regionId) {
                    // Fetch cities via AJAX
                    fetch(`/api/cities/${regionId}`)
                        .then(response => response.json())
                        .then(data => {
                            data.forEach(city => {
                                const option = document.createElement('option');
                                option.value = city.id;
                                option.textContent = city.name;
                                citySelect.appendChild(option);
                            });
                            citySelect.disabled = false;
                        })
                        .catch(error => console.error('Error fetching cities:', error));
                }
            });

            // Enable region/city dropdowns on page load if values exist (for editing)
            window.addEventListener('DOMContentLoaded', function () {
                const countrySelect = document.getElementById('country_id');
                const regionSelect = document.getElementById('region_id');

                if (countrySelect.value) {
                    // Trigger country change to load regions
                    countrySelect.dispatchEvent(new Event('change'));

                    // If region has value, trigger its change too after a delay
                    setTimeout(() => {
                        if (regionSelect.value) {
                            regionSelect.dispatchEvent(new Event('change'));
                        }
                    }, 500);
                }
            });
        </script>
    @endpush
@endsection








