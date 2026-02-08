@extends('backend.layouts.master')

@section('title', 'Review Management')

@section('content')
<div class="space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-gray-900">Review Management</h1>
        <p class="text-gray-600 text-sm">Moderate and manage user reviews</p>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-lg shadow p-4 text-center">
            <p class="text-2xl font-bold text-gray-900">{{ $reviewStats['total'] }}</p>
            <p class="text-xs text-gray-500">Total</p>
        </div>
        <div class="bg-yellow-50 rounded-lg shadow p-4 text-center border-t-2 border-yellow-400">
            <p class="text-2xl font-bold text-yellow-700">{{ $reviewStats['pending'] }}</p>
            <p class="text-xs text-yellow-600">Pending</p>
        </div>
        <div class="bg-green-50 rounded-lg shadow p-4 text-center border-t-2 border-green-400">
            <p class="text-2xl font-bold text-green-700">{{ $reviewStats['approved'] }}</p>
            <p class="text-xs text-green-600">Approved</p>
        </div>
        <div class="bg-red-50 rounded-lg shadow p-4 text-center border-t-2 border-red-400">
            <p class="text-2xl font-bold text-red-700">{{ $reviewStats['rejected'] }}</p>
            <p class="text-xs text-red-600">Rejected</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-6">
        <form action="{{ route('admin.reviews.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-skyblue">
                    <option value="">All</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Rating</label>
                <select name="rating" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-skyblue">
                    <option value="">All</option>
                    @for($i = 5; $i >= 1; $i--)
                        <option value="{{ $i }}" {{ request('rating') == $i ? 'selected' : '' }}>{{ $i }} Star{{ $i > 1 ? 's' : '' }}</option>
                    @endfor
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="bg-skyblue text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-400 transition">Filter</button>
                <a href="{{ route('admin.reviews.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm hover:bg-gray-300 transition">Reset</a>
            </div>
        </form>
    </div>

    <!-- Reviews List -->
    <div class="space-y-4">
        @forelse($reviews as $review)
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-start justify-between">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 font-bold text-sm">
                        {{ strtoupper(substr($review->user->name ?? 'U', 0, 1)) }}
                    </div>
                    <div>
                        <p class="font-medium text-gray-900">{{ $review->user->name ?? 'Unknown' }}</p>
                        <div class="flex items-center gap-2 mt-1">
                            <div class="flex">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fa-solid fa-star text-sm {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }}"></i>
                                @endfor
                            </div>
                            <span class="text-xs text-gray-500">{{ class_basename($review->reviewable_type ?? '') }}</span>
                            <span class="text-xs text-gray-400">&middot; {{ $review->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                </div>
                <span class="px-2 py-1 rounded-full text-xs font-medium
                    @if($review->status === 'pending') bg-yellow-100 text-yellow-800
                    @elseif($review->status === 'approved') bg-green-100 text-green-800
                    @else bg-red-100 text-red-800
                    @endif">{{ ucfirst($review->status) }}</span>
            </div>

            <p class="text-gray-700 mt-3">{{ Str::limit($review->comment, 200) }}</p>

            <div class="flex items-center justify-between mt-4 pt-3 border-t">
                <p class="text-xs text-gray-500">
                    For: <span class="font-medium">{{ $review->reviewable->name ?? $review->reviewable->user->name ?? 'N/A' }}</span>
                </p>
                @if($review->status === 'pending')
                <div class="flex gap-2">
                    <form action="{{ route('admin.reviews.approve', $review) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="bg-green-500 text-white px-3 py-1 rounded text-sm hover:bg-green-600 transition"
                                onclick="return confirm('Approve this review?')">
                            <i class="fa-solid fa-check mr-1"></i> Approve
                        </button>
                    </form>
                    <form action="{{ route('admin.reviews.reject', $review) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600 transition"
                                onclick="return confirm('Reject this review?')">
                            <i class="fa-solid fa-xmark mr-1"></i> Reject
                        </button>
                    </form>
                </div>
                @endif
            </div>
        </div>
        @empty
        <div class="bg-white rounded-lg shadow p-8 text-center">
            <i class="fa-solid fa-star text-6xl text-gray-300 mb-4"></i>
            <h2 class="text-xl font-bold text-gray-900 mb-2">No Reviews Found</h2>
            <p class="text-gray-600">No reviews match your filters</p>
        </div>
        @endforelse
    </div>

    <div>{{ $reviews->links() }}</div>
</div>
@endsection
