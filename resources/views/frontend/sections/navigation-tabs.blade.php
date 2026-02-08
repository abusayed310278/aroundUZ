@php
    use App\Helpers\ImageHelper;

    // Get current country (default: Uzbekistan)
    $currentCountryId = session('country_id', 1); // 1 = Uzbekistan (UZS)

    // Get filter data from database
    $cities = $cities ?? \App\Models\City::where('status', 'active')->orderBy('name')->get();
    $languages = $languages ?? \App\Models\Language::where('is_active', '1')->orderBy('name')->get();
    $priceRanges = $priceRanges ?? \App\Models\PriceRange::getActive($currentCountryId);

    // Hardcoded ratings (standard)
    $ratings = [
        ['value' => '5', 'label' => '5 Stars'],
        ['value' => '4', 'label' => '4+ Stars'],
        ['value' => '3', 'label' => '3+ Stars'],
    ];
@endphp

  {{--  <!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />--}}

<!-- Navigation Tabs -->
{{--<section id="navigation-tabs" class="bg-white border-b border-gray-200 sticky top-[73px] lg:top-[97px] z-40">--}}
<section id="navigation-tabs" class="bg-white border-b border-gray-200">
    <div class="container mx-auto px-4">
        <div class="flex justify-center overflow-x-auto">
            <div class="flex bg-gray-100 rounded-md p-1 my-4 min-w-max">
                <button id="guides-tab" onclick="switchTab('guides')" class="px-6 lg:px-8 py-2 lg:py-3 rounded-md font-medium transition-all duration-200 bg-skyblue text-white whitespace-nowrap">
                    <i class="fa-solid fa-user-tie mr-2"></i>Local Guides
                </button>
                <button id="agencies-tab" onclick="switchTab('agencies')" class="px-6 lg:px-8 py-2 lg:py-3 rounded-md font-medium transition-all duration-200 text-gray-600 hover:text-gray-900 whitespace-nowrap">
                    <i class="fa-solid fa-briefcase mr-2"></i>Travel Agencies
                </button>
            </div>
        </div>
    </div>
</section>

<!-- Filters Section -->
<section id="filters-section" class="bg-white py-4 lg:py-6 border-b border-gray-200">
    <div class="container mx-auto px-4">
        <!-- Mobile Filter Button -->
        <div class="lg:hidden mb-4">
            <button id="mobileFilterBtn" onclick="toggleMobileFilters()" class="w-full bg-skyblue text-white py-3 rounded-md font-medium flex items-center justify-center">
                <i class="fa-solid fa-filter mr-2"></i>
                Show Filters
            </button>
        </div>

        <!-- Filters Container -->
        <div id="filtersContainer" class="hidden lg:flex flex-col lg:flex-row items-start lg:items-center justify-between gap-4">
            <!-- Left Filters -->
            <div class="flex flex-col lg:flex-row items-start lg:items-center gap-3 lg:gap-6 w-full lg:w-auto">
                <div class="flex items-center gap-2 w-full lg:w-auto">
                    <i class="fa-solid fa-filter text-gray-500"></i>
                    <span class="font-medium text-gray-700">Filters:</span>
                </div>

                <!-- City Filter (with images - Square 32x32) -->
                <select id="locationFilter" class="select2-cities w-full lg:w-auto" style="width: 200px;">
                    <option value="">All Locations</option>
                    @foreach($cities as $city)
                        <option value="{{ $city->id }}"
                                data-image="{{ ImageHelper::getCityImageUrl($city->image, $city->name) }}">
                            {{ $city->name }}
                        </option>
                    @endforeach
                </select>

                <!-- Language Filter (with flags - Round 24x24) -->
                <select id="languageFilter" class="select2-languages w-full lg:w-auto" style="width: 200px;">
                    <option value="">All Languages</option>
                    @foreach($languages as $language)
                        <option value="{{ $language->id }}"
                                data-flag="{{ strtolower($language->code ?? $language->flag_code ?? 'un') }}">
                            {{ $language->name }}
                        </option>
                    @endforeach
                </select>

                <!-- Price Range Filter (from database) -->
                <select id="priceFilter" class="border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-skyblue w-full lg:w-auto">
                    <option value="">Price Range</option>
                    @foreach($priceRanges as $range)
                        <option value="{{ $range->id }}">{{ $range->label }}</option>
                    @endforeach
                </select>

                <!-- Rating Filter (hardcoded) -->
                <select id="ratingFilter" class="border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-skyblue w-full lg:w-auto">
                    <option value="">Rating</option>
                    @foreach($ratings as $rating)
                        <option value="{{ $rating['value'] }}">{{ $rating['label'] }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Right Side - Sort & View -->
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3 lg:gap-4 w-full lg:w-auto">
                <div class="flex items-center gap-2 w-full sm:w-auto">
                    <span class="text-gray-600 whitespace-nowrap">Sort by:</span>
                    <select id="sortFilter" class="border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-skyblue flex-1 sm:flex-none">
                        <option value="popular">Most Popular</option>
                        <option value="rating">Highest Rated</option>
                        <option value="price-low">Price: Low to High</option>
                        <option value="price-high">Price: High to Low</option>
                        <option value="newest">Newest</option>
                    </select>
                </div>

                <div class="hidden sm:flex border border-gray-300 rounded-md">
                    <button id="gridViewBtn" onclick="changeView('grid')" class="p-2 hover:bg-gray-100 border-r border-gray-300 rounded-l-md bg-skyblue text-white">
                        <i class="fa-solid fa-th-large"></i>
                    </button>
                    <button id="listViewBtn" onclick="changeView('list')" class="p-2 hover:bg-gray-100 text-gray-600 rounded-r-md">
                        <i class="fa-solid fa-list"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

@push('styles')
    <style>
        /* Select2 Container */
        .select2-container--default .select2-selection--single {
            height: 42px !important;
            border: 1px solid #d1d5db !important;
            border-radius: 0.375rem !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 40px !important;
            padding-left: 12px !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 40px !important;
        }

        /* Select2 Focus */
        .select2-container--default.select2-container--focus .select2-selection--single {
            border-color: #87CEEB !important;
            box-shadow: 0 0 0 2px rgba(135, 206, 235, 0.2) !important;
        }

        /* Select2 Dropdown */
        .select2-dropdown {
            border: 1px solid #d1d5db !important;
            border-radius: 0.375rem !important;
        }
    </style>
@endpush

@push('scripts')
   {{-- <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>--}}

    <script>
        let currentView = 'grid';
        let currentTab = 'guides';

        // Initialize Select2 on page load
        $(document).ready(function() {
            initializeSelect2();
            attachFilterListeners();
        });

        function initializeSelect2() {
            // City Filter with Images (Square 32x32 with rounded corners)
            $('.select2-cities').select2({
                templateResult: formatCityOption,
                templateSelection: formatCitySelection,
                escapeMarkup: function(markup) { return markup; },
                placeholder: 'All Locations',
                allowClear: true
            });

            // Language Filter with Flags (Round 24x24)
            $('.select2-languages').select2({
                templateResult: formatLanguageOption,
                templateSelection: formatLanguageSelection,
                escapeMarkup: function(markup) { return markup; },
                placeholder: 'All Languages',
                allowClear: true
            });
        }

        // Format city option with square image (slightly rounded)
        function formatCityOption(city) {
            if (!city.id) {
                return city.text;
            }

            var imageUrl = $(city.element).data('image');
            var $city = $(
                '<span><img src="' + imageUrl + '" style="width: 32px; height: 32px; object-fit: cover; border-radius: 4px; margin-right: 8px; vertical-align: middle; display: inline-block;" />' + city.text + '</span>'
            );
            return $city;
        }

        function formatCitySelection(city) {
            if (!city.id) {
                return city.text;
            }
            return formatCityOption(city);
        }

        // Format language option with round flag
        function formatLanguageOption(language) {
            if (!language.id) {
                return language.text;
            }

            var flagCode = $(language.element).data('flag');
            var flagUrl = 'https://flagcdn.com/w40/' + flagCode + '.png';

            var $language = $(
                '<span><img src="' + flagUrl + '" style="width: 24px; height: 24px; object-fit: cover; border-radius: 50%; margin-right: 8px; vertical-align: middle; display: inline-block;" />' + language.text + '</span>'
            );
            return $language;
        }

        function formatLanguageSelection(language) {
            if (!language.id) {
                return language.text;
            }
            return formatLanguageOption(language);
        }

        function switchTab(tab) {
            currentTab = tab;
            const guidesTab = document.getElementById('guides-tab');
            const agenciesTab = document.getElementById('agencies-tab');
            const guidesSection = document.getElementById('local-guides-section');
            const agenciesSection = document.getElementById('travel-agencies-section');

            if (tab === 'guides') {
                guidesTab.classList.add('bg-skyblue', 'text-white');
                guidesTab.classList.remove('text-gray-600', 'hover:text-gray-900');
                agenciesTab.classList.remove('bg-skyblue', 'text-white');
                agenciesTab.classList.add('text-gray-600', 'hover:text-gray-900');

                guidesSection.classList.remove('hidden');
                agenciesSection.classList.add('hidden');
            } else {
                agenciesTab.classList.add('bg-skyblue', 'text-white');
                agenciesTab.classList.remove('text-gray-600', 'hover:text-gray-900');
                guidesTab.classList.remove('bg-skyblue', 'text-white');
                guidesTab.classList.add('text-gray-600', 'hover:text-gray-900');

                guidesSection.classList.add('hidden');
                agenciesSection.classList.remove('hidden');
            }

            // DON'T apply filters on tab switch - just show/hide sections
            // Filters will be applied only when user changes a filter
        }

        function toggleMobileFilters() {
            const filtersContainer = document.getElementById('filtersContainer');
            filtersContainer.classList.toggle('hidden');
            filtersContainer.classList.toggle('flex');
        }

        function changeView(view) {
            currentView = view;
            const gridViewBtn = document.getElementById('gridViewBtn');
            const listViewBtn = document.getElementById('listViewBtn');

            if (view === 'grid') {
                gridViewBtn.classList.add('bg-skyblue', 'text-white');
                gridViewBtn.classList.remove('text-gray-600');
                listViewBtn.classList.remove('bg-skyblue', 'text-white');
                listViewBtn.classList.add('text-gray-600');
            } else {
                listViewBtn.classList.add('bg-skyblue', 'text-white');
                listViewBtn.classList.remove('text-gray-600');
                gridViewBtn.classList.remove('bg-skyblue', 'text-white');
                gridViewBtn.classList.add('text-gray-600');
            }

            // Apply view change
            applyFilters();
        }

        // Attach filter change listeners
        function attachFilterListeners() {
            const filters = ['locationFilter', 'languageFilter', 'priceFilter', 'ratingFilter', 'sortFilter'];

            filters.forEach(filterId => {
                $('#' + filterId).on('change', function() {
                    applyFilters();
                });
            });
        }

        // Apply filters with AJAX
        function applyFilters() {
            const filters = {
                tab: currentTab,
                city_id: $('#locationFilter').val(),
                language_id: $('#languageFilter').val(),
                price_range_id: $('#priceFilter').val(),
                rating: $('#ratingFilter').val(),
                sort: $('#sortFilter').val(),
                view: currentView
            };

            // Show loading
            Swal.fire({
                title: 'Loading...',
                html: 'Fetching results',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            // AJAX request to filter
            $.ajax({
                url: '{{ route("filter.results") }}',
                method: 'GET',
                data: filters,
                success: function(response) {
                    Swal.close();

                    // Determine container classes based on view type
                    const containerClasses = response.view === 'list'
                        ? 'space-y-4' // List view: vertical stack with 16px gap
                        : 'grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6'; // Grid view: 3 columns

                    // Update the cards container
                    if (currentTab === 'guides') {
                        // Find container (either .grid or .space-y-4)
                        let guidesContainer = $('#local-guides-section .grid, #local-guides-section .space-y-4').first();

                        if (guidesContainer.length) {
                            // Replace classes and update content
                            guidesContainer.attr('class', containerClasses).html(response.html);
                        } else {
                            // Create new container with proper class
                            $('#local-guides-section').html('<div class="' + containerClasses + '">' + response.html + '</div>');
                        }

                        // Update pagination if exists
                        if (response.pagination) {
                            let paginationContainer = $('#local-guides-section .pagination-container');
                            if (paginationContainer.length) {
                                paginationContainer.html(response.pagination);
                            } else {
                                $('#local-guides-section').append('<div class="pagination-container mt-8">' + response.pagination + '</div>');
                            }
                        }
                    } else {
                        // Find container (either .grid or .space-y-4)
                        let agenciesContainer = $('#travel-agencies-section .grid, #travel-agencies-section .space-y-4').first();

                        if (agenciesContainer.length) {
                            // Replace classes and update content
                            agenciesContainer.attr('class', containerClasses).html(response.html);
                        } else {
                            // Create new container with proper class
                            $('#travel-agencies-section').html('<div class="' + containerClasses + '">' + response.html + '</div>');
                        }

                        // Update pagination if exists
                        if (response.pagination) {
                            let paginationContainer = $('#travel-agencies-section .pagination-container');
                            if (paginationContainer.length) {
                                paginationContainer.html(response.pagination);
                            } else {
                                $('#travel-agencies-section').append('<div class="pagination-container mt-8">' + response.pagination + '</div>');
                            }
                        }
                    }

                    // Show success message
                    if (response.count !== undefined) {
                        showSuccessToast(`Found ${response.count} results`);
                    }
                },
                error: function(xhr) {
                    Swal.close();
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to load results. Please try again.',
                        confirmButtonColor: '#87CEEB'
                    });
                }
            });
        }

        function showSuccessToast(message) {
            Swal.fire({
                icon: 'success',
                title: message,
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true
            });
        }

        function clearAllFilters() {
            // Clear all filters
            $('#locationFilter').val('').trigger('change');
            $('#languageFilter').val('').trigger('change');
            $('#priceFilter').val('');
            $('#ratingFilter').val('');
            $('#sortFilter').val('popular');

            // Apply filters (will show all results)
            applyFilters();
        }
    </script>
@endpush
