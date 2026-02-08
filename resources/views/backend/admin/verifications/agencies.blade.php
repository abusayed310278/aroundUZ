@extends('backend.layouts.master')

@section('title', 'Pending Agency Verifications')

@section('content')
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Pending Agency Verifications</h1>
            <p class="text-gray-600 text-sm">Review and approve agency applications</p>
        </div>
        <span class="bg-amber-100 text-amber-800 px-3 py-1 rounded-full text-sm font-medium">{{ $agencies->total() }} pending</span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($agencies as $agency)
        <div class="bg-white rounded-lg shadow hover:shadow-md transition overflow-hidden">
            <div class="p-6">
                <div class="flex items-center mb-4">
                    <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center text-purple-600 font-bold text-lg mr-3">
                        {{ strtoupper(substr($agency->company_name ?? $agency->user->name ?? 'A', 0, 1)) }}
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900">{{ $agency->company_name ?? $agency->user->name ?? 'N/A' }}</h3>
                        <p class="text-sm text-gray-500">{{ $agency->city->name ?? '' }}{{ $agency->region ? ', ' . $agency->region->name : '' }}</p>
                    </div>
                </div>

                <p class="text-xs text-gray-500 mb-1">Contact: {{ $agency->user->name ?? 'N/A' }}</p>

                @if($agency->description)
                <p class="text-sm text-gray-600 mb-3">{{ Str::limit($agency->description, 100) }}</p>
                @endif

                @if($agency->languages && $agency->languages->count())
                <div class="mb-3">
                    <p class="text-xs text-gray-500 mb-1">Languages</p>
                    <div class="flex flex-wrap gap-1">
                        @foreach($agency->languages as $lang)
                            <span class="bg-blue-50 text-blue-600 px-2 py-0.5 rounded text-xs">{{ $lang->name }}</span>
                        @endforeach
                    </div>
                </div>
                @endif

                @if($agency->specializations && $agency->specializations->count())
                <div class="mb-3">
                    <p class="text-xs text-gray-500 mb-1">Specializations</p>
                    <div class="flex flex-wrap gap-1">
                        @foreach($agency->specializations as $spec)
                            <span class="bg-purple-50 text-purple-600 px-2 py-0.5 rounded text-xs">{{ $spec->name }}</span>
                        @endforeach
                    </div>
                </div>
                @endif

                <p class="text-xs text-gray-400 mb-4">Submitted {{ $agency->created_at->diffForHumans() }}</p>

                <a href="{{ route('admin.verifications.agency-review', $agency) }}"
                   class="block w-full text-center bg-skyblue text-white py-2 rounded-lg text-sm hover:bg-blue-400 transition">
                    <i class="fa-solid fa-magnifying-glass mr-1"></i> Review Application
                </a>
            </div>
        </div>
        @empty
        <div class="col-span-full bg-white rounded-lg shadow p-8 text-center">
            <i class="fa-solid fa-circle-check text-6xl text-green-300 mb-4"></i>
            <h2 class="text-xl font-bold text-gray-900 mb-2">All Caught Up!</h2>
            <p class="text-gray-600">No pending agency applications</p>
        </div>
        @endforelse
    </div>

    <div class="mt-4">{{ $agencies->links() }}</div>
</div>
@endsection
