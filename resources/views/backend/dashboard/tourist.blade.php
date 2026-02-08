@extends('backend.layouts.master')

@section('title', 'Tourist Dashboard')

@section('content')
    <div class="space-y-6">
        <!-- Welcome Header -->
        <div class="bg-gradient-to-r from-skyblue to-blue-500 rounded-lg p-6 text-white">
            <h1 class="text-3xl font-bold mb-2">Welcome, {{ $user->name }}!</h1>
            <p class="text-blue-100">Explore Uzbekistan with local experts</p>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="bg-white rounded-lg shadow p-6">
                <i class="fa-solid fa-calendar-check text-4xl text-skyblue mb-3"></i>
                <h3 class="text-gray-600 text-sm font-medium">Total Bookings</h3>
                <p class="text-3xl font-bold text-gray-900">{{ $stats['total_bookings'] }}</p>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <i class="fa-solid fa-heart text-4xl text-coral mb-3"></i>
                <h3 class="text-gray-600 text-sm font-medium">Favorite Guides</h3>
                <p class="text-3xl font-bold text-gray-900">{{ $stats['favorite_guides'] }}</p>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <i class="fa-solid fa-building text-4xl text-green-500 mb-3"></i>
                <h3 class="text-gray-600 text-sm font-medium">Favorite Agencies</h3>
                <p class="text-3xl font-bold text-gray-900">{{ $stats['favorite_agencies'] }}</p>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <i class="fa-solid fa-star text-4xl text-yellow-500 mb-3"></i>
                <h3 class="text-gray-600 text-sm font-medium">Reviews Given</h3>
                <p class="text-3xl font-bold text-gray-900">{{ $stats['reviews_given'] }}</p>
            </div>
        </div>

        <!-- Coming Soon Message -->
        <div class="bg-white rounded-lg shadow p-8 text-center">
            <i class="fa-solid fa-wrench text-6xl text-gray-300 mb-4"></i>
            <h2 class="text-2xl font-bold text-gray-900 mb-2">Dashboard Under Construction</h2>
            <p class="text-gray-600">Full dashboard features coming soon!</p>
        </div>
    </div>
@endsection
