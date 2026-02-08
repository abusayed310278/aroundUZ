<!-- Sidebar -->
<div class="lg:col-span-1">
    <div class="sticky top-24 space-y-6">

        <!-- Quick Actions -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="text-xl font-bold text-gray-900 mb-4">Plan Your Trip</h3>
            <div class="space-y-3">
                <a href="{{ route('guides') }}?location={{ $destination->name }}" class="block w-full px-4 py-3 bg-skyblue text-white rounded-lg hover:bg-blue-500 transition-colors font-medium text-center">
                    <i class="fa-solid fa-user-tie mr-2"></i>
                    Find a Guide
                </a>
                <a href="{{ route('agencies') }}?location={{ $destination->name }}" class="block w-full px-4 py-3 bg-white text-skyblue border-2 border-skyblue rounded-lg hover:bg-skyblue hover:text-white transition-colors font-medium text-center">
                    <i class="fa-solid fa-building mr-2"></i>
                    Book an Agency
                </a>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="text-xl font-bold text-gray-900 mb-4">Quick Facts</h3>
            <div class="space-y-4">
                <div class="flex items-center justify-between pb-3 border-b">
                    <span class="text-gray-600">
                        <i class="fa-solid fa-user-tie text-skyblue mr-2"></i>
                        Local Guides
                    </span>
                    <span class="font-semibold text-gray-900">{{ $destination->guides_count }}</span>
                </div>
                <div class="flex items-center justify-between pb-3 border-b">
                    <span class="text-gray-600">
                        <i class="fa-solid fa-building text-skyblue mr-2"></i>
                        Travel Agencies
                    </span>
                    <span class="font-semibold text-gray-900">{{ $destination->agencies_count }}</span>
                </div>
                @if($destination->tours_count > 0)
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600">
                            <i class="fa-solid fa-route text-skyblue mr-2"></i>
                            Available Tours
                        </span>
                        <span class="font-semibold text-gray-900">{{ $destination->tours_count }}</span>
                    </div>
                @endif
            </div>
        </div>

        <!-- Related Destinations -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="text-xl font-bold text-gray-900 mb-4">Other Destinations</h3>
            <a href="{{ route('destinations.index') }}" class="block text-skyblue hover:underline">
                <i class="fa-solid fa-map-location-dot mr-2"></i>
                Explore All Destinations
            </a>
        </div>

    </div>
</div>
