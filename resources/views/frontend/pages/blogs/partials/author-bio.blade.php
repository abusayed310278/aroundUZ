@php
    use App\Helpers\ImageHelper;
@endphp

<div class="bg-white rounded-xl shadow-sm p-6 md:p-8">
    <h3 class="text-xl font-bold text-gray-900 mb-4">About the Author</h3>
    <div class="flex items-start gap-4">
        <img src="{{ ImageHelper::getAvatarUrl($post->author->avatar, $post->author->name, $post->author->role ?? 'user') }}"
             alt="{{ $post->author->name }}"
             class="w-20 h-20 rounded-full">
        <div class="flex-1">
            <h4 class="text-lg font-bold text-gray-900">{{ $post->author->name }}</h4>
            <p class="text-sm text-gray-600 mb-2">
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
            @if($post->author->bio)
                <p class="text-gray-700 text-sm">{{ Str::limit($post->author->bio, 200) }}</p>
            @endif
        </div>
    </div>
</div>
