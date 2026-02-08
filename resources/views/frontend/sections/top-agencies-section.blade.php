<!-- Top Travel Agencies Section -->
<section id="top-travel-agencies" class="py-8 lg:py-12 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="mb-6 lg:mb-8 flex items-center justify-between">
            <div>
                <h3 class="text-xl lg:text-2xl font-bold text-gray-800 mb-2">
                    <i class="fa-solid fa-trophy text-yellow-500 mr-2"></i>
                    Top-Rated Travel Agencies
                </h3>
                <p class="text-gray-600">Highly rated agencies with proven track records</p>
            </div>
            <a href="{{ route('agencies', ['sort' => 'rating']) }}" class="text-skyblue hover:underline font-medium flex items-center gap-2">
                View All
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 lg:gap-6">
            @php
                use App\Helpers\ImageHelper;
                use Illuminate\Support\Str;
            @endphp
            @forelse($topAgencies as $agency)
                @php


                    // Transform agency object to card format
                    $agencyCard = [
                        'id' => $agency->id,
                        'name' => $agency->name,
                        'established' => $agency->established ?? date('Y'),
                        'location' => $agency->location ?? ($agency->city->name ?? 'Uzbekistan'),
                        'image' => ImageHelper::getCoverImageUrl($agency->cover_image),
                        'logo' => ImageHelper::getLogoUrl($agency->logo ?? null, $agency->name),
                        'rating' => round($agency->rating, 1),
                        'reviews' => $agency->reviews_count,
                        'verified' => $agency->verified,
                        'description' => Str::limit($agency->description ?? 'Professional travel agency', 150),
                        'tags' => $agency->specializations->take(3)->pluck('name')->toArray(),
                        'features' => [
                            ['icon' => 'building', 'text' => $agency->type ?? 'Full Service'],
                            ['icon' => 'suitcase', 'text' => $agency->tours_completed . '+ Tours'],
                            ['icon' => 'language', 'text' => $agency->languages->count() . ' Languages'],
                            ['icon' => 'shield-check', 'text' => $agency->verified ? 'Verified' : 'Licensed']
                        ],
                        'price_from' => '99',
                        'favorite' => false
                    ];
                @endphp

                    <!-- Horizontal Agency Card -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-lg transition-all duration-300">
                    <div class="flex flex-col md:flex-row">
                        <!-- Image -->
                        <div class="relative md:w-1/3 h-48 md:h-auto">
                            <img src="{{ $agencyCard['image'] }}" alt="{{ $agencyCard['name'] }}" class="w-full h-full object-cover">
                            @if($agencyCard['verified'])
                                <div class="absolute top-3 right-3">
                                    <span class="bg-green-500 text-white px-3 py-1 rounded-full text-xs font-medium flex items-center">
                                        <i class="fa-solid fa-check-circle mr-1"></i>
                                        Verified
                                    </span>
                                </div>
                            @endif
                        </div>

                        <!-- Content -->
                        <div class="flex-1 p-6">
                            <div class="flex items-start justify-between mb-3">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $agencyCard['logo'] }}" alt="{{ $agencyCard['name'] }}" class="w-12 h-12 rounded-full border-2 border-skyblue">
                                    <div>
                                        <h4 class="font-bold text-lg text-gray-900">{{ $agencyCard['name'] }}</h4>
                                        <p class="text-sm text-gray-500">
                                            <i class="fa-solid fa-map-marker-alt text-skyblue mr-1"></i>
                                            {{ $agencyCard['location'] }}
                                        </p>
                                    </div>
                                </div>
                                <button onclick="toggleFavorite({{ $agencyCard['id'] }}, 'agency')" class="text-gray-400 hover:text-red-500 transition-colors">
                                    <i class="fa-regular fa-heart text-xl"></i>
                                </button>
                            </div>

                            <!-- Rating & Reviews -->
                            <div class="flex items-center gap-4 mb-3">
                                <div class="flex items-center text-yellow-400">
                                    <i class="fa-solid fa-star mr-1"></i>
                                    <span class="font-bold text-gray-900">{{ $agencyCard['rating'] }}</span>
                                    <span class="text-gray-500 ml-1">({{ $agencyCard['reviews'] }} reviews)</span>
                                </div>
                                <span class="text-gray-400">•</span>
                                <span class="text-sm text-gray-600">
                                    <i class="fa-solid fa-calendar mr-1 text-skyblue"></i>
                                    Since {{ $agencyCard['established'] }}
                                </span>
                            </div>

                            <!-- Description -->
                            <p class="text-sm text-gray-600 mb-4 line-clamp-2">{{ $agencyCard['description'] }}</p>

                            <!-- Tags -->
                            <div class="flex flex-wrap gap-2 mb-4">
                                @foreach($agencyCard['tags'] as $tag)
                                    <span class="bg-blue-50 text-skyblue px-3 py-1 rounded-full text-xs font-medium">{{ $tag }}</span>
                                @endforeach
                            </div>

                            <!-- Features -->
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-4 pb-4 border-b border-gray-100">
                                @foreach($agencyCard['features'] as $feature)
                                    <div class="flex items-center gap-2 text-xs text-gray-600">
                                        <i class="fa-solid fa-{{ $feature['icon'] }} text-skyblue"></i>
                                        <span>{{ $feature['text'] }}</span>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Actions -->
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-xs text-gray-500">Tours from</p>
                                    <p class="text-2xl font-bold text-skyblue">${{ $agencyCard['price_from'] }}</p>
                                </div>
                                <div class="flex gap-2">
                                    <a href="{{ route('agency.show', $agencyCard['id']) }}" class="bg-skyblue text-white px-6 py-2.5 rounded-lg font-medium hover:bg-blue-400 transition-colors">
                                        View Agency
                                    </a>
                                    <button onclick="quickContact({{ $agencyCard['id'] }})" class="border border-gray-300 text-gray-700 px-4 py-2.5 rounded-lg hover:border-skyblue hover:text-skyblue transition-colors">
                                        <i class="fa-solid fa-message"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-8">
                    <i class="fa-solid fa-building text-gray-300 text-5xl mb-4"></i>
                    <p class="text-gray-500">No top-rated agencies available at the moment</p>
                </div>
            @endforelse
        </div>

        @if($topAgencies->count() >= 8)
            <!-- View All Button -->
            <div class="text-center mt-8">
                <a href="{{ route('agencies', ['sort' => 'rating']) }}" class="inline-block bg-white border border-gray-200 text-gray-700 px-6 md:px-8 py-3 rounded-lg hover:border-skyblue hover:text-skyblue transition-colors font-medium shadow-sm">
                    <i class="fa-solid fa-building mr-2"></i>
                    View All Top Agencies
                </a>
            </div>
        @endif
    </div>
</section>

@push('scripts')
    <script>
        function quickContact(agencyId) {
            Swal.fire({
                title: 'Quick Contact',
                html: `
                <div class="text-left space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Your Name</label>
                        <input type="text" id="contact-name" class="w-full border border-gray-300 rounded-md px-3 py-2" placeholder="John Doe">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Your Email</label>
                        <input type="email" id="contact-email" class="w-full border border-gray-300 rounded-md px-3 py-2" placeholder="john@example.com">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Message</label>
                        <textarea id="contact-message" rows="3" class="w-full border border-gray-300 rounded-md px-3 py-2" placeholder="I'm interested in your tours..."></textarea>
                    </div>
                </div>
            `,
                confirmButtonText: 'Send Message',
                confirmButtonColor: '#87CEEB',
                showCancelButton: true,
                width: '600px',
                preConfirm: () => {
                    const name = document.getElementById('contact-name').value;
                    const email = document.getElementById('contact-email').value;
                    const message = document.getElementById('contact-message').value;

                    if (!name || !email || !message) {
                        Swal.showValidationMessage('Please fill all fields');
                        return false;
                    }
                    return { name, email, message };
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Message Sent!',
                        text: 'The agency will contact you shortly',
                        confirmButtonColor: '#87CEEB'
                    });
                }
            });
        }
    </script>
@endpush

@push('styles')
    <style>
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
@endpush
