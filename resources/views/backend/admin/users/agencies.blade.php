@extends('backend.layouts.master')

@section('title', 'Agencies')

@section('content')
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Agencies</h1>
            <p class="text-gray-600 text-sm">Manage agency accounts</p>
        </div>
        <a href="{{ route('admin.users.index') }}" class="text-skyblue hover:underline text-sm"><i class="fa-solid fa-arrow-left mr-1"></i> All Users</a>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-6">
        <form action="{{ route('admin.users.agencies') }}" method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Name or email..."
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-skyblue">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-skyblue">
                    <option value="">All Status</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    <option value="suspended" {{ request('status') === 'suspended' ? 'selected' : '' }}>Suspended</option>
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="bg-skyblue text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-400 transition">Filter</button>
                <a href="{{ route('admin.users.agencies') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm hover:bg-gray-300 transition">Reset</a>
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="text-left p-3 font-medium text-gray-600">#</th>
                        <th class="text-left p-3 font-medium text-gray-600">Name</th>
                        <th class="text-left p-3 font-medium text-gray-600">Company</th>
                        <th class="text-left p-3 font-medium text-gray-600">Email</th>
                        <th class="text-left p-3 font-medium text-gray-600">City</th>
                        <th class="text-left p-3 font-medium text-gray-600">Agency Status</th>
                        <th class="text-left p-3 font-medium text-gray-600">Verified</th>
                        <th class="text-left p-3 font-medium text-gray-600">Joined</th>
                        <th class="text-left p-3 font-medium text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($users as $user)
                    <tr class="hover:bg-gray-50">
                        <td class="p-3 text-gray-500">{{ $loop->iteration + ($users->currentPage() - 1) * $users->perPage() }}</td>
                        <td class="p-3 font-medium text-gray-900">{{ $user->name }}</td>
                        <td class="p-3 text-gray-600">{{ $user->agency->company_name ?? 'N/A' }}</td>
                        <td class="p-3 text-gray-600">{{ $user->email }}</td>
                        <td class="p-3 text-gray-600">{{ $user->agency->city->name ?? 'N/A' }}</td>
                        <td class="p-3">
                            @php $aStatus = $user->agency->status ?? 'N/A'; @endphp
                            <span class="px-2 py-1 rounded-full text-xs font-medium
                                @if($aStatus === 'online') bg-green-100 text-green-800
                                @elseif($aStatus === 'pending') bg-yellow-100 text-yellow-800
                                @elseif($aStatus === 'busy') bg-blue-100 text-blue-800
                                @else bg-gray-100 text-gray-800
                                @endif">{{ ucfirst($aStatus) }}</span>
                        </td>
                        <td class="p-3 text-center">
                            @if($user->agency->verified ?? false)
                                <i class="fa-solid fa-circle-check text-green-500"></i>
                            @else
                                <i class="fa-solid fa-circle-xmark text-red-400"></i>
                            @endif
                        </td>
                        <td class="p-3 text-gray-500 text-xs">{{ $user->created_at->format('M d, Y') }}</td>
                        <td class="p-3">
                            <a href="{{ route('admin.users.show', $user) }}" class="text-skyblue hover:underline text-sm"><i class="fa-solid fa-eye"></i> View</a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="9" class="p-6 text-center text-gray-500">No agencies found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t">{{ $users->links() }}</div>
    </div>
</div>
@endsection
