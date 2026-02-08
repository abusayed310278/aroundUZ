@extends('backend.layouts.master')

@section('title', 'Pending Blog Posts')

@section('content')
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.blogs.index') }}" class="text-gray-500 hover:text-gray-700"><i class="fa-solid fa-arrow-left"></i></a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Pending Blog Posts</h1>
                <p class="text-gray-600 text-sm">Review and approve submitted posts</p>
            </div>
        </div>
        <span class="bg-amber-100 text-amber-800 px-3 py-1 rounded-full text-sm font-medium">{{ $posts->total() }} pending</span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($posts as $post)
        <div class="bg-white rounded-lg shadow hover:shadow-md transition overflow-hidden">
            @if($post->image)
                <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" class="w-full h-40 object-cover">
            @else
                <div class="w-full h-40 bg-gray-100 flex items-center justify-center">
                    <i class="fa-solid fa-image text-4xl text-gray-300"></i>
                </div>
            @endif
            <div class="p-5">
                <h3 class="font-semibold text-gray-900 mb-2">{{ Str::limit($post->title, 50) }}</h3>
                <div class="flex items-center gap-2 mb-3">
                    <span class="text-xs text-gray-500">By {{ $post->author->name ?? 'N/A' }}</span>
                    @if($post->category)
                        <span class="bg-gray-100 text-gray-600 px-2 py-0.5 rounded text-xs">{{ $post->category->name }}</span>
                    @endif
                </div>
                <p class="text-sm text-gray-600 mb-4">{{ Str::limit(strip_tags($post->content), 150) }}</p>
                <p class="text-xs text-gray-400 mb-4">Submitted {{ $post->created_at->diffForHumans() }}</p>
                <a href="{{ route('admin.blogs.show', $post) }}"
                   class="block w-full text-center bg-skyblue text-white py-2 rounded-lg text-sm hover:bg-blue-400 transition">
                    <i class="fa-solid fa-magnifying-glass mr-1"></i> Review
                </a>
            </div>
        </div>
        @empty
        <div class="col-span-full bg-white rounded-lg shadow p-8 text-center">
            <i class="fa-solid fa-circle-check text-6xl text-green-300 mb-4"></i>
            <h2 class="text-xl font-bold text-gray-900 mb-2">All Caught Up!</h2>
            <p class="text-gray-600">No pending blog posts to review</p>
        </div>
        @endforelse
    </div>

    <div>{{ $posts->links() }}</div>
</div>
@endsection
