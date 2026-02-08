@extends('backend.layouts.master')

@section('title', 'Review Guide Application')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.verifications.guides') }}" class="text-gray-500 hover:text-gray-700"><i class="fa-solid fa-arrow-left"></i></a>
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Review Guide Application</h1>
            <p class="text-gray-600 text-sm">{{ $guide->user->name ?? 'N/A' }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Left: Guide Profile (span 2) -->
        <div class="lg:col-span-2 space-y-6">

            <!-- Personal Info -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Personal Information</h3>
                <div class="flex items-start gap-4 mb-4">
                    @if($guide->user->profile_photo)
                        <img src="{{ asset('storage/' . $guide->user->profile_photo) }}" alt="Profile" class="w-20 h-20 rounded-full object-cover">
                    @else
                        <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center text-green-600 font-bold text-2xl">
                            {{ strtoupper(substr($guide->user->name ?? 'G', 0, 1)) }}
                        </div>
                    @endif
                    <div>
                        <h4 class="text-lg font-medium text-gray-900">{{ $guide->user->name ?? 'N/A' }}</h4>
                        <p class="text-gray-600">{{ $guide->user->email ?? 'N/A' }}</p>
                        <p class="text-gray-600">{{ $guide->user->phone ?? 'N/A' }}</p>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm text-gray-500">Location</label>
                        <p class="font-medium">{{ $guide->city->name ?? '' }}{{ $guide->region ? ', ' . $guide->region->name : '' }}{{ $guide->country ? ', ' . $guide->country->name : '' }}</p>
                    </div>
                    <div>
                        <label class="text-sm text-gray-500">Experience</label>
                        <p class="font-medium">{{ $guide->years_experience ?? 'N/A' }} years</p>
                    </div>
                    <div>
                        <label class="text-sm text-gray-500">Hourly Rate</label>
                        <p class="font-medium">${{ number_format($guide->hourly_rate ?? 0, 2) }}</p>
                    </div>
                    <div>
                        <label class="text-sm text-gray-500">Daily Rate</label>
                        <p class="font-medium">${{ number_format($guide->daily_rate ?? 0, 2) }}</p>
                    </div>
                </div>
            </div>

            <!-- Bio -->
            @if($guide->bio)
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-3">About</h3>
                <p class="text-gray-700 leading-relaxed">{{ $guide->bio }}</p>
            </div>
            @endif

            <!-- Languages & Specializations -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h4 class="font-semibold text-gray-900 mb-2">Languages</h4>
                        @if($guide->languages && $guide->languages->count())
                            <div class="flex flex-wrap gap-2">
                                @foreach($guide->languages as $lang)
                                    <span class="bg-blue-50 text-blue-700 px-3 py-1 rounded-full text-sm">{{ $lang->name }}</span>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500 text-sm">No languages listed</p>
                        @endif
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900 mb-2">Specializations</h4>
                        @if($guide->specializations && $guide->specializations->count())
                            <div class="flex flex-wrap gap-2">
                                @foreach($guide->specializations as $spec)
                                    <span class="bg-green-50 text-green-700 px-3 py-1 rounded-full text-sm">{{ $spec->name }}</span>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500 text-sm">No specializations listed</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Certifications -->
            @if($guide->certifications && $guide->certifications->count())
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-3">Certifications</h3>
                <ul class="space-y-2">
                    @foreach($guide->certifications as $cert)
                    <li class="flex items-center text-gray-700">
                        <i class="fa-solid fa-certificate text-yellow-500 mr-2"></i>
                        {{ $cert->name ?? $cert->title ?? $cert }}
                    </li>
                    @endforeach
                </ul>
            </div>
            @endif

            <!-- Gallery -->
            @if($guide->galleryImages && $guide->galleryImages->count())
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-3">Gallery</h3>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                    @foreach($guide->galleryImages as $image)
                    <img src="{{ asset('storage/' . ($image->image_path ?? $image->path ?? $image)) }}" alt="Gallery"
                         class="w-full h-32 object-cover rounded-lg">
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        <!-- Right: Actions (span 1) -->
        <div class="space-y-6">

            <!-- Approve -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-gray-900 mb-3">Approve Application</h3>
                <p class="text-sm text-gray-600 mb-4">Approving will set guide status to "online" and mark as verified.</p>
                <form action="{{ route('admin.verifications.guide-approve', $guide) }}" method="POST"
                      onsubmit="return confirm('Are you sure you want to approve this guide?')">
                    @csrf
                    <button type="submit" class="w-full bg-green-500 text-white py-2 rounded-lg hover:bg-green-600 transition font-medium">
                        <i class="fa-solid fa-check mr-1"></i> Approve Guide
                    </button>
                </form>
            </div>

            <!-- Reject -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-gray-900 mb-3">Reject Application</h3>
                <form action="{{ route('admin.verifications.guide-reject', $guide) }}" method="POST"
                      onsubmit="return confirm('Are you sure you want to reject this guide?')">
                    @csrf
                    <div class="mb-3">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Rejection Reason *</label>
                        <textarea name="rejection_reason" rows="4" required
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-300"
                            placeholder="Please provide a reason for rejection...">{{ old('rejection_reason') }}</textarea>
                        @error('rejection_reason')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <button type="submit" class="w-full bg-red-500 text-white py-2 rounded-lg hover:bg-red-600 transition font-medium">
                        <i class="fa-solid fa-xmark mr-1"></i> Reject Guide
                    </button>
                </form>
            </div>

            <!-- Meta -->
            <div class="bg-gray-50 rounded-lg p-4 text-sm text-gray-600">
                <p><strong>Submitted:</strong> {{ $guide->created_at->format('M d, Y \a\t h:i A') }}</p>
                <p><strong>Last Updated:</strong> {{ $guide->updated_at->format('M d, Y \a\t h:i A') }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
