<!-- Breadcrumbs -->
<div class="bg-white border-b">
    <div class="container mx-auto px-4 py-3">
        <nav class="flex items-center space-x-2 text-sm text-gray-600">
            <a href="{{ route('home') }}" class="hover:text-skyblue">
                <i class="fa-solid fa-home"></i> Home
            </a>
            <i class="fa-solid fa-chevron-right text-xs"></i>
            <a href="{{ route('destinations.index') }}" class="hover:text-skyblue">Destinations</a>
            <i class="fa-solid fa-chevron-right text-xs"></i>
            <span class="text-gray-900 font-medium">{{ $destination->name }}</span>
        </nav>
    </div>
</div>
