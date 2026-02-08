@extends('backend.layouts.master')

@section('title', 'User Details - ' . $user->name)

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.users.index') }}" class="text-gray-500 hover:text-gray-700"><i class="fa-solid fa-arrow-left"></i></a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $user->name }}</h1>
                <div class="flex items-center gap-2 mt-1">
                    @php $role = $user->getRoleNames()->first() ?? 'user'; @endphp
                    <span class="px-2 py-1 rounded-full text-xs font-medium
                        @if($role === 'admin') bg-red-100 text-red-800
                        @elseif($role === 'guide') bg-green-100 text-green-800
                        @elseif($role === 'agency') bg-purple-100 text-purple-800
                        @else bg-blue-100 text-blue-800
                        @endif">{{ ucfirst($role) }}</span>
                    <span class="px-2 py-1 rounded-full text-xs font-medium
                        @if($user->status === 'active') bg-green-100 text-green-800
                        @elseif($user->status === 'inactive') bg-yellow-100 text-yellow-800
                        @else bg-red-100 text-red-800
                        @endif">{{ ucfirst($user->status ?? 'active') }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Status Update -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-sm font-semibold text-gray-700 mb-3">Update User Status</h3>
        <form action="{{ route('admin.users.update-status', $user) }}" method="POST" class="flex items-center gap-3"
              onsubmit="return confirm('Are you sure you want to change this user\'s status?')">
            @csrf
            @method('PATCH')
            <select name="status" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-skyblue">
                <option value="active" {{ ($user->status ?? 'active') === 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ $user->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                <option value="suspended" {{ $user->status === 'suspended' ? 'selected' : '' }}>Suspended</option>
            </select>
            <button type="submit" class="bg-skyblue text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-400 transition">Update Status</button>
        </form>
    </div>

    <!-- Basic Info -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Basic Information</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="text-sm text-gray-500">Full Name</label>
                <p class="font-medium text-gray-900">{{ $user->name }}</p>
            </div>
            <div>
                <label class="text-sm text-gray-500">Email</label>
                <p class="font-medium text-gray-900">{{ $user->email }}</p>
            </div>
            <div>
                <label class="text-sm text-gray-500">Phone</label>
                <p class="font-medium text-gray-900">{{ $user->phone ?? 'Not provided' }}</p>
            </div>
            <div>
                <label class="text-sm text-gray-500">Role</label>
                <p class="font-medium text-gray-900">{{ ucfirst($role) }}</p>
            </div>
            <div>
                <label class="text-sm text-gray-500">Joined</label>
                <p class="font-medium text-gray-900">{{ $user->created_at->format('M d, Y \a\t h:i A') }}</p>
            </div>
            <div>
                <label class="text-sm text-gray-500">Email Verified</label>
                <p class="font-medium text-gray-900">
                    @if($user->email_verified_at)
                        <i class="fa-solid fa-circle-check text-green-500 mr-1"></i> {{ $user->email_verified_at->format('M d, Y') }}
                    @else
                        <i class="fa-solid fa-circle-xmark text-red-400 mr-1"></i> Not verified
                    @endif
                </p>
            </div>
        </div>

        @if($user->profile_photo)
        <div class="mt-4">
            <label class="text-sm text-gray-500">Profile Photo</label>
            <img src="{{ asset('storage/' . $user->profile_photo) }}" alt="Profile" class="w-24 h-24 rounded-full object-cover mt-1">
        </div>
        @endif
    </div>

    <!-- Guide Profile -->
    @if($user->hasRole('guide') && $user->guide)
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">
            <i class="fa-solid fa-user-tie text-green-500 mr-2"></i>Guide Profile
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="text-sm text-gray-500">Guide Status</label>
                <p>
                    <span class="px-2 py-1 rounded-full text-xs font-medium
                        @if($user->guide->status === 'online') bg-green-100 text-green-800
                        @elseif($user->guide->status === 'pending') bg-yellow-100 text-yellow-800
                        @elseif($user->guide->status === 'busy') bg-blue-100 text-blue-800
                        @else bg-gray-100 text-gray-800
                        @endif">{{ ucfirst($user->guide->status) }}</span>
                </p>
            </div>
            <div>
                <label class="text-sm text-gray-500">Verified</label>
                <p>
                    @if($user->guide->verified)
                        <i class="fa-solid fa-circle-check text-green-500"></i> Verified
                    @else
                        <i class="fa-solid fa-circle-xmark text-red-400"></i> Not Verified
                    @endif
                </p>
            </div>
            <div>
                <label class="text-sm text-gray-500">Location</label>
                <p class="font-medium text-gray-900">
                    {{ $user->guide->city->name ?? '' }}{{ $user->guide->region ? ', ' . $user->guide->region->name : '' }}{{ $user->guide->country ? ', ' . $user->guide->country->name : '' }}
                </p>
            </div>
            <div>
                <label class="text-sm text-gray-500">Experience</label>
                <p class="font-medium text-gray-900">{{ $user->guide->years_experience ?? 'N/A' }} years</p>
            </div>
            <div>
                <label class="text-sm text-gray-500">Hourly Rate</label>
                <p class="font-medium text-gray-900">${{ number_format($user->guide->hourly_rate ?? 0, 2) }}</p>
            </div>
            <div>
                <label class="text-sm text-gray-500">Daily Rate</label>
                <p class="font-medium text-gray-900">${{ number_format($user->guide->daily_rate ?? 0, 2) }}</p>
            </div>
        </div>

        @if($user->guide->bio)
        <div class="mt-4">
            <label class="text-sm text-gray-500">Bio</label>
            <p class="text-gray-700 mt-1">{{ $user->guide->bio }}</p>
        </div>
        @endif

        @if($user->guide->languages && $user->guide->languages->count())
        <div class="mt-4">
            <label class="text-sm text-gray-500">Languages</label>
            <div class="flex flex-wrap gap-2 mt-1">
                @foreach($user->guide->languages as $language)
                    <span class="bg-blue-50 text-blue-700 px-2 py-1 rounded text-xs">{{ $language->name }}</span>
                @endforeach
            </div>
        </div>
        @endif

        @if($user->guide->specializations && $user->guide->specializations->count())
        <div class="mt-4">
            <label class="text-sm text-gray-500">Specializations</label>
            <div class="flex flex-wrap gap-2 mt-1">
                @foreach($user->guide->specializations as $spec)
                    <span class="bg-green-50 text-green-700 px-2 py-1 rounded text-xs">{{ $spec->name }}</span>
                @endforeach
            </div>
        </div>
        @endif
    </div>
    @endif

    <!-- Agency Profile -->
    @if($user->hasRole('agency') && $user->agency)
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">
            <i class="fa-solid fa-building text-purple-500 mr-2"></i>Agency Profile
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="text-sm text-gray-500">Company Name</label>
                <p class="font-medium text-gray-900">{{ $user->agency->company_name ?? 'N/A' }}</p>
            </div>
            <div>
                <label class="text-sm text-gray-500">Agency Status</label>
                <p>
                    <span class="px-2 py-1 rounded-full text-xs font-medium
                        @if($user->agency->status === 'online') bg-green-100 text-green-800
                        @elseif($user->agency->status === 'pending') bg-yellow-100 text-yellow-800
                        @else bg-gray-100 text-gray-800
                        @endif">{{ ucfirst($user->agency->status) }}</span>
                </p>
            </div>
            <div>
                <label class="text-sm text-gray-500">Verified</label>
                <p>
                    @if($user->agency->verified)
                        <i class="fa-solid fa-circle-check text-green-500"></i> Verified
                    @else
                        <i class="fa-solid fa-circle-xmark text-red-400"></i> Not Verified
                    @endif
                </p>
            </div>
            <div>
                <label class="text-sm text-gray-500">Location</label>
                <p class="font-medium text-gray-900">
                    {{ $user->agency->city->name ?? '' }}{{ $user->agency->region ? ', ' . $user->agency->region->name : '' }}{{ $user->agency->country ? ', ' . $user->agency->country->name : '' }}
                </p>
            </div>
        </div>

        @if($user->agency->description)
        <div class="mt-4">
            <label class="text-sm text-gray-500">Description</label>
            <p class="text-gray-700 mt-1">{{ $user->agency->description }}</p>
        </div>
        @endif

        @if($user->agency->languages && $user->agency->languages->count())
        <div class="mt-4">
            <label class="text-sm text-gray-500">Languages</label>
            <div class="flex flex-wrap gap-2 mt-1">
                @foreach($user->agency->languages as $language)
                    <span class="bg-blue-50 text-blue-700 px-2 py-1 rounded text-xs">{{ $language->name }}</span>
                @endforeach
            </div>
        </div>
        @endif

        @if($user->agency->specializations && $user->agency->specializations->count())
        <div class="mt-4">
            <label class="text-sm text-gray-500">Specializations</label>
            <div class="flex flex-wrap gap-2 mt-1">
                @foreach($user->agency->specializations as $spec)
                    <span class="bg-purple-50 text-purple-700 px-2 py-1 rounded text-xs">{{ $spec->name }}</span>
                @endforeach
            </div>
        </div>
        @endif
    </div>
    @endif
</div>
@endsection
