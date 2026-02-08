@php
    $statusColors = [
        'online' => 'bg-green-500',
        'busy' => 'bg-yellow-500',
        'offline' => 'bg-red-500'
    ];
    $statusText = [
        'online' => 'Available',
        'busy' => 'Busy',
        'offline' => 'Offline'
    ];
@endphp

    <!-- LIST VIEW CARD - ONE PER ROW (100% width) -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-lg transition-all duration-300 w-full">
    <div class="flex flex-col lg:flex-row">
        <!-- Left: Image (Mobile: Top, Desktop: Left) -->
        <div class="relative lg:w-80 w-full h-64 lg:h-auto flex-shrink-0">
            <img class="w-full h-full object-cover" src="{{ $agency['image'] }}" alt="{{ $agency['name'] }}">

            <!-- Status Badge -->
            <div class="absolute top-4 left-4">
                <span class="{{ $statusColors[$agency['status']] }} text-white px-3 py-1 rounded-md text-sm font-medium">
                    <i class="fa-solid fa-circle text-xs mr-1"></i>{{ $statusText[$agency['status']] }}
                </span>
            </div>

            <!-- Favorite Button (Desktop Only) -->
            <div class="hidden lg:block absolute top-4 right-4">
                <button onclick="toggleFavorite({{ $agency['id'] }}, 'agency')"
                        id="favorite-agency-{{ $agency['id'] }}-desktop"
                        class="bg-white bg-opacity-90 p-2 rounded-md hover:bg-opacity-100 transition-all">
                    <i class="fa-{{ $agency['favorite'] ? 'solid' : 'regular' }} fa-bookmark text-{{ $agency['favorite'] ? 'coral' : 'gray-600' }}"></i>
                </button>
            </div>

            <!-- Rating Badge -->
            <div class="absolute bottom-3 left-3">
                <div class="flex text-yellow-400 bg-black bg-opacity-50 px-2 py-1 rounded-md">
                    @for($i = 0; $i < floor($agency['rating']); $i++)
                        <i class="fa-solid fa-star text-xs"></i>
                    @endfor
                    @if($agency['rating'] - floor($agency['rating']) >= 0.5)
                        <i class="fa-solid fa-star-half-alt text-xs"></i>
                    @endif
                    <span class="text-white text-xs ml-1">({{ $agency['rating'] }})</span>
                </div>
            </div>
        </div>

        <!-- Right: Content (Mobile: Bottom, Desktop: Right) -->
        <div class="flex-1 p-4 lg:p-6">
            <div class="flex flex-col h-full">
                <!-- Header with Avatar -->
                <div class="flex items-start justify-between mb-3">
                    <div class="flex items-center space-x-3 flex-1">
                        <img src="{{ $agency['avatar'] }}" alt="{{ $agency['name'] }}"
                             class="w-12 h-12 rounded-full object-cover flex-shrink-0">
                        <div class="flex-1 min-w-0">
                            <h3 class="font-bold text-gray-900 text-lg truncate">{{ $agency['name'] }}</h3>
                            <p class="text-sm text-gray-500 truncate">{{ $agency['title'] }}</p>
                            <div class="flex items-center space-x-1 mt-1">
                                <div class="flex text-yellow-400">
                                    @for($i = 0; $i < floor($agency['rating']); $i++)
                                        <i class="fa-solid fa-star text-xs"></i>
                                    @endfor
                                    @if($agency['rating'] - floor($agency['rating']) >= 0.5)
                                        <i class="fa-solid fa-star-half-alt text-xs"></i>
                                    @endif
                                </div>
                                <span class="text-xs text-gray-500">({{ $agency['rating'] }} • {{ $agency['reviews'] }} reviews)</span>
                            </div>
                        </div>
                    </div>

                    <button onclick="toggleFavorite({{ $agency['id'] }}, 'agency')"
                            id="favorite-agency-{{ $agency['id'] }}-mobile"
                            class="lg:hidden p-2 rounded-md hover:bg-gray-100 transition-all flex-shrink-0">
                        <i class="fa-{{ $agency['favorite'] ? 'solid' : 'regular' }} fa-bookmark text-{{ $agency['favorite'] ? 'coral' : 'gray-600' }} text-xl"></i>
                    </button>
                </div>

                <!-- Location -->
                <p class="text-sm text-gray-500 mb-3">
                    <i class="fa-solid fa-location-dot mr-1"></i>{{ $agency['location'] }}
                </p>

                <!-- Description -->
                <p class="text-sm text-gray-600 mb-3 line-clamp-2">
                    {{ $agency['description'] }}
                </p>

                <!-- Tags (skyblue theme like grid card) -->
                @if(!empty($agency['tags']))
                    <div class="flex flex-wrap gap-1 mb-3">
                        @foreach(array_slice($agency['tags'], 0, 4) as $tag)
                            <span class="bg-skyblue bg-opacity-20 text-skyblue px-2 py-1 rounded-md text-xs">{{ $tag }}</span>
                        @endforeach
                        @if(count($agency['tags']) > 4)
                            <span class="bg-gray-100 text-gray-600 px-2 py-1 rounded-md text-xs">+{{ count($agency['tags']) - 4 }}</span>
                        @endif
                    </div>
                @endif

                <!-- Specialties Row (skyblue icons) -->
                <div class="flex flex-wrap items-center gap-3 mb-4 text-xs">
                    @foreach($agency['specialties'] as $specialty)
                        <div class="flex items-center gap-1.5 text-gray-600">
                            <i class="fa-solid fa-{{ $specialty['icon'] }} text-skyblue"></i>
                            <span>{{ $specialty['text'] }}</span>
                        </div>
                    @endforeach
                </div>

                <!-- Actions (Same as Grid Card) -->
                <div class="mt-auto">
                    @if($agency['status'] === 'offline')
                        <div class="bg-gradient-to-r from-gray-100 to-gray-200 rounded-lg p-3 text-center">
                            <i class="fa-solid fa-moon text-gray-400 text-lg mb-1 block"></i>
                            <p class="text-xs font-medium text-gray-500">Currently Offline</p>
                        </div>
                    @else
                        <div class="space-y-2">
                            <!-- Main: Book Consultation Button (Full Width) -->
                            <button onclick="bookConsultation({{ $agency['id'] }})"
                                    class="w-full bg-gradient-to-r from-skyblue to-blue-500 text-white py-3 rounded-lg font-bold hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5">
                                <i class="fa-solid fa-calendar-check mr-2"></i>Book Consultation
                            </button>

                            <!-- Secondary: Agency, Call, Email (3 Columns) -->
                            <div class="grid grid-cols-3 gap-2">
                                <a href="{{ route('agency.show', $agency['id']) }}"
                                   class="bg-white border-2 border-gray-200 hover:border-skyblue text-gray-700 hover:text-skyblue py-2.5 rounded-lg transition-all duration-300 text-center group">
                                    <i class="fa-solid fa-building text-sm group-hover:scale-110 transition-transform inline-block"></i>
                                    <span class="block text-xs font-medium mt-1">Agency</span>
                                </a>

                                <button onclick="callAgent({{ $agency['id'] }})"
                                        class="bg-white border-2 border-gray-200 hover:border-green-400 text-gray-700 hover:text-green-600 py-2.5 rounded-lg transition-all duration-300 group">
                                    <i class="fa-solid fa-phone text-sm group-hover:scale-110 transition-transform inline-block"></i>
                                    <span class="block text-xs font-medium mt-1">Call</span>
                                </button>

                                <button onclick="emailAgent({{ $agency['id'] }})"
                                        class="bg-white border-2 border-gray-200 hover:border-blue-400 text-gray-700 hover:text-blue-600 py-2.5 rounded-lg transition-all duration-300 group">
                                    <i class="fa-solid fa-envelope text-sm group-hover:scale-110 transition-transform inline-block"></i>
                                    <span class="block text-xs font-medium mt-1">Email</span>
                                </button>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
