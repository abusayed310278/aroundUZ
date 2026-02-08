@extends('frontend.layouts.master_frontend')

@section('title', 'Local Tour Guides - AroundUz')

@section('content')
    <!-- Hero Section -->
    <section class="relative bg-gradient-to-r from-skyblue to-blue-500 py-16 md:py-20">
        <div class="absolute inset-0 bg-black opacity-10"></div>
        <div class="container mx-auto px-4 relative z-10">
            <div class="text-center text-white">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">
                    <i class="fa-solid fa-user-tie mr-3"></i>
                    Local Tour Guides
                </h1>
                <p class="text-lg md:text-xl opacity-90 mb-8">
                    Connect with expert local guides for unforgettable experiences
                </p>

                <!-- Search Bar -->
                <div class="max-w-2xl mx-auto">
                    <form method="GET" action="{{ route('guides') }}" class="flex gap-2">
                        <div class="flex-1 relative">
                            <input type="text"
                                   name="search"
                                   value="{{ request('search') }}"
                                   placeholder="Search by name, location, or specialty..."
                                   class="w-full px-4 py-3 rounded-lg text-gray-900 focus:ring-2 focus:ring-white">
                            <i class="fa-solid fa-search absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        </div>
                        <button type="submit"
                                class="bg-white text-skyblue px-6 py-3 rounded-lg font-semibold hover:bg-gray-100 transition-colors">
                            Search
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Filters & Results Section -->
    <section class="py-8 bg-gray-50">
        <div class="container mx-auto px-4">
            <!-- Filter Bar -->
            <div class="bg-white rounded-xl shadow-sm p-4 mb-6">
                <form method="GET" action="{{ route('guides') }}" id="filterForm">
                    <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                        <!-- Location Filter -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Location</label>
                            <input type="text"
                                   name="location"
                                   value="{{ request('location') }}"
                                   placeholder="City or region..."
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-skyblue focus:border-skyblue text-sm">
                        </div>

                        <!-- Rating Filter -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Minimum Rating</label>
                            <select name="rating"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-skyblue focus:border-skyblue text-sm">
                                <option value="">Any Rating</option>
                                <option value="4.5" {{ request('rating') == '4.5' ? 'selected' : '' }}>4.5+ Stars
                                </option>
                                <option value="4.0" {{ request('rating') == '4.0' ? 'selected' : '' }}>4.0+ Stars
                                </option>
                                <option value="3.5" {{ request('rating') == '3.5' ? 'selected' : '' }}>3.5+ Stars
                                </option>
                            </select>
                        </div>

                        <!-- Price Range -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Max Price (hourly)</label>
                            <input type="number"
                                   name="max_price"
                                   value="{{ request('max_price') }}"
                                   placeholder="e.g., 50"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-skyblue focus:border-skyblue text-sm">
                        </div>

                        <!-- Sort -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Sort By</label>
                            <select name="sort"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-skyblue focus:border-skyblue text-sm">
                                <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Most
                                    Popular
                                </option>
                                <option value="rating" {{ request('sort') == 'rating' ? 'selected' : '' }}>Highest
                                    Rated
                                </option>
                                <option value="price-low" {{ request('sort') == 'price-low' ? 'selected' : '' }}>Price:
                                    Low to High
                                </option>
                                <option value="price-high" {{ request('sort') == 'price-high' ? 'selected' : '' }}>
                                    Price: High to Low
                                </option>
                                <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest
                                </option>
                            </select>
                        </div>

                        <!-- Filter Buttons -->
                        <div class="flex items-end gap-2">
                            <button type="submit"
                                    class="flex-1 bg-skyblue text-white px-4 py-2 rounded-lg hover:bg-blue-400 transition-colors text-sm font-medium">
                                <i class="fa-solid fa-filter mr-1"></i>Apply
                            </button>
                            <a href="{{ route('guides') }}"
                               class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors text-sm">
                                <i class="fa-solid fa-refresh"></i>
                            </a>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Results Count -->
            <div class="flex items-center justify-between mb-6">
                <p class="text-gray-600">
                    Found <span class="font-semibold text-gray-900">{{ $guides->total() }}</span> guides
                    @if($guides->hasPages())
                        <span
                            class="text-gray-500 ml-2">(Showing {{ $guides->firstItem() }}-{{ $guides->lastItem() }})</span>
                    @endif
                </p>
                @if(request()->hasAny(['search', 'location', 'rating', 'max_price', 'sort']))
                    <a href="{{ route('guides') }}" class="text-sm text-skyblue hover:underline">
                        <i class="fa-solid fa-times mr-1"></i>Clear all filters
                    </a>
                @endif
            </div>

            <!-- Guides Grid -->
            @if($guides->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-8">
                    @foreach($guides as $guide)
                        @php
                            $avatar = \App\Helpers\ImageHelper::getAvatarUrl(
                                $guide->user->avatar ?? null,
                                $guide->user->name,
                                'guide'
                            );

                            $coverImage = \App\Helpers\ImageHelper::getCoverImageUrl($guide->cover_image);
                        @endphp
                        <div
                            class="bg-white rounded-xl shadow-sm hover:shadow-lg transition-all duration-300 overflow-hidden group">
                            <!-- Guide Image -->
                            <div class="relative h-48 overflow-hidden">
                                <img src="{{ $coverImage }}"
                                     alt="{{ $guide->user->name }}"
                                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">

                                <!-- Status Badge -->
                                <div class="absolute top-3 right-3">
                                    @if($guide->status == 'online')
                                        <span
                                            class="bg-green-500 text-white px-3 py-1 rounded-full text-xs font-medium flex items-center">
                                            <span class="w-2 h-2 bg-white rounded-full mr-1.5 animate-pulse"></span>
                                            Online
                                        </span>
                                    @elseif($guide->status == 'busy')
                                        <span
                                            class="bg-yellow-500 text-white px-3 py-1 rounded-full text-xs font-medium">
                                            Busy
                                        </span>
                                    @else
                                        <span class="bg-gray-500 text-white px-3 py-1 rounded-full text-xs font-medium">
                                            Offline
                                        </span>
                                    @endif
                                </div>

                                <!-- Favorite Button -->
                                <button onclick="toggleFavorite({{ $guide->id }})"
                                        class="absolute top-3 left-3 w-10 h-10 bg-white rounded-full flex items-center justify-center hover:bg-red-50 transition-colors">
                                    <i class="fa-regular fa-heart text-red-500"></i>
                                </button>
                            </div>

                            <!-- Guide Info -->
                            <div class="p-5">
                                <!-- Avatar & Name -->
                                <div class="flex items-start gap-3 mb-3">
                                    <img src="{{ $avatar }}"
                                         alt="{{ $guide->user->name }}"
                                         class="w-12 h-12 rounded-full border-2 border-skyblue">
                                    <div class="flex-1 min-w-0">
                                        <h3 class="font-bold text-gray-900 truncate group-hover:text-skyblue transition-colors">
                                            {{ $guide->user->name }}
                                        </h3>
                                        <p class="text-sm text-gray-600 flex items-center">
                                            <i class="fa-solid fa-map-marker-alt text-skyblue mr-1"></i>
                                            {{ $guide->location ?? $guide->city->name ?? 'Uzbekistan' }}
                                        </p>
                                    </div>
                                </div>

                                <!-- Description -->
                                <p class="text-sm text-gray-600 mb-3 line-clamp-2">
                                    {{ Str::limit($guide->description ?? 'Professional tour guide', 100) }}
                                </p>

                                <!-- Tags -->
                                <div class="flex flex-wrap gap-1 mb-3">
                                    @foreach($guide->specializations->take(3) as $spec)
                                        <span class="bg-gray-100 text-gray-700 px-2 py-1 rounded text-xs">
                                            {{ $spec->name }}
                                        </span>
                                    @endforeach
                                </div>

                                <!-- Stats -->
                                <div
                                    class="flex items-center justify-between text-sm mb-3 pb-3 border-b border-gray-100">
                                    <div class="flex items-center text-yellow-400">
                                        <i class="fa-solid fa-star mr-1"></i>
                                        <span
                                            class="font-semibold text-gray-900">{{ number_format($guide->rating, 1) }}</span>
                                        <span class="text-gray-500 ml-1">({{ $guide->reviews_count }})</span>
                                    </div>
                                    <div class="text-gray-600">
                                        <i class="fa-solid fa-language mr-1 text-skyblue"></i>
                                        {{ $guide->languages->count() }} languages
                                    </div>
                                </div>

                                <!-- Price & Experience -->
                                <div class="flex items-center justify-between mb-4">
                                    <div>
                                        <p class="text-xs text-gray-500">From</p>
                                        <p class="text-lg font-bold text-skyblue">
                                            ${{ number_format($guide->hourly_rate, 0) }}</p>
                                        <p class="text-xs text-gray-500">per hour</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-xs text-gray-500">Experience</p>
                                        <p class="text-lg font-bold text-gray-900">{{ $guide->experience_years }}
                                            years</p>
                                    </div>
                                </div>

                                <!-- Action Buttons -->
                                <div class="flex gap-2">
                                    <a href="{{ route('guide.show', $guide->id) }}"
                                       class="flex-1 bg-skyblue text-white py-2 rounded-lg text-center font-medium hover:bg-blue-400 transition-colors text-sm">
                                        View Profile
                                    </a>
                                    <button onclick="quickContact({{ $guide->id }})"
                                            class="px-4 py-2 border border-skyblue text-skyblue rounded-lg hover:bg-skyblue hover:text-white transition-colors">
                                        <i class="fa-solid fa-message"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <!-- No Results -->
                <div class="bg-white rounded-xl shadow-sm p-12 text-center">
                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fa-solid fa-user-tie text-gray-400 text-5xl"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900 mb-3">No Guides Found</h2>
                    <p class="text-gray-600 mb-6">Try adjusting your filters or search criteria</p>
                    <a href="{{ route('guides') }}"
                       class="inline-block bg-skyblue text-white px-6 py-3 rounded-lg hover:bg-blue-400 transition-colors">
                        <i class="fa-solid fa-refresh mr-2"></i>Clear Filters
                    </a>
                </div>
            @endif
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        function toggleFavorite(guideId) {
            Swal.fire({
                icon: 'success',
                title: 'Added to Favorites!',
                text: 'Guide added to your favorites list',
                confirmButtonColor: '#87CEEB',
                timer: 2000
            });
        }

        function quickContact(guideId) {
            Swal.fire({
                title: 'Quick Contact',
                html: `
                <div class="text-left space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Your Name</label>
                        <input type="text" id="contact-name" class="w-full border border-gray-300 rounded-md px-3 py-2" placeholder="John Doe">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Your Email</label>
                        <input type="email" id="contact-email" class="w-full border border-gray-300 rounded-md px-3 py-2" placeholder="john@example.com">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Message</label>
                        <textarea id="contact-message" rows="3" class="w-full border border-gray-300 rounded-md px-3 py-2" placeholder="I'm interested in booking a tour..."></textarea>
                    </div>
                </div>
            `,
                confirmButtonText: 'Send Message',
                confirmButtonColor: '#87CEEB',
                showCancelButton: true,
                width: '600px',
                preConfirm: () => {
                    const name = document.getElementById('contact-name').value;
                    const email = document.getElementById('contact-email').value;
                    const message = document.getElementById('contact-message').value;

                    if (!name || !email || !message) {
                        Swal.showValidationMessage('Please fill all fields');
                        return false;
                    }
                    return {name, email, message};
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Message Sent!',
                        text: 'The guide will contact you shortly',
                        confirmButtonColor: '#87CEEB'
                    });
                }
            });
        }
    </script>
@endpush

@push('styles')
    <style>
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
@endpush
