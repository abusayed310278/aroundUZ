@extends('backend.layouts.master')

@section('title', 'Edit Destination')

@section('content')
<div class="space-y-6">

    <div class="flex items-center gap-3">
        <a href="{{ route('admin.destinations.index') }}" class="text-gray-500 hover:text-gray-700"><i class="fa-solid fa-arrow-left"></i></a>
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Edit Destination</h1>
            <p class="text-gray-600 text-sm">{{ $destination->name }}</p>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <form action="{{ route('admin.destinations.update', $destination) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Name *</label>
                    <input type="text" name="name" value="{{ old('name', $destination->name) }}" required id="dest-name"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-skyblue">
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Slug *</label>
                    <input type="text" name="slug" value="{{ old('slug', $destination->slug) }}" required id="dest-slug"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-skyblue">
                    @error('slug') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tagline</label>
                    <input type="text" name="tagline" value="{{ old('tagline', $destination->tagline) }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-skyblue">
                    @error('tagline') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Order</label>
                    <input type="number" name="order" value="{{ old('order', $destination->order) }}" min="0"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-skyblue">
                    @error('order') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="mt-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Description *</label>
                <textarea name="description" rows="5" required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-skyblue">{{ old('description', $destination->description) }}</textarea>
                @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mt-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Image</label>
                @if($destination->image)
                    <div class="mb-3">
                        <p class="text-xs text-gray-500 mb-1">Current image:</p>
                        <img src="{{ asset('storage/' . $destination->image) }}" alt="{{ $destination->name }}" class="w-48 h-32 object-cover rounded-lg">
                    </div>
                @endif
                <input type="file" name="image" accept="image/*" id="dest-image"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-skyblue">
                @error('image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                <img id="image-preview" class="mt-3 w-48 h-32 object-cover rounded-lg hidden">
            </div>

            <div class="mt-6">
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="featured" value="1" {{ old('featured', $destination->featured) ? 'checked' : '' }}
                        class="rounded border-gray-300 text-skyblue focus:ring-skyblue">
                    <span class="text-sm font-medium text-gray-700">Featured Destination</span>
                </label>
            </div>

            <!-- Highlights -->
            @if($destination->highlights && $destination->highlights->count())
            <div class="mt-6">
                <h3 class="text-sm font-medium text-gray-700 mb-2">Highlights</h3>
                <div class="space-y-2">
                    @foreach($destination->highlights as $highlight)
                    <div class="flex items-center gap-2 p-2 bg-gray-50 rounded">
                        <i class="fa-solid fa-star text-yellow-400 text-xs"></i>
                        <span class="text-sm text-gray-700">{{ $highlight->title ?? $highlight->name ?? $highlight }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <div class="mt-6 flex justify-end gap-3">
                <a href="{{ route('admin.destinations.index') }}" class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg text-sm hover:bg-gray-300 transition">Cancel</a>
                <button type="submit" class="bg-skyblue text-white px-6 py-2 rounded-lg text-sm hover:bg-blue-400 transition">Update Destination</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('dest-image').addEventListener('change', function(e) {
        const preview = document.getElementById('image-preview');
        if (e.target.files[0]) {
            preview.src = URL.createObjectURL(e.target.files[0]);
            preview.classList.remove('hidden');
        } else {
            preview.classList.add('hidden');
        }
    });
</script>
@endpush
@endsection
