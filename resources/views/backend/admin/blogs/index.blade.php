@extends('backend.layouts.master')

@section('title', 'Blog Management')

@section('content')
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Blog Management</h1>
            <p class="text-gray-600 text-sm">Manage all blog posts</p>
        </div>
        <a href="{{ route('admin.blogs.pending') }}" class="bg-amber-100 text-amber-800 px-4 py-2 rounded-lg text-sm font-medium hover:bg-amber-200 transition">
            <i class="fa-solid fa-clock mr-1"></i> Pending Posts
        </a>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-6">
        <form action="{{ route('admin.blogs.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Post title..."
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-skyblue">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-skyblue">
                    <option value="">All</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                <select name="category" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-skyblue">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="bg-skyblue text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-400 transition">Filter</button>
                <a href="{{ route('admin.blogs.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm hover:bg-gray-300 transition">Reset</a>
            </div>
        </form>
    </div>

    <!-- Posts Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="text-left p-3 font-medium text-gray-600">Title</th>
                        <th class="text-left p-3 font-medium text-gray-600">Author</th>
                        <th class="text-left p-3 font-medium text-gray-600">Category</th>
                        <th class="text-left p-3 font-medium text-gray-600">Status</th>
                        <th class="text-left p-3 font-medium text-gray-600">Featured</th>
                        <th class="text-left p-3 font-medium text-gray-600">Views</th>
                        <th class="text-left p-3 font-medium text-gray-600">Created</th>
                        <th class="text-left p-3 font-medium text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($posts as $post)
                    <tr class="hover:bg-gray-50">
                        <td class="p-3">
                            <a href="{{ route('admin.blogs.show', $post) }}" class="font-medium text-gray-900 hover:text-skyblue">
                                {{ Str::limit($post->title, 40) }}
                            </a>
                        </td>
                        <td class="p-3 text-gray-600">{{ $post->author->name ?? 'N/A' }}</td>
                        <td class="p-3">
                            <span class="bg-gray-100 text-gray-700 px-2 py-0.5 rounded text-xs">{{ $post->category->name ?? 'N/A' }}</span>
                        </td>
                        <td class="p-3">
                            <span class="px-2 py-1 rounded-full text-xs font-medium
                                @if($post->status === 'draft') bg-gray-100 text-gray-800
                                @elseif($post->status === 'pending') bg-yellow-100 text-yellow-800
                                @elseif($post->status === 'approved') bg-green-100 text-green-800
                                @else bg-red-100 text-red-800
                                @endif">{{ ucfirst($post->status) }}</span>
                        </td>
                        <td class="p-3 text-center">
                            <form action="{{ route('admin.blogs.toggle-featured', $post) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="hover:scale-110 transition">
                                    <i class="fa-solid fa-star {{ $post->featured ? 'text-yellow-400' : 'text-gray-300' }}"></i>
                                </button>
                            </form>
                        </td>
                        <td class="p-3 text-gray-600">{{ $post->views ?? 0 }}</td>
                        <td class="p-3 text-gray-500 text-xs">{{ $post->created_at->format('M d, Y') }}</td>
                        <td class="p-3">
                            <a href="{{ route('admin.blogs.show', $post) }}" class="text-skyblue hover:underline text-sm">
                                <i class="fa-solid fa-eye"></i> View
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="p-6 text-center text-gray-500">No blog posts found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t">{{ $posts->links() }}</div>
    </div>
</div>
@endsection
