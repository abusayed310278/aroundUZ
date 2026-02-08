@php
    use App\Helpers\ImageHelper;

    // Get cover image with fallback
    $coverImage = ImageHelper::getCoverImageUrl(
        $post->cover_image,
        'https://images.unsplash.com/photo-1604329760661-e71dc83f8f26?w=800'
    );

    // Get author avatar with fallback
    $authorAvatar = ImageHelper::getAvatarUrl(
        $post->author->avatar ?? null,
        $post->author->name,
        $post->author->role ?? 'user'
    );
@endphp

<article class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-xl transition-all duration-300 group">
    <div class="relative overflow-hidden">
        <img class="w-full h-56 md:h-64 object-cover group-hover:scale-110 transition-transform duration-500"
             src="{{ $coverImage }}"
             alt="{{ $post->title }}"
             loading="lazy" />
        <div class="absolute top-4 left-4 {{ $post->category->color ?? 'bg-skyblue' }} text-white px-3 py-1 rounded-full text-sm font-medium">
            {{ $post->category->name ?? 'Uncategorized' }}
        </div>
    </div>

    <div class="p-6">
        <div class="flex items-center space-x-3 md:space-x-4 mb-3">
            <img src="{{ $authorAvatar }}"
                 alt="{{ $post->author->name }}"
                 class="w-10 h-10 rounded-full"
                 loading="lazy">
            <div>
                <p class="font-medium text-gray-900 text-sm">{{ $post->author->name }}</p>
                <p class="text-xs text-gray-500">
                    @if($post->author->role == 'guide')
                        Local Guide
                    @elseif($post->author->role == 'agency')
                        Travel Agency
                    @elseif($post->author->role == 'admin')
                        AroundUz Team
                    @else
                        Traveler
                    @endif
                </p>
            </div>
        </div>

        <h3 class="text-lg md:text-xl font-bold text-gray-900 mb-3 hover:text-skyblue transition-colors line-clamp-2">
            <a href="{{ route('blogs.show', $post->slug) }}">{{ $post->title }}</a>
        </h3>

        <p class="text-sm md:text-base text-gray-600 mb-4 line-clamp-3">
            {{ $post->excerpt }}
        </p>

        <div class="flex items-center justify-between">
            <span class="text-xs md:text-sm text-gray-500">
                <i class="fa-regular fa-calendar mr-1"></i>
                {{ $post->published_at->format('F d, Y') }}
            </span>
            <a href="{{ route('blogs.show', $post->slug) }}" class="text-skyblue font-medium hover:underline cursor-pointer text-sm md:text-base flex items-center gap-1">
                Read More
                <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>
        </div>
    </div>
</article>

@push('styles')
    <style>
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .line-clamp-3 {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
@endpush
