@php
    use App\Helpers\ImageHelper;

    // Get destination image with fallback
    $destinationImage = ImageHelper::getCoverImageUrl(
        $destination->image ?? null,
        'https://images.unsplash.com/photo-1596422846543-75c6fc197f07?w=800'
    );
@endphp

<a href="{{ route('destinations.show', $destination->slug) }}" class="group cursor-pointer">
    <div class="relative overflow-hidden rounded-xl shadow-md hover:shadow-xl transition-all duration-300">
        <!-- Destination Image -->
        <img class="w-full h-56 md:h-64 object-cover group-hover:scale-110 transition-transform duration-500"
             src="{{ $destinationImage }}"
             alt="{{ $destination->name }}"
             loading="lazy">

        <!-- Gradient Overlay -->
        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent"></div>

        <!-- Featured Badge -->
        @if($destination->featured)
            <div class="absolute top-4 left-4">
                <span class="bg-yellow-400 text-gray-900 px-3 py-1 rounded-full text-xs font-bold flex items-center gap-1">
                    <i class="fa-solid fa-star"></i>
                    Featured
                </span>
            </div>
        @endif

        <!-- Content -->
        <div class="absolute bottom-4 left-4 right-4 text-white">
            <h4 class="text-xl md:text-2xl font-bold mb-1">{{ $destination->name }}</h4>
            <p class="text-sm opacity-90 mb-3">{{ $destination->tagline }}</p>

            <!-- Stats -->
            <div class="flex items-center flex-wrap gap-2">
                <span class="bg-white bg-opacity-20 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-medium">
                    <i class="fa-solid fa-user-tie mr-1"></i>
                    {{ $destination->guides_count }} Guides
                </span>
                <span class="bg-white bg-opacity-20 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-medium">
                    <i class="fa-solid fa-building mr-1"></i>
                    {{ $destination->agencies_count }} Agencies
                </span>
                @if($destination->tours_count > 0)
                    <span class="bg-white bg-opacity-20 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-medium">
                        <i class="fa-solid fa-route mr-1"></i>
                        {{ $destination->tours_count }} Tours
                    </span>
                @endif
            </div>
        </div>

        <!-- Hover Arrow -->
        <div class="absolute top-4 right-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
            <div class="bg-white bg-opacity-90 backdrop-blur-sm rounded-full p-2">
                <i class="fa-solid fa-arrow-right text-skyblue"></i>
            </div>
        </div>
    </div>
</a>
