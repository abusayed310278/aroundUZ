<!-- Local Guides Section -->
<section id="local-guides-section" class="py-8 lg:py-12 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="mb-6 lg:mb-8 flex items-center justify-between">
            <div>
                <h2 class="text-2xl lg:text-3xl font-bold text-gray-900 mb-2">Local Guides in Uzbekistan</h2>
                <p class="text-gray-600">Connect with passionate locals who know their cities inside and out</p>
            </div>
            <a href="{{ route('guides') }}" class="text-skyblue hover:underline font-medium flex items-center gap-2">
                View All Guides
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 lg:gap-6">
            @php
                use App\Helpers\ImageHelper;
                use Illuminate\Support\Str;
            @endphp
            @forelse($latestGuides as $guide)
                @php


                    // Transform guide object to array format for card component
                    $guideCard = [
                        'id' => $guide->id,
                        'name' => $guide->user->name,
                        'location' => $guide->location ?? ($guide->city->name ?? 'Uzbekistan'),
                        'image' => ImageHelper::getCoverImageUrl($guide->cover_image),
                        'avatar' => ImageHelper::getAvatarUrl($guide->user->avatar ?? null, $guide->user->name, 'guide'),
                        'rating' => round($guide->rating, 1),
                        'reviews' => $guide->reviews_count,
                        'price' => $guide->hourly_rate ?? 55555,
                        'status' => $guide->status ?? 'online',
                        'description' => Str::limit($guide->description ?? 'Professional tour guide', 100),
                        'tags' => $guide->specializations->take(3)->pluck('name')->toArray(),
                        'languages' => $guide->languages->count(),
                        'experience' => $guide->experience_years,
                        'favorite' => false
                    ];
                @endphp
                @include('frontend.sections.guide-card', ['guide' => $guideCard])
            @empty
                <div class="col-span-full text-center py-8">
                    <i class="fa-solid fa-user-tie text-gray-300 text-5xl mb-4"></i>
                    <p class="text-gray-500">No guides available at the moment</p>
                </div>
            @endforelse
        </div>

        @if($latestGuides->count() >= 8)
            <div class="text-center mt-8">
                <a href="{{ route('guides') }}" class="inline-block bg-skyblue text-white px-8 py-3 rounded-lg hover:bg-blue-400 transition-colors font-medium">
                    <i class="fa-solid fa-users mr-2"></i>
                    Browse All Local Guides
                </a>
            </div>
        @endif
    </div>
</section>
