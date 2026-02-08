@extends('backend.layouts.master')

@section('title', 'Subscription Plans')

@section('content')
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Subscription Plans</h1>
            <p class="text-gray-600 text-sm">Manage subscription plans and revenue</p>
        </div>
        <a href="{{ route('admin.subscriptions.users') }}" class="bg-skyblue text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-400 transition">
            <i class="fa-solid fa-users mr-1"></i> User Subscriptions
        </a>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                    <i class="fa-solid fa-users text-green-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Active Subscriptions</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $activeSubscriptions }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-skyblue/20 rounded-lg flex items-center justify-center">
                    <i class="fa-solid fa-dollar-sign text-skyblue text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Total Revenue</p>
                    <p class="text-2xl font-bold text-gray-900">${{ number_format($totalRevenue, 2) }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Plans Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @forelse($plans as $index => $plan)
        @php
            $colors = ['skyblue', 'coral', 'green-500', 'purple-500', 'blue-500'];
            $color = $colors[$index % count($colors)];
        @endphp
        <div class="bg-white rounded-lg shadow overflow-hidden border-t-4 border-{{ $color }}">
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-gray-900">{{ $plan->name }}</h3>
                    <span class="bg-gray-100 text-gray-700 px-2 py-1 rounded-full text-xs">{{ $plan->subscriptions_count }} users</span>
                </div>
                <p class="text-3xl font-bold text-gray-900 mb-1">
                    ${{ number_format($plan->price ?? 0, 2) }}
                    <span class="text-sm font-normal text-gray-500">/ {{ $plan->duration ?? $plan->billing_period ?? 'month' }}</span>
                </p>

                @if($plan->description)
                <p class="text-sm text-gray-600 mt-3">{{ $plan->description }}</p>
                @endif

                @if($plan->features)
                <div class="mt-4 space-y-2">
                    @php
                        $features = is_array($plan->features) ? $plan->features : json_decode($plan->features, true);
                    @endphp
                    @if($features && is_array($features))
                        @foreach($features as $feature)
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fa-solid fa-check text-green-500 mr-2 text-xs"></i>
                            {{ is_array($feature) ? ($feature['name'] ?? $feature['title'] ?? '') : $feature }}
                        </div>
                        @endforeach
                    @endif
                </div>
                @endif
            </div>
        </div>
        @empty
        <div class="col-span-full bg-white rounded-lg shadow p-8 text-center">
            <i class="fa-solid fa-credit-card text-6xl text-gray-300 mb-4"></i>
            <h2 class="text-xl font-bold text-gray-900 mb-2">No Plans</h2>
            <p class="text-gray-600">No subscription plans configured yet</p>
        </div>
        @endforelse
    </div>
</div>
@endsection
