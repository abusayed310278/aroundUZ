@extends('backend.layouts.master')

@section('title', 'Destination Management')

@section('content')
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Destination Management</h1>
            <p class="text-gray-600 text-sm">Manage travel destinations</p>
        </div>
        <a href="{{ route('admin.destinations.create') }}" class="bg-skyblue text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-400 transition">
            <i class="fa-solid fa-plus mr-1"></i> Add Destination
        </a>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="text-left p-3 font-medium text-gray-600">Image</th>
                        <th class="text-left p-3 font-medium text-gray-600">Name</th>
                        <th class="text-left p-3 font-medium text-gray-600">Slug</th>
                        <th class="text-left p-3 font-medium text-gray-600">Tagline</th>
                        <th class="text-left p-3 font-medium text-gray-600">Featured</th>
                        <th class="text-left p-3 font-medium text-gray-600">Order</th>
                        <th class="text-left p-3 font-medium text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($destinations as $destination)
                    <tr class="hover:bg-gray-50">
                        <td class="p-3">
                            @if($destination->image)
                                <img src="{{ asset('storage/' . $destination->image) }}" alt="{{ $destination->name }}" class="w-16 h-12 object-cover rounded">
                            @else
                                <div class="w-16 h-12 bg-gray-100 rounded flex items-center justify-center">
                                    <i class="fa-solid fa-image text-gray-300"></i>
                                </div>
                            @endif
                        </td>
                        <td class="p-3 font-medium text-gray-900">{{ $destination->name }}</td>
                        <td class="p-3 text-gray-500 text-xs">{{ $destination->slug }}</td>
                        <td class="p-3 text-gray-600">{{ Str::limit($destination->tagline, 30) }}</td>
                        <td class="p-3">
                            @if($destination->featured)
                                <span class="bg-yellow-100 text-yellow-800 px-2 py-0.5 rounded text-xs">Featured</span>
                            @else
                                <span class="text-gray-400 text-xs">No</span>
                            @endif
                        </td>
                        <td class="p-3 text-gray-600">{{ $destination->order }}</td>
                        <td class="p-3">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.destinations.edit', $destination) }}" class="text-skyblue hover:underline text-sm">
                                    <i class="fa-solid fa-pen-to-square"></i> Edit
                                </a>
                                <form action="{{ route('admin.destinations.destroy', $destination) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Are you sure you want to delete this destination?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:underline text-sm">
                                        <i class="fa-solid fa-trash"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="p-6 text-center text-gray-500">No destinations found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t">{{ $destinations->links() }}</div>
    </div>
</div>
@endsection
