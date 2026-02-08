<!-- Agency Professional Info Form -->

<!-- Company Name -->
<div>
    <label class="block text-sm font-semibold text-gray-700 mb-2">
        <i class="fa-solid fa-building text-green-600 mr-2"></i>Company / Agency Name <span class="text-red-500">*</span>
    </label>
    <input type="text" name="name" value="{{ old('name', $agency->name ?? '') }}" required maxlength="255"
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
    <input type="text" name="tagline" value="{{ old('tagline', $agency->tagline ?? '') }}" maxlength="255"
           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue"
           placeholder="e.g., Your trusted partner in Uzbekistan">
</div>

<!-- Type & License Number -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="border-2 border-yellow-200 bg-yellow-50 rounded-lg p-4">
        <div class="flex items-center mb-3">
            <i class="fa-solid fa-exclamation-triangle text-yellow-600 mr-2"></i>
            <p class="text-xs font-semibold text-yellow-800">Changing type requires admin approval</p>
        </div>

        <label class="block text-sm font-semibold text-gray-700 mb-2">
            <i class="fa-solid fa-tag text-purple-500 mr-2"></i>Agency Type <span class="text-red-500">*</span>
        </label>
        <select name="type" required
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue @error('type') border-red-500 @enderror">
            <option value="">Select Type</option>
            <option value="Tour Operator" {{ old('type', $agency->type ?? '') == 'Tour Operator' ? 'selected' : '' }}>Tour Operator</option>
            <option value="Travel Agency" {{ old('type', $agency->type ?? '') == 'Travel Agency' ? 'selected' : '' }}>Travel Agency</option>
            <option value="DMC" {{ old('type', $agency->type ?? '') == 'DMC' ? 'selected' : '' }}>Destination Management Company (DMC)</option>
            <option value="Online Travel Agency" {{ old('type', $agency->type ?? '') == 'Online Travel Agency' ? 'selected' : '' }}>Online Travel Agency</option>
        </select>
        @error('type')
        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">
            <i class="fa-solid fa-certificate text-blue-500 mr-2"></i>License Number (Optional)
        </label>
        <input type="text" name="license_number" value="{{ old('license_number', $agency->license_number ?? '') }}" maxlength="100"
               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue"
               placeholder="e.g., LIC-12345">
    </div>
</div>

<!-- Team Size & Established -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">
            <i class="fa-solid fa-users text-orange-500 mr-2"></i>Team Size <span class="text-red-500">*</span>
        </label>
        <input type="number" name="team_size" value="{{ old('team_size', $agency->team_size ?? '') }}" required min="1" max="1000"
               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue @error('team_size') border-red-500 @enderror"
               placeholder="10">
        @error('team_size')
        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">
            <i class="fa-solid fa-calendar text-indigo-500 mr-2"></i>Established Year <span class="text-red-500">*</span>
        </label>
        <input type="number" name="established" value="{{ old('established', $agency->established ?? '') }}" required min="1900" max="{{ date('Y') }}"
               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue @error('established') border-red-500 @enderror"
               placeholder="2010">
        @error('established')
        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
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
            <select name="country_id" id="country_id_agency" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue @error('country_id') border-red-500 @enderror">
                <option value="">Select Country</option>
                @foreach($countries as $country)
                    <option value="{{ $country->id }}" {{ old('country_id', $agency->country_id ?? '') == $country->id ? 'selected' : '' }}>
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
            <select name="region_id" id="region_id_agency" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue @error('region_id') border-red-500 @enderror">
                <option value="">Select Region</option>
                @foreach($regions as $region)
                    <option value="{{ $region->id }}" {{ old('region_id', $agency->region_id ?? '') == $region->id ? 'selected' : '' }}>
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
            <select name="city_id" id="city_id_agency" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue @error('city_id') border-red-500 @enderror">
                <option value="">Select City</option>
                @foreach($cities as $city)
                    <option value="{{ $city->id }}" {{ old('city_id', $agency->city_id ?? '') == $city->id ? 'selected' : '' }}>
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
        <input type="text" name="location" value="{{ old('location', $agency->location ?? '') }}" maxlength="255"
               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue"
               placeholder="e.g., Business District">
    </div>

    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">
            <i class="fa-solid fa-address-card text-indigo-500 mr-2"></i>Address (Optional)
        </label>
        <input type="text" name="address" value="{{ old('address', $agency->address ?? '') }}"
               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue"
               placeholder="Full business address">
    </div>
</div>

<!-- Contact Info -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">
            <i class="fa-solid fa-phone text-green-500 mr-2"></i>Business Phone (Optional)
        </label>
        <input type="tel" name="phone" value="{{ old('phone', $agency->phone ?? '') }}" maxlength="20"
               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue"
               placeholder="+998901234567">
    </div>

    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">
            <i class="fa-solid fa-envelope text-blue-500 mr-2"></i>Business Email (Optional)
        </label>
        <input type="email" name="email" value="{{ old('email', $agency->email ?? '') }}" maxlength="255"
               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue"
               placeholder="info@agency.com">
    </div>

    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">
            <i class="fa-solid fa-globe text-skyblue mr-2"></i>Website (Optional)
        </label>
        <input type="url" name="website" value="{{ old('website', $agency->website ?? '') }}" maxlength="255"
               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue"
               placeholder="https://www.example.com">
    </div>
</div>

<!-- Languages (Requires Approval) -->
<div class="border-2 border-yellow-200 bg-yellow-50 rounded-lg p-4">
    <div class="flex items-center mb-3">
        <i class="fa-solid fa-exclamation-triangle text-yellow-600 mr-2"></i>
        <p class="text-sm font-semibold text-yellow-800">Changing languages requires admin approval</p>
    </div>

    <label class="block text-sm font-semibold text-gray-700 mb-2">
        <i class="fa-solid fa-language text-purple-500 mr-2"></i>Languages Offered (Select multiple) <span class="text-red-500">*</span>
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
        <i class="fa-solid fa-file-lines text-skyblue mr-2"></i>Company Description <span class="text-red-500">*</span>
    </label>
    <textarea name="description" rows="6" required minlength="100" maxlength="3000"
              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue @error('description') border-red-500 @enderror"
              placeholder="Describe your company, services, what makes you unique, and why travelers should choose you...">{{ old('description', $agency->description ?? '') }}</textarea>
    <p class="text-xs text-gray-500 mt-1">Minimum 100 characters, maximum 3000</p>
    @error('description')
    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
    @enderror
</div>

@push('scripts')
    <script>
        // Cascading dropdowns for Agency
        document.getElementById('country_id_agency').addEventListener('change', function() {
            const countryId = this.value;
            const regionSelect = document.getElementById('region_id_agency');
            const citySelect = document.getElementById('city_id_agency');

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

        document.getElementById('region_id_agency').addEventListener('change', function() {
            const regionId = this.value;
            const citySelect = document.getElementById('city_id_agency');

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
            const countrySelect = document.getElementById('country_id_agency');
            const regionSelect = document.getElementById('region_id_agency');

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
