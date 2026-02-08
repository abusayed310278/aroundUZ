@extends('backend.layouts.master')

@section('title', 'Booking Management')

@section('content')
<div class="space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-gray-900">Booking Management</h1>
        <p class="text-gray-600 text-sm">View and manage all bookings</p>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
        <div class="bg-white rounded-lg shadow p-4 text-center">
            <p class="text-2xl font-bold text-gray-900">{{ $bookingStats['total'] }}</p>
            <p class="text-xs text-gray-500">Total</p>
        </div>
        <div class="bg-yellow-50 rounded-lg shadow p-4 text-center border-t-2 border-yellow-400">
            <p class="text-2xl font-bold text-yellow-700">{{ $bookingStats['pending'] }}</p>
            <p class="text-xs text-yellow-600">Pending</p>
        </div>
        <div class="bg-blue-50 rounded-lg shadow p-4 text-center border-t-2 border-blue-400">
            <p class="text-2xl font-bold text-blue-700">{{ $bookingStats['confirmed'] }}</p>
            <p class="text-xs text-blue-600">Confirmed</p>
        </div>
        <div class="bg-green-50 rounded-lg shadow p-4 text-center border-t-2 border-green-400">
            <p class="text-2xl font-bold text-green-700">{{ $bookingStats['completed'] }}</p>
            <p class="text-xs text-green-600">Completed</p>
        </div>
        <div class="bg-red-50 rounded-lg shadow p-4 text-center border-t-2 border-red-400">
            <p class="text-2xl font-bold text-red-700">{{ $bookingStats['cancelled'] }}</p>
            <p class="text-xs text-red-600">Cancelled</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-6">
        <form action="{{ route('admin.bookings.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-6 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Tourist name..."
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-skyblue">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-skyblue">
                    <option value="">All</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Payment</label>
                <select name="payment_status" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-skyblue">
                    <option value="">All</option>
                    <option value="pending" {{ request('payment_status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="paid" {{ request('payment_status') === 'paid' ? 'selected' : '' }}>Paid</option>
                    <option value="refunded" {{ request('payment_status') === 'refunded' ? 'selected' : '' }}>Refunded</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">From Date</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-skyblue">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">To Date</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-skyblue">
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="bg-skyblue text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-400 transition">Filter</button>
                <a href="{{ route('admin.bookings.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm hover:bg-gray-300 transition">Reset</a>
            </div>
        </form>
    </div>

    <!-- Bookings Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="text-left p-3 font-medium text-gray-600">Tourist</th>
                        <th class="text-left p-3 font-medium text-gray-600">Type</th>
                        <th class="text-left p-3 font-medium text-gray-600">Provider</th>
                        <th class="text-left p-3 font-medium text-gray-600">Tour Date</th>
                        <th class="text-left p-3 font-medium text-gray-600">Status</th>
                        <th class="text-left p-3 font-medium text-gray-600">Payment</th>
                        <th class="text-left p-3 font-medium text-gray-600">Amount</th>
                        <th class="text-left p-3 font-medium text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($bookings as $booking)
                    <tr class="hover:bg-gray-50">
                        <td class="p-3 font-medium text-gray-900">{{ $booking->user->name ?? 'N/A' }}</td>
                        <td class="p-3 text-gray-600">{{ class_basename($booking->bookable_type ?? '') }}</td>
                        <td class="p-3 text-gray-600">{{ $booking->bookable->name ?? $booking->bookable->user->name ?? 'N/A' }}</td>
                        <td class="p-3 text-gray-600">{{ $booking->tour_date ? \Carbon\Carbon::parse($booking->tour_date)->format('M d, Y') : 'N/A' }}</td>
                        <td class="p-3">
                            <span class="px-2 py-1 rounded-full text-xs font-medium
                                @if($booking->status === 'pending') bg-yellow-100 text-yellow-800
                                @elseif($booking->status === 'confirmed') bg-blue-100 text-blue-800
                                @elseif($booking->status === 'completed') bg-green-100 text-green-800
                                @else bg-red-100 text-red-800
                                @endif">{{ ucfirst($booking->status) }}</span>
                        </td>
                        <td class="p-3">
                            <span class="px-2 py-1 rounded-full text-xs font-medium
                                @if($booking->payment_status === 'paid') bg-green-100 text-green-800
                                @elseif($booking->payment_status === 'refunded') bg-red-100 text-red-800
                                @else bg-yellow-100 text-yellow-800
                                @endif">{{ ucfirst($booking->payment_status ?? 'pending') }}</span>
                        </td>
                        <td class="p-3 font-medium text-gray-900">${{ number_format($booking->total_amount ?? 0, 2) }}</td>
                        <td class="p-3">
                            <a href="{{ route('admin.bookings.show', $booking) }}" class="text-skyblue hover:underline text-sm">
                                <i class="fa-solid fa-eye"></i> View
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="p-6 text-center text-gray-500">No bookings found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t">{{ $bookings->links() }}</div>
    </div>
</div>
@endsection
