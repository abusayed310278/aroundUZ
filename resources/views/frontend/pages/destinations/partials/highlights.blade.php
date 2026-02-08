<!-- Highlights Section -->
@if($destination->highlights->count() > 0)
    <section class="bg-white rounded-xl shadow-sm p-6 md:p-8">
        <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-6">
            <i class="fa-solid fa-star text-yellow-400 mr-2"></i>
            Why Visit {{ $destination->name }}?
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($destination->highlights as $highlight)
                <div class="flex gap-4">
                    @if($highlight->icon)
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 bg-skyblue/10 rounded-lg flex items-center justify-center">
                                <i class="{{ $highlight->icon }} text-skyblue text-xl"></i>
                            </div>
                        </div>
                    @endif
                    <div class="flex-1">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ $highlight->title }}</h3>
                        @if($highlight->description)
                            <p class="text-gray-600 text-sm">{{ $highlight->description }}</p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endif
