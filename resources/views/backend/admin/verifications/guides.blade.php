@extends('backend.layouts.master')

@section('title', 'Pending Guide Verifications')

@section('content')
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Pending Guide Verifications</h1>
            <p class="text-gray-600 text-sm">Review and approve guide applications</p>
        </div>
        <span class="bg-amber-100 text-amber-800 px-3 py-1 rounded-full text-sm font-medium">{{ $guides->total() }} pending</span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($guides as $guide)
        <div class="bg-white rounded-lg shadow hover:shadow-md transition overflow-hidden">
            <div class="p-6">
                <div class="flex items-center mb-4">
                    <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center text-green-600 font-bold text-lg mr-3">
                        {{ strtoupper(substr($guide->user->name ?? 'G', 0, 1)) }}
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900">{{ $guide->user->name ?? 'N/A' }}</h3>
                        <p class="text-sm text-gray-500">{{ $guide->city->name ?? '' }}{{ $guide->region ? ', ' . $guide->region->name : '' }}</p>
                    </div>
                </div>

                @if($guide->bio)
                <p class="text-sm text-gray-600 mb-3">{{ Str::limit($guide->bio, 100) }}</p>
                @endif

                @if($guide->languages && $guide->languages->count())
                <div class="mb-3">
                    <p class="text-xs text-gray-500 mb-1">Languages</p>
                    <div class="flex flex-wrap gap-1">
                        @foreach($guide->languages as $lang)
                            <span class="bg-blue-50 text-blue-600 px-2 py-0.5 rounded text-xs">{{ $lang->name }}</span>
                        @endforeach
                    </div>
                </div>
                @endif

                @if($guide->specializations && $guide->specializations->count())
                <div class="mb-3">
                    <p class="text-xs text-gray-500 mb-1">Specializations</p>
                    <div class="flex flex-wrap gap-1">
                        @foreach($guide->specializations as $spec)
                            <span class="bg-green-50 text-green-600 px-2 py-0.5 rounded text-xs">{{ $spec->name }}</span>
                        @endforeach
                    </div>
                </div>
                @endif

                <p class="text-xs text-gray-400 mb-4">Submitted {{ $guide->created_at->diffForHumans() }}</p>

                <a href="{{ route('admin.verifications.guide-review', $guide) }}"
                   class="block w-full text-center bg-skyblue text-white py-2 rounded-lg text-sm hover:bg-blue-400 transition">
                    <i class="fa-solid fa-magnifying-glass mr-1"></i> Review Application
                </a>
            </div>
        </div>
        @empty
        <div class="col-span-full bg-white rounded-lg shadow p-8 text-center">
            <i class="fa-solid fa-circle-check text-6xl text-green-300 mb-4"></i>
            <h2 class="text-xl font-bold text-gray-900 mb-2">All Caught Up!</h2>
            <p class="text-gray-600">No pending guide applications</p>
        </div>
        @endforelse
    </div>

    <div class="mt-4">{{ $guides->links() }}</div>
</div>
@endsection
