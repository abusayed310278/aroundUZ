<!-- Package Tours Section -->
<div id="package-tours" class="bg-white rounded-xl shadow-sm p-6 md:p-8">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-900 flex items-center">
            <i class="fa-solid fa-route text-skyblue mr-3"></i>
            Package Tours
        </h2>
        @if($tours->count() > 3)
            <button onclick="viewAllTours()" class="text-skyblue hover:underline text-sm font-medium">
                View All →
            </button>
        @endif
    </div>

    <div class="space-y-6">
        @forelse($tours->take(3) as $tour)
            <div class="border border-gray-200 rounded-lg overflow-hidden hover:shadow-md transition-all duration-300 group">
                <div class="flex flex-col md:flex-row">
                    <!-- Tour Image (placeholder if no image) -->
                    <div class="md:w-1/3 relative overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1596422846543-75c6fc197f07?w=400"
                             alt="{{ $tour->title }}"
                             class="w-full h-48 md:h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        <div class="absolute top-3 left-3">
                            <span class="bg-skyblue text-white px-3 py-1 rounded-full text-xs font-medium">
                                {{ $tour->difficulty_level ?? 'Standard' }}
                            </span>
                        </div>
                    </div>

                    <!-- Tour Details -->
                    <div class="flex-1 p-6">
                        <div class="flex items-start justify-between mb-3">
                            <div class="flex-1">
                                <h3 class="text-lg md:text-xl font-bold text-gray-900 mb-2 group-hover:text-skyblue transition-colors">
                                    {{ $tour->title }}
                                </h3>
                                <p class="text-gray-600 text-sm mb-3">{{ $tour->duration }}</p>
                                <p class="text-gray-700 text-sm leading-relaxed mb-4">
                                    {{ Str::limit($tour->description, 150) }}
                                </p>

                                <!-- Features -->
                                @if($tour->includes)
                                    <div class="flex flex-wrap gap-3 mb-4">
                                        @php
                                            $includesArray = is_string($tour->includes) ? json_decode($tour->includes, true) : [];
                                            $icons = ['plane' => 'green', 'bed' => 'blue', 'utensils' => 'purple'];
                                        @endphp
                                        @foreach(array_slice($includesArray ?? [], 0, 3) as $index => $include)
                                            @php
                                                $iconKeys = array_keys($icons);
                                                $icon = $iconKeys[$index % count($iconKeys)];
                                                $color = $icons[$icon];
                                            @endphp
                                            <div class="flex items-center text-{{ $color }}-600">
                                                <i class="fa-solid fa-{{ $icon }} mr-2 text-sm"></i>
                                                <span class="text-xs md:text-sm">{{ $include }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                            <!-- Price & CTA -->
                            <div class="text-right ml-4 flex-shrink-0">
                                <div class="text-2xl md:text-3xl font-bold text-gray-900">${{ number_format($tour->price, 0) }}</div>
                                <p class="text-gray-500 text-xs md:text-sm mb-3">per person</p>
                                <button onclick="bookTour({{ $tour->id }}, '{{ $tour->title }}', {{ $tour->price }})"
                                        class="bg-skyblue text-white px-4 md:px-6 py-2 rounded-lg text-sm font-medium hover:bg-blue-400 transition-colors whitespace-nowrap">
                                    Book Now
                                </button>
                                <button onclick="viewTourDetails({{ $tour->id }})"
                                        class="mt-2 w-full border border-gray-300 text-gray-700 px-4 md:px-6 py-2 rounded-lg text-sm hover:bg-gray-50 transition-colors whitespace-nowrap">
                                    View Details
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-8 text-gray-500">
                <i class="fa-solid fa-suitcase text-4xl mb-3"></i>
                <p>Tour packages coming soon. Contact us for custom packages!</p>
            </div>
        @endforelse
    </div>
</div>

@push('scripts')
    <script>
        function bookTour(tourId, tourName, price) {
            // Update booking form with selected tour
            const tourSelect = document.querySelector('select[name="tour_package"]');
            if (tourSelect) {
                // Try to find and select the tour option
                const options = tourSelect.options;
                for (let i = 0; i < options.length; i++) {
                    if (options[i].value.includes(tourName)) {
                        tourSelect.selectedIndex = i;
                        break;
                    }
                }
            }

            // Scroll to booking form
            document.getElementById('booking-form').scrollIntoView({ behavior: 'smooth' });

            showSuccessAlert(`Selected: ${tourName}`);
        }

        function viewTourDetails(tourId) {
            // In production, this would navigate to tour detail page
            Swal.fire({
                title: 'Tour Details',
                html: '<p class="text-gray-600">Full tour details would be displayed here.</p>',
                confirmButtonColor: '#87CEEB'
            });
        }

        function viewAllTours() {
            // Navigate to all tours page
            window.location.href = '/tours';
        }
    </script>
@endpush
