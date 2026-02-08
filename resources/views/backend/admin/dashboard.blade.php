@extends('backend.layouts.master')

@section('title', 'Admin Dashboard')

@section('content')
<div class="space-y-6">

    <!-- Welcome Header -->
    <div class="bg-gradient-to-r from-skyblue to-blue-500 rounded-lg p-6 text-white">
        <h1 class="text-3xl font-bold mb-2">Admin Dashboard</h1>
        <p class="text-blue-100">Overview of your platform</p>
    </div>

    <!-- Pending Approvals Alert -->
    @if($stats['pending_guides'] > 0 || $stats['pending_agencies'] > 0)
    <div class="bg-amber-50 border-l-4 border-amber-400 p-4 rounded-r-lg">
        <div class="flex items-center">
            <i class="fa-solid fa-triangle-exclamation text-amber-500 text-xl mr-3"></i>
            <div>
                <h3 class="text-amber-800 font-semibold">Pending Approvals</h3>
                <p class="text-amber-700 text-sm">
                    @if($stats['pending_guides'] > 0)
                        <a href="{{ route('admin.verifications.guides') }}" class="underline font-medium">{{ $stats['pending_guides'] }} guide(s)</a>
                    @endif
                    @if($stats['pending_guides'] > 0 && $stats['pending_agencies'] > 0) and @endif
                    @if($stats['pending_agencies'] > 0)
                        <a href="{{ route('admin.verifications.agencies') }}" class="underline font-medium">{{ $stats['pending_agencies'] }} agency/agencies</a>
                    @endif
                    awaiting verification.
                </p>
            </div>
        </div>
    </div>
    @endif

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-lg shadow p-6">
            <i class="fa-solid fa-users text-4xl text-skyblue mb-3"></i>
            <h3 class="text-gray-600 text-sm font-medium">Total Users</h3>
            <p class="text-3xl font-bold text-gray-900">{{ $stats['total_users'] }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <i class="fa-solid fa-user-tie text-4xl text-green-500 mb-3"></i>
            <h3 class="text-gray-600 text-sm font-medium">Total Guides</h3>
            <p class="text-3xl font-bold text-gray-900">{{ $stats['total_guides'] }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <i class="fa-solid fa-building text-4xl text-purple-500 mb-3"></i>
            <h3 class="text-gray-600 text-sm font-medium">Total Agencies</h3>
            <p class="text-3xl font-bold text-gray-900">{{ $stats['total_agencies'] }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <i class="fa-solid fa-calendar-check text-4xl text-coral mb-3"></i>
            <h3 class="text-gray-600 text-sm font-medium">Total Bookings</h3>
            <p class="text-3xl font-bold text-gray-900">{{ $stats['total_bookings'] }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <i class="fa-solid fa-dollar-sign text-4xl text-green-600 mb-3"></i>
            <h3 class="text-gray-600 text-sm font-medium">Total Revenue</h3>
            <p class="text-3xl font-bold text-gray-900">${{ number_format($stats['total_revenue'], 2) }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <i class="fa-solid fa-user-plus text-4xl text-skyblue mb-3"></i>
            <h3 class="text-gray-600 text-sm font-medium">New This Month</h3>
            <p class="text-3xl font-bold text-gray-900">{{ $stats['new_users_month'] }}</p>
        </div>
    </div>

    <!-- Recent Users & Pending Approvals -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- Recent Users -->
        <div class="bg-white rounded-lg shadow">
            <div class="flex items-center justify-between p-6 border-b">
                <h2 class="text-lg font-semibold text-gray-900">Recent Users</h2>
                <a href="{{ route('admin.users.index') }}" class="text-skyblue hover:underline text-sm">View All</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="text-left p-3 font-medium text-gray-600">Name</th>
                            <th class="text-left p-3 font-medium text-gray-600">Role</th>
                            <th class="text-left p-3 font-medium text-gray-600">Joined</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($recentUsers as $user)
                        <tr class="hover:bg-gray-50">
                            <td class="p-3">
                                <a href="{{ route('admin.users.show', $user) }}" class="text-gray-900 hover:text-skyblue font-medium">{{ $user->name }}</a>
                                <p class="text-gray-500 text-xs">{{ $user->email }}</p>
                            </td>
                            <td class="p-3">
                                @php $role = $user->getRoleNames()->first() ?? 'user'; @endphp
                                <span class="px-2 py-1 rounded-full text-xs font-medium
                                    @if($role === 'admin') bg-red-100 text-red-800
                                    @elseif($role === 'guide') bg-green-100 text-green-800
                                    @elseif($role === 'agency') bg-purple-100 text-purple-800
                                    @else bg-blue-100 text-blue-800
                                    @endif">{{ ucfirst($role) }}</span>
                            </td>
                            <td class="p-3 text-gray-500 text-xs">{{ $user->created_at->diffForHumans() }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="p-6 text-center text-gray-500">No users found</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pending Approvals -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-6 border-b">
                <h2 class="text-lg font-semibold text-gray-900">Pending Approvals</h2>
            </div>
            <div class="p-6 space-y-6">
                <!-- Pending Guides -->
                <div>
                    <h3 class="text-sm font-semibold text-gray-700 mb-3">
                        <i class="fa-solid fa-user-tie mr-1"></i> Pending Guides
                        <span class="bg-amber-100 text-amber-800 text-xs px-2 py-0.5 rounded-full ml-1">{{ $pendingGuides->count() }}</span>
                    </h3>
                    @forelse($pendingGuides as $guide)
                    <div class="flex items-center justify-between py-2 border-b last:border-0">
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center text-green-600 text-sm font-bold mr-3">
                                {{ strtoupper(substr($guide->user->name ?? 'G', 0, 1)) }}
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $guide->user->name ?? 'N/A' }}</p>
                                <p class="text-xs text-gray-500">{{ $guide->city->name ?? 'N/A' }}</p>
                            </div>
                        </div>
                        <a href="{{ route('admin.verifications.guide-review', $guide) }}" class="text-skyblue hover:underline text-sm">Review</a>
                    </div>
                    @empty
                    <p class="text-sm text-gray-500">No pending guides</p>
                    @endforelse
                </div>

                <!-- Pending Agencies -->
                <div>
                    <h3 class="text-sm font-semibold text-gray-700 mb-3">
                        <i class="fa-solid fa-building mr-1"></i> Pending Agencies
                        <span class="bg-amber-100 text-amber-800 text-xs px-2 py-0.5 rounded-full ml-1">{{ $pendingAgencies->count() }}</span>
                    </h3>
                    @forelse($pendingAgencies as $agency)
                    <div class="flex items-center justify-between py-2 border-b last:border-0">
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center text-purple-600 text-sm font-bold mr-3">
                                {{ strtoupper(substr($agency->name ?? $agency->user->name ?? 'A', 0, 1)) }}
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $agency->name ?? $agency->user->name ?? 'N/A' }}</p>
                                <p class="text-xs text-gray-500">{{ $agency->city->name ?? 'N/A' }}</p>
                            </div>
                        </div>
                        <a href="{{ route('admin.verifications.agency-review', $agency) }}" class="text-skyblue hover:underline text-sm">Review</a>
                    </div>
                    @empty
                    <p class="text-sm text-gray-500">No pending agencies</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Bookings & Reviews -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- Recent Bookings -->
        <div class="bg-white rounded-lg shadow">
            <div class="flex items-center justify-between p-6 border-b">
                <h2 class="text-lg font-semibold text-gray-900">Recent Bookings</h2>
                <a href="{{ route('admin.bookings.index') }}" class="text-skyblue hover:underline text-sm">View All</a>
            </div>
            <div class="p-6 space-y-4">
                @forelse($recentBookings as $booking)
                <div class="flex items-center justify-between py-2 border-b last:border-0">
                    <div>
                        <p class="text-sm font-medium text-gray-900">{{ $booking->user->name ?? 'N/A' }}</p>
                        <p class="text-xs text-gray-500">
                            {{ class_basename($booking->bookable_type ?? '') }} &middot;
                            {{ $booking->bookable->name ?? $booking->bookable->user->name ?? 'N/A' }}
                        </p>
                    </div>
                    <div class="text-right">
                        <span class="px-2 py-1 rounded-full text-xs font-medium
                            @if($booking->status === 'pending') bg-yellow-100 text-yellow-800
                            @elseif($booking->status === 'confirmed') bg-blue-100 text-blue-800
                            @elseif($booking->status === 'completed') bg-green-100 text-green-800
                            @else bg-red-100 text-red-800
                            @endif">{{ ucfirst($booking->status) }}</span>
                        <p class="text-xs text-gray-500 mt-1">{{ $booking->created_at->diffForHumans() }}</p>
                    </div>
                </div>
                @empty
                <p class="text-sm text-gray-500 text-center">No bookings yet</p>
                @endforelse
            </div>
        </div>

        <!-- Recent Reviews -->
        <div class="bg-white rounded-lg shadow">
            <div class="flex items-center justify-between p-6 border-b">
                <h2 class="text-lg font-semibold text-gray-900">Recent Reviews</h2>
                <a href="{{ route('admin.reviews.index') }}" class="text-skyblue hover:underline text-sm">View All</a>
            </div>
            <div class="p-6 space-y-4">
                @forelse($recentReviews as $review)
                <div class="py-2 border-b last:border-0">
                    <div class="flex items-center justify-between mb-1">
                        <p class="text-sm font-medium text-gray-900">{{ $review->user->name ?? 'N/A' }}</p>
                        <span class="px-2 py-1 rounded-full text-xs font-medium
                            @if($review->status === 'pending') bg-yellow-100 text-yellow-800
                            @elseif($review->status === 'approved') bg-green-100 text-green-800
                            @else bg-red-100 text-red-800
                            @endif">{{ ucfirst($review->status) }}</span>
                    </div>
                    <div class="flex items-center mb-1">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="fa-solid fa-star text-xs {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }}"></i>
                        @endfor
                        <span class="text-xs text-gray-500 ml-2">{{ class_basename($review->reviewable_type ?? '') }}</span>
                    </div>
                    <p class="text-xs text-gray-600">{{ Str::limit($review->comment, 80) }}</p>
                </div>
                @empty
                <p class="text-sm text-gray-500 text-center">No reviews yet</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <a href="{{ route('admin.users.index') }}" class="bg-white rounded-lg shadow p-6 text-center hover:shadow-md transition group">
            <i class="fa-solid fa-users text-3xl text-skyblue mb-2 group-hover:scale-110 transition"></i>
            <p class="text-sm font-medium text-gray-700">Manage Users</p>
        </a>
        <a href="{{ route('admin.verifications.guides') }}" class="bg-white rounded-lg shadow p-6 text-center hover:shadow-md transition group">
            <i class="fa-solid fa-user-check text-3xl text-green-500 mb-2 group-hover:scale-110 transition"></i>
            <p class="text-sm font-medium text-gray-700">Verify Guides</p>
        </a>
        <a href="{{ route('admin.blogs.index') }}" class="bg-white rounded-lg shadow p-6 text-center hover:shadow-md transition group">
            <i class="fa-solid fa-newspaper text-3xl text-coral mb-2 group-hover:scale-110 transition"></i>
            <p class="text-sm font-medium text-gray-700">Manage Blogs</p>
        </a>
        <a href="{{ route('admin.settings') }}" class="bg-white rounded-lg shadow p-6 text-center hover:shadow-md transition group">
            <i class="fa-solid fa-gear text-3xl text-gray-500 mb-2 group-hover:scale-110 transition"></i>
            <p class="text-sm font-medium text-gray-700">Settings</p>
        </a>
    </div>

</div>
@endsection
