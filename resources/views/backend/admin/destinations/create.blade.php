@extends('backend.layouts.master')

@section('title', 'Create Destination')

@section('content')
<div class="space-y-6">

    <div class="flex items-center gap-3">
        <a href="{{ route('admin.destinations.index') }}" class="text-gray-500 hover:text-gray-700"><i class="fa-solid fa-arrow-left"></i></a>
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Create Destination</h1>
            <p class="text-gray-600 text-sm">Add a new travel destination</p>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <form action="{{ route('admin.destinations.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Name *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required id="dest-name"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-skyblue"
                        placeholder="e.g. Samarkand">
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Slug *</label>
                    <input type="text" name="slug" value="{{ old('slug') }}" required id="dest-slug"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-skyblue"
                        placeholder="e.g. samarkand">
                    @error('slug') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tagline</label>
                    <input type="text" name="tagline" value="{{ old('tagline') }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-skyblue"
                        placeholder="e.g. The Crossroads of Culture">
                    @error('tagline') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Order</label>
                    <input type="number" name="order" value="{{ old('order', 0) }}" min="0"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-skyblue">
                    @error('order') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="mt-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Description *</label>
                <textarea name="description" rows="5" required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-skyblue"
                    placeholder="Describe the destination...">{{ old('description') }}</textarea>
                @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mt-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Image</label>
                <input type="file" name="image" accept="image/*" id="dest-image"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-skyblue">
                @error('image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                <img id="image-preview" class="mt-3 w-48 h-32 object-cover rounded-lg hidden">
            </div>

            <div class="mt-6">
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="featured" value="1" {{ old('featured') ? 'checked' : '' }}
                        class="rounded border-gray-300 text-skyblue focus:ring-skyblue">
                    <span class="text-sm font-medium text-gray-700">Featured Destination</span>
                </label>
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <a href="{{ route('admin.destinations.index') }}" class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg text-sm hover:bg-gray-300 transition">Cancel</a>
                <button type="submit" class="bg-skyblue text-white px-6 py-2 rounded-lg text-sm hover:bg-blue-400 transition">Create Destination</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('dest-name').addEventListener('input', function() {
        document.getElementById('dest-slug').value = this.value
            .toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, '');
    });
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
