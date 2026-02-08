@php
    use App\Helpers\ImageHelper;

    // ✅ Handle both array and object
    $isObject = is_object($guide);

    $getValue = function($key, $default = null) use ($guide, $isObject) {
        if ($isObject) {
            return $guide->$key ?? $default;
        }
        return $guide[$key] ?? $default;
    };

    $statusColors = [
        'online' => 'bg-green-500',
        'busy' => 'bg-yellow-500',
        'offline' => 'bg-red-500'
    ];
    $statusText = [
        'online' => 'Online',
        'busy' => 'Busy',
        'offline' => 'Offline'
    ];

    // Handle languages
    $languages = $getValue('languages');
    if ($languages instanceof \Illuminate\Database\Eloquent\Collection) {
        $languagesCount = $languages->count();
    } elseif (is_array($languages)) {
        $languagesCount = count($languages);
    } elseif (is_numeric($languages)) {
        $languagesCount = (int) $languages;
    } else {
        $languagesCount = 0;
    }

    // Handle specializations/tags
    $specializations = $getValue('specializations');
    $tags = [];
    if ($specializations instanceof \Illuminate\Database\Eloquent\Collection) {
        $tags = $specializations->pluck('name')->toArray();
    } elseif (is_array($specializations)) {
        $tags = $specializations;
    }

    // Get values
    $guideId = $getValue('id');
    $guideName = $isObject ? ($guide->user->name ?? 'N/A') : ($guide['name'] ?? 'N/A');
    $guideAvatar = $isObject ? ($guide->user->avatar ?? null) : ($guide['avatar'] ?? null);
    $guideStatus = $getValue('status', 'offline');
    $guideRating = $getValue('rating', 0);
    $guideReviews = $getValue('reviews_count', 0);
    $guideCoverImage = $getValue('cover_image');
    $guideLocation = $getValue('location', 'N/A');
    $guideTitle = $getValue('title', $getValue('tagline'));
    $guideDescription = $getValue('description', 'Professional tour guide');
    $guideHourlyRate = $getValue('hourly_rate');
    $guideDailyRate = $getValue('daily_rate');
    $guideExperience = $getValue('experience_years', 0);
@endphp

    <!-- LIST VIEW CARD - ONE PER ROW (100% width) -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-lg transition-all duration-300 w-full">
    <div class="flex flex-col lg:flex-row">
        <!-- Left: Image (Mobile: Top, Desktop: Left) -->
        <div class="relative lg:w-80 w-full h-64 lg:h-auto flex-shrink-0">
            <img class="w-full h-full object-cover"
                 src="{{ ImageHelper::getCoverImageUrl($guideCoverImage) }}"
                 alt="{{ $guideName }}">

            <!-- Status Badge -->
            <div class="absolute top-3 left-3">
                <span class="{{ $statusColors[$guideStatus] }} text-white px-2 py-1 rounded-md text-xs font-medium">
                    <i class="fa-solid fa-circle text-xs mr-1"></i>{{ $statusText[$guideStatus] }}
                </span>
            </div>

            <!-- Favorite Button (Desktop Only - Mobile has it in header) -->
            @auth
                <div class="hidden lg:block absolute top-3 right-3">
                    <button onclick="toggleFavorite({{ $guideId }}, 'guide')"
                            id="favorite-guide-{{ $guideId }}-desktop"
                            class="bg-white bg-opacity-80 p-2 rounded-md hover:bg-opacity-100 transition-all">
                        <i class="fa-regular fa-heart text-gray-600"></i>
                    </button>
                </div>
            @endauth

            <!-- Rating Badge -->
            <div class="absolute bottom-3 left-3">
                <div class="flex items-center space-x-1 bg-black bg-opacity-50 text-white px-2 py-1 rounded-md text-xs">
                    <i class="fa-solid fa-star text-yellow-400"></i>
                    <span>{{ number_format($guideRating, 1) }}</span>
                    <span>({{ $guideReviews }})</span>
                </div>
            </div>
        </div>

        <!-- Right: Content (Mobile: Bottom, Desktop: Right) -->
        <div class="flex-1 p-4 lg:p-6">
            <div class="flex flex-col h-full">
                <!-- Header with Avatar -->
                <div class="flex items-start justify-between mb-3">
                    <div class="flex items-center space-x-3 flex-1">
                        <img src="{{ ImageHelper::getAvatarUrl($guideAvatar, $guideName, 'guide') }}"
                             alt="{{ $guideName }}"
                             class="w-12 h-12 rounded-full object-cover flex-shrink-0">
                        <div class="flex-1 min-w-0">
                            <h3 class="font-bold text-gray-900 text-lg truncate">{{ $guideName }}</h3>
                            <p class="text-sm text-gray-500 truncate">
                                <i class="fa-solid fa-location-dot mr-1"></i>{{ $guideLocation }}
                            </p>
                            @if($guideHourlyRate || $guideDailyRate)
                                <p class="text-coral font-bold text-sm mt-1">
                                    ${{ number_format($guideHourlyRate ?? $guideDailyRate ?? 0) }} <span class="text-xs text-gray-500">{{ $guideHourlyRate ? '/hour' : '/day' }}</span>
                                </p>
                            @endif
                        </div>
                    </div>

                    @auth
                        <button onclick="toggleFavorite({{ $guideId }}, 'guide')"
                                id="favorite-guide-{{ $guideId }}-mobile"
                                class="lg:hidden p-2 rounded-md hover:bg-gray-100 transition-all flex-shrink-0">
                            <i class="fa-regular fa-heart text-gray-600 text-xl"></i>
                        </button>
                    @endauth
                </div>

                <!-- Title/Tagline -->
                @if($guideTitle)
                    <p class="text-base font-semibold text-gray-800 mb-2">{{ $guideTitle }}</p>
                @endif

                <!-- Description -->
                <p class="text-sm text-gray-600 mb-3 line-clamp-2">
                    {{ Str::limit($guideDescription, 150) }}
                </p>

                <!-- Tags/Specializations -->
                @if(!empty($tags))
                    <div class="flex flex-wrap gap-1 mb-3">
                        @foreach(array_slice($tags, 0, 3) as $tag)
                            <span class="bg-skyblue bg-opacity-20 text-skyblue px-2 py-1 rounded-md text-xs">{{ $tag }}</span>
                        @endforeach
                        @if(count($tags) > 3)
                            <span class="bg-gray-100 text-gray-600 px-2 py-1 rounded-md text-xs">+{{ count($tags) - 3 }}</span>
                        @endif
                    </div>
                @endif

                <!-- Stats Row -->
                <div class="flex flex-wrap items-center gap-4 mb-4 text-sm text-gray-600">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-language text-skyblue"></i>
                        <span>{{ $languagesCount }} {{ $languagesCount == 1 ? 'Language' : 'Languages' }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-clock text-skyblue"></i>
                        <span>{{ $guideExperience }} years exp</span>
                    </div>
                </div>

                <!-- Actions (Same as Grid Card) -->
                <div class="mt-auto">
                    @if($guideStatus === 'offline')
                        <div class="bg-gradient-to-r from-gray-100 to-gray-200 rounded-lg p-3 text-center">
                            <i class="fa-solid fa-moon text-gray-400 text-lg mb-1 block"></i>
                            <p class="text-xs font-medium text-gray-500">Currently Offline</p>
                        </div>
                    @else
                        <div class="space-y-2">
                            <!-- Main: View Profile Button (Full Width) -->
                            <a href="{{ route('guide.show', $guideId) }}"
                               class="w-full bg-gradient-to-r from-skyblue via-blue-500 to-blue-600 text-white py-3 px-4 rounded-lg font-semibold hover:shadow-lg transition-all duration-300 transform hover:scale-[1.02] flex items-center justify-center group">
                                <i class="fa-solid fa-eye mr-2 group-hover:scale-110 transition-transform"></i>
                                View Profile
                            </a>

                            <!-- Secondary: Details, Chat, Save (3 Columns) -->
                            <div class="grid grid-cols-3 gap-2">
                                <a href="{{ route('guide.show', $guideId) }}"
                                   class="bg-white border border-gray-200 hover:border-skyblue text-gray-700 hover:text-skyblue py-2.5 rounded-lg transition-all duration-300 text-center group">
                                    <i class="fa-solid fa-user text-sm group-hover:scale-110 transition-transform inline-block"></i>
                                    <span class="block text-xs font-medium mt-1">Details</span>
                                </a>

                                @auth
                                    <button onclick="messageGuide({{ $guideId }})"
                                            class="bg-white border border-gray-200 hover:border-blue-400 text-gray-700 hover:text-blue-600 py-2.5 rounded-lg transition-all duration-300 group">
                                        <i class="fa-solid fa-message text-sm group-hover:scale-110 transition-transform inline-block"></i>
                                        <span class="block text-xs font-medium mt-1">Chat</span>
                                    </button>

                                    <button onclick="toggleFavorite({{ $guideId }}, 'guide')"
                                            class="bg-white border border-gray-200 hover:border-red-300 text-gray-700 hover:text-red-500 py-2.5 rounded-lg transition-all duration-300 group">
                                        <i class="fa-regular fa-heart text-sm group-hover:scale-110 transition-transform inline-block text-gray-600"></i>
                                        <span class="block text-xs font-medium mt-1">Save</span>
                                    </button>
                                @else
                                    <a href="{{ route('login') }}"
                                       class="bg-white border border-gray-200 hover:border-blue-400 text-gray-700 hover:text-blue-600 py-2.5 rounded-lg transition-all duration-300 text-center">
                                        <i class="fa-solid fa-message text-sm inline-block"></i>
                                        <span class="block text-xs font-medium mt-1">Chat</span>
                                    </a>

                                    <a href="{{ route('login') }}"
                                       class="bg-white border border-gray-200 hover:border-red-300 text-gray-700 hover:text-red-500 py-2.5 rounded-lg transition-all duration-300 text-center">
                                        <i class="fa-regular fa-heart text-sm inline-block"></i>
                                        <span class="block text-xs font-medium mt-1">Save</span>
                                    </a>
                                @endauth
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
