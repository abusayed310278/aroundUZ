<article class="bg-white rounded-xl shadow-sm p-6 md:p-8">
    <div class="prose prose-lg max-w-none">
        {!! $post->content !!}
    </div>

    @if($post->images->count() > 0)
        <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($post->images as $image)
                <div class="rounded-lg overflow-hidden">
                    <img src="{{ asset('storage/' . $image->image_path) }}"
                         alt="{{ $image->caption }}"
                         class="w-full h-auto">
                    @if($image->caption)
                        <p class="text-sm text-gray-600 mt-2">{{ $image->caption }}</p>
                    @endif
                </div>
            @endforeach
        </div>
    @endif
</article>
