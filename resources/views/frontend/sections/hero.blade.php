<!-- Hero Section -->
<section id="hero-section" class="relative bg-gradient-to-br from-skyblue to-blue-400 text-white py-12 md:py-16 lg:py-20">
    <!-- Background Image -->
    <div class="absolute inset-0 z-0">
        @if($heroSetting && $heroSetting->background_image)
            <img class="w-full h-full object-cover opacity-30" src="{{ asset('storage/'.$heroSetting->background_image) }}" alt="Uzbekistan Travel">
        @else
            <img class="w-full h-full object-cover opacity-30" src="{{ asset('back.png') }}" alt="Uzbekistan Travel">
        @endif
        <div class="absolute inset-0 bg-gradient-to-br from-skyblue/60 to-blue-400/60"></div>
    </div>

    <div class="container mx-auto px-4 relative z-10">
        <div class="max-w-6xl mx-auto text-center">
            <!-- Title and Subtitle from Database -->
            <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold mb-4 lg:mb-6">
                {{ $heroSetting->title ?? 'Explore the Heart of the Silk Road' }}
            </h1>
            <p class="text-base md:text-lg lg:text-xl mb-6 lg:mb-8 opacity-90">
                {{ $heroSetting->subtitle ?? 'Discover the wonders of Uzbekistan with our verified local guides and professional travel agencies' }}
            </p>

            <!-- Modern Search Bar -->
            <div class="bg-white/40 rounded-2xl p-3 md:p-4 mb-6 lg:mb-8 max-w-6xl mx-auto shadow-2xl">
                <div class="flex flex-col md:flex-row gap-2">
                    <!-- Search Input -->
                    <div class="flex-1 relative">
                        <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <input type="text" id="searchInput" placeholder="Search destinations, guides, or experiences..." class="w-full pl-12 pr-4 py-3 text-gray-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-skyblue border border-gray-200">
                    </div>

                    <!-- City Dropdown (From Database) -->
                    <div class="relative" id="cityDropdown">
                        <button type="button" onclick="toggleCityDropdown()" class="w-full md:min-w-72 px-4 py-3 text-left text-gray-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-skyblue border border-gray-200 bg-white hover:bg-gray-50 transition-colors flex items-center justify-between">
                            <div class="flex items-center">
                                <i class="fa-solid fa-location-dot text-skyblue mr-3"></i>
                                <span id="selectedCity">All Cities</span>
                            </div>
                            <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300" id="cityChevron"></i>
                        </button>

                        <!-- City Dropdown Menu -->
                        <div id="cityDropdownMenu" class="hidden absolute top-full left-0 right-0 mt-2 bg-white rounded-xl shadow-2xl border border-gray-100 z-50 max-h-96 overflow-y-auto">
                            <!-- All Cities Option -->
                            <button type="button" onclick="selectCity('', 'All Cities')" class="w-full flex items-center gap-3 p-3 hover:bg-blue-50 transition-colors group">
                                <div class="w-16 h-12 bg-gradient-to-br from-skyblue to-blue-400 rounded-lg flex items-center justify-center">
                                    <i class="fa-solid fa-globe text-white text-2xl"></i>
                                </div>
                                <div class="flex-1 text-left">
                                    <div class="font-semibold text-gray-900 group-hover:text-skyblue transition-colors">All Cities</div>
                                    <div class="text-xs text-gray-500">Browse all destinations</div>
                                </div>
                                <i class="fa-solid fa-globe text-skyblue"></i>
                            </button>

                            <!-- Cities from Database with ImageHelper -->
                            @php
                                use App\Helpers\ImageHelper;
                            @endphp
                            @foreach($cities as $city)
                                <button type="button" onclick="selectCity('{{ $city->code ?? strtolower($city->name) }}', '{{ $city->name }}')" class="w-full flex items-center gap-3 p-3 hover:bg-blue-50 transition-colors group">
                                    <img src="{{ ImageHelper::getCityImageUrl($city->image, $city->name) }}"
                                         alt="{{ $city->name }}"
                                         class="w-16 h-12 object-cover rounded-lg">
                                    <div class="flex-1 text-left">
                                        <div class="font-semibold text-gray-900 group-hover:text-skyblue transition-colors">{{ $city->name }}</div>
                                        <div class="text-xs text-gray-500">{{ Str::limit($city->description ?? 'Explore ' . $city->name, 40) }}</div>
                                    </div>
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <!-- Service Type Dropdown (From Database) -->
                    <div class="relative" id="serviceDropdown">
                        <button type="button" onclick="toggleServiceDropdown()" class="w-full md:min-w-60 px-4 py-3 text-left text-gray-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-skyblue border border-gray-200 bg-white hover:bg-gray-50 transition-colors flex items-center justify-between">
                            <div class="flex items-center">
                                <i class="fa-solid fa-briefcase text-purple-600 mr-3"></i>
                                <span id="selectedService">All Services</span>
                            </div>
                            <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300" id="serviceChevron"></i>
                        </button>

                        <!-- Service Dropdown Menu -->
                        <div id="serviceDropdownMenu" class="hidden absolute top-full left-0 right-0 mt-2 bg-white rounded-xl shadow-2xl border border-gray-100 z-50">
                            @foreach($serviceTypes as $service)
                                <button type="button" onclick="selectService('{{ $service->value }}', '{{ $service->name }}')" class="w-full flex items-center gap-4 p-4 hover:bg-blue-50 transition-colors group">
                                    <div class="w-12 h-12 rounded-lg flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition-transform" style="background-color: {{ $service->bg_color }}">
                                        <i class="fa-solid {{ $service->icon }} text-xl" style="color: {{ $service->color }}"></i>
                                    </div>
                                    <div class="flex-1 text-left">
                                        <div class="font-semibold text-gray-900 group-hover:text-skyblue transition-colors">{{ $service->name }}</div>
                                        <div class="text-xs text-gray-500">{{ $service->description }}</div>
                                    </div>
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <!-- Search Button -->
                    <button onclick="handleSearch()" class="bg-gradient-to-r from-coral to-orange-500 hover:from-orange-500 hover:to-coral text-white px-6 py-3 rounded-xl font-semibold transition-all duration-300 flex items-center justify-center shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                        <i class="fa-solid fa-search mr-2"></i>
                        <span class="hidden md:inline">Search</span>
                        <span class="md:hidden">Go</span>
                    </button>
                </div>
            </div>

            <!-- CTA Buttons -->
            <div class="flex flex-col sm:flex-row justify-center gap-3 sm:gap-4 mb-8 lg:mb-12">
                <button onclick="showGuides()" class="bg-white text-skyblue px-6 lg:px-8 py-3 rounded-xl font-semibold hover:bg-gray-100 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                    <i class="fa-solid fa-user-tie mr-2"></i>Find Local Guides
                </button>
                <button onclick="showAgencies()" class="border-2 border-white text-white px-6 lg:px-8 py-3 rounded-xl font-semibold hover:bg-white hover:text-skyblue transition-all duration-300 backdrop-blur-sm">
                    <i class="fa-solid fa-briefcase mr-2"></i>Browse Travel Agencies
                </button>
            </div>

            <!-- Stats (From Database) -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-8 max-w-3xl mx-auto">
                <div class="text-center">
                    <div class="text-2xl md:text-3xl font-bold">{{ number_format($stats['guides_count']) }}+</div>
                    <div class="text-xs md:text-sm opacity-80">Verified Guides</div>
                </div>
                <div class="text-center">
                    <div class="text-2xl md:text-3xl font-bold">{{ number_format($stats['agencies_count']) }}+</div>
                    <div class="text-xs md:text-sm opacity-80">Travel Agencies</div>
                </div>
                <div class="text-center">
                    <div class="text-2xl md:text-3xl font-bold">{{ number_format($stats['cities_count']) }}+</div>
                    <div class="text-xs md:text-sm opacity-80">Ancient Cities</div>
                </div>
                <div class="text-center">
                    <div class="text-2xl md:text-3xl font-bold">{{ number_format($stats['average_rating'], 1) }}/5</div>
                    <div class="text-xs md:text-sm opacity-80">Average Rating</div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    let selectedCityValue = '';
    let selectedServiceValue = '';

    function toggleCityDropdown() {
        const menu = document.getElementById('cityDropdownMenu');
        const chevron = document.getElementById('cityChevron');
        const serviceMenu = document.getElementById('serviceDropdownMenu');

        serviceMenu.classList.add('hidden');
        document.getElementById('serviceChevron').style.transform = 'rotate(0deg)';

        if (menu.classList.contains('hidden')) {
            menu.classList.remove('hidden');
            chevron.style.transform = 'rotate(180deg)';
        } else {
            menu.classList.add('hidden');
            chevron.style.transform = 'rotate(0deg)';
        }
    }

    function toggleServiceDropdown() {
        const menu = document.getElementById('serviceDropdownMenu');
        const chevron = document.getElementById('serviceChevron');
        const cityMenu = document.getElementById('cityDropdownMenu');

        cityMenu.classList.add('hidden');
        document.getElementById('cityChevron').style.transform = 'rotate(0deg)';

        if (menu.classList.contains('hidden')) {
            menu.classList.remove('hidden');
            chevron.style.transform = 'rotate(180deg)';
        } else {
            menu.classList.add('hidden');
            chevron.style.transform = 'rotate(0deg)';
        }
    }

    function selectCity(value, name) {
        selectedCityValue = value;
        document.getElementById('selectedCity').textContent = name;
        document.getElementById('cityDropdownMenu').classList.add('hidden');
        document.getElementById('cityChevron').style.transform = 'rotate(0deg)';
    }

    function selectService(value, name) {
        selectedServiceValue = value;
        document.getElementById('selectedService').textContent = name;
        document.getElementById('serviceDropdownMenu').classList.add('hidden');
        document.getElementById('serviceChevron').style.transform = 'rotate(0deg)';
    }

    document.addEventListener('click', function(event) {
        const cityDropdown = document.getElementById('cityDropdown');
        const serviceDropdown = document.getElementById('serviceDropdown');

        if (cityDropdown && !cityDropdown.contains(event.target)) {
            document.getElementById('cityDropdownMenu')?.classList.add('hidden');
            document.getElementById('cityChevron').style.transform = 'rotate(0deg)';
        }

        if (serviceDropdown && !serviceDropdown.contains(event.target)) {
            document.getElementById('serviceDropdownMenu')?.classList.add('hidden');
            document.getElementById('serviceChevron').style.transform = 'rotate(0deg)';
        }
    });

    function handleSearch() {
        const searchTerm = document.getElementById('searchInput').value.trim();
        const city = selectedCityValue;
        const service = selectedServiceValue;

        let queryParams = [];
        if (searchTerm) queryParams.push(`search=${encodeURIComponent(searchTerm)}`);
        if (city) queryParams.push(`city=${encodeURIComponent(city)}`);
        if (service) queryParams.push(`service=${encodeURIComponent(service)}`);

        let route = '';
        if (searchTerm) {
            route = '{{ route("search") }}';
        } else {
            if (service === 'guides') route = '{{ route("guides") }}';
            else if (service === 'agencies') route = '{{ route("agencies") }}';
            else if (city || service === '') route = '{{ route("search") }}';
            else {
                Swal.fire({
                    icon: 'info',
                    title: 'Search',
                    text: 'Please select at least one filter or enter a search term',
                    confirmButtonColor: '#87CEEB'
                });
                return;
            }
        }

        if (queryParams.length > 0) route += '?' + queryParams.join('&');

        // ✅ show loader
        Swal.fire({
            title: 'Searching...',
            html: 'Finding the best matches for you',
            allowOutsideClick: false,
            showConfirmButton: false,
            didOpen: () => Swal.showLoading()
        });

        // ✅ IMPORTANT: close Swal BEFORE the browser navigates (prevents blink on back)
        // Use a tiny delay so user sees loading, then close and navigate
        setTimeout(() => {
            Swal.close();
            window.location.href = route;
        }, 500); // 250-400ms feels good
    }

    document.getElementById('searchInput')?.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') handleSearch();
    });

    // ✅ If user navigates away (including back/forward), close Swal immediately
    window.addEventListener('pagehide', function () {
        if (typeof Swal !== 'undefined') Swal.close();
    });

    // ✅ On back restore, ensure no leftover popup
    window.addEventListener('pageshow', function () {
        if (typeof Swal !== 'undefined') Swal.close();
    });
</script>

