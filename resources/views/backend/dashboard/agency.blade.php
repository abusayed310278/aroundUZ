@extends('backend.layouts.master')

@section('title', 'Agency Dashboard')

@section('content')
    <div class="space-y-6">
        <!-- Welcome Header -->
        <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-lg p-6 text-white">
            <h1 class="text-3xl font-bold mb-2">Agency Dashboard</h1>
            <p class="text-green-100">{{ $agency->company_name }}</p>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-lg shadow p-6">
                <i class="fa-solid fa-briefcase text-4xl text-green-500 mb-3"></i>
                <h3 class="text-gray-600 text-sm font-medium">Active Packages</h3>
                <p class="text-3xl font-bold text-gray-900">{{ $stats['active_packages'] }}</p>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <i class="fa-solid fa-star text-4xl text-yellow-500 mb-3"></i>
                <h3 class="text-gray-600 text-sm font-medium">Average Rating</h3>
                <p class="text-3xl font-bold text-gray-900">{{ number_format($stats['average_rating'], 1) }}</p>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <i class="fa-solid fa-users text-4xl text-skyblue mb-3"></i>
                <h3 class="text-gray-600 text-sm font-medium">Team Members</h3>
                <p class="text-3xl font-bold text-gray-900">{{ $stats['team_members'] }}</p>
            </div>
        </div>

        <!-- Coming Soon -->
        <div class="bg-white rounded-lg shadow p-8 text-center">
            <i class="fa-solid fa-wrench text-6xl text-gray-300 mb-4"></i>
            <h2 class="text-2xl font-bold text-gray-900 mb-2">Dashboard Under Construction</h2>
            <p class="text-gray-600">Package management, bookings, and more coming soon!</p>
        </div>
    </div>
@endsection
