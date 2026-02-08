@php
    use App\Helpers\ImageHelper;

    // ✅ FIX: Handle both array and object
    $isObject = is_object($guide);

    // Helper function to get value from array or object
    $getValue = function($key, $default = null) use ($guide, $isObject) {
        if ($isObject) {
            return $guide->$key ?? $default;
        }
        return $guide[$key] ?? $default;
    };

    $statusColors = [
        'online' => 'bg-green-500',
        'busy' => 'bg-yellow-500',
        'offline' => 'bg-red-500',
        'pending' => 'bg-orange-500',
    ];
    $statusText = [
        'online' => 'Online',
        'busy' => 'Busy',
        'offline' => 'Offline',
        'pending' => 'bg-orange-500',
    ];

    // ✅ FIX: Handle languages properly - can be Collection, array, or number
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

    // ✅ FIX: Handle specializations/tags properly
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

<div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
    <div class="relative">
        <!-- Cover Image -->
        <img class="w-full h-48 object-cover"
             src="{{ ImageHelper::getCoverImageUrl($guideCoverImage) }}"
             alt="{{ $guideName }}">

        <!-- Status Badge -->
        <div class="absolute top-3 left-3">
            <span class="{{ $statusColors[$guideStatus] }} text-white px-2 py-1 rounded-md text-xs font-medium">
                <i class="fa-solid fa-circle text-xs mr-1"></i>{{ $statusText[$guideStatus] }}
            </span>
        </div>

        <!-- Favorite Button -->
        @auth
            <div class="absolute top-3 right-3">
                <button onclick="toggleFavorite({{ $guideId }}, 'guide')"
                        id="favorite-guide-{{ $guideId }}"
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

    <div class="p-4">
        <div class="flex items-center justify-between mb-3">
            <div class="flex items-center space-x-2">
                <img src="{{ ImageHelper::getAvatarUrl($guideAvatar, $guideName, 'guide') }}"
                     alt="{{ $guideName }}"
                     class="w-8 h-8 rounded-full object-cover">
                <div>
                    <h3 class="font-semibold text-gray-900 text-sm lg:text-base">{{ $guideName }}</h3>
                    <p class="text-xs text-gray-500">
                        <i class="fa-solid fa-location-dot mr-1"></i>{{ $guideLocation }}
                    </p>
                </div>
            </div>
            @if($guideHourlyRate || $guideDailyRate)
                <div class="text-right">
                    <p class="text-coral font-bold text-sm lg:text-base">
                        ${{ number_format($guideHourlyRate ?? $guideDailyRate ?? 0) }}
                    </p>
                    <p class="text-xs text-gray-500">{{ $guideHourlyRate ? 'per hour' : 'per day' }}</p>
                </div>
            @endif
        </div>

        <!-- Title/Tagline -->
        @if($guideTitle)
            <p class="text-sm font-medium text-gray-800 mb-2">{{ $guideTitle }}</p>
        @endif

        <!-- Description -->
        <p class="text-sm text-gray-600 mb-3 line-clamp-2">
            {{ Str::limit($guideDescription, 100) }}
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

        <div class="flex items-center justify-between mb-3">
            <!-- Languages -->
            <div class="flex items-center space-x-2 text-xs text-gray-500">
                <i class="fa-solid fa-language"></i>
                <span>{{ $languagesCount }} {{ $languagesCount == 1 ? 'Language' : 'Languages' }}</span>
            </div>
            <!-- Experience -->
            <div class="flex items-center space-x-2 text-xs text-gray-500">
                <i class="fa-solid fa-clock"></i>
                <span>{{ $guideExperience }} years exp</span>
            </div>
        </div>

        <div class="border-t border-gray-100 pt-4">
            @if($guideStatus === 'offline')
                <div class="bg-gradient-to-r from-gray-100 to-gray-200 rounded-lg p-3 text-center">
                    <i class="fa-solid fa-moon text-gray-400 text-lg mb-1 block"></i>
                    <p class="text-xs font-medium text-gray-500">Currently Offline</p>
                </div>
            @else
                <div class="space-y-2">
                    <a href="{{ route('guide.show', $guideId) }}"
                       class="w-full bg-gradient-to-r from-skyblue via-blue-500 to-blue-600 text-white py-3 px-4 rounded-lg font-semibold hover:shadow-lg transition-all duration-300 transform hover:scale-[1.02] flex items-center justify-center group">
                        <i class="fa-solid fa-eye mr-2 group-hover:scale-110 transition-transform"></i>
                        View Profile
                    </a>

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

@once
    @push('scripts')
        <script>
            function toggleFavorite(id, type) {
                @guest
                    window.location.href = '{{ route("login") }}';
                return;
                @endguest

                const btns = document.querySelectorAll(`#favorite-${type}-${id}`);

                btns.forEach(btn => {
                    const icon = btn.querySelector('i');

                    if (icon.classList.contains('fa-regular')) {
                        icon.classList.remove('fa-regular', 'text-gray-600');
                        icon.classList.add('fa-solid', 'text-coral');
                    } else {
                        icon.classList.remove('fa-solid', 'text-coral');
                        icon.classList.add('fa-regular', 'text-gray-600');
                    }
                });

                const icon = document.querySelector(`#favorite-${type}-${id} i`);
                if (icon.classList.contains('fa-solid')) {
                    showSuccessAlert('Added to favorites!');
                } else {
                    showSuccessAlert('Removed from favorites!');
                }

                // TODO: Send AJAX request to Laravel backend
            }

            function messageGuide(guideId) {
                Swal.fire({
                    title: 'Send Message to Guide',
                    html: `
                <div class="text-left space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Your Message</label>
                        <textarea id="messageText" rows="5" class="w-full border border-gray-300 rounded-md px-3 py-2" placeholder="Hello! I'm interested in booking a tour with you..."></textarea>
                    </div>
                    <p class="text-xs text-gray-500">The guide will receive your message via email and can respond directly.</p>
                </div>
            `,
                    confirmButtonText: 'Send Message',
                    confirmButtonColor: '#87CEEB',
                    showCancelButton: true,
                    width: '600px',
                    preConfirm: () => {
                        const message = document.getElementById('messageText').value;
                        if (!message || message.trim().length < 10) {
                            Swal.showValidationMessage('Please enter a message (at least 10 characters)');
                            return false;
                        }
                        return { guideId, message };
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Message Sent!',
                            text: 'The guide will respond to you shortly.',
                            confirmButtonColor: '#87CEEB'
                        });
                    }
                });
            }

            function showSuccessAlert(message) {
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
        </script>
    @endpush
@endonce
