<!-- Guide Professional Info Form -->

<!-- Title -->
<div>
    <label class="block text-sm font-semibold text-gray-700 mb-2">
        <i class="fa-solid fa-id-badge text-skyblue mr-2"></i>Professional Title <span class="text-red-500">*</span>
    </label>
    <input type="text" name="title" value="{{ old('title', $guide->title ?? '') }}" required maxlength="255"
           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue @error('title') border-red-500 @enderror"
           placeholder="e.g., Professional Tour Guide">
    @error('title')
    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
    @enderror
</div>

<!-- Tagline -->
<div>
    <label class="block text-sm font-semibold text-gray-700 mb-2">
        <i class="fa-solid fa-quote-left text-purple-500 mr-2"></i>Tagline (Optional)
    </label>
    <input type="text" name="tagline" value="{{ old('tagline', $guide->tagline ?? '') }}" maxlength="255"
           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue"
           placeholder="e.g., Your gateway to Uzbekistan's hidden gems">
</div>

<!-- Experience & Rates -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">
            <i class="fa-solid fa-award text-skyblue mr-2"></i>Years of Experience <span class="text-red-500">*</span>
        </label>
        <input type="number" name="experience_years" value="{{ old('experience_years', $guide->experience_years ?? '') }}" required min="0" max="50"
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
        <input type="number" name="hourly_rate" value="{{ old('hourly_rate', $guide->hourly_rate ?? '') }}" step="0.01" min="0"
               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue"
               placeholder="25.00">
    </div>

    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">
            <i class="fa-solid fa-dollar-sign text-green-500 mr-2"></i>Daily Rate (USD)
        </label>
        <input type="number" name="daily_rate" value="{{ old('daily_rate', $guide->daily_rate ?? '') }}" step="0.01" min="0"
               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue"
               placeholder="150.00">
    </div>
</div>

<!-- Location (Requires Approval) -->
<div class="border-2 border-yellow-200 bg-yellow-50 rounded-lg p-4">
    <div class="flex items-center mb-3">
        <i class="fa-solid fa-exclamation-triangle text-yellow-600 mr-2"></i>
        <p class="text-sm font-semibold text-yellow-800">Changing location requires admin approval</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
                <i class="fa-solid fa-globe text-blue-500 mr-2"></i>Country <span class="text-red-500">*</span>
            </label>
            <select name="country_id" id="country_id" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue @error('country_id') border-red-500 @enderror">
                <option value="">Select Country</option>
                @foreach($countries as $country)
                    <option value="{{ $country->id }}" {{ old('country_id', $guide->country_id ?? '') == $country->id ? 'selected' : '' }}>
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
                <i class="fa-solid fa-map text-purple-500 mr-2"></i>Region <span class="text-red-500">*</span>
            </label>
            <select name="region_id" id="region_id" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue @error('region_id') border-red-500 @enderror">
                <option value="">Select Region</option>
                @foreach($regions as $region)
                    <option value="{{ $region->id }}" {{ old('region_id', $guide->region_id ?? '') == $region->id ? 'selected' : '' }}>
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
                <i class="fa-solid fa-location-dot text-red-500 mr-2"></i>City <span class="text-red-500">*</span>
            </label>
            <select name="city_id" id="city_id" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue @error('city_id') border-red-500 @enderror">
                <option value="">Select City</option>
                @foreach($cities as $city)
                    <option value="{{ $city->id }}" {{ old('city_id', $guide->city_id ?? '') == $city->id ? 'selected' : '' }}>
                        {{ $city->name }}
                    </option>
                @endforeach
            </select>
            @error('city_id')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>
</div>

<!-- Location & Address -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">
            <i class="fa-solid fa-map-pin text-orange-500 mr-2"></i>Location (Optional)
        </label>
        <input type="text" name="location" value="{{ old('location', $guide->location ?? '') }}" maxlength="255"
               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue"
               placeholder="e.g., City Center, Old Town">
    </div>

    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">
            <i class="fa-solid fa-address-card text-indigo-500 mr-2"></i>Address (Optional)
        </label>
        <input type="text" name="address" value="{{ old('address', $guide->address ?? '') }}"
               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue"
               placeholder="Full address">
    </div>
</div>

<!-- Languages (Requires Approval) -->
<div class="border-2 border-yellow-200 bg-yellow-50 rounded-lg p-4">
    <div class="flex items-center mb-3">
        <i class="fa-solid fa-exclamation-triangle text-yellow-600 mr-2"></i>
        <p class="text-sm font-semibold text-yellow-800">Changing languages requires admin approval</p>
    </div>

    <label class="block text-sm font-semibold text-gray-700 mb-2">
        <i class="fa-solid fa-language text-purple-500 mr-2"></i>Languages (Select multiple) <span class="text-red-500">*</span>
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

<!-- Specializations (Requires Approval) -->
<div class="border-2 border-yellow-200 bg-yellow-50 rounded-lg p-4">
    <div class="flex items-center mb-3">
        <i class="fa-solid fa-exclamation-triangle text-yellow-600 mr-2"></i>
        <p class="text-sm font-semibold text-yellow-800">Changing specializations requires admin approval</p>
    </div>

    <label class="block text-sm font-semibold text-gray-700 mb-2">
        <i class="fa-solid fa-star text-yellow-500 mr-2"></i>Specializations (Select multiple) <span class="text-red-500">*</span>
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
        <i class="fa-solid fa-file-lines text-skyblue mr-2"></i>Bio / About Me <span class="text-red-500">*</span>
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
        <i class="fa-solid fa-align-left text-gray-500 mr-2"></i>Additional Description (Optional)
    </label>
    <textarea name="description" rows="3"
              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue"
              placeholder="Any additional information...">{{ old('description', $guide->description ?? '') }}</textarea>
</div>

@push('scripts')
    <script>
        // Cascading dropdowns for Guide
        document.getElementById('country_id').addEventListener('change', function() {
            const countryId = this.value;
            const regionSelect = document.getElementById('region_id');
            const citySelect = document.getElementById('city_id');

            regionSelect.innerHTML = '<option value="">Select Region</option>';
            citySelect.innerHTML = '<option value="">Select City</option>';
            regionSelect.disabled = true;
            citySelect.disabled = true;

            if (countryId) {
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
                    });
            }
        });

        document.getElementById('region_id').addEventListener('change', function() {
            const regionId = this.value;
            const citySelect = document.getElementById('city_id');

            citySelect.innerHTML = '<option value="">Select City</option>';
            citySelect.disabled = true;

            if (regionId) {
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
                    });
            }
        });

        // Enable dropdowns on page load if values exist
        window.addEventListener('DOMContentLoaded', function() {
            const countrySelect = document.getElementById('country_id');
            const regionSelect = document.getElementById('region_id');

            if (countrySelect.value) {
                countrySelect.dispatchEvent(new Event('change'));

                setTimeout(() => {
                    if (regionSelect.value) {
                        regionSelect.dispatchEvent(new Event('change'));
                    }
                }, 500);
            }
        });
    </script>
@endpush
