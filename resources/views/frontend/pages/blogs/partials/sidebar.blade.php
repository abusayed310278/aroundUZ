<div class="space-y-6">

    <!-- Popular Posts -->
    @if($popularPosts->count() > 0)
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Popular Posts</h3>

            <div class="space-y-4">
                @foreach($popularPosts as $popular)
                    @php
                        $thumbnail = \App\Helpers\ImageHelper::getCoverImageUrl(
                            $popular->cover_image,
                            'https://images.unsplash.com/photo-1604329760661-e71dc83f8f26?w=200'
                        );
                    @endphp

                    <a href="{{ route('blogs.show', $popular->slug) }}" class="flex gap-3 group">
                        <img src="{{ $thumbnail }}" alt="{{ $popular->title }}" class="w-20 h-20 rounded-lg object-cover">
                        <div class="flex-1">
                            <h4 class="font-semibold text-gray-900 text-sm group-hover:text-skyblue transition-colors line-clamp-2">
                                {{ $popular->title }}
                            </h4>
                            <p class="text-xs text-gray-500 mt-1">
                                <i class="fa-regular fa-eye mr-1"></i>{{ number_format((int) $popular->views_count) }} views
                            </p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Categories -->
    @if($categories->count() > 0)
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Categories</h3>
            <div class="space-y-2">
                @foreach($categories as $category)
                    <a href="{{ route('blogs.index', ['category' => $category->slug]) }}"
                       class="flex items-center justify-between p-3 rounded-lg hover:bg-gray-50 transition-colors group">
                        <span class="text-gray-700 group-hover:text-skyblue transition-colors">{{ $category->name }}</span>
                        <span class="bg-gray-100 text-gray-600 px-2 py-1 rounded text-xs">{{ $category->posts_count }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Newsletter -->
    <div class="bg-gradient-to-br from-skyblue to-blue-500 rounded-xl shadow-sm p-6 text-white">
        <h3 class="text-lg font-bold mb-2">Stay Updated</h3>
        <p class="text-sm text-white/90 mb-4">Get the latest travel stories and tips delivered to your inbox</p>
        <form class="space-y-3">
            <input type="email"
                   placeholder="Your email address"
                   class="w-full px-4 py-2 rounded-lg text-gray-900 focus:ring-2 focus:ring-white">
            <button type="submit"
                    class="w-full bg-white text-skyblue px-4 py-2 rounded-lg font-medium hover:bg-gray-100 transition-colors">
                Subscribe
            </button>
        </form>
    </div>

</div>

@push('styles')
    <style>
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
@endpush
