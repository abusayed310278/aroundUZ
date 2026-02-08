@php
    use App\Helpers\ImageHelper;

    // Get active hero alternative from database with relationships
    $heroAlt = $heroAlternative ?? \App\Models\HeroAlternativeSetting::getActive();

    // Get stats (same as main hero)
    $stats = $stats ?? [
        'guides_count' => \App\Models\Guide::whereHas('user', fn($q) => $q->where('status', 'active'))->count(),
        'agencies_count' => \App\Models\Agency::whereHas('user', fn($q) => $q->where('status', 'active'))->count(),
        'cities_count' => \App\Models\City::where('status', 'active')->count(),
        'average_rating' => \App\Models\Review::where('status', 'approved')->avg('rating') ?? 4.9,
    ];

    // Fallback if no hero alternative exists
    if (!$heroAlt) {
        return;
    }

    // Color mapping for features
    $colorClasses = [
        'skyblue' => ['bg' => 'bg-skyblue', 'text' => 'text-skyblue', 'bg-opacity' => 'bg-opacity-20'],
        'coral' => ['bg' => 'bg-coral', 'text' => 'text-coral', 'bg-opacity' => 'bg-opacity-20'],
        'green' => ['bg' => 'bg-green-100', 'text' => 'text-green-600', 'bg-opacity' => ''],
        'purple' => ['bg' => 'bg-purple-100', 'text' => 'text-purple-600', 'bg-opacity' => ''],
    ];
@endphp

    <!-- Alternative Hero Section (Database-Driven with Normalized Tables) -->
<section id="hero-alternative" class="bg-gradient-to-br from-blue-50 via-cyan-50 to-indigo-100 py-12 md:py-16 lg:py-20">
    <div class="container mx-auto px-4 lg:px-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-center">
            <!-- Left Column - Content -->
            <div class="order-2 lg:order-1">
                @if($heroAlt->badge_text)
                    <div class="mb-4">
                    <span class="bg-skyblue bg-opacity-20 text-skyblue px-4 py-2 rounded-full text-sm font-semibold">
                        <i class="fa-solid fa-star mr-1"></i>
                        @php
                            // Replace {users_count} placeholder with actual count
                            $badgeText = str_replace('{users_count}', number_format(\App\Models\User::count()), $heroAlt->badge_text);
                        @endphp
                        {!! $badgeText !!}
                    </span>
                    </div>
                @endif

                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-gray-900 mb-4 md:mb-6 leading-tight">
                    {!! $heroAlt->title !!}
                </h1>

                <p class="text-lg md:text-xl text-gray-600 mb-6 md:mb-8 leading-relaxed">
                    {{ $heroAlt->subtitle }}
                </p>

                <!-- Key Features (from database - separate table) -->
                @if($heroAlt->features->count() > 0)
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6 md:mb-8">
                        @foreach($heroAlt->features as $feature)
                            @php
                                // Replace placeholders with dynamic data
                                $subtitle = $feature->subtitle;
                                $subtitle = str_replace('{guides_count}', number_format($stats['guides_count']), $subtitle);
                                $subtitle = str_replace('{agencies_count}', number_format($stats['agencies_count']), $subtitle);
                                $subtitle = str_replace('{average_rating}', number_format($stats['average_rating'], 1), $subtitle);
                            @endphp
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 {{ $colorClasses[$feature->color]['bg'] ?? 'bg-gray-100' }} {{ $colorClasses[$feature->color]['bg-opacity'] ?? '' }} rounded-lg flex items-center justify-center flex-shrink-0">
                                    <i class="fa-solid {{ $feature->icon }} {{ $colorClasses[$feature->color]['text'] ?? 'text-gray-600' }}"></i>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-900 text-sm">{{ $feature->title }}</p>
                                    <p class="text-xs text-gray-600">{!! $subtitle !!}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                <!-- CTA Buttons -->
                <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
                    <button onclick="showGuides()" class="w-full sm:w-auto bg-skyblue text-white px-6 md:px-8 py-3 md:py-4 rounded-lg font-semibold text-base md:text-lg hover:bg-blue-400 transition-all duration-300 shadow-lg hover:shadow-xl text-center">
                        <i class="fa-solid fa-user-tie mr-2"></i>Find Tour Guides
                    </button>
                    <button onclick="showAgencies()" class="w-full sm:w-auto border-2 border-skyblue text-skyblue px-6 md:px-8 py-3 md:py-4 rounded-lg font-semibold text-base md:text-lg hover:bg-skyblue hover:text-white transition-all duration-300 text-center">
                        <i class="fa-solid fa-briefcase mr-2"></i>Browse Agencies
                    </button>
                </div>

                <!-- Trust Badges (from database - separate table) -->
                @if($heroAlt->trustBadges->count() > 0)
                    <div class="mt-8 flex flex-wrap items-center gap-6 text-sm text-gray-600">
                        @foreach($heroAlt->trustBadges as $badge)
                            <div class="flex items-center gap-2">
                                <i class="fa-solid {{ $badge->icon ?? 'fa-check-circle' }} text-green-500"></i>
                                <span>{{ $badge->text }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Right Column - Images with Rotation (from database - separate table) -->
            <div class="order-1 lg:order-2 relative">
                <div class="relative">
                    <!-- Image Container with Rotation -->
                    <div id="hero-image-container" class="relative w-full h-64 md:h-80 lg:h-96 rounded-2xl shadow-2xl overflow-hidden">
                        @if($heroAlt->images->count() > 0)
                            @foreach($heroAlt->images as $index => $imageObj)
                                <img class="hero-image absolute inset-0 w-full h-full object-cover transition-opacity duration-1000 {{ $index === 0 ? 'opacity-100' : 'opacity-0' }}"
                                     src="{{ ImageHelper::getCoverImageUrl($imageObj->image_path) }}"
                                     alt="Uzbekistan landscape {{ $index + 1 }}"
                                     data-index="{{ $index }}" />
                            @endforeach
                        @else
                            <img class="w-full h-full object-cover"
                                 src="https://images.unsplash.com/photo-1564507592333-c60657eea523?w=1200"
                                 alt="Beautiful Uzbekistan landscape" />
                        @endif
                    </div>

                    <!-- Floating Stats Card (from database stats) -->
                    <div class="absolute -bottom-4 -left-4 md:-bottom-6 md:-left-6 bg-white p-4 md:p-6 rounded-xl shadow-xl">
                        <div class="flex items-center gap-3 md:gap-4">
                            <div class="w-12 h-12 md:w-14 md:h-14 bg-amber-100 rounded-full flex items-center justify-center">
                                <i class="fa-solid fa-star text-amber-500 text-xl md:text-2xl"></i>
                            </div>
                            <div>
                                <p class="font-bold text-gray-900 text-lg md:text-xl">{{ number_format($stats['guides_count']) }}+</p>
                                <p class="text-xs md:text-sm text-gray-600">Verified Guides</p>
                            </div>
                        </div>
                    </div>

                    <!-- Floating Reviews Card (from database stats) -->
                    <div class="absolute -top-4 -right-4 md:-top-6 md:-right-6 bg-white p-3 md:p-4 rounded-xl shadow-xl">
                        <div class="flex items-center gap-2">
                            <div class="flex text-amber-400">
                                @for($i = 0; $i < 5; $i++)
                                    <i class="fa-solid fa-star text-sm"></i>
                                @endfor
                            </div>
                            <span class="font-bold text-gray-900">{{ number_format($stats['average_rating'], 1) }}</span>
                        </div>
                        <p class="text-xs text-gray-600 mt-1">50K+ Reviews</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@push('scripts')
    <script>
        // Scroll to sections functions
        function showGuides() {
            const guidesTab = document.getElementById('guides-tab');
            const guidesSection = document.getElementById('local-guides-section');

            if (guidesTab) {
                guidesTab.click();
            }

            if (guidesSection) {
                guidesSection.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        }

        function showAgencies() {
            const agenciesTab = document.getElementById('agencies-tab');
            const agenciesSection = document.getElementById('travel-agencies-section');

            if (agenciesTab) {
                agenciesTab.click();
            }

            if (agenciesSection) {
                agenciesSection.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        }

        // Image rotation functionality
        @if($heroAlt->images->count() > 1)
        (function() {
            const images = document.querySelectorAll('.hero-image');
            const totalImages = images.length;
            let currentIndex = 0;
            const rotationSpeed = {{ $heroAlt->rotation_speed }};

            function rotateImages() {
                // Hide current image
                images[currentIndex].classList.remove('opacity-100');
                images[currentIndex].classList.add('opacity-0');

                // Move to next image
                currentIndex = (currentIndex + 1) % totalImages;

                // Show next image
                images[currentIndex].classList.remove('opacity-0');
                images[currentIndex].classList.add('opacity-100');
            }

            // Start rotation
            setInterval(rotateImages, rotationSpeed);
        })();
        @endif
    </script>
@endpush
