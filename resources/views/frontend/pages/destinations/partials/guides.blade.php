<!-- Local Guides Section -->
@if(isset($guides) && $guides->count() > 0)
    <section class="bg-white rounded-xl shadow-sm p-6 md:p-8">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl md:text-3xl font-bold text-gray-900">
                <i class="fa-solid fa-user-tie text-skyblue mr-2"></i>
                Local Guides in {{ $destination->name }}
            </h2>
            <a href="{{ route('guides') }}?location={{ $destination->name }}" class="text-skyblue hover:underline font-medium">
                View All <i class="fa-solid fa-arrow-right ml-1"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($guides->take(4) as $guide)
                @php
                    $guideCard = [
                        'id' => $guide->id,
                        'name' => $guide->user->name ?? 'Guide',
                        'location' => $guide->city->name ?? $guide->location ?? 'Uzbekistan',

                        'image' => \App\Helpers\ImageHelper::getCoverImageUrl($guide->cover_image),
                        'avatar' => \App\Helpers\ImageHelper::getAvatarUrl($guide->user->avatar, $guide->user->name ?? 'Guide', 'guide'),

                        'rating' => (float) ($guide->rating ?? 0),
                        'reviews' => (int) ($guide->reviews_count ?? 0),

                        // ✅ your DB column is daily_rate/hourly_rate, not price_per_day
                        'price' => (float) ($guide->daily_rate ?? 0),

                        // ✅ your DB column is status: online/busy/offline
                        'status' => $guide->status ?? 'offline',

                        // ✅ your DB column is description, not bio
                        'description' => $guide->description ?? '',

                        'tags' => $guide->specializations?->take(3)->pluck('name')->values()->all() ?? [],
                        'languages' => $guide->languages?->pluck('name')->values()->all() ?? [],

                        // ✅ your DB column is experience_years
                        'experience' => (int) ($guide->experience_years ?? 0),

                        'favorite' => false,
                    ];
                @endphp

                @include('frontend.sections.guide-card', ['guide' => $guideCard])
            @endforeach
        </div>

        @if($guides->count() > 4)
            <div class="text-center mt-6">
                <a href="{{ route('guides') }}?location={{ $destination->name }}" class="inline-block px-6 py-3 bg-skyblue text-white rounded-lg hover:bg-blue-500 transition-colors font-medium">
                    <i class="fa-solid fa-user-tie mr-2"></i>
                    View All {{ $destination->guides_count }} Guides
                </a>
            </div>
        @endif
    </section>
@endif
