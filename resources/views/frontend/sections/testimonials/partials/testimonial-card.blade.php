@php
    use App\Helpers\ImageHelper;
@endphp

<div class="swiper-slide">
    <div class="bg-white rounded-xl shadow-md p-6 md:p-8 text-center h-full flex flex-col">
        <!-- Rating (if exists) -->
        @if($testimonial->rating)
            <div class="flex justify-center mb-4">
                <div class="flex text-yellow-400 text-xl">
                    @for($i = 1; $i <= 5; $i++)
                        @if($i <= $testimonial->rating)
                            <i class="fa-solid fa-star"></i>
                        @else
                            <i class="fa-regular fa-star"></i>
                        @endif
                    @endfor
                </div>
            </div>
        @endif

        <!-- Name as Title -->
        <h4 class="text-lg font-bold text-gray-900 mb-4">{{ $testimonial->name }}</h4>

        <!-- Testimonial Text -->
        <p class="text-gray-600 italic mb-6 flex-grow">
            "{{ $testimonial->text }}"
        </p>

        <!-- Company Badge (if exists) -->
        @if($testimonial->company)
            <div class="mb-4">
                <span class="inline-flex items-center bg-skyblue/10 text-skyblue px-4 py-2 rounded-full text-sm font-medium">
                    <i class="fa-solid fa-building mr-2"></i>{{ $testimonial->company }}
                </span>
            </div>
        @endif

        <!-- User Info with Photo -->
        <div class="flex items-center justify-center pt-4 border-t border-gray-100">
            <img src="{{ ImageHelper::getAvatarUrl($testimonial->photo, $testimonial->name, 'user') }}"
                 alt="{{ $testimonial->name }}"
                 class="w-14 h-14 rounded-full mr-3 object-cover">
            <div class="text-left">
                <h5 class="font-semibold text-gray-900">{{ $testimonial->name }}</h5>
                <p class="text-sm text-gray-500">{{ $testimonial->designation }}</p>
            </div>
        </div>
    </div>
</div>
