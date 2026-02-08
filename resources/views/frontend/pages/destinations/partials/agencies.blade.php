<!-- Travel Agencies Section -->
@if(isset($agencies) && $agencies->count() > 0)
    <section class="bg-white rounded-xl shadow-sm p-6 md:p-8">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl md:text-3xl font-bold text-gray-900">
                <i class="fa-solid fa-building text-skyblue mr-2"></i>
                Travel Agencies in {{ $destination->name }}
            </h2>
            <a href="{{ route('agencies') }}?location={{ $destination->name }}" class="text-skyblue hover:underline font-medium">
                View All <i class="fa-solid fa-arrow-right ml-1"></i>
            </a>
        </div>


        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($agencies->take(4) as $agency)
                @php
                    $agencyCard = [
                        'id' => $agency->id,
                        'name' => $agency->name,
                        'title' => $agency->type ?? 'Travel Agency',
                        'location' => $agency->location ?? ($agency->city->name ?? 'Uzbekistan'),
                        'image' => App\Helpers\ImageHelper::getCoverImageUrl($agency->cover_image),
                        'avatar' => App\Helpers\ImageHelper::getLogoUrl($agency->logo ?? null, $agency->name),
                        'rating' => round($agency->rating, 1),
                        'reviews' => $agency->reviews_count,
                        'consultation_fee' => number_format($agency->tours_completed, 0) . 'k',
                        'status' => $agency->status ?? 'available',
                        'description' => Illuminate\Support\Str::limit($agency->description ?? 'Professional travel agency', 150),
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

        @if($agencies->count() > 4)
            <div class="text-center mt-6">
                <a href="{{ route('agencies') }}?location={{ $destination->name }}" class="inline-block px-6 py-3 bg-skyblue text-white rounded-lg hover:bg-blue-500 transition-colors font-medium">
                    <i class="fa-solid fa-building mr-2"></i>
                    View All {{ $destination->agencies_count }} Agencies
                </a>
            </div>
        @endif
    </section>
@endif
