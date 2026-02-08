@extends('backend.layouts.master')

@section('title', 'Admin Dashboard')

@section('content')
    <div class="space-y-6">
        <!-- Welcome Header -->
        <div class="bg-gradient-to-r from-indigo-500 to-purple-600 rounded-lg p-6 text-white">
            <h1 class="text-3xl font-bold mb-2">Admin Dashboard</h1>
            <p class="text-indigo-100">Manage AroundUz Platform</p>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="bg-white rounded-lg shadow p-6">
                <i class="fa-solid fa-users text-4xl text-skyblue mb-3"></i>
                <h3 class="text-gray-600 text-sm font-medium">Total Users</h3>
                <p class="text-3xl font-bold text-gray-900">{{ $stats['total_users'] }}</p>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <i class="fa-solid fa-user-tie text-4xl text-coral mb-3"></i>
                <h3 class="text-gray-600 text-sm font-medium">Guides</h3>
                <p class="text-3xl font-bold text-gray-900">{{ $stats['total_guides'] }}</p>
                @if($stats['pending_guides'] > 0)
                    <span class="text-xs text-yellow-600 font-semibold">{{ $stats['pending_guides'] }} Pending</span>
                @endif
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <i class="fa-solid fa-building text-4xl text-green-500 mb-3"></i>
                <h3 class="text-gray-600 text-sm font-medium">Agencies</h3>
                <p class="text-3xl font-bold text-gray-900">{{ $stats['total_agencies'] }}</p>
                @if($stats['pending_agencies'] > 0)
                    <span class="text-xs text-yellow-600 font-semibold">{{ $stats['pending_agencies'] }} Pending</span>
                @endif
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <i class="fa-solid fa-user text-4xl text-purple-500 mb-3"></i>
                <h3 class="text-gray-600 text-sm font-medium">Tourists</h3>
                <p class="text-3xl font-bold text-gray-900">{{ $stats['total_tourists'] }}</p>
            </div>
        </div>

        <!-- Pending Approvals Alert -->
        @if($stats['pending_guides'] > 0 || $stats['pending_agencies'] > 0)
            <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded">
                <div class="flex items-center">
                    <i class="fa-solid fa-exclamation-triangle text-yellow-500 text-xl mr-3"></i>
                    <div>
                        <h4 class="font-semibold text-gray-900">Pending Approvals</h4>
                        <p class="text-sm text-gray-700">
                            {{ $stats['pending_guides'] }} guides and {{ $stats['pending_agencies'] }} agencies awaiting approval.
                        </p>
                    </div>
                </div>
            </div>
        @endif

        <!-- Coming Soon -->
        <div class="bg-white rounded-lg shadow p-8 text-center">
            <i class="fa-solid fa-wrench text-6xl text-gray-300 mb-4"></i>
            <h2 class="text-2xl font-bold text-gray-900 mb-2">Full Admin Panel Under Construction</h2>
            <p class="text-gray-600">User management, approvals, analytics, and more coming soon!</p>
        </div>
    </div>
@endsection
