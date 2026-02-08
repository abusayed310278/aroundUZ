@extends('backend.layouts.master')

@section('title', 'All Users')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">All Users</h1>
            <p class="text-gray-600 text-sm">Manage all registered users</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-6">
        <form action="{{ route('admin.users.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Name, email, phone..."
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-skyblue">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                <select name="role" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-skyblue">
                    <option value="">All Roles</option>
                    <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="tourist" {{ request('role') === 'tourist' ? 'selected' : '' }}>Tourist</option>
                    <option value="guide" {{ request('role') === 'guide' ? 'selected' : '' }}>Guide</option>
                    <option value="agency" {{ request('role') === 'agency' ? 'selected' : '' }}>Agency</option>
                </select>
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
                <a href="{{ route('admin.users.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm hover:bg-gray-300 transition">Reset</a>
            </div>
        </form>
    </div>

    <!-- Users Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="p-4 border-b bg-gray-50">
            <p class="text-sm text-gray-600">Showing {{ $users->count() }} of {{ $users->total() }} users</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="text-left p-3 font-medium text-gray-600">#</th>
                        <th class="text-left p-3 font-medium text-gray-600">Name</th>
                        <th class="text-left p-3 font-medium text-gray-600">Email</th>
                        <th class="text-left p-3 font-medium text-gray-600">Phone</th>
                        <th class="text-left p-3 font-medium text-gray-600">Role</th>
                        <th class="text-left p-3 font-medium text-gray-600">Status</th>
                        <th class="text-left p-3 font-medium text-gray-600">Joined</th>
                        <th class="text-left p-3 font-medium text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($users as $user)
                    <tr class="hover:bg-gray-50">
                        <td class="p-3 text-gray-500">{{ $loop->iteration + ($users->currentPage() - 1) * $users->perPage() }}</td>
                        <td class="p-3">
                            <a href="{{ route('admin.users.show', $user) }}" class="font-medium text-gray-900 hover:text-skyblue">{{ $user->name }}</a>
                        </td>
                        <td class="p-3 text-gray-600">{{ $user->email }}</td>
                        <td class="p-3 text-gray-600">{{ $user->phone ?? 'N/A' }}</td>
                        <td class="p-3">
                            @php $role = $user->getRoleNames()->first() ?? 'user'; @endphp
                            <span class="px-2 py-1 rounded-full text-xs font-medium
                                @if($role === 'admin') bg-red-100 text-red-800
                                @elseif($role === 'guide') bg-green-100 text-green-800
                                @elseif($role === 'agency') bg-purple-100 text-purple-800
                                @else bg-blue-100 text-blue-800
                                @endif">{{ ucfirst($role) }}</span>
                        </td>
                        <td class="p-3">
                            <span class="px-2 py-1 rounded-full text-xs font-medium
                                @if($user->status === 'active') bg-green-100 text-green-800
                                @elseif($user->status === 'inactive') bg-yellow-100 text-yellow-800
                                @else bg-red-100 text-red-800
                                @endif">{{ ucfirst($user->status ?? 'active') }}</span>
                        </td>
                        <td class="p-3 text-gray-500 text-xs">{{ $user->created_at->format('M d, Y') }}</td>
                        <td class="p-3">
                            <a href="{{ route('admin.users.show', $user) }}" class="text-skyblue hover:underline text-sm">
                                <i class="fa-solid fa-eye"></i> View
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="p-6 text-center text-gray-500">No users found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t">
            {{ $users->links() }}
        </div>
    </div>
</div>
@endsection
