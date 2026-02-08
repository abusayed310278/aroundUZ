@extends('frontend.layouts.master_frontend')

@section('title', 'Search Results')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <!-- Search Summary -->
        <div class="mb-8">
            <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                Search Results
            </h1>

            <!-- Active Filters -->
            <div class="flex flex-wrap gap-2 mb-4">
                @if($keyword)
                    <span class="inline-flex items-center bg-skyblue text-white px-4 py-2 rounded-full text-sm">
                    <i class="fa-solid fa-search mr-2"></i>
                    "{{ $keyword }}"
                    <a href="{{ route('search', array_filter(['city' => $cityCode, 'service' => $serviceType])) }}"
                       class="ml-2 hover:text-gray-200">
                        <i class="fa-solid fa-times"></i>
                    </a>
                </span>
                @endif

                @if($selectedCity)
                    <span class="inline-flex items-center bg-purple-600 text-white px-4 py-2 rounded-full text-sm">
                    <i class="fa-solid fa-location-dot mr-2"></i>
                    {{ $selectedCity->name }}
                    <a href="{{ route('search', array_filter(['search' => $keyword, 'service' => $serviceType])) }}"
                       class="ml-2 hover:text-gray-200">
                        <i class="fa-solid fa-times"></i>
                    </a>
                </span>
                @endif

                @if($serviceType)
                    <span class="inline-flex items-center bg-orange-500 text-white px-4 py-2 rounded-full text-sm">
                    <i class="fa-solid fa-briefcase mr-2"></i>
                    {{ $serviceType === 'guides' ? 'Local Guides' : 'Travel Agencies' }}
                    <a href="{{ route('search', array_filter(['search' => $keyword, 'city' => $cityCode])) }}"
                       class="ml-2 hover:text-gray-200">
                        <i class="fa-solid fa-times"></i>
                    </a>
                </span>
                @endif

                @if($keyword || $selectedCity || $serviceType)
                    <a href="{{ route('search') }}"
                       class="inline-flex items-center text-gray-600 hover:text-gray-900 px-4 py-2 rounded-full text-sm border border-gray-300 hover:border-gray-400">
                        <i class="fa-solid fa-rotate-right mr-2"></i>
                        Clear All
                    </a>
                @endif
            </div>

            <!-- Results Count -->
            <p class="text-gray-600">
                @if($serviceType === 'guides')
                    Found <strong>{{ $guides ? $guides->total() : 0 }}</strong> guides
                @elseif($serviceType === 'agencies')
                    Found <strong>{{ $agencies ? $agencies->total() : 0 }}</strong> agencies
                @else
                    Found <strong>{{ $guides ? $guides->total() : 0 }}</strong> guides and
                    <strong>{{ $agencies ? $agencies->total() : 0 }}</strong> agencies
                @endif
            </p>
        </div>

        <!-- Tabs (Only show if "All Services" selected) -->
        @if(!$serviceType)
            <div class="mb-8">
                <div class="border-b border-gray-200">
                    <nav class="-mb-px flex space-x-8">
                        <button onclick="switchTab('guides')"
                                id="guides-tab"
                                class="tab-btn {{ $activeTab === 'guides' ? 'border-skyblue text-skyblue' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                            <i class="fa-solid fa-user-tie mr-2"></i>
                            Local Guides ({{ $guides ? $guides->total() : 0 }})
                        </button>
                        <button onclick="switchTab('agencies')"
                                id="agencies-tab"
                                class="tab-btn {{ $activeTab === 'agencies' ? 'border-purple-600 text-purple-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                            <i class="fa-solid fa-building mr-2"></i>
                            Travel Agencies ({{ $agencies ? $agencies->total() : 0 }})
                        </button>
                    </nav>
                </div>
            </div>
        @endif

        <!-- Guides Results -->
        <div id="guides-content"
             class="{{ (!$serviceType && $activeTab !== 'guides') || $serviceType === 'agencies' ? 'hidden' : '' }}">
            @if($guides && $guides->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                    @foreach($guides as $guide)
                        @include('frontend.sections.guide-card', ['guide' => $guide])
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-8">
                    {{ $guides->links() }}
                </div>
            @else
                <div class="text-center py-12">
                    <i class="fa-solid fa-user-tie text-gray-300 text-6xl mb-4"></i>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">No Guides Found</h3>
                    <p class="text-gray-600 mb-4">Try adjusting your search filters</p>
                    <a href="{{ route('search') }}"
                       class="inline-block bg-skyblue text-white px-6 py-3 rounded-lg hover:bg-blue-500 transition-colors">
                        Clear Filters
                    </a>
                </div>
            @endif
        </div>

        <!-- Agencies Results -->
        <div id="agencies-content"
             class="{{ (!$serviceType && $activeTab !== 'agencies') || $serviceType === 'guides' ? 'hidden' : '' }}">
            @if($agencies && $agencies->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                    @foreach($agencies as $agency)
                        @php
                            // Transform agency object to array format for card component
                            $agencyCard = [
                                'id' => $agency->id,
                                'name' => $agency->name,
                                'title' => $agency->type ?? 'Travel Agency',
                                'location' => $agency->location ?? ($agency->city->name ?? 'Uzbekistan'),
                                'image' => \App\Helpers\ImageHelper::getCoverImageUrl($agency->cover_image),
                                'avatar' => \App\Helpers\ImageHelper::getLogoUrl($agency->logo ?? null, $agency->name),
                                'rating' => round($agency->rating, 1),
                                'reviews' => $agency->reviews_count,
                                'consultation_fee' => number_format($agency->tours_completed, 0),
                                'status' => $agency->status ?? 'available',
                                'description' => Str::limit($agency->description ?? 'Professional travel agency', 150),
                                'tags' => $agency->specializations->take(4)->pluck('name')->toArray(),
                                'specialties' => [
                                    ['icon' => 'building', 'text' => $agency->type ?? 'Agency'],
                                    ['icon' => 'users', 'text' => $agency->tours_completed . '+ Tours'],
                                    ['icon' => 'calendar', 'text' => 'Since ' . ($agency->established ?? date('Y'))],
                                    ['icon' => 'language', 'text' => $agency->languages->count() . ' Languages']
                                ],
                                'favorite' => false
                            ];
                        @endphp
                        @include('frontend.sections.agency-card', ['agency' => $agencyCard])
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-8">
                    {{ $agencies->links() }}
                </div>
            @else
                <div class="text-center py-12">
                    <i class="fa-solid fa-building text-gray-300 text-6xl mb-4"></i>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">No Agencies Found</h3>
                    <p class="text-gray-600 mb-4">Try adjusting your search filters</p>
                    <a href="{{ route('search') }}"
                       class="inline-block bg-purple-600 text-white px-6 py-3 rounded-lg hover:bg-purple-700 transition-colors">
                        Clear Filters
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function switchTab(tab) {
            // Update tabs
            const guidesTab = document.getElementById('guides-tab');
            const agenciesTab = document.getElementById('agencies-tab');
            const guidesContent = document.getElementById('guides-content');
            const agenciesContent = document.getElementById('agencies-content');

            if (tab === 'guides') {
                // Activate guides tab
                guidesTab.classList.remove('border-transparent', 'text-gray-500');
                guidesTab.classList.add('border-skyblue', 'text-skyblue');

                agenciesTab.classList.remove('border-purple-600', 'text-purple-600');
                agenciesTab.classList.add('border-transparent', 'text-gray-500');

                guidesContent.classList.remove('hidden');
                agenciesContent.classList.add('hidden');
            } else {
                // Activate agencies tab
                agenciesTab.classList.remove('border-transparent', 'text-gray-500');
                agenciesTab.classList.add('border-purple-600', 'text-purple-600');

                guidesTab.classList.remove('border-skyblue', 'text-skyblue');
                guidesTab.classList.add('border-transparent', 'text-gray-500');

                agenciesContent.classList.remove('hidden');
                guidesContent.classList.add('hidden');
            }
        }
    </script>
@endpush
