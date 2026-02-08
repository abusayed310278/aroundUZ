@extends('backend.layouts.master')

@section('title', 'Booking Details')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.bookings.index') }}" class="text-gray-500 hover:text-gray-700"><i class="fa-solid fa-arrow-left"></i></a>
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Booking #{{ $booking->id }}</h1>
            <span class="px-2 py-1 rounded-full text-xs font-medium
                @if($booking->status === 'pending') bg-yellow-100 text-yellow-800
                @elseif($booking->status === 'confirmed') bg-blue-100 text-blue-800
                @elseif($booking->status === 'completed') bg-green-100 text-green-800
                @else bg-red-100 text-red-800
                @endif">{{ ucfirst($booking->status) }}</span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- Booking Details -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Booking Details</h3>
            <div class="space-y-3">
                <div class="flex justify-between border-b pb-2">
                    <span class="text-gray-500">Tour Date</span>
                    <span class="font-medium">{{ $booking->tour_date ? \Carbon\Carbon::parse($booking->tour_date)->format('M d, Y') : 'N/A' }}</span>
                </div>
                <div class="flex justify-between border-b pb-2">
                    <span class="text-gray-500">Number of People</span>
                    <span class="font-medium">{{ $booking->number_of_people ?? 'N/A' }}</span>
                </div>
                <div class="flex justify-between border-b pb-2">
                    <span class="text-gray-500">Total Amount</span>
                    <span class="font-medium text-green-600">${{ number_format($booking->total_amount ?? 0, 2) }}</span>
                </div>
                <div class="flex justify-between border-b pb-2">
                    <span class="text-gray-500">Status</span>
                    <span class="px-2 py-1 rounded-full text-xs font-medium
                        @if($booking->status === 'pending') bg-yellow-100 text-yellow-800
                        @elseif($booking->status === 'confirmed') bg-blue-100 text-blue-800
                        @elseif($booking->status === 'completed') bg-green-100 text-green-800
                        @else bg-red-100 text-red-800
                        @endif">{{ ucfirst($booking->status) }}</span>
                </div>
                <div class="flex justify-between border-b pb-2">
                    <span class="text-gray-500">Payment Status</span>
                    <span class="px-2 py-1 rounded-full text-xs font-medium
                        @if($booking->payment_status === 'paid') bg-green-100 text-green-800
                        @elseif($booking->payment_status === 'refunded') bg-red-100 text-red-800
                        @else bg-yellow-100 text-yellow-800
                        @endif">{{ ucfirst($booking->payment_status ?? 'pending') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Created</span>
                    <span class="font-medium">{{ $booking->created_at->format('M d, Y h:i A') }}</span>
                </div>
            </div>

            @if($booking->special_requests)
            <div class="mt-4 p-3 bg-gray-50 rounded-lg">
                <p class="text-sm text-gray-500 mb-1">Special Requests</p>
                <p class="text-gray-700">{{ $booking->special_requests }}</p>
            </div>
            @endif
        </div>

        <div class="space-y-6">
            <!-- Tourist Info -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Tourist Information</h3>
                <div class="space-y-2">
                    <p><span class="text-gray-500">Name:</span> <span class="font-medium">{{ $booking->user->name ?? 'N/A' }}</span></p>
                    <p><span class="text-gray-500">Email:</span> <span class="font-medium">{{ $booking->user->email ?? 'N/A' }}</span></p>
                    <p><span class="text-gray-500">Phone:</span> <span class="font-medium">{{ $booking->user->phone ?? 'N/A' }}</span></p>
                </div>
            </div>

            <!-- Provider Info -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Provider Information</h3>
                <div class="space-y-2">
                    <p><span class="text-gray-500">Type:</span> <span class="font-medium">{{ class_basename($booking->bookable_type ?? '') }}</span></p>
                    <p><span class="text-gray-500">Name:</span> <span class="font-medium">{{ $booking->bookable->name ?? $booking->bookable->user->name ?? 'N/A' }}</span></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Messages -->
    @if($booking->messages && $booking->messages->count())
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Messages</h3>
        <div class="space-y-4">
            @foreach($booking->messages as $message)
            <div class="p-3 rounded-lg {{ $message->sender_id === $booking->user_id ? 'bg-blue-50 ml-4' : 'bg-gray-50 mr-4' }}">
                <div class="flex justify-between mb-1">
                    <span class="font-medium text-sm">{{ $message->sender->name ?? 'Unknown' }}</span>
                    <span class="text-xs text-gray-500">{{ $message->created_at->diffForHumans() }}</span>
                </div>
                <p class="text-sm text-gray-700">{{ $message->message ?? $message->content }}</p>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Reviews -->
    @if($booking->reviews && $booking->reviews->count())
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Reviews</h3>
        @foreach($booking->reviews as $review)
        <div class="border-b last:border-0 pb-3 mb-3 last:mb-0">
            <div class="flex items-center mb-1">
                <span class="font-medium text-sm mr-2">{{ $review->user->name ?? 'Unknown' }}</span>
                @for($i = 1; $i <= 5; $i++)
                    <i class="fa-solid fa-star text-xs {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }}"></i>
                @endfor
            </div>
            <p class="text-sm text-gray-700">{{ $review->comment }}</p>
        </div>
        @endforeach
    </div>
    @endif
</div>
@endsection
