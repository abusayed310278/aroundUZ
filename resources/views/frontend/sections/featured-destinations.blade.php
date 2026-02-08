<!-- Popular Destinations Section -->
<section id="featured-destinations" class="py-12 md:py-16 bg-gradient-to-br from-gray-50 via-blue-50 to-cyan-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-8 md:mb-12">
            <h3 class="text-2xl md:text-3xl font-bold text-gray-800 mb-2">Popular Destinations in Uzbekistan</h3>
            <p class="text-base md:text-lg text-gray-600">Discover the most sought-after places with our expert guides</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
            @forelse($featuredDestinations as $destination)
                @include('frontend.sections.destination-card', ['destination' => $destination])
            @empty
                <div class="col-span-full text-center py-8">
                    <i class="fa-solid fa-map-location-dot text-gray-300 text-5xl mb-4"></i>
                    <p class="text-gray-500">No featured destinations available at the moment</p>
                </div>
            @endforelse
        </div>

        <!-- View All Destinations Button -->
        @if($featuredDestinations->count() > 0)
            <div class="text-center mt-8 md:mt-12">
                <a href="{{ route('destinations.index') }}" class="bg-white border border-gray-200 text-gray-700 px-6 md:px-8 py-3 rounded-lg hover:border-skyblue hover:text-skyblue transition-colors font-medium shadow-sm">
                    <i class="fa-solid fa-globe mr-2"></i>
                    View All Destinations
                </a>
            </div>
        @endif
    </div>
</section>
