@extends('frontend.layouts.master_frontend')

@section('title', ($agency['name'] ?? $agency->name ?? 'Agency Details') . ' - AroundUz')

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <style>
        .swiper-button-next, .swiper-button-prev {
            color: #87CEEB;
        }

        .swiper-pagination-bullet-active {
            background: #87CEEB;
        }
    </style>
@endpush

@section('content')
    @php
        use App\Helpers\ImageHelper;

        // Check if $agency is object or array and convert to consistent format
        $isObject = is_object($agency);

        // Transform to consistent array format
        $agencyData = [
            'id' => $isObject ? $agency->id : $agency['id'],
            'name' => $isObject ? $agency->name : $agency['name'],
            'tagline' => $isObject ? ($agency->tagline ?? 'Your Gateway to Adventure') : ($agency['tagline'] ?? 'Your Gateway to Adventure'),
            'type' => $isObject ? ($agency->type ?? 'Premium Travel Agency') : ($agency['type'] ?? 'Premium Travel Agency'),
            'established' => $isObject ? ($agency->established ?? date('Y')) : ($agency['established'] ?? date('Y')),
            'location' => $isObject ? ($agency->location ?? ($agency->city->name ?? 'Uzbekistan')) : ($agency['location'] ?? 'Uzbekistan'),
            'address' => $isObject ? ($agency->address ?? 'Uzbekistan') : ($agency['address'] ?? 'Uzbekistan'),
            'rating' => $isObject ? $agency->rating : $agency['rating'],
            'reviews_count' => $isObject ? $agency->reviews_count : $agency['reviews_count'],
            'tours_completed' => $isObject ? $agency->tours_completed : $agency['tours_completed'],
            'languages' => $isObject ? ($agency->languages ? $agency->languages->pluck('name')->toArray() : []) : ($agency['languages'] ?? []),
            'phone' => $isObject ? ($agency->phone ?? $agency->user->phone ?? '') : ($agency['phone'] ?? ''),
            'email' => $isObject ? ($agency->email ?? $agency->user->email ?? '') : ($agency['email'] ?? ''),
            'website' => $isObject ? ($agency->website ?? '') : ($agency['website'] ?? ''),
            'telegram' => $isObject ? (optional($agency->socialAccounts->where('socialType.slug', 'telegram')->first())->url ?? '') : ($agency['telegram'] ?? ''),
            'whatsapp' => $isObject ? (optional($agency->socialAccounts->where('socialType.slug', 'whatsapp')->first())->url ?? $agency->phone ?? '') : ($agency['whatsapp'] ?? ''),
            'description' => $isObject ? ($agency->description ?? 'Professional travel agency offering authentic experiences.') : ($agency['description'] ?? 'Professional travel agency offering authentic experiences.'),
            'specializations' => $isObject ? ($agency->specializations ? $agency->specializations->pluck('name')->toArray() : []) : ($agency['specializations'] ?? []),
            'logo' => $isObject ? ImageHelper::getLogoUrl($agency->logo ?? null, $agency->name) : ($agency['logo'] ?? ImageHelper::getLogoUrl(null, $agency['name'])),
            'cover_image' => $isObject ? ImageHelper::getCoverImageUrl($agency->cover_image ?? null) : ($agency['cover_image'] ?? ImageHelper::getCoverImageUrl(null)),
            'verified' => $isObject ? ($agency->verified ?? false) : ($agency['verified'] ?? false),
            'license_number' => $isObject ? ($agency->license_number ?? '') : ($agency['license_number'] ?? ''),
        ];

        // Handle tours
        $tours = [];
        if ($isObject && isset($agency->tourPackages)) {
            $tours = $agency->tourPackages;
        } elseif (isset($agency['tours'])) {
            $tours = collect($agency['tours']);
        }

        // Handle team members
        $teamMembers = [];
        if ($isObject && isset($agency->teamMembers)) {
            $teamMembers = $agency->teamMembers;
        } elseif (isset($agency['team'])) {
            $teamMembers = collect($agency['team']);
        }

        // Handle reviews
        $reviews = $reviews ?? [];
        if (isset($agency['reviews']) && !$reviews) {
            $reviews = collect($agency['reviews']);
        }

        // Handle gallery images
        if (!isset($galleryImages) || empty($galleryImages)) {
            if ($isObject && isset($agency->galleryImages)) {
                $galleryImages = $agency->galleryImages->map(function($image) {
                    return asset('storage/' . $image->image_path);
                })->toArray();
            } elseif (isset($agency['gallery'])) {
                $galleryImages = $agency['gallery'];
            }

            // Fallback images
            if (empty($galleryImages)) {
                $galleryImages = [
                    'https://images.unsplash.com/photo-1596422846543-75c6fc197f07?w=1200',
                    'https://images.unsplash.com/photo-1512632578888-169bbbc64f33?w=1200',
                    'https://images.unsplash.com/photo-1585001793483-c5e7ebdb5a1e?w=1200',
                    'https://images.unsplash.com/photo-1512453979798-5ea266f8880c?w=1200',
                    'https://images.unsplash.com/photo-1564507592333-c60657eea523?w=1200',
                    'https://images.unsplash.com/photo-1590523741831-ab7e8b8f9c7f?w=1200',
                ];
            }
        }
    @endphp

    @include('frontend.pages.agency-details.partials.hero', ['agency' => $agencyData])
    @include('frontend.pages.agency-details.partials.navigation')

    <div class="container mx-auto px-4 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-8">
                @include('frontend.pages.agency-details.partials.about', ['agency' => $agencyData])
                @include('frontend.pages.agency-details.partials.gallery', ['agency' => $agencyData, 'galleryImages' => $galleryImages])

                @if(count($tours) > 0)
                    @include('frontend.pages.agency-details.partials.package-tours', ['agency' => $agencyData, 'tours' => $tours])
                @endif

                @if(count($teamMembers) > 0)
                    @include('frontend.pages.agency-details.partials.team', ['agency' => $agencyData, 'teamMembers' => $teamMembers])
                @endif

                @include('frontend.pages.agency-details.partials.reviews', ['agency' => $agencyData, 'reviews' => $reviews])
                @include('frontend.pages.agency-details.partials.contact-info', ['agency' => $agencyData])
                @include('frontend.pages.agency-details.partials.certifications', ['agency' => $agencyData])
                @include('frontend.pages.agency-details.partials.quick-stats', ['agency' => $agencyData])
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                @include('frontend.pages.agency-details.partials.booking-form', ['agency' => $agencyData])
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        // Helper function for success alerts
        function showSuccessAlert(message) {
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: message,
                confirmButtonColor: '#87CEEB'
            });
        }
    </script>
@endpush
