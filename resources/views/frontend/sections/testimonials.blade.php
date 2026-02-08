<!-- Testimonials Section -->
<section id="testimonials-section" class="py-12 md:py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-8 md:mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-3">What Our Community Says</h2>
            <p class="text-lg md:text-xl text-gray-600">Real experiences from travelers around Uzbekistan</p>
        </div>

        @if(isset($testimonials) && $testimonials->count() > 0)

            <!-- Swiper Container -->
            <div class="swiper testimonials-swiper">
                <div class="swiper-wrapper">
                    @foreach($testimonials as $testimonial)
                        @include('frontend.sections.testimonials.partials.testimonial-card', ['testimonial' => $testimonial])
                    @endforeach
                </div>

                <!-- Navigation (scoped classes) -->
                <div class="swiper-button-prev testimonials-prev"></div>
                <div class="swiper-button-next testimonials-next"></div>

                <!-- Pagination (scoped class) -->
                <div class="swiper-pagination testimonials-pagination"></div>
            </div>

        @else
            <!-- Empty State -->
            <div class="text-center py-12">
                <i class="fa-solid fa-comment-dots text-gray-300 text-6xl mb-4"></i>
                <p class="text-gray-500 text-lg">No testimonials available yet.</p>
            </div>
        @endif
    </div>
</section>

@push('styles')
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

    <style>
        /* ✅ Main swiper styling */
        .testimonials-swiper {
            position: relative;
            padding: 24px 84px 64px; /* more space for arrows */
            overflow: hidden; /* keep slides clipped */
        }

        /* ✅ Mask panels: hides any slide behind arrow area */
        .testimonials-swiper::before,
        .testimonials-swiper::after {
            content: "";
            position: absolute;
            top: 0;
            bottom: 0;
            width: 84px; /* match padding left/right */
            background: #f9fafb; /* bg-gray-50 */
            z-index: 6; /* above slides, below arrows */
            pointer-events: none;
        }

        .testimonials-swiper::before {
            left: 0;
        }

        .testimonials-swiper::after {
            right: 0;
        }

        /* ✅ Navigation buttons: nicer + no transparency */
        .testimonials-swiper .swiper-button-next,
        .testimonials-swiper .swiper-button-prev {
            z-index: 10;
            width: 44px;
            height: 44px;
            border-radius: 999px;
            background: #ffffff; /* solid so card doesn't show */
            border: 1px solid rgba(0, 0, 0, .06);
            box-shadow: 0 10px 25px rgba(0, 0, 0, .10);
            color: #0ea5e9; /* brand-ish */
        }

        /* Put arrows inside the masked space */
        .testimonials-swiper .swiper-button-prev {
            left: 22px;
        }

        .testimonials-swiper .swiper-button-next {
            right: 22px;
        }

        .testimonials-swiper .swiper-button-next:after,
        .testimonials-swiper .swiper-button-prev:after {
            font-size: 18px;
            font-weight: 900;
        }

        /* Pagination polish */
        .testimonials-swiper .swiper-pagination {
            bottom: 14px !important;
        }

        .testimonials-swiper .swiper-pagination-bullet {
            width: 10px;
            height: 10px;
            background: rgba(14, 165, 233, .35);
            opacity: 1;
        }

        .testimonials-swiper .swiper-pagination-bullet-active {
            background: #0ea5e9;
        }

        /* Keep slides natural height */
        .testimonials-swiper .swiper-slide {
            height: auto;
        }
    </style>
@endpush

@push('scripts')

    <script>
        // ✅ Scoped initialization for Testimonials
        const el = document.querySelector('#testimonials-section .testimonials-swiper');
        if (el) {
            new Swiper(el, {
                slidesPerView: 1,
                spaceBetween: 30,
                loop: true,
                autoplay: {
                    delay: 5000,
                    disableOnInteraction: false,
                    pauseOnMouseEnter: true,
                },
                pagination: {
                    el: el.querySelector('.testimonials-pagination'),
                    clickable: true,
                },
                navigation: {
                    nextEl: el.querySelector('.testimonials-next'),
                    prevEl: el.querySelector('.testimonials-prev'),
                },
                breakpoints: {
                    640: {slidesPerView: 1, spaceBetween: 20},
                    768: {slidesPerView: 2, spaceBetween: 30},
                    1024: {slidesPerView: 3, spaceBetween: 30},
                }
            });
        }
    </script>
@endpush
