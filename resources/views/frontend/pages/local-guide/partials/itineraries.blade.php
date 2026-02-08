<!-- Sample Itineraries -->
<div id="itineraries" class="bg-white rounded-xl shadow-sm p-6 md:p-8">
    <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
        <i class="fa-solid fa-route text-skyblue mr-3"></i>
        Sample Itineraries
    </h2>

    <div class="space-y-6">
        @forelse($itineraries as $itinerary)
            <div class="border border-gray-200 rounded-lg p-6 hover:shadow-md transition-shadow">
                <div class="flex flex-col md:flex-row md:items-start md:justify-between mb-4">
                    <div class="flex-1">
                        <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $itinerary->title }}</h3>
                        <div class="flex flex-wrap items-center gap-4 text-sm text-gray-600 mb-4">
                            <span><i class="fa-solid fa-clock mr-1 text-skyblue"></i>{{ $itinerary->duration }}</span>
                            @if($itinerary->group_size)
                                <span><i class="fa-solid fa-users mr-1 text-skyblue"></i>Max {{ $itinerary->group_size }} people</span>
                            @endif
                            @if($itinerary->recommended_for)
                                <span class="bg-blue-50 text-skyblue px-3 py-1 rounded-full text-xs font-medium">{{ $itinerary->recommended_for }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="text-left md:text-right">
                        <div class="text-3xl font-bold text-skyblue">${{ number_format($itinerary->price, 0) }}</div>
                        <p class="text-sm text-gray-500">per person</p>
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-6">
                    @if($itinerary->stops->count() > 0)
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-3 flex items-center">
                                <i class="fa-solid fa-map-marked-alt text-skyblue mr-2"></i>
                                Itinerary
                            </h4>
                            <ul class="space-y-2">
                                @foreach($itinerary->stops as $stop)
                                    <li class="flex items-start gap-2 text-sm text-gray-700">
                                        <i class="fa-solid fa-circle text-skyblue text-xs mt-1"></i>
                                        <span>{{ $stop->stop_name }}@if($stop->duration) - {{ $stop->duration }}@endif</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if($itinerary->includes->count() > 0)
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-3 flex items-center">
                                <i class="fa-solid fa-check-circle text-skyblue mr-2"></i>
                                What's Included
                            </h4>
                            <ul class="space-y-2">
                                @foreach($itinerary->includes as $include)
                                    <li class="flex items-start gap-2 text-sm text-gray-700">
                                        <i class="fa-solid fa-check text-green-500 mt-1"></i>
                                        <span>{{ $include->item }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>

                <div class="mt-6 flex gap-3">
                    <button onclick="bookItinerary('{{ $itinerary->title }}', {{ $itinerary->price }})" class="flex-1 bg-skyblue text-white py-2 rounded-lg font-medium hover:bg-blue-400 transition-colors">
                        Book This Tour
                    </button>
                    <button onclick="customizeItinerary('{{ $itinerary->title }}')" class="flex-1 border border-gray-300 text-gray-700 py-2 rounded-lg font-medium hover:bg-gray-50 transition-colors">
                        Customize
                    </button>
                </div>
            </div>
        @empty
            <div class="text-center py-8 text-gray-500">
                <i class="fa-solid fa-route text-4xl mb-3"></i>
                <p>Custom itineraries available upon request. Contact me to discuss your preferences!</p>
            </div>
        @endforelse
    </div>
</div>

@push('scripts')
    <script>
        function bookItinerary(title, price) {
            scrollToBooking();
            showSuccessAlert(`Selected: ${title}`);
        }

        function customizeItinerary(title) {
            Swal.fire({
                title: 'Customize Your Tour',
                html: `
                <div class="text-left space-y-4">
                    <p class="text-gray-600">Tell me about your preferences and I'll create a custom itinerary for you.</p>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Your Interests</label>
                        <textarea id="customInterests" rows="3" class="w-full border border-gray-300 rounded-md px-3 py-2" placeholder="E.g., photography, history, local food..."></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Preferred Duration</label>
                        <select id="customDuration" class="w-full border border-gray-300 rounded-md px-3 py-2">
                            <option>Half Day (4 hours)</option>
                            <option>Full Day (8 hours)</option>
                            <option>Multi-day</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Group Size</label>
                        <input type="number" id="customGroupSize" min="1" max="20" value="2" class="w-full border border-gray-300 rounded-md px-3 py-2">
                    </div>
                </div>
            `,
                confirmButtonText: 'Request Custom Quote',
                confirmButtonColor: '#87CEEB',
                showCancelButton: true,
                width: '600px'
            }).then((result) => {
                if (result.isConfirmed) {
                    showSuccessAlert('Custom quote request sent! I\'ll contact you shortly.');
                }
            });
        }

        function scrollToBooking() {
            document.getElementById('booking-card').scrollIntoView({ behavior: 'smooth' });
        }
    </script>
@endpush
