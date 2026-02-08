@php
    use App\Helpers\ImageHelper;
    $coverImage = ImageHelper::getCoverImageUrl($post->cover_image, 'https://images.unsplash.com/photo-1604329760661-e71dc83f8f26?w=1200');
@endphp

<section class="relative h-96 md:h-[500px]">
    <img src="{{ $coverImage }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent"></div>

    <div class="absolute bottom-0 left-0 right-0 p-6 md:p-12">
        <div class="container mx-auto max-w-4xl">
            <span class="inline-block {{ $post->category->color ?? 'bg-skyblue' }} text-white px-4 py-2 rounded-full text-sm font-medium mb-4">
                {{ $post->category->name }}
            </span>

            <h1 class="text-3xl md:text-5xl font-bold text-white mb-4">{{ $post->title }}</h1>

            <div class="flex items-center flex-wrap gap-4 text-white/90">
                <div class="flex items-center gap-2">
                    <img src="{{ ImageHelper::getAvatarUrl($post->author->avatar, $post->author->name, $post->author->role ?? 'user') }}"
                         alt="{{ $post->author->name }}"
                         class="w-10 h-10 rounded-full border-2 border-white">
                    <span class="font-medium">{{ $post->author->name }}</span>
                </div>
                <span>•</span>
                <span><i class="fa-regular fa-calendar mr-1"></i>{{ $post->published_at->format('F d, Y') }}</span>
                <span>•</span>
                <span><i class="fa-regular fa-clock mr-1"></i>{{ $post->reading_time }} min read</span>
                <span>•</span>
                <span><i class="fa-regular fa-eye mr-1"></i>{{ number_format($post->views_count) }} views</span>
            </div>
        </div>
    </div>
</section>
