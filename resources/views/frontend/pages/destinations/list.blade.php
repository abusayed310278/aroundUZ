@extends('frontend.layouts.master_frontend')

@section('title', 'Destinations in Uzbekistan - AroundUz')

@section('content')
    <div class="min-h-screen bg-gray-50">

        <!-- Header Section -->
        <section class="bg-gradient-to-br from-skyblue via-blue-400 to-cyan-500 text-white py-12 md:py-16">
            <div class="container mx-auto px-4">
                <div class="max-w-3xl">
                    <h1 class="text-3xl md:text-5xl font-bold mb-4">
                        <i class="fa-solid fa-map-location-dot mr-3"></i>
                        Explore Uzbekistan
                    </h1>
                    <p class="text-lg md:text-xl text-white/90">
                        Discover amazing destinations with expert local guides and professional travel agencies
                    </p>
                </div>
            </div>
        </section>

        <!-- Filters & Search Section -->
        <section class="bg-white shadow-sm border-b sticky top-0 z-10">
            <div class="container mx-auto px-4 py-4">
                <form method="GET" action="{{ route('destinations.index') }}" class="flex flex-col md:flex-row gap-3">

                    <!-- Search -->
                    <div class="flex-1">
                        <div class="relative">
                            <i class="fa-solid fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                            <input
                                type="text"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Search destinations..."
                                class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-skyblue focus:border-transparent">
                        </div>
                    </div>

                    <!-- Sort By -->
                    <div class="w-full md:w-48">
                        <select name="sort"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-skyblue focus:border-transparent">
                            <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Most Popular
                            </option>
                            <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest</option>
                            <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Name A-Z</option>
                            <option value="guides" {{ request('sort') == 'guides' ? 'selected' : '' }}>Most Guides
                            </option>
                            <option value="agencies" {{ request('sort') == 'agencies' ? 'selected' : '' }}>Most
                                Agencies
                            </option>
                        </select>
                    </div>

                    <!-- Featured Only -->
                    <div class="flex items-center gap-2 px-4 py-2 border border-gray-300 rounded-lg bg-white">
                        <input
                            type="checkbox"
                            name="featured"
                            id="featured"
                            value="1"
                            {{ request('featured') ? 'checked' : '' }}
                            class="w-4 h-4 text-skyblue focus:ring-skyblue rounded">
                        <label for="featured" class="text-sm text-gray-700 cursor-pointer flex items-center gap-1">
                            <i class="fa-solid fa-star text-yellow-400"></i>
                            Featured Only
                        </label>
                    </div>

                    <!-- Apply Button -->
                    <button type="submit"
                            class="px-6 py-2 bg-skyblue text-white rounded-lg hover:bg-blue-500 transition-colors font-medium">
                        <i class="fa-solid fa-filter mr-2"></i>
                        Apply
                    </button>

                    <!-- Clear Filters -->
                    @if(request()->hasAny(['search', 'sort', 'featured']))
                        <a href="{{ route('destinations.index') }}"
                           class="px-6 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors font-medium">
                            <i class="fa-solid fa-times mr-2"></i>
                            Clear
                        </a>
                    @endif
                </form>
            </div>
        </section>

        <!-- Results Section -->
        <section class="py-8 md:py-12">
            <div class="container mx-auto px-4">

                <!-- Results Count -->
                <div class="mb-6 flex items-center justify-between">
                    <p class="text-gray-600">
                        <span class="font-semibold text-gray-900">{{ $destinations->total() }}</span> destinations found
                        @if($destinations->total() > 0)
                            <span class="text-sm">(Showing {{ $destinations->firstItem() }}-{{ $destinations->lastItem() }})</span>
                        @endif
                    </p>
                </div>

                <!-- Destinations Grid -->
                @if($destinations->count() > 0)
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-8">
                        @foreach($destinations as $destination)
                            @include('frontend.sections.destination-card', ['destination' => $destination])
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="mt-8">
                        {{ $destinations->links() }}
                    </div>
                @else
                    <!-- Empty State -->
                    <div class="text-center py-16">
                        <i class="fa-solid fa-map-location-dot text-gray-300 text-6xl mb-4"></i>
                        <h3 class="text-xl font-semibold text-gray-700 mb-2">No Destinations Found</h3>
                        <p class="text-gray-500 mb-6">Try adjusting your filters or search terms</p>
                        <a href="{{ route('destinations.index') }}"
                           class="inline-block px-6 py-3 bg-skyblue text-white rounded-lg hover:bg-blue-500 transition-colors">
                            <i class="fa-solid fa-refresh mr-2"></i>
                            View All Destinations
                        </a>
                    </div>
                @endif

            </div>
        </section>

    </div>
@endsection

@push('styles')
    <style>
        .sticky {
            position: sticky;
        }
    </style>
@endpush
