@extends('frontend.layouts.master_frontend')

@section('title', $guide->user->name ?? 'Guide Details - AroundUz')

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

        // Transform database data to match blade partial expectations
        $guideData = [
            'id' => $guide->id,
            'name' => $guide->user->name,
            'title' => $guide->title ?? 'Professional Tour Guide',
            'tagline' => $guide->tagline ?? 'Authentic Experiences',
            'location' => $guide->location ?? ($guide->city->name ?? 'Uzbekistan'),
            'address' => $guide->address ?? 'Uzbekistan',
            'rating' => $guide->rating,
            'reviews_count' => $guide->reviews_count,
            'tours_completed' => $guide->tours_completed,
            'experience_years' => $guide->experience_years,
            'languages' => $guide->languages->pluck('name')->toArray(),
            'phone' => $guide->user->phone,
            'email' => $guide->user->email,
            'telegram' => optional($guide->socialAccounts->where('socialType.slug', 'telegram')->first())->url ?? '',
            'whatsapp' => optional($guide->socialAccounts->where('socialType.slug', 'whatsapp')->first())->url ?? $guide->user->phone,
            'hourly_rate' => $guide->hourly_rate ?? 25,
            'daily_rate' => $guide->daily_rate ?? 150,
            'description' => $guide->description ?? 'Passionate local guide ready to show you the best of Uzbekistan.',
            'specializations' => $guide->specializations->pluck('name')->toArray(),
            'avatar' => ImageHelper::getAvatarUrl($guide->user->avatar, $guide->user->name, 'guide'),
            'cover_image' => ImageHelper::getCoverImageUrl($guide->cover_image),
            'verified' => $guide->verified,
            'available' => $guide->available,
            'license_number' => $guide->license_number,
            'certifications' => $guide->certifications->pluck('certification_name')->toArray()
        ];
    @endphp

    @include('frontend.pages.local-guide.partials.hero', ['guide' => $guideData])
    @include('frontend.pages.local-guide.partials.navigation')

    <div class="container mx-auto px-4 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-8">
                @include('frontend.pages.local-guide.partials.about', ['guide' => $guideData])
                @include('frontend.pages.local-guide.partials.services', ['guide' => $guideData, 'services' => $services])
                @include('frontend.pages.local-guide.partials.gallery', ['guide' => $guideData, 'galleryImages' => $galleryImages])

                @if($guide->itineraries->count() > 0)
                    @include('frontend.pages.local-guide.partials.itineraries', ['guide' => $guideData, 'itineraries' => $guide->itineraries])
                @endif

                @include('frontend.pages.local-guide.partials.reviews', ['guide' => $guideData, 'reviews' => $reviews])
                @include('frontend.pages.local-guide.partials.faq', ['guide' => $guideData, 'faqs' => $faqs])
                @include('frontend.pages.local-guide.partials.contact-info', ['guide' => $guideData])
                @include('frontend.pages.local-guide.partials.availability', ['guide' => $guideData])
                @include('frontend.pages.local-guide.partials.badges', ['guide' => $guideData])
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                @include('frontend.pages.local-guide.partials.booking-card', ['guide' => $guideData])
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
