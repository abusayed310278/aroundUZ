@php
    use App\Helpers\ImageHelper;
@endphp

<div class="swiper-slide">
    <div class="bg-white rounded-xl shadow-md p-6 md:p-8 h-full flex flex-col">
        <!-- Rating -->
        <div class="flex justify-center mb-4">
            <div class="flex text-yellow-400 text-xl">
                @for($i = 0; $i < $review->rating; $i++)
                    <i class="fa-solid fa-star"></i>
                @endfor
                @for($i = $review->rating; $i < 5; $i++)
                    <i class="fa-regular fa-star"></i>
                @endfor
            </div>
        </div>

        <!-- Review Title -->
        @if($review->title)
            <h4 class="text-lg font-bold text-gray-900 mb-3 text-center">{{ $review->title }}</h4>
        @endif

        <!-- Review Image -->
        @if($review->images->count() > 0)
            <div class="mb-4 rounded-lg overflow-hidden">
                <img src="{{ asset('storage/' . $review->images->first()->image_path) }}"
                     alt="Review image"
                     class="w-full h-48 object-cover">
            </div>
        @endif

        <!-- Review Text -->
        <p class="text-gray-600 mb-6 italic text-center flex-grow">
            "{{ Str::limit($review->review, 200) }}"
        </p>

        <!-- Tour Type -->
        @if($review->tour_type)
            <div class="text-center mb-4">
                <span class="inline-block bg-skyblue/10 text-skyblue px-3 py-1 rounded-full text-sm">
                    <i class="fa-solid fa-route mr-1"></i>{{ $review->tour_type }}
                </span>
            </div>
        @endif

        <!-- User Info -->
        <div class="flex items-center justify-center pt-4 border-t border-gray-100">
            <img src="{{ ImageHelper::getAvatarUrl($review->user->avatar, $review->user->name, $review->user->role ?? 'user') }}"
                 alt="{{ $review->user->name }}"
                 class="w-12 h-12 rounded-full mr-3">
            <div class="text-left">
                <h5 class="font-semibold text-gray-900">{{ $review->user->name }}</h5>
                <p class="text-sm text-gray-500">
                    @if($review->user->role == 'guide')
                        Local Guide
                    @elseif($review->user->role == 'agency')
                        Travel Agency
                    @else
                        Traveler
                    @endif
                </p>
            </div>
        </div>
    </div>
</div>
