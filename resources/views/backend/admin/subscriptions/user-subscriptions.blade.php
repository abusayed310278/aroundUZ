@extends('backend.layouts.master')

@section('title', 'User Subscriptions')

@section('content')
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.subscriptions.index') }}" class="text-gray-500 hover:text-gray-700"><i class="fa-solid fa-arrow-left"></i></a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">User Subscriptions</h1>
                <p class="text-gray-600 text-sm">View all user subscriptions</p>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-6">
        <form action="{{ route('admin.subscriptions.users') }}" method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-skyblue">
                    <option value="">All</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="expired" {{ request('status') === 'expired' ? 'selected' : '' }}>Expired</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Plan</label>
                <select name="plan" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-skyblue">
                    <option value="">All Plans</option>
                    @foreach($plans as $plan)
                        <option value="{{ $plan->id }}" {{ request('plan') == $plan->id ? 'selected' : '' }}>{{ $plan->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="bg-skyblue text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-400 transition">Filter</button>
                <a href="{{ route('admin.subscriptions.users') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm hover:bg-gray-300 transition">Reset</a>
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="text-left p-3 font-medium text-gray-600">User</th>
                        <th class="text-left p-3 font-medium text-gray-600">Plan</th>
                        <th class="text-left p-3 font-medium text-gray-600">Status</th>
                        <th class="text-left p-3 font-medium text-gray-600">Start Date</th>
                        <th class="text-left p-3 font-medium text-gray-600">End Date</th>
                        <th class="text-left p-3 font-medium text-gray-600">Amount</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($subscriptions as $sub)
                    <tr class="hover:bg-gray-50">
                        <td class="p-3">
                            <p class="font-medium text-gray-900">{{ $sub->user->name ?? 'N/A' }}</p>
                            <p class="text-xs text-gray-500">{{ $sub->user->email ?? '' }}</p>
                        </td>
                        <td class="p-3 text-gray-600">{{ $sub->subscriptionPlan->name ?? 'N/A' }}</td>
                        <td class="p-3">
                            <span class="px-2 py-1 rounded-full text-xs font-medium
                                @if($sub->status === 'active') bg-green-100 text-green-800
                                @elseif($sub->status === 'expired') bg-gray-100 text-gray-800
                                @else bg-red-100 text-red-800
                                @endif">{{ ucfirst($sub->status) }}</span>
                        </td>
                        <td class="p-3 text-gray-600">{{ $sub->start_date ? \Carbon\Carbon::parse($sub->start_date)->format('M d, Y') : 'N/A' }}</td>
                        <td class="p-3 text-gray-600">{{ $sub->end_date ? \Carbon\Carbon::parse($sub->end_date)->format('M d, Y') : 'N/A' }}</td>
                        <td class="p-3 font-medium text-gray-900">${{ number_format($sub->amount ?? $sub->subscriptionPlan->price ?? 0, 2) }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="p-6 text-center text-gray-500">No subscriptions found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t">{{ $subscriptions->links() }}</div>
    </div>
</div>
@endsection
