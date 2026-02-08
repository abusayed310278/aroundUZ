@if($post->tags->count() > 0)
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="text-lg font-bold text-gray-900 mb-4">Tags</h3>
        <div class="flex flex-wrap gap-2">
            @foreach($post->tags as $tag)
                <a href="{{ route('blogs.index', ['tag' => $tag->slug]) }}"
                   class="bg-gray-100 hover:bg-skyblue hover:text-white text-gray-700 px-4 py-2 rounded-lg text-sm transition-colors">
                    #{{ $tag->name }}
                </a>
            @endforeach
        </div>
    </div>
@endif
