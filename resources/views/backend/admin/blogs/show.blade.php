@extends('backend.layouts.master')

@section('title', 'Blog Post Details')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.blogs.index') }}" class="text-gray-500 hover:text-gray-700"><i class="fa-solid fa-arrow-left"></i></a>
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ $post->title }}</h1>
            <span class="px-2 py-1 rounded-full text-xs font-medium
                @if($post->status === 'draft') bg-gray-100 text-gray-800
                @elseif($post->status === 'pending') bg-yellow-100 text-yellow-800
                @elseif($post->status === 'approved') bg-green-100 text-green-800
                @else bg-red-100 text-red-800
                @endif">{{ ucfirst($post->status) }}</span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Left: Post Content (span 2) -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-lg shadow overflow-hidden">
                @if($post->image)
                    <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" class="w-full h-64 object-cover">
                @endif
                <div class="p-6">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="text-sm text-gray-500">By <strong>{{ $post->author->name ?? 'N/A' }}</strong></span>
                        @if($post->category)
                            <span class="bg-gray-100 text-gray-600 px-2 py-0.5 rounded text-xs">{{ $post->category->name }}</span>
                        @endif
                        <span class="text-xs text-gray-400">{{ $post->created_at->format('M d, Y') }}</span>
                    </div>
                    <div class="prose max-w-none text-gray-700">
                        {!! $post->content !!}
                    </div>

                    @if($post->tags && $post->tags->count())
                    <div class="mt-6 pt-4 border-t">
                        <p class="text-sm text-gray-500 mb-2">Tags</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach($post->tags as $tag)
                                <span class="bg-skyblue/10 text-skyblue px-3 py-1 rounded-full text-sm">{{ $tag->name }}</span>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Comments -->
            @if($post->comments && $post->comments->count())
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Comments ({{ $post->comments->count() }})</h3>
                <div class="space-y-4">
                    @foreach($post->comments as $comment)
                    <div class="p-3 bg-gray-50 rounded-lg">
                        <div class="flex justify-between mb-1">
                            <span class="font-medium text-sm">{{ $comment->user->name ?? $comment->name ?? 'Anonymous' }}</span>
                            <span class="text-xs text-gray-500">{{ $comment->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-sm text-gray-700">{{ $comment->content ?? $comment->body }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        <!-- Right: Actions (span 1) -->
        <div class="space-y-6">

            <!-- Actions -->
            @if($post->status === 'pending')
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-gray-900 mb-3">Review Actions</h3>

                <form action="{{ route('admin.blogs.approve', $post) }}" method="POST" class="mb-3"
                      onsubmit="return confirm('Approve this blog post?')">
                    @csrf
                    <button type="submit" class="w-full bg-green-500 text-white py-2 rounded-lg hover:bg-green-600 transition font-medium">
                        <i class="fa-solid fa-check mr-1"></i> Approve & Publish
                    </button>
                </form>

                <form action="{{ route('admin.blogs.reject', $post) }}" method="POST"
                      onsubmit="return confirm('Reject this blog post?')">
                    @csrf
                    <div class="mb-3">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Rejection Reason *</label>
                        <textarea name="rejection_reason" rows="3" required
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-300"
                            placeholder="Reason for rejection...">{{ old('rejection_reason') }}</textarea>
                        @error('rejection_reason')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <button type="submit" class="w-full bg-red-500 text-white py-2 rounded-lg hover:bg-red-600 transition font-medium">
                        <i class="fa-solid fa-xmark mr-1"></i> Reject
                    </button>
                </form>
            </div>
            @endif

            <!-- Featured Toggle -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-gray-900 mb-3">Featured Status</h3>
                <form action="{{ route('admin.blogs.toggle-featured', $post) }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full py-2 rounded-lg transition font-medium {{ $post->featured ? 'bg-yellow-100 text-yellow-800 hover:bg-yellow-200' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                        <i class="fa-solid fa-star mr-1 {{ $post->featured ? 'text-yellow-500' : 'text-gray-400' }}"></i>
                        {{ $post->featured ? 'Remove from Featured' : 'Mark as Featured' }}
                    </button>
                </form>
            </div>

            <!-- Post Meta -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-gray-900 mb-3">Post Details</h3>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Views</span>
                        <span class="font-medium">{{ $post->views ?? 0 }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Comments</span>
                        <span class="font-medium">{{ $post->comments ? $post->comments->count() : 0 }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Created</span>
                        <span class="font-medium">{{ $post->created_at->format('M d, Y') }}</span>
                    </div>
                    @if($post->published_at)
                    <div class="flex justify-between">
                        <span class="text-gray-500">Published</span>
                        <span class="font-medium">{{ $post->published_at->format('M d, Y') }}</span>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
