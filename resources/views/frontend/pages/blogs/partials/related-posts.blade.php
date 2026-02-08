@if($relatedPosts->count() > 0)
    <div class="bg-white rounded-xl shadow-sm p-6 md:p-8">
        <h3 class="text-2xl font-bold text-gray-900 mb-6">Related Posts</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($relatedPosts as $relatedPost)
                @include('frontend.sections.blog-card', ['post' => $relatedPost])
            @endforeach
        </div>
    </div>
@endif
