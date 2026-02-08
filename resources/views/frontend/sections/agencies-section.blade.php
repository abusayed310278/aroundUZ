<!-- Travel Agencies Section -->
<section id="travel-agencies-section" class="py-8 lg:py-12 bg-white">
    <div class="container mx-auto px-4">
        <div class="mb-6 lg:mb-8 flex items-center justify-between">
            <div>
                <h2 class="text-2xl lg:text-3xl font-bold text-gray-900 mb-2">Travel Agencies for Uzbekistan</h2>
                <p class="text-gray-600">Professional travel agencies ready to plan your perfect journey through
                    Uzbekistan</p>
            </div>
            <a href="{{ route('agencies') }}" class="text-skyblue hover:underline font-medium flex items-center gap-2">
                View All Agencies
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 lg:gap-6">
            @php
                use App\Helpers\ImageHelper;
                use Illuminate\Support\Str;
            @endphp
            @forelse($latestAgencies as $agency)
                @php


                    // Transform agency object to array format for card component
                    $agencyCard = [
                        'id' => $agency->id,
                        'name' => $agency->name,
                        'title' => $agency->type ?? 'Travel Agency',
                        'location' => $agency->location ?? ($agency->city->name ?? 'Uzbekistan'),
                        'image' => ImageHelper::getCoverImageUrl($agency->cover_image),
                        'avatar' => ImageHelper::getLogoUrl($agency->logo ?? null, $agency->name),
                        'rating' => round($agency->rating, 1),
                        'reviews' => $agency->reviews_count,
                        'consultation_fee' => number_format($agency->tours_completed, 0) . 'k',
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
            @empty
                <div class="col-span-full text-center py-8">
                    <i class="fa-solid fa-building text-gray-300 text-5xl mb-4"></i>
                    <p class="text-gray-500">No agencies available at the moment</p>
                </div>
            @endforelse
        </div>

        @if($latestAgencies->count() >= 8)
            <div class="text-center mt-8">
                <a href="{{ route('agencies') }}"
                   class="inline-block bg-skyblue text-white px-8 py-3 rounded-lg hover:bg-blue-400 transition-colors font-medium">
                    <i class="fa-solid fa-building mr-2"></i>
                    Browse All Travel Agencies
                </a>
            </div>
        @endif
    </div>
</section>
