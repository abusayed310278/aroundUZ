<!-- About Section -->
<section class="bg-white rounded-xl shadow-sm p-6 md:p-8">
    <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-4">
        <i class="fa-solid fa-info-circle text-skyblue mr-2"></i>
        About {{ $destination->name }}
    </h2>
    <div class="prose prose-lg max-w-none text-gray-700">
        {!! nl2br(e($destination->description)) !!}
    </div>
</section>
