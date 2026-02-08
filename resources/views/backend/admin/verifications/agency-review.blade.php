@extends('backend.layouts.master')

@section('title', 'Review Agency Application')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.verifications.agencies') }}" class="text-gray-500 hover:text-gray-700"><i class="fa-solid fa-arrow-left"></i></a>
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Review Agency Application</h1>
            <p class="text-gray-600 text-sm">{{ $agency->company_name ?? $agency->user->name ?? 'N/A' }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Left: Agency Profile (span 2) -->
        <div class="lg:col-span-2 space-y-6">

            <!-- Company Info -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Company Information</h3>
                <div class="flex items-start gap-4 mb-4">
                    @if($agency->logo)
                        <img src="{{ asset('storage/' . $agency->logo) }}" alt="Logo" class="w-20 h-20 rounded-lg object-cover">
                    @else
                        <div class="w-20 h-20 bg-purple-100 rounded-lg flex items-center justify-center text-purple-600 font-bold text-2xl">
                            {{ strtoupper(substr($agency->company_name ?? 'A', 0, 1)) }}
                        </div>
                    @endif
                    <div>
                        <h4 class="text-lg font-medium text-gray-900">{{ $agency->company_name ?? 'N/A' }}</h4>
                        <p class="text-gray-600">Contact: {{ $agency->user->name ?? 'N/A' }}</p>
                        <p class="text-gray-600">{{ $agency->user->email ?? 'N/A' }}</p>
                        <p class="text-gray-600">{{ $agency->user->phone ?? 'N/A' }}</p>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm text-gray-500">Location</label>
                        <p class="font-medium">{{ $agency->city->name ?? '' }}{{ $agency->region ? ', ' . $agency->region->name : '' }}{{ $agency->country ? ', ' . $agency->country->name : '' }}</p>
                    </div>
                    <div>
                        <label class="text-sm text-gray-500">Address</label>
                        <p class="font-medium">{{ $agency->address ?? 'N/A' }}</p>
                    </div>
                    @if($agency->website)
                    <div>
                        <label class="text-sm text-gray-500">Website</label>
                        <p><a href="{{ $agency->website }}" target="_blank" class="text-skyblue hover:underline">{{ $agency->website }}</a></p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Description -->
            @if($agency->description)
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-3">About the Agency</h3>
                <p class="text-gray-700 leading-relaxed">{{ $agency->description }}</p>
            </div>
            @endif

            <!-- Languages & Specializations -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h4 class="font-semibold text-gray-900 mb-2">Languages</h4>
                        @if($agency->languages && $agency->languages->count())
                            <div class="flex flex-wrap gap-2">
                                @foreach($agency->languages as $lang)
                                    <span class="bg-blue-50 text-blue-700 px-3 py-1 rounded-full text-sm">{{ $lang->name }}</span>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500 text-sm">No languages listed</p>
                        @endif
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900 mb-2">Specializations</h4>
                        @if($agency->specializations && $agency->specializations->count())
                            <div class="flex flex-wrap gap-2">
                                @foreach($agency->specializations as $spec)
                                    <span class="bg-purple-50 text-purple-700 px-3 py-1 rounded-full text-sm">{{ $spec->name }}</span>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500 text-sm">No specializations listed</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Team Members -->
            @if($agency->teamMembers && $agency->teamMembers->count())
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-3">Team Members</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($agency->teamMembers as $member)
                    <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
                        @if($member->photo)
                            <img src="{{ asset('storage/' . $member->photo) }}" alt="" class="w-10 h-10 rounded-full object-cover">
                        @else
                            <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center text-purple-600 text-sm font-bold">
                                {{ strtoupper(substr($member->name ?? 'T', 0, 1)) }}
                            </div>
                        @endif
                        <div>
                            <p class="font-medium text-gray-900 text-sm">{{ $member->name ?? 'N/A' }}</p>
                            <p class="text-xs text-gray-500">{{ $member->position ?? $member->role ?? '' }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Gallery -->
            @if($agency->galleryImages && $agency->galleryImages->count())
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-3">Gallery</h3>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                    @foreach($agency->galleryImages as $image)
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
                <p class="text-sm text-gray-600 mb-4">Approving will set agency status to "online" and mark as verified.</p>
                <form action="{{ route('admin.verifications.agency-approve', $agency) }}" method="POST"
                      onsubmit="return confirm('Are you sure you want to approve this agency?')">
                    @csrf
                    <button type="submit" class="w-full bg-green-500 text-white py-2 rounded-lg hover:bg-green-600 transition font-medium">
                        <i class="fa-solid fa-check mr-1"></i> Approve Agency
                    </button>
                </form>
            </div>

            <!-- Reject -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-gray-900 mb-3">Reject Application</h3>
                <form action="{{ route('admin.verifications.agency-reject', $agency) }}" method="POST"
                      onsubmit="return confirm('Are you sure you want to reject this agency?')">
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
                        <i class="fa-solid fa-xmark mr-1"></i> Reject Agency
                    </button>
                </form>
            </div>

            <!-- Meta -->
            <div class="bg-gray-50 rounded-lg p-4 text-sm text-gray-600">
                <p><strong>Submitted:</strong> {{ $agency->created_at->format('M d, Y \a\t h:i A') }}</p>
                <p><strong>Last Updated:</strong> {{ $agency->updated_at->format('M d, Y \a\t h:i A') }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
