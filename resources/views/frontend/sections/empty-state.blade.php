<div class="col-span-full text-center py-12">
    <i class="fa-solid fa-{{ $icon ?? 'search' }} text-gray-300 text-6xl mb-4"></i>
    <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ $title ?? 'No Results Found' }}</h3>
    <p class="text-gray-600 mb-4">{{ $message ?? 'Try adjusting your filters' }}</p>
    <button onclick="clearAllFilters()" class="inline-block bg-skyblue text-white px-6 py-3 rounded-lg hover:bg-blue-500 transition-colors">
        Clear All Filters
    </button>
</div>
